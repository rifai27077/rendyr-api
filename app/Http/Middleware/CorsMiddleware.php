<?php

/**
 * Location: /app/Http/Middleware
 */

namespace App\Http\Middleware;

use Closure;

class CorsMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */

    // for local server
    public function handle($request, Closure $next)
    {
        $headers = [
            'Access-Control-Allow-Origin'      => '*',
            'Access-Control-Allow-Methods'     => 'POST, GET, OPTIONS, PUT, DELETE',
            'Access-Control-Allow-Credentials' => 'true',
            'Access-Control-Max-Age'           => '86400',
            'Access-Control-Allow-Headers'     => 'Content-Type, Authorization, X-Requested-With, Accept'
        ];

        if ($request->isMethod('OPTIONS')) {
            return response()->json('{"method":"OPTIONS"}', 200, $headers);
        }

        $response = $next($request);
        foreach ($headers as $key => $value) {
            if (method_exists($response, 'header')) {
                $response->header($key, $value);
            }
        }
        return $response;
    }

    // for production server
    // public function handle($request, Closure $next)
    // {
    //     $allowedOrigin = ['https://app.kasair.id', 'https://self-service.kasair.id', 'https://payment.wellmagicmediadigital.com/'];
    //     $origin = $_SERVER['HTTP_ORIGIN'];
    //     $headers = [
    //         'Access-Control-Allow-Origin'      => $origin,
    //         'Access-Control-Allow-Methods'     => 'POST, GET, OPTIONS, PUT, DELETE',
    //         'Access-Control-Allow-Credentials' => 'true',
    //         'Access-Control-Max-Age'           => '86400',
    //         'Access-Control-Allow-Headers'     => 'Content-Type, Authorization, X-Requested-With, Accept'
    //     ];

    //     if ($request->isMethod('OPTIONS')) {
    //         return response()->json('{"method":"OPTIONS"}', 200, $headers);
    //     }

    //     $response = $next($request);
    //     if (in_array($origin, $allowedOrigin)) {
    //         foreach ($headers as $key => $value) {
    //             if (method_exists($response, 'header')) {
    //                 $response->header($key, $value);
    //             }
    //         }
    //     }
    //     return $response;
    // }

}
