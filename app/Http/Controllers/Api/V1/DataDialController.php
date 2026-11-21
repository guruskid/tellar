<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\DataDial;
use App\Support\ApiResponse;
use Illuminate\Database\QueryException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class DataDialController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $entries = DataDial::where('user_id', $request->user()->id)
            ->orderByDesc('created_at')
            ->get()
            ->map(fn (DataDial $entry) => $this->payload($entry))
            ->values();

        return ApiResponse::success($entries, 'DataDial entries retrieved successfully');
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'call_number' => ['required', 'string', 'max:50'],
            'top_up_number' => ['required', 'string', 'max:50'],
            'network' => ['required', 'string', 'max:50'],
            'data_plan' => ['required', 'string', 'max:50'],
            'dataservice' => ['nullable', 'string', 'max:50'],
            'dataproductcode' => ['nullable', 'string', 'max:50'],
        ]);

        try {
            $entry = DataDial::create([
                'user_id' => $request->user()->id,
                'call_number' => $validated['call_number'],
                'data_number' => $validated['top_up_number'],
                'network' => $validated['network'],
                'data_plan' => $validated['data_plan'],
                'dataservice' => $validated['dataservice'] ?? '',
                'dataproductcode' => $validated['dataproductcode'] ?? '',
            ]);
        } catch (QueryException $exception) {
            if ((int) $exception->getCode() === 23000) {
                return ApiResponse::error(
                    'A DataDial entry with this caller number already exists.',
                    409,
                    [],
                    'datadial_duplicate'
                );
            }

            return ApiResponse::error(
                'Could not save the DataDial entry.',
                500,
                [],
                'datadial_failed'
            );
        }

        return ApiResponse::created($this->payload($entry), 'DataDial entry saved successfully');
    }

    public function destroy(Request $request, int $id): JsonResponse
    {
        $entry = DataDial::where('user_id', $request->user()->id)->find($id);

        if (! $entry) {
            return ApiResponse::error('DataDial entry not found.', 404, [], 'datadial_not_found');
        }

        $entry->delete();

        return ApiResponse::message('DataDial entry deleted successfully');
    }

    private function payload(DataDial $entry): array
    {
        return [
            'id' => $entry->id,
            'call_number' => $entry->call_number,
            'top_up_number' => $entry->data_number,
            'network' => $entry->network,
            'data_plan' => $entry->data_plan,
            'dataservice' => $entry->dataservice,
            'dataproductcode' => $entry->dataproductcode,
            'created_at' => $entry->created_at?->toIso8601String(),
        ];
    }
}
