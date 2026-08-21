<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\Response;

class TraceRequest
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $traceId = (string) Str::uuid();

        Log::info('[TraceRequest] Inicio de petición', [
            'trace_id' => $traceId,
            'method' => $request->method(),
            'path' => $request->path(),
        ]);

        $response = $next($request);

        Log::info('[TraceRequest] Fin de petición', [
            'trace_id' => $traceId,
            'status' => $response->getStatusCode(),
        ]);

        $response->headers->set('X-Trace-Id', $traceId);

        return $response;
    }
}
