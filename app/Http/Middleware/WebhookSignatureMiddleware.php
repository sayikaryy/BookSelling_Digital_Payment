<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class WebhookSignatureMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        $signature = $request->header('X-Gateway-Signature');

        if (empty($signature)) {
            return response()->json([
                'status' => 'error',
                'message' => 'Missing gateway signature header.',
            ], 401);
        }

        $secret = config('services.gateway.webhook_secret');

        if (empty($secret)) {
            return response()->json([
                'status' => 'error',
                'message' => 'Webhook secret is not configured.',
            ], 500);
        }

        $computed = hash_hmac('sha256', $request->getContent(), $secret);

        if (!hash_equals($computed, $signature)) {
            return response()->json([
                'status' => 'error',
                'message' => 'Invalid signature.',
            ], 401);
        }

        return $next($request);
    }
}
