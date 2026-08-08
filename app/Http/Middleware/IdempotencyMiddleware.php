<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class IdempotencyMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        $key = $request->header('X-Idempotency-Key');

        if ($key && !preg_match('/^[a-f0-9\-]{36}$/i', $key)) {
            return response()->json([
                'status' => 'error',
                'message' => 'Invalid idempotency key format. Must be a valid UUID.',
            ], 422);
        }

        return $next($request);
    }
}
