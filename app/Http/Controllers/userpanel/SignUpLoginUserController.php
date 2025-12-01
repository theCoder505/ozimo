<?php

namespace App\Http\Controllers\userpanel;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Facades\DB;

class SignUpLoginUserController extends Controller
{





    public function parentSignUpForKids(Request $request)
    {
        $req_email = $request['email'];
        $req_password = bcrypt($request['password']);


        $check_email = DB::table('users')->where('email', $req_email)->count();
        if ($check_email > 0) {
            return back()->with('alertMsg', 'User Already Exists!')->with('alertType', 'error');
        } else {
            $insert = DB::table('users')->insert([
                'user_type' => 'kids',
                'id_check' => rand(11111111, 99999999),
                'email' => $req_email,
                'password' => $req_password
            ]);

            // $trialtype = 'kids';
            // $mints = (60 * 24 * 30);
            // Cookie::queue('trial_email', $req_email, $mints);
            return redirect('/sign-in')->with('alertMsg', 'Signed Up Successfully! Sign In Now!')->with('alertType', 'success');
        }
    }




    public function studentSigningUp(Request $request)
    {
        $req_email = $request['email'];
        $req_password = bcrypt($request['password']);


        $check_email = DB::table('users')->where('email', $req_email)->count();
        if ($check_email > 0) {
            return back()->with('alertMsg', 'User Already Exists!')->with('alertType', 'error');
        } else {
            $insert = DB::table('users')->insert([
                'user_type' => 'student',
                'id_check' => rand(11111111, 99999999),
                'email' => $req_email,
                'password' => $req_password
            ]);

            $trialtype = 'student';
            $mints = (60 * 24 * 30);
            Cookie::queue('trial_email', $req_email, $mints);
            return redirect('/student-step')->with('alertMsg', 'Signed Up Successfully! Fillup All Steps Now!')->with('alertType', 'success');
        }
    }



    public function teacherSigningUp(Request $request)
    {
        $req_email = $request['email'];
        $req_password = bcrypt($request['password']);


        $check_email = DB::table('users')->where('email', $req_email)->count();
        if ($check_email > 0) {
            return back()->with('alertMsg', 'User Already Exists!')->with('alertType', 'error');
        } else {
            $insert = DB::table('users')->insert([
                'user_type' => 'tutor',
                'id_check' => rand(11111111, 99999999),
                'email' => $req_email,
                'password' => $req_password
            ]);



            $trialtype = 'tutor';
            $mints = (60 * 24 * 30);
            Cookie::queue('trial_email', $req_email, $mints);
            return redirect('/tutor-step')->with('alertMsg', 'Signed Up Successfully! Fillup All Steps Now!')->with('alertType', 'success');
        }
    }












    public function studentUpdateSteps(Request $request)
    {
        $trial_email = Cookie::get('trial_email');


        $req_first_name = $request['first_name'];
        $req_last_name = $request['last_name'];
        $req_address1 = $request['address1'];
        $req_address2 = $request['address2'];
        $req_city = $request['city'];
        $req_state_name = $request['state_name'];
        $req_zip_code = $request['zip_code'];
        $req_about = $request['about'];
        $req_lang_level = $request['lang_level'];
        $req_learn_goal = $request['learn_goal'];
        $req_topic = $request['topic'];


        $update = DB::table('users')->where('email', $trial_email)->update([
            'fname' => $req_first_name,
            'lname' => $req_last_name,
            'addr1' => $req_address1,
            'addr2' => $req_address2,
            'city' => $req_city,
            'state' => $req_state_name,
            'zip_code' => $req_zip_code,
            'about' => $req_about,
            'req_lang_level' => $req_lang_level,
            'req_learn_goal' => $req_learn_goal,
            'req_topic' => $req_topic,
        ]);


        $logger_serial = DB::table('users')->where('email', $trial_email)->value('id_check');
        $trialtype = 'student';
        $mints = (60 * 24 * 30);
        Cookie::queue('trial_email', $trial_email, $mints);
        Cookie::queue('logger_email', $trial_email, $mints);
        Cookie::queue('logger_type', $trialtype, $mints);
        Cookie::queue('logger_sno', $logger_serial, $mints);

        if ($update) {
            return redirect('/talk-to-tutor')->with('alertMsg', 'Steps are completed!')->with('alertType', 'success');
        } else {
            return back()->with('alertMsg', 'Could not complete. Try again!')->with('alertType', 'error');
        }
    }













    public function tutorUpdateSteps(Request $request)
    {
        $trial_email = Cookie::get('trial_email');
        $user_sno = DB::table('users')->where('email', $trial_email)->value('id_check');


        $req_first_name = $request['first_name'];
        $req_last_name = $request['last_name'];
        $req_address1 = $request['address1'];
        $req_address2 = $request['address2'];
        $req_city = $request['city'];
        $req_country_name = $request['country_name'];
        $req_zip_code = $request['zip_code'];
        $req_about = $request['about'];
        $req_major = $request['major'];
        $req_uni_name = $request['uni_name'];
        $req_start_year = $request['start_year'];
        $req_end_year = $request['end_year'];
        $req_certificate = $request['certificate'];
        $req_certificate_when = $request['certificate_when'];
        $req_certificate_from = $request['certificate_from'];
        $req_title = $request['title'];
        $req_desc = $request['desc'];

        $req_prev_experience = $request['prev_experience'];
        $req_add_lang_spoken = implode(', ', ($request->input('add_lang_spoken', [])));
        $req_industry_exp = implode(', ', ($request->input('industry_exp', [])));




        if ($request->hasFile('introductory_video')) {
            $file = $request->file('introductory_video');
            $fileName = time() . '_' . $file->getClientOriginalName();
            $file->move('assets/userimages', $fileName);
            $introductory_video_path = '/assets/userimages/' . $fileName;
        }

        if ($request->hasFile('demo_class_video')) {
            $file = $request->file('demo_class_video');
            $fileName = time() . '_' . $file->getClientOriginalName();
            $file->move('assets/userimages', $fileName);
            $demo_class_video_path = '/assets/userimages/' . $fileName;
        }else{
            $demo_class_video_path = '';
        }

        if ($request->hasFile('thumbnail_img')) {
            $file = $request->file('thumbnail_img');
            $fileName = time() . '_' . $file->getClientOriginalName();
            $file->move('assets/userimages', $fileName);
            $thumbnail_img_path = '/assets/userimages/' . $fileName;
        }

        if ($request->hasFile('certificate_file')) {
            $file = $request->file('certificate_file');
            $fileName = time() . '_' . $file->getClientOriginalName();
            $file->move('assets/certificates', $fileName);
            $certificate_path = '/assets/certificates/' . $fileName;
        }




        $update = DB::table('users')->where('email', $trial_email)->update([
            'fname' => $req_first_name,
            'lname' => $req_last_name,
            'addr1' => $req_address1,
            'addr2' => $req_address2,
            'city' => $req_city,
            'state' => $req_country_name,
            'zip_code' => $req_zip_code,
            'about' => $req_about,
            'intro_video' => $introductory_video_path,
            'demo_video' => $demo_class_video_path,
            'thumbnail_image' => $thumbnail_img_path,
            'pdf_file' => $certificate_path, // pdf file is the certificate now!
            'certificate' => $req_certificate,
            'certificate_time' => $req_certificate_when,
            'certificate_from' => $req_certificate_from,
            'course_title' => $req_title,
            'course_desc' => $req_desc,

            'prev_experience' => $req_prev_experience,
            'additional_lang' => $req_add_lang_spoken,
            'industry_experience' => $req_industry_exp,
        ]);

        $insert = DB::table('qualifications')->insert([
            'user_id' => $user_sno,
            'major' => $req_major,
            'university' => $req_uni_name,
            'starting_year' => $req_start_year,
            'ending_year' => $req_end_year,
        ]);


        $logger_serial = DB::table('users')->where('email', $trial_email)->value('id_check');
        $trialtype = 'tutor';
        $mints = (60 * 24 * 30);
        Cookie::queue('trial_email', $trial_email, $mints);
        Cookie::queue('logger_email', $trial_email, $mints);
        Cookie::queue('logger_type', $trialtype, $mints);
        Cookie::queue('logger_sno', $logger_serial, $mints);

        if ($update) {
            return redirect('/tutor/dashboard')->with('alertMsg', 'Steps are completed!')->with('alertType', 'success');
        } else {
            return back()->with('alertMsg', 'Could not complete. Try again!')->with('alertType', 'error');
        }
    }












    public function loginSpecificUser(Request $request)
    {

        $req_email = $request['email'];
        $req_password = $request['password'];
        $check = DB::table('users')->where('email', $req_email)->count();
        if ($check > 0) {
            $fetch_pwd = DB::table('users')->where('email', $req_email)->value('password');
            $user_type = DB::table('users')->where('email', $req_email)->value('user_type');
            $varify = password_verify($req_password, $fetch_pwd);

            if ($varify) {
                $logger_serial = DB::table('users')->where('email', $req_email)->value('id_check');
                $trialtype = DB::table('users')->where('email', $req_email)->value('user_type');
                $mints = (60 * 24 * 30);
                Cookie::queue('trial_email', $req_email, $mints);
                Cookie::queue('logger_email', $req_email, $mints);
                Cookie::queue('logger_type', $trialtype, $mints);
                Cookie::queue('logger_sno', $logger_serial, $mints);

                if ($user_type == 'tutor') {
                    return redirect('/tutor/dashboard')->with('alertMsg', 'LoggedIn Successfully!')->with('alertType', 'success');
                } elseif ($user_type == 'student') {
                    return redirect('/student/profile')->with('alertMsg', 'LoggedIn Successfully!')->with('alertType', 'success');
                } else {
                    return redirect('/kids/dashboard')->with('alertMsg', 'LoggedIn Successfully!')->with('alertType', 'success');
                }
            } else {
                return back()->with('alertMsg', 'Wrong Password. Try correct one!')->with('alertType', 'error');
            }
        } else {
            return back()->with('alertMsg', 'Wrong Email. Try valid one!')->with('alertType', 'error');
        }
    }








    public function logoutUser()
    {
        if ((Cookie::get('trial_email'))) {
            Cookie::queue(Cookie::forget('trial_email'));
        }
        if ((Cookie::get('logger_email'))) {
            Cookie::queue(Cookie::forget('logger_email'));
        }
        if ((Cookie::get('logger_type'))) {
            Cookie::queue(Cookie::forget('logger_type'));
        }
        if ((Cookie::get('logger_sno'))) {
            Cookie::queue(Cookie::forget('logger_sno'));
        }
        return redirect('/sign-in')->with('alertMsg', 'Logged Out Successfully')->with('alertType', 'success');
    }

    //
}
