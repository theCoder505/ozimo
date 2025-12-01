<?php

namespace App\Http\Controllers\userpanel;

use App\Http\Controllers\Controller;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Facades\DB;

class TutorWorks extends Controller
{




    public function tutorsDashboard()
    {
        $user_serial = Cookie::get('logger_sno');
        $data = DB::table('users')->where('id_check', $user_serial)->get();
        $qualification_data = DB::table('qualifications')->where('user_id', $user_serial)->orderByDesc('sno')->get();
        $courses_data = DB::table('courses')->where('user_id', $user_serial)->orderByDesc('sno')->get();
        $all_users = DB::table('users')->orderByDesc('sno')->get();
        $reviews = DB::table('reviews')->where('user_id', $user_serial)->orderByDesc('sno')->get();
        $todayDate = Carbon::now()->format('m/d/Y');
        $booked_shifts_today = DB::table('tutor_shifts')->where('tutorid', $user_serial)->where('shift_date', $todayDate)->value('shift_time');
        $notifications = DB::table('notifications')->where('userid', $user_serial)->orderByDesc('sno')->get();

        $todayDateBooking = Carbon::now()->format('Y-m-d');
        $tomorrowDateBooking = \Carbon\Carbon::tomorrow()->format('Y-m-d');
        $older_bookings = DB::table('bookings')->where('shedule_of_user_id', $user_serial)->whereDate('start_time', '<', $todayDateBooking)->orderByDesc('sno')->limit(5)->get();
        $todays_bookings = DB::table('bookings')->where('shedule_of_user_id', $user_serial)->whereDate('start_time', '=', $todayDateBooking)->orderByDesc('sno')->get();
        $tomorrows_bookings = DB::table('bookings')->where('shedule_of_user_id', $user_serial)->whereDate('start_time', '=', $tomorrowDateBooking)->orderByDesc('sno')->get();

        return view('userpanel.pages.tutor.dashboard', compact('data', 'qualification_data', 'courses_data', 'all_users', 'reviews', 'booked_shifts_today', 'notifications', 'todays_bookings', 'older_bookings', 'tomorrows_bookings'));
    }













    public function privateprofilePage()
    {
        $user_serial = Cookie::get('logger_sno');
        $data = DB::table('users')->where('id_check', $user_serial)->get();
        $qualification_data = DB::table('qualifications')->where('user_id', $user_serial)->orderByDesc('sno')->get();
        $courses_data = DB::table('courses')->where('user_id', $user_serial)->orderByDesc('sno')->get();
        $all_users = DB::table('users')->orderByDesc('sno')->get();
        $reviews = DB::table('reviews')->where('user_id', $user_serial)->orderByDesc('sno')->get();
        $todayDate = Carbon::now()->format('m/d/Y');
        $booked_shifts_today = DB::table('tutor_shifts')->where('tutorid', $user_serial)->where('shift_date', $todayDate)->value('shift_time');
        return view('userpanel.pages.tutor.private-profile', compact('data', 'qualification_data', 'courses_data', 'all_users', 'reviews', 'booked_shifts_today'));
    }






    public function publicprofilePage()
    {
        $user_serial = Cookie::get('logger_sno');
        $data = DB::table('users')->where('id_check', $user_serial)->get();
        $todayDate = Carbon::now()->format('m/d/Y');
        $booked_shifts_today = DB::table('tutor_shifts')->where('tutorid', $user_serial)->where('shift_date', $todayDate)->value('shift_time');
        return view('userpanel.pages.tutor.public-profile', compact('data', 'booked_shifts_today'));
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
            return back()->with('alertMsg', 'Profile Picture Changed Successfully!')->with('alertType', 'success');
        } else {
            return back()->with('alertMsg', 'Couldn\'t Change!')->with('alertType', 'error');
        }
    }






    public function updateProfileAboutDemoVids(Request $request)
    {
        $user_serial = Cookie::get('logger_sno');
        $req_about = $request['about_info'];

        if ($request->hasFile('intro_video_update')) {
            $file = $request->file('intro_video_update');
            $fileName = time() . '_' . $file->getClientOriginalName();
            $file->move('assets/userimages', $fileName);
            $final_intro_video = '/assets/userimages/' . $fileName;
        } else {
            $final_intro_video = DB::table('users')->where('id_check', $user_serial)->value('intro_video');
        }

        if ($request->hasFile('demo_video_update')) {
            $file = $request->file('demo_video_update');
            $fileName = time() . '_' . $file->getClientOriginalName();
            $file->move('assets/userimages', $fileName);
            $final_demo_video = '/assets/userimages/' . $fileName;
        } else {
            $final_demo_video = DB::table('users')->where('id_check', $user_serial)->value('demo_video');
        }


        $update = DB::table('users')->where('id_check', $user_serial)->update([
            'about' => $req_about,
            'intro_video' => $final_intro_video,
            'demo_video' => $final_demo_video,
        ]);
        if ($update) {
            return back()->with('alertMsg', 'Changed Successfully!')->with('alertType', 'success');
        } else {
            return back()->with('alertMsg', 'Couldn\'t Change!')->with('alertType', 'success');
        }
    }









    public function addNewQualification(Request $request)
    {
        $user_serial = Cookie::get('logger_sno');
        $req_major = $request['major'];
        $req_uni_name = $request['uni_name'];
        $req_start_year = $request['start_year'];
        $req_end_year = $request['end_year'];

        $insert = DB::table('qualifications')->insert([
            'user_id' => $user_serial,
            'major' => $req_major,
            'university' => $req_uni_name,
            'starting_year' => $req_start_year,
            'ending_year' => $req_end_year,
        ]);

        if ($insert) {
            return back()->with('alertMsg', 'Qualification Added Successfully!')->with('alertType', 'success');
        } else {
            return back()->with('alertMsg', 'Couldn\'t Add!')->with('alertType', 'success');
        }
    }







    public function updateQualification(Request $request)
    {
        $req_qualification_id = $request['qualification_id'];
        $req_major = $request['major'];
        $req_university = $request['university'];
        $req_starting_year = $request['starting_year'];
        $req_ending_year = $request['ending_year'];

        $update = DB::table('qualifications')->where('sno', $req_qualification_id)->update([
            'major' => $req_major,
            'university' => $req_university,
            'starting_year' => $req_starting_year,
            'ending_year' => $req_ending_year,
        ]);

        if ($update) {
            return back()->with('alertMsg', 'Qualification Updated Successfully!')->with('alertType', 'success');
        } else {
            return back()->with('alertMsg', 'Couldn\'t Update!')->with('alertType', 'success');
        }
    }




    public function removeQualification($qualification_sno)
    {
        $user_serial = Cookie::get('logger_sno');
        $remove = DB::table('qualifications')->where('sno', $qualification_sno)->where('user_id', $user_serial)->delete();
        if ($remove) {
            return back()->with('alertMsg', 'Qualification Removed Successfully!')->with('alertType', 'success');
        } else {
            return back()->with('alertMsg', 'Couldn\'t Remove!')->with('alertType', 'success');
        }
    }












    public function tutorSettingPage()
    {
        $user_serial = Cookie::get('logger_sno');
        $data = DB::table('users')->where('id_check', $user_serial)->get();
        return view('userpanel.pages.tutor.setting', compact('data'));
    }







    public function updateTutorSettings(Request $request)
    {
        $user_serial = Cookie::get('logger_sno');
        $req_notification_status = json_encode($request['notification_status']);
        $req_online_status = $request['online_status'];
        $req_review_status = $request['review_status'];
        $req_badge_status = $request['badge_status'];

        $update = DB::table('users')->where('id_check', $user_serial)->update([
            'notification_status' => $req_notification_status,
            'online_status' => $req_online_status,
            'reviews_status' => $req_review_status,
            'badge_status' => $req_badge_status,
        ]);

        if ($update) {
            return back()->with('alertMsg', 'Updated Successfully!')->with('alertType', 'success');
        } else {
            return back()->with('alertMsg', 'Couldn\'t Update ')->with('alertType', 'success');
        }
    }






    public function updateTutorShift(Request $request)
    {
        $user_serial = Cookie::get('logger_sno');
        $req_shift_time = json_encode($request['shift_time']);

        $update = DB::table('users')->where('id_check', $user_serial)->update([
            'shift_time' => $req_shift_time,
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

            $trialtype = 'tutor';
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









    public function addNewCourse(Request $request)
    {
        $user_serial = Cookie::get('logger_sno');

        $req_course_title = $request['course_title'];
        $req_course_overview = $request['course_overview'];
        $req_course_syllabus = $request['course_syllabus'];
        $req_course_short_desc = $request['course_short_desc'];

        if ($request->hasFile('course_image')) {
            $file = $request->file('course_image');
            $fileName = time() . '_' . $file->getClientOriginalName();
            $file->move('assets/courseimages', $fileName);
            $final_course_image = '/assets/courseimages/' . $fileName;
        }

        $insert = DB::table('courses')->insert([
            'user_id' => $user_serial,
            'image' => $final_course_image,
            'title' => $req_course_title,
            'overview' => $req_course_overview,
            'syllabus' => $req_course_syllabus,
            'short_desc' => $req_course_short_desc,
        ]);

        if ($insert) {
            return back()->with('alertMsg', 'Course Added Successfully!')->with('alertType', 'success');
        } else {
            return back()->with('alertMsg', 'Couldn\'t Add Course!')->with('alertType', 'error');
        }
    }







    public function fetchCourseData($course_sno)
    {
        $user_serial = Cookie::get('logger_sno');
        $course_data = DB::table('courses')->where('sno', $course_sno)->where('user_id', $user_serial)->get();
        return $course_data;
    }








    public function updateCourse(Request $request)
    {
        $user_serial = Cookie::get('logger_sno');

        $course_serial = $request['course_serial'];
        $req_course_title = $request['course_title'];
        $req_course_overview = $request['course_overview'];
        $req_course_syllabus = $request['course_syllabus'];
        $req_course_short_desc = $request['course_short_desc'];

        if ($request->hasFile('course_image')) {
            $file = $request->file('course_image');
            $fileName = time() . '_' . $file->getClientOriginalName();
            $file->move('assets/courseimages', $fileName);
            $final_course_image = '/assets/courseimages/' . $fileName;
        } else {
            $final_course_image = DB::table('courses')->where('sno', $course_serial)->where('user_id', $user_serial)->value('image');
        }

        $update = DB::table('courses')->where('sno', $course_serial)->where('user_id', $user_serial)->update([
            'image' => $final_course_image,
            'title' => $req_course_title,
            'overview' => $req_course_overview,
            'syllabus' => $req_course_syllabus,
            'short_desc' => $req_course_short_desc,
        ]);

        if ($update) {
            return back()->with('alertMsg', 'Course Updated Successfully!')->with('alertType', 'success');
        } else {
            return back()->with('alertMsg', 'Couldn\'t Update Course!')->with('alertType', 'error');
        }
    }





















    public function sheduleLesson(Request $request)
    {
        $user_serial = Cookie::get('logger_sno');
        $req_shedule_date = $request['shedule_date'];
        $req_shift_time = json_encode($request['shift_time']);
        $req_lesson_type = $request['lesson_type'];
        $req_lesson_time = $request['lesson_time'];
        $req_shedule_title = $request['shedule_title'];
        $req_shedule_Topic = $request['shedule_Topic'];


        $alphabets = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ';
        $randomAlphabets = substr(str_shuffle($alphabets), 0, 10);
        $randomNumbers = rand(10000000, 99999999);
        $shedule_unique_token = $randomAlphabets . $randomNumbers;


        $check = DB::table('shedules')->where('user_id', $user_serial)->where('shedule_date', $req_shedule_date)->count();

        if ($check > 0) {
            $update = DB::table('shedules')->where('user_id', $user_serial)->where('shedule_date', $req_shedule_date)->update([
                'shift' => $req_shift_time,
                'type' => $req_lesson_type,
                'lesson_time' => $req_lesson_time,
                'title' => $req_shedule_title,
                'topic' => $req_shedule_Topic,
            ]);

            if ($update) {
                return back()->with('alertMsg', 'Shedule Updated Successfully!')->with('alertType', 'success');
            } else {
                return back()->with('alertMsg', 'Couldn\'t Update Shedule!')->with('alertType', 'error');
            }
        } else {
            $insert = DB::table('shedules')->insert([
                'shedule_token' => $shedule_unique_token,
                'user_id' => $user_serial,
                'shedule_date' => $req_shedule_date,
                'shift' => $req_shift_time,
                'type' => $req_lesson_type,
                'lesson_time' => $req_lesson_time,
                'title' => $req_shedule_title,
                'topic' => $req_shedule_Topic,
            ]);

            if ($insert) {
                return back()->with('alertMsg', 'Shedule Added Successfully!')->with('alertType', 'success');
            } else {
                return back()->with('alertMsg', 'Couldn\'t Add Shedule!')->with('alertType', 'error');
            }
        }
    }










    public function allSchedulesPage()
    {
        $user_serial = Cookie::get('logger_sno');
        $todays_date = date('Y-m-d');
        $todays_schedules = DB::table('shedules')->where('shedule_date', $todays_date)->orderByDesc('sno')->get();
        $todays_total_schedules = DB::table('shedules')->where('shedule_date', $todays_date)->orderByDesc('sno')->count();
        $all_schedules = DB::table('shedules')->where('user_id', $user_serial)->orderByDesc('shedule_date')->get();
        $all_total_schedules = DB::table('shedules')->where('user_id', $user_serial)->orderByDesc('sno')->count();

        return view('userpanel.pages.tutor.all-schedules', compact('todays_schedules', 'todays_total_schedules', 'all_schedules', 'all_total_schedules'));
    }







    public function scheduleRequestsPage()
    {
        $user_serial = Cookie::get('logger_sno');
        $todays_date = date('Y-m-d');
        $todays_schedules = DB::table('shedules')->where('shedule_date', $todays_date)->orderByDesc('sno')->get();
        $todays_total_schedules = DB::table('shedules')->where('shedule_date', $todays_date)->orderByDesc('sno')->count();
        $all_schedules = DB::table('shedules')->where('user_id', $user_serial)->orderByDesc('shedule_date')->get();
        $all_total_schedules = DB::table('shedules')->where('user_id', $user_serial)->orderByDesc('sno')->count();

        $asking_shedules = DB::table('asking_shedules')->where('shedule_asking_to', $user_serial)->orderByDesc('sno')->get();
        $users_data = DB::table('users')->get();

        return view('userpanel.pages.tutor.schedules-requests', compact('todays_schedules', 'todays_total_schedules', 'all_schedules', 'all_total_schedules', 'asking_shedules', 'users_data'));
    }







    public function scheduleAccept($schedule_sno)
    {
        $user_serial = Cookie::get('logger_sno');

        $schedule_date = DB::table('asking_shedules')->where('sno', $schedule_sno)->value('asking_date');
        $shift_time = DB::table('asking_shedules')->where('sno', $schedule_sno)->value('shift_time');
        $duration = DB::table('asking_shedules')->where('sno', $schedule_sno)->value('duration');
        $type = DB::table('asking_shedules')->where('sno', $schedule_sno)->value('type');
        $requested_by_id = DB::table('asking_shedules')->where('sno', $schedule_sno)->value('requested_by_id');
        $shedule_asking_to = DB::table('asking_shedules')->where('sno', $schedule_sno)->value('shedule_asking_to');
        $course_serial = DB::table('asking_shedules')->where('sno', $schedule_sno)->value('course_serial');
        $kids_profile_uid = DB::table('asking_shedules')->where('sno', $schedule_sno)->value('kids_profile_uid');
        $selected_course_title = DB::table('courses')->where('sno', $course_serial)->value('title');

        $update = DB::table('asking_shedules')->where('sno', $schedule_sno)->update([
            'status' => 'approved',
        ]);


        $alphabets = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ';
        $randomAlphabets = substr(str_shuffle($alphabets), 0, 10);
        $randomNumbers = rand(10000000, 99999999);
        $shedule_unique_token = $randomAlphabets . $randomNumbers;

        $randomBookingAlphabets = substr(str_shuffle($alphabets), 0, 3);
        $randomBookingNumbers = rand(10000, 99999);
        $booking_unique_id = $randomBookingAlphabets . $randomBookingNumbers;

        // if ($type == 'AF') {
        //     $final_type = 'Healthy Mind, Healthy Body';
        // }
        // if ($type == 'AX') {
        //     $final_type = 'IELTS Speaking Part 1';
        // }
        // if ($type == 'AL') {
        //     $final_type = 'Basic Conversation Topics';
        // }

        // create chedule 
        $insert_schedule = DB::table('shedules')->insert([
            'shedule_token' => $shedule_unique_token,
            'user_id' => $user_serial,
            'shedule_date' => $schedule_date,
            'shift' => $shift_time,
            'type' => $type,
            'lesson_time' => $duration,
            'title' => 'Schedule Approved Asked By UID: ' . $requested_by_id,
            'topic' => $type,
            'booked_by' => $requested_by_id,
            'meeting_status' => 'pending',
        ]);



        if ($insert_schedule) {
            // create booking
            $schedule_serial = DB::table('shedules')->where('shedule_token', $shedule_unique_token)->value('sno');
            $insert_bookings = DB::table('bookings')->insert([
                'booking_unique_id' => $booking_unique_id,
                'booker_id' => $requested_by_id,
                'kids_profile_uid' => $kids_profile_uid,
                'shedule_of_user_id' => $shedule_asking_to,
                'shedule_serial' => $schedule_serial,
                'selected_course' => $selected_course_title,
                'asking_date' => $schedule_date,
                'duration' => $duration,
                'type' => $type,
                'shift_time' => $shift_time,
            ]);
            if ($insert_bookings) {
                return redirect('tutor/bookings')->with('alertMsg', 'Schedule Approved Successfully!')->with('alertType', 'success');
            } else {
                return back()->with('alertMsg', 'Couldn\'t Add Achedule!')->with('alertType', 'error');
            }
        }
    }








    public function bookingsPage()
    {
        $user_serial = Cookie::get('logger_sno');
        $todays_date = date('Y-m-d');
        $todays_schedules = DB::table('shedules')->where('shedule_date', $todays_date)->orderByDesc('sno')->get();
        $todays_total_schedules = DB::table('shedules')->where('shedule_date', $todays_date)->orderByDesc('sno')->count();
        $all_schedules = DB::table('shedules')->where('user_id', $user_serial)->orderByDesc('shedule_date')->get();
        $all_total_schedules = DB::table('shedules')->where('user_id', $user_serial)->orderByDesc('sno')->count();

        $bookings = DB::table('bookings')->where('shedule_of_user_id', $user_serial)->orderByDesc('sno')->get();
        $users_data = DB::table('users')->get();
        $kids_data = DB::table('kids_profile')->get();

        return view('userpanel.pages.tutor.all-bookings', compact('todays_schedules', 'todays_total_schedules', 'all_schedules', 'all_total_schedules', 'bookings', 'users_data', 'kids_data'));
    }




    public function allReviewsPage()
    {
        $user_serial = Cookie::get('logger_sno');
        $todays_date = date('Y-m-d');
        $todays_schedules = DB::table('shedules')->where('shedule_date', $todays_date)->orderByDesc('sno')->get();
        $todays_total_schedules = DB::table('shedules')->where('shedule_date', $todays_date)->orderByDesc('sno')->count();
        $all_schedules = DB::table('shedules')->where('user_id', $user_serial)->orderByDesc('shedule_date')->get();
        $all_total_schedules = DB::table('shedules')->where('user_id', $user_serial)->orderByDesc('sno')->count();



        $reviews = DB::table('reviews')->where('user_id', $user_serial)->orderByDesc('sno')->get();
        $users_data = DB::table('users')->get();

        return view('userpanel.pages.tutor.all-reviews', compact('todays_schedules', 'todays_total_schedules', 'all_schedules', 'all_total_schedules', 'reviews', 'users_data'));
    }








    public function addPaypalInformation(Request $request)
    {
        $user_serial = Cookie::get('logger_sno');

        $req_paypal_username = $request['paypal_username'];
        $req_paypal_email = $request['paypal_email'];
        $req_paypal_expires = $request['paypal_expires'];
        $req_paypal_expires_carbon = Carbon::parse($request['paypal_expires']);
        $current_time = Carbon::now();

        $check_username = DB::table('users')->where('id_check', '!=', $user_serial)->where('paypal_username', $req_paypal_username)->count();
        $check_email = DB::table('users')->where('id_check', '!=', $user_serial)->where('paypal_username', $req_paypal_email)->count();

        if ($check_username > 0) {
            return back()->with('alertMsg', 'Paypal Username not available. Try different one!')->with('alertType', 'error');
        } elseif ($check_email > 0) {
            return back()->with('alertMsg', 'Paypal Email not available. Try different one!')->with('alertType', 'error');
        } elseif ($req_paypal_expires_carbon->lessThan($current_time)) {
            return back()->with('alertMsg', 'Paypal Expire Time Must Be Greater Than Today!')->with('alertType', 'error');
        } else {

            $update = DB::table('users')->where('id_check', $user_serial)->update([
                'paypal_username' => $req_paypal_username,
                'paypal_email' => $req_paypal_email,
                'paypal_expires' => $req_paypal_expires,
            ]);

            if ($update) {
                return back()->with('alertMsg', 'Paypal Information Updated Successfully!')->with('alertType', 'success');
            } else {
                return back()->with('alertMsg', 'Couldn\'t Update Information!')->with('alertType', 'error');
            }
        }
    }















    public function tutorShiftsPage()
    {
        $user_serial = Cookie::get('logger_sno');
        $usersdata = DB::table('users')->where('id_check', $user_serial)->get();
        $shifts_data = DB::table('shifts')->get();
        $booked_shifts = DB::table('tutor_shifts')->where('tutorid', $user_serial)->get();
        return view('userpanel.pages.tutor.shifts-setup', compact('usersdata', 'shifts_data', 'booked_shifts'));
    }







    public function BookTutorShifts(Request $request)
    {
        $user_serial = Cookie::get('logger_sno');
        $req_shift_time = json_encode($request['shift']);
        $req_shift_date = $request['date_value'];



        $shift_db_prev_tot_tutors_booked_number = DB::table('shifts')->where('shift_date', $req_shift_date)->value('tot_tutor_books');
        $new_number = $shift_db_prev_tot_tutors_booked_number + 1;
        $existingTutorsArray = DB::table('shifts')->where('shift_date', $req_shift_date)->value('booked_by_tutors');
        $tutorsArray = json_decode($existingTutorsArray, true);


        if (!$tutorsArray) {
            $tutorsArray = [];
        }
        if (!in_array($user_serial, $tutorsArray)) {
            $tutorsArray[] = $user_serial;
            $update_shift_db_data = DB::table('shifts')->where('shift_date', $req_shift_date)->update([
                'tot_tutor_books' => $new_number,
                'booked_by_tutors' => json_encode($tutorsArray)
            ]);
        }





        $check_if_exists = DB::table('tutor_shifts')->where('shift_date', $req_shift_date)->where('tutorid', $user_serial)->count();
        if ($check_if_exists > 0) {
            $update = DB::table('tutor_shifts')->where('shift_date', $req_shift_date)->where('tutorid', $user_serial)->update(['shift_time' => $req_shift_time]);

            if ($update) {
                return back()->with('alertMsg', 'Your desired shifts been updated!')->with('alertType', 'success');
            } else {
                return back()->with('alertMsg', 'Couldn\'t Update Shifts!')->with('alertType', 'error');
            }
        } else {
            $insert = DB::table('tutor_shifts')->insert([
                'shift_time' => $req_shift_time,
                'shift_date' => $req_shift_date,
                'tutorid' => $user_serial,
            ]);

            if ($insert) {
                return back()->with('alertMsg', 'Your desired shifts been added successfully!')->with('alertType', 'success');
            } else {
                return back()->with('alertMsg', 'Couldn\'t Update Shifts!')->with('alertType', 'error');
            }
        }
    }


    //
}
