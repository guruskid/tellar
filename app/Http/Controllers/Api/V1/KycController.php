<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\Api\V1\KycSubmissionResource;
use App\Models\KycSubmission;
use App\Support\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class KycController extends Controller
{
    public function show(Request $request): JsonResponse
    {
        $user = $request->user();
        $submission = KycSubmission::where('user_id', $user->id)->latest()->first();

        return ApiResponse::success([
            'status' => $user->kyc_status ?: 'unverified',
            'verified_at' => $user->kyc_verified_at?->toIso8601String(),
            'expires_at' => $user->kyc_expires_at?->toIso8601String(),
            'can_submit' => ! in_array($user->kyc_status, ['submitted', 'verified'], true),
            'submission' => $submission ? new KycSubmissionResource($submission) : null,
        ], 'KYC status retrieved successfully');
    }

    public function submit(Request $request): JsonResponse
    {
        $user = $request->user();

        if (in_array($user->kyc_status, ['submitted', 'verified'], true)) {
            return ApiResponse::error(
                $user->kyc_status === 'verified'
                    ? 'Your identity is already verified.'
                    : 'Your KYC submission is already under review.',
                409,
                [],
                'kyc_already_submitted'
            );
        }

        $data = $request->validate([
            'full_name' => ['required', 'string', 'max:191'],
            'id_type' => ['required', 'string', 'max:80'],
            'id_number' => ['required', 'string', 'max:120'],
            'address' => ['nullable', 'string', 'max:2000'],
            'document' => ['required', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:5120'],
        ]);

        $path = $request->file('document')->store('kyc', 'public');

        $submission = DB::transaction(function () use ($user, $data, $path) {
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

            return $submission;
        });

        return ApiResponse::created(
            new KycSubmissionResource($submission),
            'Your KYC submission has been received and is under review.'
        );
    }
}
