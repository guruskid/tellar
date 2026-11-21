<?php

namespace App\Http\Controllers;

use App\Mail\Mailer;
use App\Models\KycSubmission;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;

class KycController extends Controller
{
    public function show()
    {
        return redirect()->to(route('account.profile') . '#kyc');
    }

    public function submit(Request $request)
    {
        $user = Auth::user();

        $data = $request->validate([
            'full_name' => ['required', 'string', 'max:191'],
            'id_type' => ['required', 'string', 'max:80'],
            'id_number' => ['required', 'string', 'max:120'],
            'address' => ['nullable', 'string', 'max:2000'],
            'document' => ['nullable', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:5120'],
        ]);

        $path = null;
        if ($request->hasFile('document')) {
            $path = $request->file('document')->store('kyc', 'public');
        }

        $submission = KycSubmission::create([
            'user_id' => $user->id,
            'full_name' => $data['full_name'],
            'id_type' => $data['id_type'],
            'id_number' => $data['id_number'],
            'address' => $data['address'] ?? null,
            'document_path' => $path,
            'status' => 'submitted',
            'submitted_at' => now(),
        ]);

        $user->forceFill([
            'kyc_status' => 'submitted',
            'kyc_verified_at' => null,
        ])->save();

        return redirect()->to(route('account.profile') . '#kyc')->with('status', 'Your KYC submission has been received and is under review.');
    }

    public function adminIndex()
    {
        $this->adminOnly();

        $submissions = KycSubmission::with('user', 'reviewer')
            ->latest()
            ->paginate(30);

        return view('account.admin-kyc', compact('submissions'));
    }

    public function review(Request $request, $id)
    {
        $this->adminOnly();

        $submission = KycSubmission::with('user')->findOrFail($id);

        $data = $request->validate([
            'action' => ['required', 'in:approve,reject'],
            'admin_notes' => ['nullable', 'string', 'max:2000'],
            'rejection_reasons' => ['nullable', 'string', 'max:2000'],
        ]);

        $admin = Auth::user();
        $user = $submission->user;

        if ($data['action'] === 'approve') {
            $submission->update([
                'status' => 'approved',
                'admin_notes' => $data['admin_notes'] ?? null,
                'rejection_reasons' => null,
                'reviewed_at' => now(),
                'reviewed_by' => $admin->id,
            ]);

            if ($user) {
                $user->forceFill([
                    'kyc_status' => 'verified',
                    'kyc_verified_at' => now(),
                    'kyc_expires_at' => now()->addMonths(12),
                ])->save();

                $this->notifyUser($user, 'KYC approved', 'Your identity verification has been approved. You can now transact without restrictions.', true);
            }
        } else {
            $reasons = $data['rejection_reasons'] ?: 'Your submission needs corrections. Please review the notes and resubmit.';

            $submission->update([
                'status' => 'rejected',
                'admin_notes' => $data['admin_notes'] ?? null,
                'rejection_reasons' => $reasons,
                'reviewed_at' => now(),
                'reviewed_by' => $admin->id,
            ]);

            if ($user) {
                $user->forceFill([
                    'kyc_status' => 'rejected',
                    'kyc_verified_at' => null,
                ])->save();

                $this->notifyUser($user, 'KYC needs attention', "Your KYC submission was not approved.\n\nReasons:\n{$reasons}\n\nPlease correct the items above and resubmit.", false);
            }
        }

        return back()->with('status', 'KYC submission ' . $data['action'] . 'd.');
    }

    private function notifyUser(User $user, string $subject, string $body, bool $approved): void
    {
        try {
            Mail::to($user->email)->send(new Mailer([
                'name' => trim($user->fName . ' ' . $user->lName),
                'title' => $subject,
                'body' => $body,
                'url' => url('/account/profile#kyc'),
            ], 'template.notification', $subject));
        } catch (\Throwable $exception) {
            Log::warning('KYC notification email failed', [
                'user_id' => $user->id,
                'exception' => $exception::class,
            ]);
        }
    }

    private function adminOnly(): void
    {
        abort_unless((int) Auth::user()->role === 2, 403);
    }
}
