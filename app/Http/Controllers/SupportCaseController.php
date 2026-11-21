<?php

namespace App\Http\Controllers;

use App\Mail\Mailer;
use App\Models\SupportCase;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class SupportCaseController extends Controller
{
    public function index()
    {
        $cases = SupportCase::with('transaction')
            ->where('user_id', Auth::id())
            ->latest()
            ->paginate(20);

        return view('account.support-cases', compact('cases'));
    }

    public function adminIndex()
    {
        abort_unless((int) Auth::user()->role === 2, 403);

        $cases = SupportCase::with(['user', 'transaction'])->latest()->paginate(30);

        return view('account.admin-support-cases', compact('cases'));
    }

    public function resolve(Request $request, $id)
    {
        abort_unless((int) Auth::user()->role === 2, 403);

        $data = $request->validate([
            'status' => 'required|in:open,in_progress,resolved',
            'admin_note' => 'nullable|string|max:2000',
        ]);

        $case = SupportCase::findOrFail($id);
        $case->fill($data);
        $case->first_responded_at = $case->first_responded_at ?? now();
        $case->resolved_at = $data['status'] === 'resolved' ? ($case->resolved_at ?? now()) : null;
        $case->save();

        if ($case->user) {
            app(\App\Services\NotificationService::class)->send(
                $case->user,
                'support',
                'Support case #' . $case->id . ' updated',
                'Your support case is now ' . str_replace('_', ' ', $case->status) . '.' . ($case->admin_note ? ' ' . $case->admin_note : ''),
                route('account.support-cases')
            );
        }

        if ($case->user?->email) {
            try {
                Mail::to($case->user->email)->send(new Mailer([
                    'name' => trim($case->user->fName . ' ' . $case->user->lName),
                    'caseId' => $case->id,
                    'status' => str_replace('_', ' ', ucfirst($case->status)),
                    'note' => $case->admin_note,
                ], 'template.support-case-update', 'Tellar support case update'));
            } catch (\Throwable $exception) {
                Log::error('Support case update email failed', [
                    'case_id' => $case->id,
                    'exception' => $exception::class,
                ]);

                return back()->with('status', 'Support case was updated, but the customer notification email could not be sent.');
            }
        }

        return back()->with('status', 'Support case updated.');
    }
}
