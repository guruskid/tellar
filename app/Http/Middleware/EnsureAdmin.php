<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use App\Services\OperationalEventRecorder;

class EnsureAdmin
{
    public function handle(Request $request, Closure $next): Response
    {
        abort_unless($request->user() && (int) $request->user()->role === 2, 403);

        $response = $next($request);

        if (in_array($request->method(), ['POST', 'PUT', 'PATCH', 'DELETE'], true) && $response->getStatusCode() < 400) {
            app(OperationalEventRecorder::class)->record('admin.action', 'An administrator changed application data.', [
                'admin_id' => $request->user()->id,
                'method' => $request->method(),
                'route' => $request->route()?->getName(),
                'path' => $request->path(),
                'parameters' => collect($request->route()?->parameters() ?? [])->map(fn ($value) => is_object($value) ? $value->getKey() : $value)->all(),
                'ip' => $request->ip(),
            ], 'info', (int) $request->user()->id);
        }

        return $response;
    }
}
