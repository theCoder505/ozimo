<?php

namespace App\Http\Controllers\userpanel;

use App\Http\Controllers\Controller;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Facades\DB;

class studentController extends Controller
{







    public function studentprivateprofilePage()
    {
        $user_serial = Cookie::get('logger_sno');
        $data = DB::table('users')->where('id_check', $user_serial)->get();
        $qualification_data = DB::table('qualifications')->where('user_id', $user_serial)->orderByDesc('sno')->get();
        $courses_data = DB::table('courses')->where('user_id', $user_serial)->orderByDesc('sno')->get();
        $suggested_tutors = DB::table('users')->where('user_type', 'tutor')->where('approval', 'approved')->where('fname', '!=', '')->orderByDesc('sno')->limit(10)->get();
        return view('userpanel.pages.student.private-profile', compact('data', 'qualification_data', 'courses_data', 'suggested_tutors'));
    }




    public function updateAbout(Request $request)
    {
        $user_serial = Cookie::get('logger_sno');
        $req_about_info = $request['about_info'];

        $update = DB::table('users')->where('id_check', $user_serial)->update([
            'about' => $req_about_info,
        ]);
        if ($update) {
            return back()->with('alertMsg', 'Updated Successfully!')->with('alertType', 'success');
        } else {
            return back()->with('alertMsg', 'Couldn\'t Update!')->with('alertType', 'success');
        }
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








    public function scheduletutorsPage($tutor_id)
    {
        $data = DB::table('users')->where('id_check', $tutor_id)->get();
        $todayDate = Carbon::now()->format('m/d/Y');
        $booked_shifts_today = DB::table('tutor_shifts')->where('tutorid', $tutor_id)->where('shift_date', $todayDate)->value('shift_time');
        return view('userpanel.pages.tutor.schedule-tutors', compact('data', 'booked_shifts_today'));
    }






    public function bookLessons()
    {
        $user_serial = Cookie::get('logger_sno');
        $data = DB::table('users')->where('id_check', $user_serial)->get();
        $all_authorised_tutors = DB::table('users')->where('user_type', 'tutor')->where('user_image', '!=', null)->get();

        $todayDate = Carbon::now()->format('m/d/Y');
        $tutor_shifts = DB::table('tutor_shifts')->orderByDesc('sno')->get();

        $all_courses = DB::table('courses')->orderByDesc('sno')->get();
        return view('userpanel.pages.tutor.bookLessons', compact('data', 'tutor_shifts', 'all_authorised_tutors', 'all_courses'));
    }







    public function fetchShiftData($choosenShift, $choosenDate)
    {
        $formattedDate = Carbon::createFromFormat('Y-m-d', $choosenDate)->format('m/d/Y');

        $find_user_id_by_shift = DB::table('tutor_shifts')->where('shift_date', $formattedDate)->get();
        $filteredData = $find_user_id_by_shift->filter(function ($item) use ($choosenShift) {
            $shiftTimes = json_decode($item->shift_time);
            return in_array($choosenShift, $shiftTimes);
        });
        $resultArray = $filteredData->toArray();

        $tutorsprofile = [];

        foreach ($resultArray as $key => $shifts) {
            $user_img = DB::table('users')->where('id_check', $shifts->tutorid)->value('user_image');
            $fname = DB::table('users')->where('id_check', $shifts->tutorid)->value('fname');
            $lname = DB::table('users')->where('id_check', $shifts->tutorid)->value('lname');
            $tutorProfileItem = [
                'tutorid' => $shifts->tutorid,
                'tutorimg' => $user_img,
                'tutorfullname' => $fname . ' ' . $lname,
            ];
            $tutorsprofile[] = $tutorProfileItem;
        }
    
        return $tutorsprofile;
    }






    public function bookAvailableShedule()
    {
        $data = [];
        return view('userpanel.pages.tutor.schedule-tutors', compact('data'));
    }




    public function studentSceduleRequests()
    {
        $user_serial = Cookie::get('logger_sno');
        $todays_date = date('Y-m-d');
        $todays_schedules = DB::table('shedules')->where('shedule_date', $todays_date)->orderByDesc('sno')->get();
        $todays_total_schedules = DB::table('shedules')->where('shedule_date', $todays_date)->orderByDesc('sno')->count();
        $all_schedules = DB::table('shedules')->where('user_id', $user_serial)->orderByDesc('shedule_date')->get();
        $all_total_schedules = DB::table('shedules')->where('user_id', $user_serial)->orderByDesc('sno')->count();

        $asking_shedules = DB::table('asking_shedules')->where('requested_by_id', $user_serial)->orderByDesc('sno')->get();
        $users_data = DB::table('users')->get();

        return view('userpanel.pages.student.schedules-requests', compact('todays_schedules', 'todays_total_schedules', 'all_schedules', 'all_total_schedules', 'asking_shedules', 'users_data'));
    }







    public function cancelScedule($cancelling_id)
    {
        $user_serial = Cookie::get('logger_sno');
        $remove = DB::table('asking_shedules')->where('requested_by_id', $user_serial)->where('sno', $cancelling_id)->delete();
        if ($remove) {
            return back()->with('alertMsg', 'Schedule Request Cancelled Successfully!')->with('alertType', 'success');
        } else {
            return back()->with('alertMsg', 'Couldn\'t Cancel!')->with('alertType', 'success');
        }
    }









    public function myBookings()
    {
        $user_serial = Cookie::get('logger_sno');
        $todays_date = date('Y-m-d');
        $todays_schedules = DB::table('shedules')->where('shedule_date', $todays_date)->orderByDesc('sno')->get();
        $todays_total_schedules = DB::table('shedules')->where('shedule_date', $todays_date)->orderByDesc('sno')->count();
        $all_schedules = DB::table('shedules')->where('user_id', $user_serial)->orderByDesc('shedule_date')->get();
        $all_total_schedules = DB::table('shedules')->where('user_id', $user_serial)->orderByDesc('sno')->count();

        $bookings = DB::table('bookings')->where('booker_id', $user_serial)->orderByDesc('sno')->get();
        $users_data = DB::table('users')->get();

        return view('userpanel.pages.student.all-bookings', compact('todays_schedules', 'todays_total_schedules', 'all_schedules', 'all_total_schedules', 'bookings', 'users_data'));
    }






    public function exploreAllCourses()
    {
        $user_serial = Cookie::get('logger_sno');
        $all_courses = DB::table('courses')->orderByDesc('sno')->get();
        return view('userpanel.pages.student.all_courses', compact('all_courses'));
    }




    public function allTutorsProfiles()
    {
        $user_serial = Cookie::get('logger_sno');
        $all_tutors = DB::table('users')->where('user_type', 'tutor')->where('approval', 'approved')->where('fname', '!=', '')->orderByDesc('sno')->get();
        return view('userpanel.pages.student.all_tutors', compact('all_tutors'));
    }






    public function enrollParticularCourse($course_id)
    {
        $user_serial = Cookie::get('logger_sno');
        $course = DB::table('courses')->where('sno', $course_id)->get();
        $user_id = DB::table('courses')->where('sno', $course_id)->value('user_id');
        $related_courses = DB::table('courses')->where('user_id', $user_id)->where('sno', '!=', $course_id)->orderByDesc('sno')->get();
        return view('userpanel.pages.student.course_page', compact('course', 'related_courses'));
    }







    public function settingPage()
    {
        $user_serial = Cookie::get('logger_sno');
        $data = DB::table('users')->where('id_check', $user_serial)->get();
        return view('userpanel.pages.student.setting', compact('data'));
    }






    public function updateTutorSettings(Request $request)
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








    public function updateTutorProfileDetails(Request $request)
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














    public function updateTutorEmail(Request $request)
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













    public function updateTutorPasswords(Request $request)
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
















    public function submitRatingForm(Request $request)
    {
        $reviewer_serial = Cookie::get('logger_sno');

        $req_user_id = $request['user_id'];
        $req_booking_id = $request['booking_id'];
        $req_tot_rating = $request['tot_rating'];
        $req_badge_type = $request['badge_type'];
        $req_description = $request['description'];


        $check = DB::table('reviews')->where('review_by', $reviewer_serial)->where('user_id', $req_user_id)->where('booking_id', $req_booking_id)->count();
        if ($check > 0) {
            $update = DB::table('reviews')->where('review_by', $reviewer_serial)->where('user_id', $req_user_id)->where('booking_id', $req_booking_id)->update([
                'tot_rating' => $req_tot_rating,
                'badge_type' => $req_badge_type,
                'feedback' => $req_description,
            ]);
            if ($update) {
                return back()->with('alertMsg', 'Review Updated Successfully!')->with('alertType', 'success');
            } else {
                return back()->with('alertMsg', 'Couldn\'t Update Review!')->with('alertType', 'error');
            }
        } else {
            $insert = DB::table('reviews')->insert([
                'user_id' => $req_user_id,
                'review_by' => $reviewer_serial,
                'booking_id' => $req_booking_id,
                'tot_rating' => $req_tot_rating,
                'badge_type' => $req_badge_type,
                'feedback' => $req_description,
            ]);

            $rated = DB::table('bookings')->where('booking_unique_id', $req_booking_id)->update([
                'status' => 'rated',
            ]);

            if ($insert) {
                return back()->with('alertMsg', 'Reviewed Successfully!')->with('alertType', 'success');
            } else {
                return back()->with('alertMsg', 'Couldn\'t Review!')->with('alertType', 'error');
            }
        }
    }




    //
}
