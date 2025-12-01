<?php

namespace App\Http\Controllers\userpanel;

use App\Http\Controllers\Controller;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;

class BasicPagesController extends Controller
{





    public function homePage()
    {
        $data = [];

        $plans_mints_30_packages_details = DB::table('pricing_packages')->where('package_name', '30mints')->limit(1)->get();
        $plans_1hrs_packages_details = DB::table('pricing_packages')->where('package_name', '1hrs')->limit(1)->get();
        $plans_1AndHalfhrs_packages_details = DB::table('pricing_packages')->where('package_name', '1.5hrs')->limit(1)->get();
        $plans_2hrs_packages_details = DB::table('pricing_packages')->where('package_name', '2hrs')->limit(1)->get();
        $plans_5hrs_packages_details = DB::table('pricing_packages')->where('package_name', '5hrs')->limit(1)->get();


        $courses_data = DB::table('courses')->orderByDesc('sno')->limit(15)->get();
        $shedules_data = DB::table('shedules')->orderByDesc('sno')->limit(15)->get();
        $users_data = DB::table('users')->where('user_type', 'tutor')->where('approval', 'approved')->where('fname', '!=', '')->limit(4)->orderByDesc('sno')->get();
        return view('userpanel.pages.home', compact(
            'data',
            'plans_mints_30_packages_details',
            'plans_1hrs_packages_details',
            'plans_1AndHalfhrs_packages_details',
            'plans_2hrs_packages_details',
            'plans_5hrs_packages_details',
            'courses_data',
            'shedules_data',
            'users_data',
        ));
    }


    public function businessPage()
    {
        $data = [];
        return view('userpanel.pages.business', compact('data'));
    }

    public function kidsPage()
    {
        $data = [];
        $all_tutors = DB::table('users')->where('user_type', 'tutor')->where('approval', 'approved')->where('fname', '!=', '')->limit(12)->orderByDesc('sno')->get();
        return view('userpanel.pages.kids', compact('data', 'all_tutors'));
    }

    public function termsPage()
    {
        $data = DB::table('more_page_data')->where('page_name', 'terms')->value('page_text');
        return view('userpanel.pages.termsconditions', compact('data'));
    }



    public function coursePage()
    {
        $data = [];
        return view('userpanel.pages.course_details', compact('data'));
    }


    public function notificationsPage()
    {
        $user_serial = Cookie::get('logger_sno');
        if ($user_serial) {
            $notifications = DB::table('notifications')->where('userid', $user_serial)->orderByDesc('sno')->get();
            return view('userpanel.pages.notifications', compact('notifications'));
        } else {
            return redirect('/sign-in');
        }
    }














    public function submitContactForm(Request $request)
    {
        $req_name = $request['name'];
        $req_email = $request['email'];
        $req_org_name = $request['org_name'];
        $req_role = $request['role'];
        $req_nameof_student = $request['nameof_student'];
        $req_phone_nomber = $request['phone_nomber'];
        $req_description = $request['description'];
        $contact_email = DB::table('siteinfos')->where('id', 1)->value('email');

        //mail part start
        $data = [
            'req_name' => $req_name,
            'req_email' => $req_email,
            'req_org_name' => $req_org_name,
            'req_role' => $req_role,
            'req_nameof_student' => $req_nameof_student,
            'req_phone_nomber' => $req_phone_nomber,
            'req_description' => $req_description,
        ];
        $user['to'] = $contact_email;
        Mail::send('mail.contactmail', $data, function ($message) use ($user) {
            $message->to($user['to']);
            $message->subject(" Email from website visitor");
        });
        //mail part ends


        return back()->with('alertMsg', 'We will contact you soon. Thanks for reaching out!')->with('alertType', 'success');
    }









    public function allPaymentPlansInSinglePage()
    {
        $data = DB::table('more_page_data')->where('page_name', 'terms')->value('page_text');

        $plans_mints_30_packages_details = DB::table('pricing_packages')->where('package_name', '30mints')->limit(1)->get();
        $plans_1hrs_packages_details = DB::table('pricing_packages')->where('package_name', '1hrs')->limit(1)->get();
        $plans_1AndHalfhrs_packages_details = DB::table('pricing_packages')->where('package_name', '1.5hrs')->limit(1)->get();
        $plans_2hrs_packages_details = DB::table('pricing_packages')->where('package_name', '2hrs')->limit(1)->get();
        $plans_5hrs_packages_details = DB::table('pricing_packages')->where('package_name', '5hrs')->limit(1)->get();


        $courses_data = DB::table('courses')->orderByDesc('sno')->limit(15)->get();
        $shedules_data = DB::table('shedules')->orderByDesc('sno')->limit(15)->get();
        $users_data = DB::table('users')->where('user_type', 'tutor')->where('approval', 'approved')->where('fname', '!=', '')->limit(12)->orderByDesc('sno')->get();



        $monthly_cost = DB::table('pricing_packages')->where('package_name', '30mints')->where('pacakage_type', 'monthly')->limit(1)->value('package_amount');
        $quarterly_cost = DB::table('pricing_packages')->where('package_name', '30mints')->where('pacakage_type', 'quarterly')->limit(1)->value('package_amount');
        $yearly_cost = DB::table('pricing_packages')->where('package_name', '30mints')->where('pacakage_type', 'yearly')->limit(1)->value('package_amount');


        return view('userpanel.pages.all_payment_plans', compact(
            'data',
            'plans_mints_30_packages_details',
            'plans_1hrs_packages_details',
            'plans_1AndHalfhrs_packages_details',
            'plans_2hrs_packages_details',
            'plans_5hrs_packages_details',
            'courses_data',
            'shedules_data',
            'users_data',
            'monthly_cost',
            'quarterly_cost',
            'yearly_cost',
        ));
    }






    public function allPaymentPlans()
    {
        $data = DB::table('more_page_data')->where('page_name', 'terms')->value('page_text');

        $plans_mints_30_packages_details = DB::table('pricing_packages')->where('package_name', '30mints')->limit(1)->get();
        $plans_1hrs_packages_details = DB::table('pricing_packages')->where('package_name', '1hrs')->limit(1)->get();
        $plans_1AndHalfhrs_packages_details = DB::table('pricing_packages')->where('package_name', '1.5hrs')->limit(1)->get();
        $plans_2hrs_packages_details = DB::table('pricing_packages')->where('package_name', '2hrs')->limit(1)->get();
        $plans_5hrs_packages_details = DB::table('pricing_packages')->where('package_name', '5hrs')->limit(1)->get();


        $courses_data = DB::table('courses')->orderByDesc('sno')->limit(15)->get();
        $shedules_data = DB::table('shedules')->orderByDesc('sno')->limit(15)->get();
        $users_data = DB::table('users')->where('user_type', 'tutor')->where('approval', 'approved')->where('fname', '!=', '')->limit(12)->orderByDesc('sno')->get();

        return view('userpanel.pages.payment-plans', compact(
            'data',
            'plans_mints_30_packages_details',
            'plans_1hrs_packages_details',
            'plans_1AndHalfhrs_packages_details',
            'plans_2hrs_packages_details',
            'plans_5hrs_packages_details',
            'courses_data',
            'shedules_data',
            'users_data',
        ));
    }















    public function videocallPage($schedule_token)
    {
        $user_serial = Cookie::get('logger_sno');
        $update_booking_status = DB::table('bookings')->where('shedule_of_user_id', $user_serial)->where('booking_unique_id', $schedule_token)
            ->update([
                'status' => 'started',
                'start_time' => Carbon::now(),
            ]);

        $data = [];
        return view('userpanel.pages.videocall.landing', compact('data', 'schedule_token'));
    }



    public function videocallEnd($schedule_token)
    {
        $user_serial = Cookie::get('logger_sno');
        $start_time = DB::table('bookings')->where('shedule_of_user_id', $user_serial)->where('booking_unique_id', $schedule_token)->value('start_time');
        $prev_meeting_time = DB::table('bookings')->where('shedule_of_user_id', $user_serial)->where('booking_unique_id', $schedule_token)->value('meeting_time');
        $start_time = Carbon::parse($start_time);
        $current_time = Carbon::now();
        $time_difference_in_minutes = $current_time->diffInMinutes($start_time);

        $update_booking_status = DB::table('bookings')->where('shedule_of_user_id', $user_serial)->where('booking_unique_id', $schedule_token)
            ->update([
                'status' => 'completed',
                'meeting_time' => ($prev_meeting_time + $time_difference_in_minutes),
                'end_time' => Carbon::now(),
            ]);

        $data = [];
        return redirect('/tutor/bookings')->with('alertMsg', 'Meeting is closed!')->with('alertType', 'success');;
    }












    public function callhistoryPage()
    {
        $data = [];
        return view('userpanel.pages.tutor.call-history', compact('data'));
    }

    public function callscheduletutorsPage()
    {
        $data = [];
        return view('userpanel.pages.tutor.call-schedule-tutors', compact('data'));
    }

    public function directcallpaymentPage()
    {
        $data = [];
        return view('userpanel.pages.tutor.direct-call-payment', compact('data'));
    }





    public function notificationPage()
    {
        $data = [];
        return view('userpanel.pages.tutor.notification', compact('data'));
    }



    public function subscriptionPlans($subsription_type, $subsription_name)
    {
        $all_plans = DB::table('pricing_packages')->get();

        $monthly_plan = DB::table('pricing_packages')->where('package_name', $subsription_name)->where('pacakage_type', 'monthly')->limit(1)->get();
        $quarterly_plan = DB::table('pricing_packages')->where('package_name', $subsription_name)->where('pacakage_type', 'quarterly')->limit(1)->get();
        $yearly_plan = DB::table('pricing_packages')->where('package_name', $subsription_name)->where('pacakage_type', 'yearly')->limit(1)->get();



        $user_serial = Cookie::get('logger_sno');
        $user_subsription_type = DB::table('payments')->where('subscriber_id', $user_serial)->orderByDesc('created_at')->limit(1)->value('subsription_type');
        $created_at = DB::table('payments')->where('subscriber_id', $user_serial)->orderByDesc('created_at')->limit(1)->value('created_at');

        $created_at = Carbon::parse($created_at);
        $sevenDaysLater = $created_at->copy()->addDays(7);
        $monthLater = $created_at->copy()->addDays(30);
        $yearLater = $created_at->copy()->addDays(365);

        if ($user_subsription_type == 'quarterly' && ($sevenDaysLater->greaterThan(Carbon::today()))) {
            return back()->with('alertMsg', 'You already subscribed to a quarterly plan!')->with('alertType', 'error');
        } elseif ($user_subsription_type == 'monthly' && ($monthLater->greaterThan(Carbon::today()))) {
            return back()->with('alertMsg', 'You already subscribed to a monthly plan!')->with('alertType', 'error');
        } elseif ($user_subsription_type == 'yearly' && ($yearLater->greaterThan(Carbon::today()))) {
            return back()->with('alertMsg', 'You already subscribed to a yearly plan!')->with('alertType', 'error');
        } else {
            return view('userpanel.pages.subscriptions', compact('all_plans', 'subsription_type', 'quarterly_plan', 'monthly_plan', 'yearly_plan', 'subsription_name'));
        }
    }







    public function fetchPackageDetails($subsription_name)
    {
        $monthly_plan = DB::table('pricing_packages')->where('package_name', $subsription_name)->where('pacakage_type', 'monthly')->limit(1)->get();
        $quarterly_plan = DB::table('pricing_packages')->where('package_name', $subsription_name)->where('pacakage_type', 'quarterly')->limit(1)->get();
        $yearly_plan = DB::table('pricing_packages')->where('package_name', $subsription_name)->where('pacakage_type', 'yearly')->limit(1)->get();

        return [
            "monthly" => $monthly_plan,
            "quarterly" => $quarterly_plan,
            "yearly" => $yearly_plan,
        ];
    }








    public function fetchSpecPackageDetails($package_type, $renewal_option){
        $response = DB::table('pricing_packages')->where('pacakage_type', $package_type)->where('package_name', $renewal_option)->where('pacakage_type', 'monthly')->get();
        return $response;
    }









    public function redirectToPaymentRoute(Request $request)
    {
        $get_per_hour_per_week = $request['per_hour_per_week'];
        $get_reniwel_type = $request['reniwel_type'];
        // return "/subscribe-plan/" . $get_reniwel_type . "/" . $get_per_hour_per_week;
        return redirect("/subscribe-plan/" . $get_reniwel_type . "/" . $get_per_hour_per_week);
    }














    public function privatecallhistoryPage()
    {
        $data = [];
        return view('userpanel.pages.tutor.private-call-history', compact('data'));
    }





    public function showTutorPublicProfile($tutor_id, $tutor_fname)
    {
        $loggerid = Cookie::get('logger_sno');

        $todayDate = Carbon::now()->format('m/d/Y');
        $todayDateScheduleformat = Carbon::now()->format('Y-m-d');

        $data = DB::table('users')->where('id_check', $tutor_id)->get();
        $qualification_data = DB::table('qualifications')->where('user_id', $tutor_id)->orderByDesc('sno')->get();
        $courses_data = DB::table('courses')->where('user_id', $tutor_id)->orderByDesc('sno')->get();

        $all_shedules_data = DB::table('shedules')->where('user_id', $tutor_id)->get();
        $shedules_data = DB::table('shedules')->where('user_id', $tutor_id)->where('shedule_date', $todayDateScheduleformat)->get();

        $all_users = DB::table('users')->orderByDesc('sno')->get();
        $reviews = DB::table('reviews')->where('user_id', $tutor_id)->orderByDesc('sno')->get();

        $booked_shifts_today_full_data = DB::table('tutor_shifts')->where('tutorid', $tutor_id)->where('shift_date', $todayDate)->get();
        $booked_shifts_today = DB::table('tutor_shifts')->where('tutorid', $tutor_id)->where('shift_date', $todayDate)->value('shift_time');
        $tutor_shifts = DB::table('tutor_shifts')->where('tutorid', $tutor_id)->get();
        $all_courses = DB::table('courses')->orderByDesc('sno')->get();

        $chek_if_fav = DB::table('favourites')->where('userid', $loggerid)->where('favto', $tutor_id)->count();
        $blocklist = DB::table('blocklist')->where('userid', $loggerid)->where('blockto', $tutor_id)->count();
        $my_kids_profiles = [];


        if (Cookie::get('logger_type') == 'kids') {
            $count_profile = DB::table('kids_profile')->where('added_by', $loggerid)->count();
            $my_kids_profiles = DB::table('kids_profile')->where('added_by', $loggerid)->get();
            if (!($count_profile > 0)) {
                return redirect('/kids/dashboard')->with('alertMsg', 'First create a profile for your child to continue!')->with('alertType', 'error');
                die();
            }
        }


        if ($blocklist > 0) {
            return redirect('/student/blocklists')->with('alertMsg', 'Unblock "' . $tutor_fname . '" first to visit profile!')->with('alertType', 'success');
            die();
        } else {

            $tutors_activity_time = DB::table('users')->where('id_check', $tutor_id)->value('last_activity');
            $tutors_activity_time = Carbon::parse($tutors_activity_time);
            $updated_time = $tutors_activity_time->addMinutes(15);
            $current_time = Carbon::now();
            $isOnline = $updated_time->gt($current_time);
            if ($isOnline) {
                $activity_status = "online";
            } else {
                $activity_status = "offline";
            }

            return view('userpanel.pages.tutor.public-profile', compact(
                'data',
                'qualification_data',
                'courses_data',
                'all_shedules_data',
                'shedules_data',
                'reviews',
                'all_users',
                'booked_shifts_today_full_data',
                'booked_shifts_today',
                'tutor_id',
                'tutor_fname',
                'tutor_shifts',
                'activity_status',
                'chek_if_fav',
                'all_courses',
                'my_kids_profiles',
            ));
        }
    }






    public function fetchTutorsSchedules($date_value, $tutor_id)
    {
        $particulardate = Carbon::now()->format('m/' . $date_value . '/Y');
        $shifts_data = DB::table('tutor_shifts')->where('tutorid', $tutor_id)->where('shift_date', $particulardate)->orderByDesc('sno')->value('shift_time');

        // $booking_type_data = DB::table('tutor_shifts')->where('tutorid', $tutor_id)->where('shift_date', $particulardate)->orderByDesc('sno')->value('type');

        $response = [
            'shifts_data' => json_decode($shifts_data),
            'booking_type_data' => 'Private',
        ];
        return response()->json($response);
    }



    public function fetchTutorsSpecDayShifts($date_value)
    {
        $carbonDate = Carbon::parse($date_value);
        $formattedDate = $carbonDate->format('m/d/Y');

        $user_serial = Cookie::get('logger_sno');
        $shifts_data = DB::table('tutor_shifts')->where('tutorid', $user_serial)->where('shift_date', $formattedDate)->value('shift_time');
        return json_decode($shifts_data);
    }







    public function ratingPage($tutor_id, $booking_id)
    {
        $reviewer_serial = Cookie::get('logger_sno');

        $user_data = DB::table('users')->where('id_check', $tutor_id)->get();
        $check = DB::table('reviews')->where('review_by', $reviewer_serial)->where('user_id', $tutor_id)->where('booking_id', $booking_id)->count();

        if ($check > 0) {
            $tot_rating =  DB::table('reviews')->where('review_by', $reviewer_serial)->where('user_id', $tutor_id)->where('booking_id', $booking_id)->value('tot_rating');
            $badge_type =  DB::table('reviews')->where('review_by', $reviewer_serial)->where('user_id', $tutor_id)->where('booking_id', $booking_id)->value('badge_type');
            $description = DB::table('reviews')->where('review_by', $reviewer_serial)->where('user_id', $tutor_id)->where('booking_id', $booking_id)->value('feedback');
        } else {
            $tot_rating = '5';
            $badge_type = 'Warm and friendly';
            $description = '';
        }


        return view('userpanel.pages.student.rating', compact('user_data', 'booking_id', 'tot_rating', 'badge_type', 'description'));
    }






    public function studentsFavList()
    {
        $block_added_serial = Cookie::get('logger_sno');
        $users = DB::table('users')->get();
        $favourites = DB::table('favourites')->where('userid', $block_added_serial)->get();
        return view('userpanel.pages.student.favourites', compact('users', 'favourites'));
    }






    public function makeTutorFavourite($tutorid)
    {
        $fav_added_serial = Cookie::get('logger_sno');
        $favlist = DB::table('favourites')->where('userid', $fav_added_serial)->where('favto', $tutorid)->count();
        if ($favlist > 0) {
            $delete = DB::table('favourites')->where('userid', $fav_added_serial)->where('favto', $tutorid)->delete();
            return back()->with('alertMsg', 'Tutor removed from favourite list!')->with('alertType', 'success');
        } else {
            $addfav = DB::table('favourites')->insert([
                'userid' => $fav_added_serial,
                'favto' => $tutorid
            ]);
            return back()->with('alertMsg', 'Tutor added to favourite list!')->with('alertType', 'success');
        }
    }





    public function studentsblockList()
    {
        $block_added_serial = Cookie::get('logger_sno');
        $users = DB::table('users')->get();
        $blocklist = DB::table('blocklist')->where('userid', $block_added_serial)->get();
        return view('userpanel.pages.student.blocklist', compact('users', 'blocklist'));
    }





    public function blockTutor($blocktoid)
    {
        $loggersno = Cookie::get('logger_sno');
        $blocklist = DB::table('blocklist')->where('userid', $loggersno)->where('blockto', $blocktoid)->count();
        if ($blocklist > 0) {
            $delete = DB::table('blocklist')->where('userid', $loggersno)->where('blockto', $blocktoid)->delete();
            return back()->with('alertMsg', 'Tutor unblocked successfully!')->with('alertType', 'success');
        } else {
            $addblock = DB::table('blocklist')->insert([
                'userid' => $loggersno,
                'blockto' => $blocktoid
            ]);
            return redirect('/student/blocklists')->with('alertMsg', 'Tutor blocked successfully!!')->with('alertType', 'success');
        }
    }








    public function fetchSheduleData($shedule_serial)
    {
        $data = DB::table('shedules')->where('sno', $shedule_serial)->get();
        return $data;
    }










    public function bookShedule(Request $request)
    {
        $user_serial = Cookie::get('logger_sno');

        $req_shedule_sno = $request['shedule_sno'];
        $req_duration = $request['duration'];
        $req_lesson_type = $request['lesson_type'];
        $req_shift_time = json_encode($request['shift_time']);
        $shedule_of_user_id = DB::table('shedules')->where('sno', $req_shedule_sno)->value('user_id');


        $alphabets = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ';
        $randomAlphabets = substr(str_shuffle($alphabets), 0, 3);
        $randomNumbers = rand(10000, 99999);
        $booking_unique_id = $randomAlphabets . $randomNumbers;


        $check = DB::table('bookings')->where('shedule_serial', $req_shedule_sno)->count();
        if ($check > 0) {
            $update = DB::table('bookings')->where('shedule_serial', $req_shedule_sno)->update([
                'booker_id' => $user_serial,
                'booking_unique_id' => $booking_unique_id,
                'shedule_of_user_id' => $shedule_of_user_id,
                'duration' => $req_duration,
                'type' => $req_lesson_type,
                'shift_time' => $req_shift_time,
            ]);

            if ($update) {
                return back()->with('alertMsg', 'As you already booked the shedule, we updated it Successfully!')->with('alertType', 'success');
            } else {
                return back()->with('alertMsg', 'Couldn\'t book! Try again!')->with('alertType', 'error');
            }
        } else {
            $book = DB::table('bookings')->insert([
                'booker_id' => $user_serial,
                'booking_unique_id' => $booking_unique_id,
                'shedule_of_user_id' => $shedule_of_user_id,
                'shedule_serial' => $req_shedule_sno,
                'duration' => $req_duration,
                'type' => $req_lesson_type,
                'shift_time' => $req_shift_time,
            ]);

            if ($book) {
                return back()->with('alertMsg', 'Shedule Booked Successfully!')->with('alertType', 'success');
            } else {
                return back()->with('alertMsg', 'Couldn\'t book! Try again!')->with('alertType', 'error');
            }
        }
    }












    public function askNewShedule(Request $request)
    {
        $user_serial = Cookie::get('logger_sno');

        $shedule_of_user_id = $request['tutor_id'];
        $req_duration = $request['duration'];
        $req_notes_for_lesson = $request['notes_for_lesson'];
        $req_shedule_date = $request['shedule_date'];
        $req_available_time = $request['available_time'];
        $req_popup_typo = $request['popup_typo'];
        $req_kids_profile_uid = $request['profile_uid'];
        $req_final_course_sno = $request['course_sno'];
        $todayDate = Carbon::now()->format('Y-m-d');

        $carbonDate = Carbon::parse($req_shedule_date);
        $formattedDate = $carbonDate->format('Y-m-d');


        if (!($carbonDate >= $todayDate)) {
            return back()->with('alertMsg', 'Book a lesson for today or for future time!')->with('alertType', 'error');
            die();
        } else {




            $alphabets = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ';
            $randomAlphabets = substr(str_shuffle($alphabets), 0, 3);
            $randomNumbers = rand(10000, 99999);
            $booking_unique_id = $randomAlphabets . $randomNumbers;


            // if ($req_popup_typo == 'Private') {
            //     return 'private, cut/reserve one schedule booking facility';
            // }

            $tutor_fname = DB::table('users')->where('id_check', $shedule_of_user_id)->value('fname');
            $count_bookings = DB::table('asking_shedules')->where('shedule_asking_to', $shedule_of_user_id)->where('shift_time', $req_available_time)->where('asking_date', $formattedDate)->count();

            if ($req_popup_typo == 'Private' && ($count_bookings > 1)) {
                return back()->with('alertMsg', 'This Private shift at "Date: ' .
                    $formattedDate . ' Shift Time: ' . $req_available_time . ' of Tutor: ' . $tutor_fname . '" is reserved. Try another tutor!')->with('alertType', 'error');
                die();
            }

            if ($req_popup_typo == 'Group' && ($count_bookings > 3)) {
                return back()->with('alertMsg', 'This Group shift at "Date: ' .
                    $formattedDate . ' Shift Time: ' . $req_available_time . ' of Tutor: ' . $tutor_fname . '" is completely reserved. Try another tutor!')->with('alertType', 'error');
                die();
            }



            $check_reserve = DB::table('asking_shedules')->where('requested_by_id', $user_serial)
                ->where('shedule_asking_to', $shedule_of_user_id)->where('shift_time', $req_available_time)->where('asking_date', $formattedDate)->count();
            if ($check_reserve > 0) {
                $update_bookings = DB::table('asking_shedules')->where('requested_by_id', $user_serial)
                    ->where('shedule_asking_to', $shedule_of_user_id)->where('shift_time', $req_available_time)->where('asking_date', $formattedDate)->update([
                        'kids_profile_uid' => $req_kids_profile_uid,
                        'duration' => $req_duration,
                        'notes' => $req_notes_for_lesson,
                        'shift_time' => $req_available_time,
                        'course_serial' => $req_final_course_sno,
                        'type' => $req_popup_typo,
                        'updated_at' => $formattedDate,
                    ]);

                $prev_booking_id = DB::table('asking_shedules')->where('requested_by_id', $user_serial)
                    ->where('shedule_asking_to', $shedule_of_user_id)->where('shift_time', $req_available_time)->where('asking_date', $formattedDate)->value('shedule_unique_id');


                if ($update_bookings) {
                    DB::table('notifications')->insert([
                        'userid' => $user_serial,
                        'type' => 'shift',
                        'message' => 'Schedule Booking Updated Successfully!',
                    ]);

                    DB::table('notifications')->insert([
                        'userid' => $shedule_of_user_id,
                        'type' => 'shift',
                        'message' => $req_popup_typo . ' schedule UID: ' . $prev_booking_id . ' is updated to ' . $formattedDate . ' for the shift at: ' . $req_available_time,
                    ]);
                    return back()->with('alertMsg', 'Schedule Booking Updated Successfully!')->with('alertType', 'success');
                } else {
                    return back()->with('alertMsg', 'Couldn\'t Request! Try again later!')->with('alertType', 'error');
                }
            } else {

                $already_one_booked = DB::table('asking_shedules')
                    ->where('shedule_asking_to', $shedule_of_user_id)->where('shift_time', $req_available_time)->where('asking_date', $formattedDate)->count();
                if ($already_one_booked) {
                    $booking_unique_id = DB::table('asking_shedules')
                        ->where('shedule_asking_to', $shedule_of_user_id)->where('shift_time', $req_available_time)->where('asking_date', $formattedDate)
                        ->orderByDesc('sno')->limit(1)->value('shedule_unique_id');
                }

                $book = DB::table('asking_shedules')->insert([
                    'requested_by_id' => $user_serial,
                    'shedule_unique_id' => $booking_unique_id,
                    'shedule_asking_to' => $shedule_of_user_id,
                    'kids_profile_uid' => $req_kids_profile_uid,
                    'duration' => $req_duration,
                    'notes' => $req_notes_for_lesson,
                    'shift_time' => $req_available_time,
                    'course_serial' => $req_final_course_sno,
                    'asking_date' => $formattedDate,
                    'type' => $req_popup_typo,
                ]);
                if ($book) {
                    DB::table('notifications')->insert([
                        'userid' => $user_serial,
                        'type' => 'shift',
                        'message' => 'Schedule Booked Successfully!',
                    ]);
                    DB::table('notifications')->insert([
                        'userid' => $shedule_of_user_id,
                        'type' => 'shift',
                        'message' => 'Someone booked a ' . $req_popup_typo . ' schedule on ' . $formattedDate . ' for the shift at: ' . $req_available_time . ' | Schedule UID: ' . $booking_unique_id,
                    ]);
                    return back()->with('alertMsg', 'Schedule Booked Successfully!')->with('alertType', 'success');
                } else {
                    return back()->with('alertMsg', 'Couldn\'t Request! Try again later!')->with('alertType', 'error');
                }
            }
        }



        // send email to user and tutor too also notification.

    }









    public function viewcoursePage()
    {
        $data = [];
        return view('userpanel.pages.tutor.view-course', compact('data'));
    }

    public function walletPage()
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


            // return 'This: ' . $this_monday . ' Next: ' . $next_monday;

            return view('userpanel.pages.wallet', compact(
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
                'billing_all_history'
            ));
        } else {
            return redirect('/sign-in')->with('alertMsg', 'Login First To Continue!')->with('alertType', 'danger');
        }
    }







    public function withdrawMoney()
    {
        $user_serial = Cookie::get('logger_sno');
        $user_type = Cookie::get('logger_type');
        $currentMonth = Carbon::now()->month;
        $currentYear = Carbon::now()->year;
        $data_month = DB::table('payments')->where('subscriber_id', $user_serial)->whereMonth('created_at', $currentMonth)->orderByDesc('id')->get();
        $data_year = DB::table('payments')->where('subscriber_id', $user_serial)->whereYear('created_at', $currentYear)->orderByDesc('id')->get();
        $data = DB::table('payments')->where('subscriber_id', $user_serial)->orderByDesc('id')->get();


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

            $tot_amount = ($tot_meeting_time * $per_class_amount);
            $waiting_balance = ($this_week_meeting_time * $per_class_amount);
            $available_balance = ($available_withdraw_time * $per_class_amount);


            // send to this users paypal account this $available_balance balance to withdraw! 


            $update = DB::table('bookings')
                ->where('shedule_of_user_id', $user_serial)
                ->where('start_time', '<', $this_monday)
                ->update([
                    'withdrawn' => 'yes'
                ]);


            $currency = DB::table('siteinfos')->where('id', 1)->value('PAYPAL_CURRENCY');
            $insert = DB::table('withdraw_amounts')->insert([
                'user_id' => $user_serial,
                'amount' => $available_balance,
                'total_earning' => $tot_amount,
                'currency' => $currency,
            ]);

            $update_tot_earning = DB::table('withdraw_amounts')->where('user_id', $user_serial)->update(['total_earning' => $tot_amount]);

            return back()->with('alertMsg', 'Your money withdraw request is successful! Payment will be added to your account soon!...')->with('alertType', 'success');
        } else {
            $tot_amount = 0;
            $waiting_balance = 0;
            $available_balance = 0;
        }
    }







    public function checkPaypalUserName($passedValuie)
    {
        $check = DB::table('users')->where('paypal_username', $passedValuie)->count();
        return $check;
    }



    public function checkPaypalEmail($paypal_email)
    {
        $check = DB::table('users')->where('paypal_email', $paypal_email)->count();
        return $check;
    }












    public function alertnoticePage()
    {
        $data = [];
        return view('userpanel.pages.student.alert-notice', compact('data'));
    }

    public function tutorsCallhistoryPage()
    {
        $data = [];
        return view('userpanel.pages.student.call-history', compact('data'));
    }

    public function studentsNotificationPage()
    {
        $data = [];
        return view('userpanel.pages.student.notification', compact('data'));
    }

    public function studentprivatecallhistoryPage()
    {
        $data = [];
        return view('userpanel.pages.student.private-call-history', compact('data'));
    }






    public function studentpublicprofilePage()
    {
        $data = [];
        return view('userpanel.pages.student.public-profile', compact('data'));
    }

    public function studentratingPage()
    {
        $data = [];
        return view('userpanel.pages.student.rating', compact('data'));
    }

    public function studentscheduletutorsPage()
    {
        $data = [];
        return view('userpanel.pages.student.schedule-tutors', compact('data'));
    }

    public function studentsettingPage()
    {
        $data = [];
        return view('userpanel.pages.student.setting', compact('data'));
    }

    public function studentwalletPage()
    {
        $data = [];
        return view('userpanel.pages.student.wallet', compact('data'));
    }
















    public function kidsPublicProfilePage()
    {
        $data = [];
        return view('userpanel.pages.kids.public-profile', compact('data'));
    }









    public function signinPage()
    {
        $data = [];
        return view('userpanel.pages.auths.sign-in', compact('data'));
    }

    public function signupkidsPage()
    {
        $data = [];
        return view('userpanel.pages.auths.sign-up-kids', compact('data'));
    }

    public function signupstudentPage()
    {
        $data = [];
        return view('userpanel.pages.auths.sign-up-student', compact('data'));
    }

    public function signuptutorPage()
    {
        $data = [];
        return view('userpanel.pages.auths.sign-up-tutor', compact('data'));
    }

    public function studentstepPage()
    {
        $data = [];
        return view('userpanel.pages.auths.student-step', compact('data'));
    }

    public function talktotutorPage()
    {
        $data = [];
        return view('userpanel.pages.auths.talk-to-tutor', compact('data'));
    }

    public function tutorstepPage()
    {
        $data = [];
        return view('userpanel.pages.auths.tutor-step', compact('data'));
    }
















    public function faqsShowingPage()
    {
        $all_faqs = DB::table('faqs')->orderByDesc('sno')->get();
        return view('userpanel.pages.faqs_page', compact('all_faqs'));
    }












    //
}
