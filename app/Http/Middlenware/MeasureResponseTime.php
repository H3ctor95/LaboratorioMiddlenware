<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpFoundation\Response;

class MeasureResponseTime
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $start = microtime(true);

        $response = $next($request);

        $elapsedMs = (microtime(true) - $start) * 1000;
        $formattedTime = number_format($elapsedMs, 2).'ms';

        Log::info('[MeasureResponseTime] Tiempo de procesamiento', [
            'path' => $request->path(),
            'response_time' => $formattedTime,
        ]);

        $response->headers->set('X-Response-Time', $formattedTime);

        return $response;
    }
}
