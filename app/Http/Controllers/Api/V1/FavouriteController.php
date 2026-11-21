<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\Api\V1\SavedRecipientResource;
use App\Models\SavedRecipient;
use App\Support\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class FavouriteController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $recipients = SavedRecipient::where('user_id', $request->user()->id)
            ->latest()
            ->get();

        return ApiResponse::success(
            SavedRecipientResource::collection($recipients)->resolve(),
            'Favourites retrieved successfully'
        );
    }

    public function store(Request $request): JsonResponse
    {
        $service = $request->input('service');
        $recipientRule = $service === 'electricity' ? 'digits_between:8,20' : 'digits:11';

        $data = $request->validate([
            'label' => ['required', 'string', 'max:80'],
            'service' => ['required', 'in:airtime,data,electricity'],
            'recipient' => ['required', 'string', $recipientRule],
            'provider' => ['nullable', 'string', 'max:80'],
        ]);

        $count = SavedRecipient::where('user_id', $request->user()->id)->count();
        if ($count >= 50) {
            return ApiResponse::error('You can save up to 50 recipients.', 422, [], 'favourites_limit_reached');
        }

        $recipient = SavedRecipient::create($data + ['user_id' => $request->user()->id]);

        return ApiResponse::created(new SavedRecipientResource($recipient), 'Favourite saved successfully');
    }

    public function destroy(Request $request, int $id): JsonResponse
    {
        $recipient = SavedRecipient::where('user_id', $request->user()->id)->find($id);

        if (! $recipient) {
            return ApiResponse::error('Favourite not found.', 404, [], 'favourite_not_found');
        }

        $recipient->delete();

        return ApiResponse::message('Favourite deleted');
    }
}
