<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AuthenticateApiKey
{
    public function handle(Request $request, Closure $next): Response
    {
        $expected = config('notifications.api_key');
        $provided = $this->providedKey($request);

        if (! is_string($expected) || $expected === ''
            || ! is_string($provided) || $provided === ''
            || ! hash_equals($expected, $provided)) {
            return response()->json([
                'message' => 'Unauthorized.',
            ], 401);
        }

        return $next($request);
    }

    private function providedKey(Request $request): ?string
    {
        $headerKey = $request->header('X-API-Key');

        if (is_string($headerKey) && $headerKey !== '') {
            return $headerKey;
        }

        $bearer = $request->bearerToken();

        return is_string($bearer) && $bearer !== '' ? $bearer : null;
    }
}
