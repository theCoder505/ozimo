<?php

namespace App\Http\Controllers\userpanel;

use App\Http\Controllers\Controller;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Facades\DB;

class kidsController extends Controller
{





    public function kidParentDashboard()
    {
        $user_serial = Cookie::get('logger_sno');
        $parentData = DB::table('users')->where('id_check', $user_serial)->get();

        $data = DB::table('users')->where('id_check', $user_serial)->get();
        $qualification_data = DB::table('qualifications')->where('user_id', $user_serial)->orderByDesc('sno')->get();
        $courses_data = DB::table('courses')->where('user_id', $user_serial)->orderByDesc('sno')->get();
        $suggested_tutors = DB::table('users')->where('user_type', 'tutor')->where('approval', 'approved')->where('fname', '!=', '')->orderByDesc('sno')->limit(10)->get();

        return view('userpanel.pages.kids.dashboard', compact(
            'parentData',
            'data',
            'qualification_data',
            'courses_data',
            'suggested_tutors',
        ));
    }









    public function addNewProfile(Request $request)
    {
        $user_serial = Cookie::get('logger_sno');

        $req_english_level = $request['english_level'];
        $req_profile_fname = $request['profile_fname'];
        $req_age_range = $request['age_range'];
        $profile_uid = rand(11111111, 99999999);


        $check = DB::table('kids_profile')->where('added_by', $user_serial)->where('profilefname', $req_profile_fname)->count();
        if ($check > 0) {
            return back()->with('alertMsg', 'Try with different Name. You already have a kids account with this name!')->with('alertType', 'error');
        } else {
            if ($request->hasFile('user_image')) {
                $file = $request->file('user_image');
                $fileName = time() . '_' . $file->getClientOriginalName();
                $file->move('assets/userimages', $fileName);
                $user_image_path = '/assets/userimages/' . $fileName;
            } else {
                $user_image_path = DB::table('users')->where('id_check', $user_serial)->value('user_image');
            }

            $insert = DB::table('kids_profile')->insert([
                'profile_uid' => $profile_uid,
                'added_by' => $user_serial,
                'englishlevel' => $req_english_level,
                'profilefname' => $req_profile_fname,
                'agerange' => $req_age_range,
                'profileimg' => $user_image_path,
            ]);

            if ($insert) {
                return redirect('/kids/profile')->with('alertMsg', 'Profile is added successfully!')->with('alertType', 'success');
            } else {
                return back()->with('alertMsg', 'Could not add profile. Try again!')->with('alertType', 'error');
            }
        }
    }



















    public function kidsProfilePage()
    {
        $user_serial = Cookie::get('logger_sno');
        $parentData = DB::table('users')->where('id_check', $user_serial)->get();
        $profilesData = DB::table('kids_profile')->where('added_by', $user_serial)->orderByDesc('sno')->get();
        return view('userpanel.pages.kids.kidsprofiles', compact('parentData', 'profilesData'));
    }



















    public function showKidsProfileBroadDetails($kid_profile_uid)
    {
        if (Cookie::get('logger_sno')) {
            $user_serial = Cookie::get('logger_sno');
            $user_type = Cookie::get('logger_type');
            $currentMonth = Carbon::now()->month;
            $currentYear = Carbon::now()->year;
            $data_month = DB::table('payments')->where('subscriber_id', $user_serial)->whereMonth('created_at', $currentMonth)->orderByDesc('id')->get();
            $data_year = DB::table('payments')->where('subscriber_id', $user_serial)->whereYear('created_at', $currentYear)->orderByDesc('id')->get();
            $data = DB::table('payments')->where('subscriber_id', $user_serial)->orderByDesc('id')->get();


            $user_data = DB::table('users')->where('id_check', $user_serial)->get();

            $last_monday = Carbon::now()->startOfWeek()->subWeek()->startOfDay()->toDateTimeString();
            $this_monday = Carbon::now()->startOfWeek()->startOfDay()->toDateTimeString();
            $next_monday = Carbon::now()->startOfWeek()->addWeek()->startOfDay()->toDateTimeString();
            $per_class_amount = DB::table('siteinfos')->where('id', 1)->value('per_class_amount');

            if ($user_type == 'tutor') {
                $tot_meeting_time = DB::table('bookings')->where('shedule_of_user_id', $user_serial)->sum('meeting_time');
                $this_week_meeting_time = DB::table('bookings')
                    ->where('shedule_of_user_id', $user_serial)
                    ->whereBetween('start_time', [$this_monday, $next_monday])
                    ->sum('meeting_time');

                $available_withdraw_time = DB::table('bookings')
                    ->where('shedule_of_user_id', $user_serial)
                    ->where('withdrawn', 'no')
                    ->where('start_time', '<', $this_monday)
                    ->sum('meeting_time');

                $cleared_time = DB::table('bookings')
                    ->where('shedule_of_user_id', $user_serial)
                    ->where('withdrawn', 'yes')
                    ->where('start_time', '<', $this_monday)
                    ->sum('meeting_time');

                $tot_amount = ($tot_meeting_time * $per_class_amount);
                $waiting_balance = ($this_week_meeting_time * $per_class_amount);
                $available_balance = ($available_withdraw_time * $per_class_amount);
                $cleared_balance = ($cleared_time * $per_class_amount);


                $billing_monthly_history = DB::table('withdraw_amounts')->where('user_id', $user_serial)->whereMonth('updated_at', $currentMonth)->orderByDesc('updated_at')->get();
                $billing_yearly_history = DB::table('withdraw_amounts')->where('user_id', $user_serial)->whereYear('updated_at', $currentYear)->orderByDesc('updated_at')->get();
                $billing_all_history = DB::table('withdraw_amounts')->where('user_id', $user_serial)->orderByDesc('updated_at')->get();
            } else {
                $tot_amount = 0;
                $waiting_balance = 0;
                $available_balance = 0;
                $cleared_balance = 0;
                $billing_monthly_history = 0;
                $billing_yearly_history = 0;
                $billing_all_history = 0;
            }

            $parentData = DB::table('users')->where('id_check', $user_serial)->get();
            $profilesData = DB::table('kids_profile')->where('added_by', $user_serial)->where('profile_uid', $kid_profile_uid)->get();
            $profilefname = DB::table('kids_profile')->where('added_by', $user_serial)->where('profile_uid', $kid_profile_uid)->value('profilefname');
            $bookings = DB::table('bookings')->where('booker_id', $user_serial)->where('kids_profile_uid', $kid_profile_uid)->get();
            $ended_bookings = DB::table('bookings')
                ->where('booker_id', $user_serial)
                ->where('kids_profile_uid', $kid_profile_uid)
                ->whereIn('status', ['ended', 'rated'])
                ->get();









            // counting the used and remianing minutes of current week
            $startOfWeek = Carbon::now()->startOfWeek();
            $endOfWeek = Carbon::now()->endOfWeek();
            $used_duration = DB::table('bookings')
                ->where('booker_id', $user_serial)
                ->where('kids_profile_uid', $kid_profile_uid)
                ->whereIn('status', ['ended', 'rated', 'started', 'pending', 'absent'])
                ->whereBetween('updated_at', [$startOfWeek, $endOfWeek])
                ->sum('duration');



            $today = Carbon::now();
            $subscribed_subsription_name = DB::table('payments')->where('subscriber_id', $user_serial)->latest()->value('subsription_name');
            $subscribed_package_type = DB::table('payments')->where('subscriber_id', $user_serial)->latest()->value('subsription_type');
            $subscribed_package_at = DB::table('payments')->where('subscriber_id', $user_serial)->latest()->value('created_at');

            if ($subscribed_subsription_name == '30mints') {
                $subsription_main_time = 30;
            } elseif ($subscribed_subsription_name == '1hrs') {
                $subsription_main_time = 60;
            } elseif ($subscribed_subsription_name == '1.5hrs') {
                $subsription_main_time = 90;
            } elseif ($subscribed_subsription_name == '2hrs') {
                $subsription_main_time = 120;
            } elseif ($subscribed_subsription_name == '5hrs') {
                $subsription_main_time = 300;
            }


            if ($subscribed_package_type == 'monthly') {
                $expiryDate = Carbon::parse($subscribed_package_at)->addMonth();
                if ($expiryDate->gte($today)) {
                    $remaining = ($subsription_main_time - $used_duration);
                } else {
                    $remaining = 0;
                }
            }
            if ($subscribed_package_type == 'quarterly') {
                $expiryDate = Carbon::parse($subscribed_package_at)->addMonth(3);
                if ($expiryDate->gte($today)) {
                    $remaining = ($subsription_main_time - $used_duration);
                } else {
                    $remaining = 0;
                }
            }
            if ($subscribed_package_type == 'yearly') {
                $expiryDate = Carbon::parse($subscribed_package_at)->addYear();
                if ($expiryDate->gte($today)) {
                    $remaining = ($subsription_main_time - $used_duration);
                } else {
                    $remaining = 0;
                }
            }
            // counting the used and remianing minutes of current week














            $courses = [];
            foreach ($ended_bookings as $booking) {
                if (!isset($courses[$booking->selected_course])) {
                    $courses[$booking->selected_course] = 1;
                } else {
                    $courses[$booking->selected_course] += 1;
                }
            }


            return view('userpanel.pages.kids.spec_kid_profile_actions', compact(
                'data',
                'user_data',
                'user_type',
                'data_month',
                'data_year',
                'tot_amount',
                'waiting_balance',
                'available_balance',
                'cleared_balance',
                'billing_monthly_history',
                'billing_yearly_history',
                'billing_all_history',
                'parentData',
                'profilesData',
                'bookings',
                'ended_bookings',
                'courses',
                'used_duration',
                'remaining',
                'profilefname'
            ));
        } else {
            return redirect('/sign-in')->with('alertMsg', 'Login First To Continue!')->with('alertType', 'danger');
        }
    }









    public function removeProfile($kid_profile_uid)
    {
        $user_serial = Cookie::get('logger_sno');
        $remove = DB::table('kids_profile')->where('profile_uid', $kid_profile_uid)->where('added_by', $user_serial)->delete();
        return back()->with('alertMsg', 'Profile Removed Successfully!!')->with('alertType', 'success');
    }
















    public function updateProfilePicture(Request $request)
    {
        $user_serial = Cookie::get('logger_sno');

        if ($request->hasFile('user_image')) {
            $file = $request->file('user_image');
            $fileName = time() . '_' . $file->getClientOriginalName();
            $file->move('assets/userimages', $fileName);
            $final_image_path = '/assets/userimages/' . $fileName;
        }

        $update = DB::table('users')->where('id_check', $user_serial)->update([
            'user_image' => $final_image_path,
        ]);

        if ($update) {
            return back()->with('alertMsg', 'Profile Picture Updated Successfully!')->with('alertType', 'success');
        } else {
            return back()->with('alertMsg', 'Couldn\'t Update!')->with('alertType', 'error');
        }
    }










    public function updateExistingProfile(Request $request)
    {
        $user_serial = Cookie::get('logger_sno');

        $req_profile_id = $request['profile_id'];
        $req_english_level = $request['english_level'];
        $req_profile_fname = $request['profile_fname'];
        $req_age_range = $request['age_range'];


        $check = DB::table('kids_profile')->where('added_by', $user_serial)->where('profile_uid', '!=', $req_profile_id)->where('profilefname', $req_profile_fname)->count();
        if ($check > 0) {
            return back()->with('alertMsg', 'Try with different Name. You already have a kids account with this name!')->with('alertType', 'error');
        } else {
            if ($request->hasFile('user_image')) {
                $file = $request->file('user_image');
                $fileName = time() . '_' . $file->getClientOriginalName();
                $file->move('assets/userimages', $fileName);
                $user_image_path = '/assets/userimages/' . $fileName;
            } else {
                $user_image_path = DB::table('kids_profile')->where('profile_uid', $req_profile_id)->value('profileimg');
            }

            $update = DB::table('kids_profile')->where('profile_uid', $req_profile_id)->update([
                'added_by' => $user_serial,
                'englishlevel' => $req_english_level,
                'profilefname' => $req_profile_fname,
                'agerange' => $req_age_range,
                'profileimg' => $user_image_path,
            ]);

            if ($update) {
                return back()->with('alertMsg', 'Profile is updated successfully!')->with('alertType', 'success');
            } else {
                return back()->with('alertMsg', 'Could not update profile. Try again!')->with('alertType', 'error');
            }
        }
    }












    public function kidsSettingPage()
    {
        $user_serial = Cookie::get('logger_sno');
        $parentData = DB::table('users')->where('id_check', $user_serial)->get();
        $profilesData = DB::table('kids_profile')->where('added_by', $user_serial)->orderByDesc('sno')->get();
        $user_serial = Cookie::get('logger_sno');
        $data = DB::table('users')->where('id_check', $user_serial)->get();

        return view('userpanel.pages.kids.setting', compact('parentData', 'profilesData', 'data', 'user_serial'));
    }










    public function updateKidsSettings(Request $request)
    {
        $user_serial = Cookie::get('logger_sno');
        $req_notification_status = json_encode($request['notification_status']);
        $req_online_status = $request['online_status'];

        $update = DB::table('users')->where('id_check', $user_serial)->update([
            'notification_status' => $req_notification_status,
            'online_status' => $req_online_status,
        ]);

        if ($update) {
            return back()->with('alertMsg', 'Updated Successfully!')->with('alertType', 'success');
        } else {
            return back()->with('alertMsg', 'Couldn\'t Update ')->with('alertType', 'success');
        }
    }













    public function updateKidsProfileDetails(Request $request)
    {
        $user_serial = Cookie::get('logger_sno');
        $req_fname = $request['fname'];
        $req_lname = $request['lname'];
        $req_address1 = $request['address1'];
        $req_address2 = $request['address2'];
        $req_phone = $request['phone'];
        $req_country = $request['country'];
        $req_language = $request['language'];
        $req_timezone = $request['timezone'];

        $update = DB::table('users')->where('id_check', $user_serial)->update([
            'fname' => $req_fname,
            'lname' => $req_lname,
            'addr1' => $req_address1,
            'addr2' => $req_address2,
            'phone_number' => $req_phone,
            'country' => $req_country,
            'language' => $req_language,
            'time_zone' => $req_timezone,
        ]);

        if ($update) {
            return back()->with('alertMsg', 'Updated Successfully!')->with('alertType', 'success');
        } else {
            return back()->with('alertMsg', 'Couldn\'t Update ')->with('alertType', 'success');
        }
    }















    public function updateKidsEmail(Request $request)
    {
        $user_serial = Cookie::get('logger_sno');
        $req_emailaddress = $request['emailaddress'];
        $req_confirmemailpassword = $request['confirmemailpassword'];
        $user_password = DB::table('users')->where('id_check', $user_serial)->value('password');

        $varify = password_verify($req_confirmemailpassword, $user_password);
        if ($varify) {
            $update = DB::table('users')->where('id_check', $user_serial)->update([
                'email' => $req_emailaddress,
            ]);

            $trialtype = 'student';
            $mints = (60 * 24 * 30);
            Cookie::queue('trial_email', $req_emailaddress, $mints);
            Cookie::queue('logger_email', $req_emailaddress, $mints);
            Cookie::queue('logger_type', $trialtype, $mints);
            Cookie::queue('logger_sno', $user_serial, $mints);

            //send email & phone msg, that email has been changed!

            if ($update) {
                return back()->with('alertMsg', 'Email Changed Successfully!')->with('alertType', 'success');
            } else {
                return back()->with('alertMsg', 'Couldn\'t Change Email!')->with('alertType', 'error');
            }
        } else {
            return back()->with('alertMsg', 'Passwords Not Matched!')->with('alertType', 'error');
        }
    }













    public function updateKidsPasswords(Request $request)
    {
        $user_serial = Cookie::get('logger_sno');

        $req_currentpassword = $request['currentpassword'];
        $req_newpassword = $request['newpassword'];
        $req_confirmpassword = $request['confirmpassword'];
        $user_password = DB::table('users')->where('id_check', $user_serial)->value('password');


        $varify = password_verify($req_currentpassword, $user_password);
        if ($varify) {
            if ($req_newpassword == $req_confirmpassword) {
                $update = DB::table('users')->where('id_check', $user_serial)->update([
                    'password' => bcrypt($req_confirmpassword),
                ]);

                //send email & phone msg, that password has been changed!

                if ($update) {
                    return back()->with('alertMsg', 'Password Changed Successfully!')->with('alertType', 'success');
                } else {
                    return back()->with('alertMsg', 'Couldn\'t Change Password!')->with('alertType', 'error');
                }
            } else {
                return back()->with('alertMsg', 'New & Confirm Passwords Not Matched!')->with('alertType', 'error');
            }
        } else {
            return back()->with('alertMsg', 'Passwords Not Matched!')->with('alertType', 'error');
        }
    }

    //
}
