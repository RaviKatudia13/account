<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class ClientMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        if (!session()->has('user_data')) {
            session()->invalidate();
            return redirect()->route('unified.login')->withErrors([
                'email' => 'Session expired. Please login again.',
            ]);
        }

        return $next($request);
    }
}
