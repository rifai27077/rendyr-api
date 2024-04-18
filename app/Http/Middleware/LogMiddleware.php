<?php

namespace App\Http\Middleware;

use Carbon\Carbon;
use Closure;
use Illuminate\Support\Facades\Log;

class LogMiddleware
{
    public function handle($request, Closure $next)
    {
        $dt = new Carbon();
        $startTime = microtime(true);
        $data = [
            'path'         => $request->getPathInfo(),
            'method'       => $request->getMethod(),
            'ip'           => $request->ip(),
            'http_version' => $_SERVER['SERVER_PROTOCOL'],
            'timestamp'    => $dt->toDateTimeString()
        ];
        $response = $next($request);
        $endTime = microtime(true);
        $executionTime = round($endTime - $startTime, 3);
        $data['time_taken'] = "{$executionTime} ms";
        $message = str_replace('API-REQUEST/', '_', trim($request->getPathInfo(), '/'));
        Log::info($message, $data);
        return $response;
    }
}
