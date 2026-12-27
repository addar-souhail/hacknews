<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AdminMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        // Check if the user is logged in
        if (! $request->user()) {
            return redirect()->route('admin.login');
        }

        // Check if the user is an admin
        if (! $request->user()->is_admin) {
            abort(403, 'You are not authorized to access this page.');
        }

        return $next($request);
    }
}
