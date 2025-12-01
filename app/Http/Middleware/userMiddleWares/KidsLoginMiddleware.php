<?php

namespace App\Http\Middleware\userMiddleWares;

use Closure;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Http\Request;

class KidsLoginMiddleware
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
        if (Cookie::get('logger_type') && (Cookie::get('logger_type') == 'kids')) {
            return $next($request);
        }else{
            return redirect('/sign-in')->with('alertMsg', 'Sign In As A Kid To Continue!')->with('alertType', 'error');
        }
    }
}
