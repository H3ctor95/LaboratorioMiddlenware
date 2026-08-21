<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpFoundation\Response;

class RequireClientKey
{
    private const EXPECTED_KEY = 'PW2-2026';

    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $clientKey = $request->header('X-Lab-Key');

        if ($clientKey !== self::EXPECTED_KEY) {
            Log::warning('[RequireClientKey] Acceso denegado', [
                'path' => $request->path(),
                'provided_key' => $clientKey,
            ]);

            return response()->json([
                'message' => 'Unauthorized: invalid or missing X-Lab-Key header.',
            ], 401);
        }

        Log::info('[RequireClientKey] Clave válida', [
            'path' => $request->path(),
        ]);

        return $next($request);
    }
}
