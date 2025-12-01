<?php

namespace App\Http\Middleware\userMiddleWares;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cookie;
use Symfony\Component\HttpFoundation\Response;

class StudentMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (Cookie::get('logger_type') && (Cookie::get('logger_type') == 'student')) {
            return $next($request);
        }else{
            return redirect('/sign-in')->with('alertMsg', 'Login As Student To Continue!')->with('alertType', 'error');
        }
    }
}
