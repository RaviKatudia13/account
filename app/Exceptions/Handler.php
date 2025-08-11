<?php

namespace App\Exceptions;

use Illuminate\Foundation\Exceptions\Handler as ExceptionHandler;
use Illuminate\Http\Request;
use Symfony\Component\HttpKernel\Exception\HttpException;
use Throwable;

class Handler extends ExceptionHandler
{
    /**
     * The list of the inputs that are never flashed to the session on validation exceptions.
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
     */
    public function register(): void
    {
        $this->reportable(function (Throwable $e) {
            //
        });
    }

    /**
     * Render an exception into an HTTP response.
     */
    public function render($request, Throwable $e)
    {
        // Handle various HTTP errors
        if ($e instanceof HttpException) {
            $statusCode = $e->getStatusCode();
            
            // Log the error for debugging purposes
            \Log::warning("HTTP Error {$statusCode} occurred: {$e->getMessage()}", [
                'url' => $request->fullUrl(),
                'method' => $request->method(),
                'ip' => $request->ip(),
                'user_agent' => $request->userAgent(),
            ]);
            
            // For 403 and 404, let Laravel use our custom error views
            if (in_array($statusCode, [403, 404])) {
                return parent::render($request, $e);
            }
            
            // For other error codes, redirect to landing page
            if (in_array($statusCode, [401, 405, 419, 429, 500, 502, 503, 504])) {
                return redirect()->route('landing');
            }
        }

        // Handle other exceptions that might cause issues
        if ($e instanceof \Illuminate\Database\QueryException || 
            $e instanceof \Illuminate\Database\Eloquent\ModelNotFoundException ||
            $e instanceof \Symfony\Component\HttpKernel\Exception\NotFoundHttpException) {
            
            \Log::warning("Application error occurred: {$e->getMessage()}", [
                'url' => $request->fullUrl(),
                'method' => $request->method(),
                'ip' => $request->ip(),
            ]);
            
            return redirect()->route('landing');
        }

        return parent::render($request, $e);
    }
}
