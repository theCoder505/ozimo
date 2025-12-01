<?php

namespace App\Http\Middleware\userMiddleWares;

use Carbon\Carbon;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpFoundation\Response;

class TutorMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (Cookie::get('logger_type') && (Cookie::get('logger_type') == 'tutor')) {
            $user_serial = Cookie::get('logger_sno');
            $update_last_activity = DB::table('users')->where('id_check', $user_serial)->update(['last_activity' => now()]);
            return $next($request);
        } else {
            return redirect('/sign-in')->with('alertMsg', 'Login As Tutor To Continue!')->with('alertType', 'error');
        }
    }
}
