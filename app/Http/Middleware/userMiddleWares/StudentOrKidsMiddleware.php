<?php

namespace App\Http\Middleware\userMiddleWares;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cookie;

class StudentOrKidsMiddleware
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
        if (Cookie::get('logger_type')) {
            if ((Cookie::get('logger_type') == 'student') || (Cookie::get('logger_type') == 'kids')) {
                return $next($request);
            }else{
                return redirect('/sign-in')->with('alertMsg', 'Login As Student/Kid To Continue!')->with('alertType', 'error');
            }
        }else{
            return redirect('/sign-in')->with('alertMsg', 'Login As Student To Continue!')->with('alertType', 'error');
        }
    }
}
