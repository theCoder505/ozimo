<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Session;

class ConferenceController extends Controller
{








    public function startConference($schedule_token)
    {
        $user_serial = Cookie::get('logger_sno');
        $logger_type = Cookie::get('logger_type');
        $username = DB::table('users')->where('id_check', $user_serial)->value('fname');
        $userimage = DB::table('users')->where('id_check', $user_serial)->value('user_image');

        $todayDate = Carbon::now()->format('Y-m-d');
        $currentTime = Carbon::now()->timestamp;
        $asking_date = DB::table('bookings')->where('booking_unique_id', $schedule_token)->value('asking_date');
        $required_time = DB::table('bookings')->where('booking_unique_id', $schedule_token)->value('shift_time');
        $final_required_time = Carbon::createFromFormat('g:iA', $required_time)->timestamp;
        $conference_duration = DB::table('bookings')->where('booking_unique_id', $schedule_token)->value('duration');


        $all_pptx_slides = DB::table('pptx_slides')->orderByDesc('sno')->get();


        // shift_time + duration - currtime

        $remaining_time = ($conference_duration - (($currentTime - $final_required_time) / 60));
        $minutes = floor($remaining_time);
        $seconds = ($remaining_time - $minutes) * 60;
        $formatted_remaining_time = sprintf("%02d:%02d", $minutes, $seconds);

        $all_ppt_categories = DB::table('ppt_categories')->orderByDesc('sno')->get();


        return view('conference.index', compact('username', 'schedule_token', 'userimage', 'conference_duration', 'formatted_remaining_time', 'all_pptx_slides', 'all_ppt_categories', 'logger_type', 'seconds'));
        die();



        if ($remaining_time <= 0) {
            return back()->with('alertMsg', 'Meeting time expired! Had to start on : ' . $asking_date . ' at GMT ' . $required_time)->with('alertType', 'error');
            die();
        }



        if ($logger_type != 'tutor') {
            if ($asking_date == $todayDate &&  $currentTime >= $final_required_time) {
                $update_booking_status = DB::table('bookings')->where('booker_id', $user_serial)->where('booking_unique_id', $schedule_token)
                    ->update([
                        'join_time' => Carbon::now(),
                    ]);
                return view('conference.index', compact('username', 'schedule_token', 'userimage', 'conference_duration', 'formatted_remaining_time', 'all_pptx_slides', 'all_ppt_categories', 'logger_type', 'seconds'));
            } else {
                return back()->with('alertMsg', 'Join the meeting on: ' . $asking_date . ' at GMT ' . $required_time)->with('alertType', 'error');
            }
        } else {
            if ($asking_date == $todayDate &&  $currentTime >= $final_required_time) {
                $update_booking_status = DB::table('bookings')->where('shedule_of_user_id', $user_serial)->where('booking_unique_id', $schedule_token)
                    ->update([
                        'status' => 'started',
                        'start_time' => Carbon::now(),
                    ]);
                return view('conference.index', compact('username', 'schedule_token', 'userimage', 'conference_duration', 'formatted_remaining_time', 'all_pptx_slides', 'all_ppt_categories', 'logger_type', 'seconds'));
            } else {
                return back()->with('alertMsg', 'Start the meeting on: ' . $asking_date . ' at GMT ' . $required_time)->with('alertType', 'error');
            }
        }
    }














    public function endConference($schedule_token)
    {

        $user_serial = Cookie::get('logger_sno');
        $logger_type = Cookie::get('logger_type');
        $required_time = DB::table('bookings')->where('booking_unique_id', $schedule_token)->value('shift_time');

        $currentTime = Carbon::now()->timestamp;
        $required_time = DB::table('bookings')->where('booking_unique_id', $schedule_token)->value('shift_time');
        $final_required_time = Carbon::createFromFormat('g:iA', $required_time)->timestamp;
        $conference_duration = DB::table('bookings')->where('booking_unique_id', $schedule_token)->value('duration');

        $start_time = DB::table('bookings')->where('booking_unique_id', $schedule_token)->value('start_time');
        $join_time = DB::table('bookings')->where('booking_unique_id', $schedule_token)->value('join_time');
        $prev_meeting_time = DB::table('bookings')->where('booking_unique_id', $schedule_token)->value('meeting_time');
        $prev_student_meet_time = DB::table('bookings')->where('booking_unique_id', $schedule_token)->value('student_meet_time');
        $start_time = Carbon::parse($start_time);
        $current_time = Carbon::now();
        $time_difference_in_minutes = $current_time->diffInMinutes($start_time);
        $time_difference_in_minutes_of_students = $current_time->diffInMinutes($join_time);

        // shift_time + duration - currtime
        $remaining_time = ($conference_duration - (($currentTime - $final_required_time) / 60));
        $tot_new_meet_time = ($prev_meeting_time + $time_difference_in_minutes);


        if ($tot_new_meet_time < ($prev_student_meet_time + $time_difference_in_minutes_of_students)) {
            $student_minutes = $tot_new_meet_time;
        } else {
            $student_minutes = ($prev_student_meet_time + $time_difference_in_minutes_of_students);
        }


        if ($remaining_time <= 0) {
            DB::table('bookings')->where('booking_unique_id', $schedule_token)
                ->update([
                    'status' => 'ended',
                    'ended_by' => 'tutor',
                    'meeting_time' => ($tot_new_meet_time),
                    'student_meet_time' => ($student_minutes),
                    'end_time' => Carbon::now(),
                ]);
            if ($logger_type == 'tutor') {
                return redirect('/tutor/bookings')->with('alertMsg', 'Meeting completed successfully!')->with('alertType', 'success');
                die();
            } else {
                return redirect('/student/bookings')->with('alertMsg', 'Meeting completed successfully!')->with('alertType', 'success');
                die();
            }
        } else {
            if ($logger_type == 'tutor') {
                DB::table('bookings')->where('booking_unique_id', $schedule_token)
                    ->update([
                        'status' => 'ended',
                        'ended_by' => 'tutor',
                        'meeting_time' => ($tot_new_meet_time),
                        'student_meet_time' => ($student_minutes),
                        'end_time' => Carbon::now(),
                    ]);

                return redirect('/tutor/bookings')->with('alertMsg', 'Meeting completed successfully!')->with('alertType', 'success');
            } else {

                $ended_by = DB::table('bookings')->where('booking_unique_id', $schedule_token)->value('ended_by');
                if ($ended_by != 'tutor') {
                    DB::table('bookings')->where('booking_unique_id', $schedule_token)
                        ->update([
                            'meeting_time' => $conference_duration,
                            'student_meet_time' => $conference_duration,
                        ]);
                }
                // as student cancels, tutor gets it full and student looses minutes
                return redirect('/student/bookings')->with('alertMsg', 'Meeting completed successfully!')->with('alertType', 'success');
            }
        }
    }















    public function automaticEndConference($schedule_token)
    {

        $user_serial = Cookie::get('logger_sno');
        $logger_type = Cookie::get('logger_type');
        $required_time = DB::table('bookings')->where('booking_unique_id', $schedule_token)->value('shift_time');

        $currentTime = Carbon::now()->timestamp;
        $required_time = DB::table('bookings')->where('booking_unique_id', $schedule_token)->value('shift_time');
        $final_required_time = Carbon::createFromFormat('g:iA', $required_time)->timestamp;
        $conference_duration = DB::table('bookings')->where('booking_unique_id', $schedule_token)->value('duration');

        $start_time = DB::table('bookings')->where('booking_unique_id', $schedule_token)->value('start_time');
        $join_time = DB::table('bookings')->where('booking_unique_id', $schedule_token)->value('join_time');
        $prev_meeting_time = DB::table('bookings')->where('booking_unique_id', $schedule_token)->value('meeting_time');
        $prev_student_meet_time = DB::table('bookings')->where('booking_unique_id', $schedule_token)->value('student_meet_time');
        $start_time = Carbon::parse($start_time);
        $current_time = Carbon::now();
        $time_difference_in_minutes = $current_time->diffInMinutes($start_time);
        $time_difference_in_minutes_of_students = $current_time->diffInMinutes($join_time);

        // shift_time + duration - currtime
        $remaining_time = ($conference_duration - (($currentTime - $final_required_time) / 60));

        //update students remaining minutes. $meeting_time - $student_meet_time;


        if ($logger_type == 'tutor') {
            DB::table('bookings')->where('booking_unique_id', $schedule_token)
                ->update([
                    'status' => 'absent',
                    'meeting_time' => 7, // tutors get paid for the 7 minutes he waited!
                    'student_meet_time' => $conference_duration,
                ]);
            return redirect('/tutor/bookings')->with('alertMsg', 'Meeting automatically ended as student did not joined in 7 minutes!')->with('alertType', 'success');
        } else {
            DB::table('bookings')->where('booking_unique_id', $schedule_token)
                ->update([
                    'status' => 'autoend',
                    'meeting_time' => 0,
                    'student_meet_time' => 0,
                ]);
            return redirect('/student/bookings')->with('alertMsg', 'Meeting automatically ended as tutor did not joined in 7 minutes!')->with('alertType', 'success');
        }
    }













    public function actionsPage()
    {
        $firstPreviousUrl = redirect()->back()->getTargetUrl();
        return Redirect::to($firstPreviousUrl);
        // $user_serial = Cookie::get('logger_sno');
        // $username = DB::table('users')->where('id_check', $user_serial)->value('fname');
        // return view('conference.action', compact('username'));
    }






    public function fetchPresentation($presentationSerial)
    {
        $data = DB::table('pptx_slides')->where('sno', $presentationSerial)->get();
        return $data;
    }



    public function fetchPresentationTitles($categoryName)
    {
        $data = DB::table('pptx_slides')->where('ppt_category', $categoryName)->orderByDesc('sno')->get();
        return $data;
    }





























    public function callATutorNow($tutor_id, $tutor_fname)
    {
        $userid = $tutor_id;
        $tutors_activity_time = DB::table('users')->where('id_check', $tutor_id)->value('last_activity');
        $online_status = DB::table('users')->where('id_check', $tutor_id)->value('online_status');
        $tutors_activity_time = Carbon::parse($tutors_activity_time);
        $updated_time = $tutors_activity_time->addMinutes(15);
        $current_time = Carbon::now();
        $isOnline = $updated_time->gt($current_time);
        $formattedDate = $current_time->format('Y-m-d');
        $user_serial = Cookie::get('logger_sno');


        $rounded_time = $current_time->copy()->startOfHour(); // Round down to the nearest hour
        $currentHour_0mins = ($rounded_time->copy()->addMinutes(0))->format('g:iA');



        $check_just_time_shift = DB::table('asking_shedules')
            ->where('shedule_asking_to', $tutor_id)
            ->where('shift_time', $currentHour_0mins)
            ->where('asking_date', $formattedDate)
            ->where('status', 'approved')
            ->count();


        $get_durations = DB::table('asking_shedules')
            ->where('shedule_asking_to', $tutor_id)
            ->where('shift_time', $currentHour_0mins)
            ->where('asking_date', $formattedDate)
            ->orderBy('duration')
            ->where('status', 'approved')
            ->get();

        $stratcall = 1;

        $callingto = 'tutor';

        // return view('conference.directcall', compact('tutor_id', 'user_serial', 'tutor_fname'));





        $schedule_token = $tutor_id . 'EWE' . $user_serial;


        $user_serial = Cookie::get('logger_sno');
        $logger_type = Cookie::get('logger_type');
        $username = DB::table('users')->where('id_check', $user_serial)->value('fname');
        $userimage = DB::table('users')->where('id_check', $user_serial)->value('user_image');

        $todayDate = Carbon::now()->format('Y-m-d');
        $currentTime = Carbon::now()->timestamp;


        $all_pptx_slides = DB::table('pptx_slides')->orderByDesc('sno')->get();


        // shift_time + duration - currtime

        $conference_duration = 60;
        $remaining_time = 60;
        $minutes = floor($remaining_time);
        $seconds = ($remaining_time - $minutes) * 60;
        $formatted_remaining_time = sprintf("%02d:%02d", $minutes, $seconds);

        $all_ppt_categories = DB::table('ppt_categories')->orderByDesc('sno')->get();


        return view('conference.directcall', compact('userid', 'username', 'schedule_token', 'userimage', 'conference_duration', 'formatted_remaining_time', 'all_pptx_slides', 'all_ppt_categories', 'logger_type', 'seconds', 'callingto', 'user_serial'));
        die();









        if ($isOnline && $online_status == 'online') {
            if (($check_just_time_shift > 0)) {
                foreach ($get_durations as $key => $duration_value) {
                    $after_meeting_ends = ($rounded_time->copy()->addMinutes($duration_value->duration))->format('g:iA');
                    if (now()->format('g:iA') > $after_meeting_ends) {
                        $stratcall = 1;
                    } else {
                        $stratcall = 0;
                    }
                }
                if ($stratcall == 0) {
                    return back()->with('alertMsg', 'Tutor is in another meeting. Try at another leisure time!!')->with('alertType', 'error');
                } else {
                    // return 'Call In Progress 1...' . $stratcall;
                    return view('conference.directcall', compact('userid', 'username', 'schedule_token', 'userimage', 'conference_duration', 'formatted_remaining_time', 'all_pptx_slides', 'all_ppt_categories', 'logger_type', 'callingto', 'user_serial'));
                }
            } else {
                // return 'Call In Progress 2... ';
                return view('conference.directcall', compact('userid', 'username', 'schedule_token', 'userimage', 'conference_duration', 'formatted_remaining_time', 'all_pptx_slides', 'all_ppt_categories', 'logger_type', 'callingto', 'user_serial'));
            }
        } else {
            return back()->with('alertMsg', 'Tutor is Offline. Can\'t process call now!')->with('alertType', 'error');
        }
    }











    public function receiveCall($userid, $meetig_id)
    {
        $tutors_activity_time = DB::table('users')->where('id_check', $userid)->value('last_activity');
        $online_status = DB::table('users')->where('id_check', $userid)->value('online_status');
        $tutors_activity_time = Carbon::parse($tutors_activity_time);
        $updated_time = $tutors_activity_time->addMinutes(15);
        $current_time = Carbon::now();
        $isOnline = $updated_time->gt($current_time);
        $formattedDate = $current_time->format('Y-m-d');
        $user_serial = Cookie::get('logger_sno');
        $rounded_time = $current_time->copy()->startOfHour(); // Round down to the nearest hour
        $currentHour_0mins = ($rounded_time->copy()->addMinutes(0))->format('g:iA');
        $stratcall = 1;
        $schedule_token = $meetig_id;
        $callingto = 'student';

        $user_serial = Cookie::get('logger_sno');
        $logger_type = Cookie::get('logger_type');
        $username = DB::table('users')->where('id_check', $user_serial)->value('fname');
        $userimage = DB::table('users')->where('id_check', $user_serial)->value('user_image');

        $todayDate = Carbon::now()->format('Y-m-d');
        $currentTime = Carbon::now()->timestamp;


        $all_pptx_slides = DB::table('pptx_slides')->orderByDesc('sno')->get();
        $conference_duration = 60;
        $remaining_time = 60;
        $minutes = floor($remaining_time);
        $seconds = ($remaining_time - $minutes) * 60;
        $formatted_remaining_time = sprintf("%02d:%02d", $minutes, $seconds);

        $all_ppt_categories = DB::table('ppt_categories')->orderByDesc('sno')->get();


        return view('conference.directcall', compact('userid', 'username', 'schedule_token', 'userimage', 'conference_duration', 'formatted_remaining_time', 'all_pptx_slides', 'all_ppt_categories', 'logger_type', 'seconds', 'callingto', 'user_serial'));
        die();
    }

















    //
}
