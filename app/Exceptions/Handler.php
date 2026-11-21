<?php

namespace App\Exceptions;

use App\Support\ApiResponse;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Foundation\Exceptions\Handler as ExceptionHandler;
use Illuminate\Http\Exceptions\ThrottleRequestsException;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Psr\Log\LogLevel;
use Symfony\Component\HttpKernel\Exception\AccessDeniedHttpException;
use Symfony\Component\HttpKernel\Exception\HttpExceptionInterface;
use Symfony\Component\HttpKernel\Exception\MethodNotAllowedHttpException;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Throwable;

class Handler extends ExceptionHandler
{
    /**
     * A list of exception types with their corresponding custom log levels.
     *
     * @var array<class-string<Throwable>, LogLevel::*>
     */
    protected $levels = [
        //
    ];

    /**
     * A list of the exception types that are not reported.
     *
     * @var array<int, class-string<Throwable>>
     */
    protected $dontReport = [
        //
    ];

    /**
     * A list of the inputs that are never flashed to the session on validation exceptions.
     *
     * @var array<int, string>
     */
    protected $dontFlash = [
        'current_password',
        'password',
        'password_confirmation',
    ];

    /**
     * Register the exception handling callbacks for the application.
     *
     * @return void
     */
    public function register()
    {
        $this->reportable(function (Throwable $e) {
            //
        });

        $this->renderable(function (Throwable $e, Request $request) {
            if (! $request->is('api/*') && ! $request->expectsJson()) {
                return null;
            }

            return $this->renderApiException($e, $request);
        });
    }

    /**
     * Return an authentication failure in the API envelope.
     */
    protected function unauthenticated($request, AuthenticationException $exception)
    {
        if ($request->is('api/*') || $request->expectsJson()) {
            return ApiResponse::error(
                'Authentication is required. Send a valid bearer token.',
                401,
                [],
                'unauthenticated'
            );
        }

        return parent::unauthenticated($request, $exception);
    }

    private function renderApiException(Throwable $e, Request $request)
    {
        if ($e instanceof ValidationException) {
            return ApiResponse::error(
                'The submitted data is invalid.',
                422,
                $e->errors(),
                'validation_failed'
            );
        }

        if ($e instanceof AuthenticationException) {
            return ApiResponse::error(
                'Authentication is required. Send a valid bearer token.',
                401,
                [],
                'unauthenticated'
            );
        }

        if ($e instanceof AuthorizationException || $e instanceof AccessDeniedHttpException) {
            return ApiResponse::error(
                'You are not allowed to perform this action.',
                403,
                [],
                'forbidden'
            );
        }

        if ($e instanceof ModelNotFoundException || $e instanceof NotFoundHttpException) {
            return ApiResponse::error(
                'The requested resource was not found.',
                404,
                [],
                'not_found'
            );
        }

        if ($e instanceof MethodNotAllowedHttpException) {
            return ApiResponse::error(
                'That HTTP method is not allowed for this endpoint.',
                405,
                [],
                'method_not_allowed'
            );
        }

        if ($e instanceof ThrottleRequestsException) {
            $response = ApiResponse::error(
                'Too many requests. Please slow down and try again shortly.',
                429,
                [],
                'too_many_requests'
            );

            if ($e->getHeaders()) {
                $response->headers->add($e->getHeaders());
            }

            return $response;
        }

        if ($e instanceof HttpExceptionInterface) {
            $status = $e->getStatusCode();
            $message = $e->getMessage() ?: match ($status) {
                400 => 'The request could not be processed.',
                403 => 'You are not allowed to perform this action.',
                404 => 'The requested resource was not found.',
                default => 'The request failed.',
            };

            return ApiResponse::error($message, $status);
        }

        $message = config('app.debug')
            ? $e->getMessage()
            : 'An unexpected error occurred. Please try again.';

        return ApiResponse::error(
            $message ?: 'An unexpected error occurred. Please try again.',
            500,
            [],
            'server_error'
        );
    }
}
