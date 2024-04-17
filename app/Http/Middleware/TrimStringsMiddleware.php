<?php

namespace App\Http\Middleware;

use Closure;

class TrimStringsMiddleware
{
    public function handle($request, Closure $next)
    {
        $input = $request->all();
        array_walk_recursive($input, function (&$value) {
            if (is_string($value))
                $value = trim($value);
        });
        $request->merge($input);
        return $next($request);
    }
}
