<?php

namespace App\Http\Middleware\userMiddleWares;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Facades\DB;

class ApprovalCheckingMiddleware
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
        if (Cookie::get('logger_type') && (Cookie::get('logger_type') == 'tutor')) {
            $user_serial = Cookie::get('logger_sno');
            $update_last_activity = DB::table('users')->where('id_check', $user_serial)->update(['last_activity' => now()]);
            $check_approval = DB::table('users')->where('id_check', $user_serial)->value('approval');
            if ($check_approval == 'approved') {
                return $next($request);
            } else {
                return back()->with('alertMsg', 'Pending Approval! Wait for admin to approve your account')->with('alertType', 'error');
            }
        } else {
            return redirect('/sign-in')->with('alertMsg', 'Login As Tutor To Continue!')->with('alertType', 'error');
        }
    }
}
