<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class ApprovedUser
{
    /**
     * Ensure the authenticated user is approved.
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (! $request->user() || $request->user()->status !== 'approved') {
            return response()->json([
                'success' => false,
                'message' => 'Your account is not approved.',
                'errors' => [],
            ], 403);
        }

        return $next($request);
    }
}
