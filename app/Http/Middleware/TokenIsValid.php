<?php

namespace App\Http\Middleware;

use App\Exceptions\NoReportException;
use Closure;
use Illuminate\Http\Request;

class TokenIsValid
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure(\Illuminate\Http\Request): (\Illuminate\Http\Response|\Illuminate\Http\RedirectResponse)  $next
     * @return \Illuminate\Http\Response|\Illuminate\Http\RedirectResponse
     */
    public function handle(Request $request, Closure $next)
    {
        if($request->header('X-API-KEY') !== config('auth.x_api_key')){
            throw new NoReportException('invalid_token');
        }
        return $next($request);
    }
}
