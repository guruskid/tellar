<?php

namespace App\Support;

use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Http\Resources\Json\ResourceCollection;

/**
 * Consistent JSON envelope used by every /api/v1 endpoint.
 *
 * Success:
 *   { "success": true, "message": "...", "data": ..., "meta": {...} }
 *
 * Failure:
 *   { "success": false, "message": "...", "code": "...", "errors": {...} }
 */
class ApiResponse
{
    public static function success(mixed $data = null, string $message = 'OK', int $status = 200, array $meta = []): JsonResponse
    {
        $payload = [
            'success' => true,
            'message' => $message,
            'data' => $data,
        ];

        if ($meta !== []) {
            $payload['meta'] = $meta;
        }

        return response()->json($payload, $status);
    }

    public static function created(mixed $data = null, string $message = 'Created'): JsonResponse
    {
        return self::success($data, $message, 201);
    }

    public static function message(string $message, int $status = 200): JsonResponse
    {
        return self::success(null, $message, $status);
    }

    public static function error(
        string $message,
        int $status = 400,
        array $errors = [],
        ?string $code = null,
        mixed $data = null
    ): JsonResponse {
        $payload = [
            'success' => false,
            'message' => $message,
            'code' => $code ?? self::defaultCode($status),
        ];

        if ($errors !== []) {
            $payload['errors'] = $errors;
        }

        if ($data !== null) {
            $payload['data'] = $data;
        }

        return response()->json($payload, $status);
    }

    /**
     * Wrap a paginator in the standard envelope.
     *
     * @param  class-string<JsonResource>|null  $resource
     */
    public static function paginated(
        LengthAwarePaginator $paginator,
        ?string $resource = null,
        string $message = 'OK',
        array $extraMeta = []
    ): JsonResponse {
        $items = $resource
            ? $resource::collection($paginator->getCollection())->resolve()
            : $paginator->getCollection()->toArray();

        return self::success($items, $message, 200, array_merge([
            'pagination' => [
                'current_page' => $paginator->currentPage(),
                'per_page' => $paginator->perPage(),
                'total' => $paginator->total(),
                'last_page' => $paginator->lastPage(),
                'has_more' => $paginator->hasMorePages(),
            ],
        ], $extraMeta));
    }

    /**
     * Wrap a resource collection that is not paginated.
     *
     * @param  class-string<JsonResource>  $resource
     */
    public static function collection(ResourceCollection $collection, string $message = 'OK', array $meta = []): JsonResponse
    {
        return self::success($collection->resolve(), $message, 200, $meta);
    }

    private static function defaultCode(int $status): string
    {
        return match ($status) {
            400 => 'bad_request',
            401 => 'unauthenticated',
            403 => 'forbidden',
            404 => 'not_found',
            405 => 'method_not_allowed',
            409 => 'conflict',
            422 => 'validation_failed',
            429 => 'too_many_requests',
            default => $status >= 500 ? 'server_error' : 'request_failed',
        };
    }
}
