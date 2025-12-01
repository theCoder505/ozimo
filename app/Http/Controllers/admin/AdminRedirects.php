<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Redirect;

class AdminRedirects extends Controller
{


    public function showDashBoard()
    {
        $tot_users = DB::table('users')->count();
        $tot_shedules = DB::table('shedules')->count();
        $pending_schedules = DB::table('asking_shedules')->count();
        $tot_bookings = DB::table('bookings')->count();
        $tot_courses = DB::table('courses')->count();
        $tot_reviews = DB::table('reviews')->count();

        return view('admin.adminpages.home', compact('tot_users', 'tot_shedules', 'pending_schedules', 'tot_courses', 'tot_reviews', 'tot_bookings'));
    }








    public function siteinfosManagement()
    {
        $siteinfosrmation = DB::table('siteinfoss')->where('id', 1)->get();
        return view('admin.adminpages.siteinfos', compact('siteinfosrmation'));
    }










    public function mailChangeManagement()
    {
        return view('admin.change.mailchange');
    }








    public function passChangeManagement()
    {
        return view('admin.change.passchange');
    }















    public function managePages()
    {
        $publications_data = DB::table('pagedata')->where('type', 'publications')->value('content');
        return view('admin.adminpages.manage_pages', compact('publications_data'));
    }









    public function manageFaqs()
    {
        $allfaqs = DB::table('faqs')->orderByDesc('sno')->get();
        return view('admin.adminpages.manage_faqs', compact('allfaqs'));
    }







    public function managereviews()
    {
        $all_testimonials = DB::table('testimonials')->orderByDesc('sno')->get();
        return view('admin.adminpages.manage_testimonials', compact('all_testimonials'));
    }




    public function publishReviews($item_sno)
    {
        $update = DB::table('testimonials')->where('sno', $item_sno)->update([
            'status' => 1,
        ]);
        return Redirect::back()->with('alertMsg', 'Testimonial staus changed successfully!!')->with('type', 'alert-success');
    }



    public function unPublishReviews($item_sno)
    {
        $update = DB::table('testimonials')->where('sno', $item_sno)->update([
            'status' => 0,
        ]);
        return Redirect::back()->with('alertMsg', 'Testimonial staus changed successfully!!')->with('type', 'alert-success');
    }






    public function managePricings()
    {
        // $allfaqs = DB::table('faqs')->orderByDesc('sno')->get();
        $monthly_mints_30_packages = DB::table('pricing_packages')->where('pacakage_type', 'monthly')->where('package_name', '30mints')->get();
        $monthly_mints_30_packages_details = DB::table('pricing_packages')->where('pacakage_type', 'monthly')->where('package_name', '30mints')->limit(1)->get();
        $quarterly_mints_30_packages = DB::table('pricing_packages')->where('pacakage_type', 'quarterly')->where('package_name', '30mints')->get();
        $quarterly_mints_30_packages_details = DB::table('pricing_packages')->where('pacakage_type', 'quarterly')->where('package_name', '30mints')->limit(1)->get();
        $yearly_mints_30_packages = DB::table('pricing_packages')->where('pacakage_type', 'yearly')->where('package_name', '30mints')->get();
        $yearly_mints_30_packages_details = DB::table('pricing_packages')->where('pacakage_type', 'yearly')->where('package_name', '30mints')->limit(1)->get();

        $monthly_1hrs_packages = DB::table('pricing_packages')->where('pacakage_type', 'monthly')->where('package_name', '1hrs')->get();
        $monthly_1hrs_packages_details = DB::table('pricing_packages')->where('pacakage_type', 'monthly')->where('package_name', '1hrs')->limit(1)->get();
        $quarterly_1hrs_packages = DB::table('pricing_packages')->where('pacakage_type', 'quarterly')->where('package_name', '1hrs')->get();
        $quarterly_1hrs_packages_details = DB::table('pricing_packages')->where('pacakage_type', 'quarterly')->where('package_name', '1hrs')->limit(1)->get();
        $yearly_1hrs_packages = DB::table('pricing_packages')->where('pacakage_type', 'yearly')->where('package_name', '1hrs')->get();
        $yearly_1hrs_packages_details = DB::table('pricing_packages')->where('pacakage_type', 'yearly')->where('package_name', '1hrs')->limit(1)->get();

        $monthly_1AndHalfhrs_packages = DB::table('pricing_packages')->where('pacakage_type', 'monthly')->where('package_name', '1.5hrs')->get();
        $monthly_1AndHalfhrs_packages_details = DB::table('pricing_packages')->where('pacakage_type', 'monthly')->where('package_name', '1.5hrs')->limit(1)->get();
        $quarterly_1AndHalfhrs_packages = DB::table('pricing_packages')->where('pacakage_type', 'quarterly')->where('package_name', '1.5hrs')->get();
        $quarterly_1AndHalfhrs_packages_details = DB::table('pricing_packages')->where('pacakage_type', 'quarterly')->where('package_name', '1.5hrs')->limit(1)->get();
        $yearly_1AndHalfhrs_packages = DB::table('pricing_packages')->where('pacakage_type', 'yearly')->where('package_name', '1.5hrs')->get();
        $yearly_1AndHalfhrs_packages_details = DB::table('pricing_packages')->where('pacakage_type', 'yearly')->where('package_name', '1.5hrs')->limit(1)->get();

        $monthly_2hrs_packages = DB::table('pricing_packages')->where('pacakage_type', 'monthly')->where('package_name', '2hrs')->get();
        $monthly_2hrs_packages_details = DB::table('pricing_packages')->where('pacakage_type', 'monthly')->where('package_name', '2hrs')->limit(1)->get();
        $quarterly_2hrs_packages = DB::table('pricing_packages')->where('pacakage_type', 'quarterly')->where('package_name', '2hrs')->get();
        $quarterly_2hrs_packages_details = DB::table('pricing_packages')->where('pacakage_type', 'quarterly')->where('package_name', '2hrs')->limit(1)->get();
        $yearly_2hrs_packages = DB::table('pricing_packages')->where('pacakage_type', 'yearly')->where('package_name', '2hrs')->get();
        $yearly_2hrs_packages_details = DB::table('pricing_packages')->where('pacakage_type', 'yearly')->where('package_name', '2hrs')->limit(1)->get();

        $monthly_5hrs_packages = DB::table('pricing_packages')->where('pacakage_type', 'monthly')->where('package_name', '5hrs')->get();
        $monthly_5hrs_packages_details = DB::table('pricing_packages')->where('pacakage_type', 'monthly')->where('package_name', '5hrs')->limit(1)->get();
        $quarterly_5hrs_packages = DB::table('pricing_packages')->where('pacakage_type', 'quarterly')->where('package_name', '5hrs')->get();
        $quarterly_5hrs_packages_details = DB::table('pricing_packages')->where('pacakage_type', 'quarterly')->where('package_name', '5hrs')->limit(1)->get();
        $yearly_5hrs_packages = DB::table('pricing_packages')->where('pacakage_type', 'yearly')->where('package_name', '5hrs')->get();
        $yearly_5hrs_packages_details = DB::table('pricing_packages')->where('pacakage_type', 'yearly')->where('package_name', '5hrs')->limit(1)->get();


        $packages_1hrs = DB::table('pricing_packages')->where('package_name', '1hrs')->get();
        $packages_1hrs_details = DB::table('pricing_packages')->where('package_name', '1hrs')->limit(1)->get();
        $packages_1hrs = DB::table('pricing_packages')->where('package_name', '1hrs')->get();
        $packages_1hrs_details = DB::table('pricing_packages')->where('package_name', '1hrs')->limit(1)->get();




        return view('admin.adminpages.manage_pricings', compact(
            // 'allfaqs',
            'monthly_mints_30_packages',
            'monthly_mints_30_packages_details',
            'quarterly_mints_30_packages',
            'quarterly_mints_30_packages_details',
            'yearly_mints_30_packages',
            'yearly_mints_30_packages_details',

            'monthly_1hrs_packages',
            'monthly_1hrs_packages_details',
            'quarterly_1hrs_packages',
            'quarterly_1hrs_packages_details',
            'yearly_1hrs_packages',
            'yearly_1hrs_packages_details',

            'monthly_1AndHalfhrs_packages',
            'monthly_1AndHalfhrs_packages_details',
            'quarterly_1AndHalfhrs_packages',
            'quarterly_1AndHalfhrs_packages_details',
            'yearly_1AndHalfhrs_packages',
            'yearly_1AndHalfhrs_packages_details',

            'monthly_2hrs_packages',
            'monthly_2hrs_packages_details',
            'quarterly_2hrs_packages',
            'quarterly_2hrs_packages_details',
            'yearly_2hrs_packages',
            'yearly_2hrs_packages_details',

            'monthly_5hrs_packages',
            'monthly_5hrs_packages_details',
            'quarterly_5hrs_packages',
            'quarterly_5hrs_packages_details',
            'yearly_5hrs_packages',
            'yearly_5hrs_packages_details',
        ));
    }























    public function addNewPackage(Request $request)
    {
        $req_package_type = $request['package_type'];
        $req_package_name = $request['package_name'];
        $req_amount = $request['amount'];
        $req_desc = $request['desc'];

        $serviceTexts = $request->input('service_text', []);
        $serviceOptions = $request->input('service_option', []);
        $totalServices = count($serviceTexts);

        for ($i = 0; $i < $totalServices; $i++) {
            $serviceText = $serviceTexts[$i];
            $serviceOption = $serviceOptions[$i];

            DB::table('pricing_packages')->insert([
                'pacakage_type' => $req_package_type,
                'package_name' => $req_package_name,
                'package_amount' => $req_amount,
                'package_description' => $req_desc,
                'service_text' => $serviceText,
                'availibility' => $serviceOption,
            ]);
        }

        return Redirect::back()->with('alertMsg', 'Package added successfully!!')->with('type', 'alert-success');
    }












    public function updatePackage(Request $request)
    {
        $req_pacakage_type = $request['pacakage_type'];
        $req_package_name = $request['package_name'];
        $req_amount = $request['amount'];
        $req_desc = $request['desc'];

        $serviceTexts = $request->input('service_text', []);
        $serviceOptions = $request->input('service_option', []);
        $req_service_id = $request->input('service_id', []);
        $totalServices = count($serviceTexts);

        for ($i = 0; $i < $totalServices; $i++) {
            $serviceText = $serviceTexts[$i];
            $serviceOption = $serviceOptions[$i];
            $service_serial = $req_service_id[$i];

            $check = DB::table('pricing_packages')->where('sno', $service_serial)->count();
            if ($check > 0) {
                DB::table('pricing_packages')->where('sno', $service_serial)->update([
                    'pacakage_type' => $req_pacakage_type,
                    'package_name' => $req_package_name,
                    'package_amount' => $req_amount,
                    'package_description' => $req_desc,
                    'service_text' => $serviceText,
                    'availibility' => $serviceOption,
                ]);

                DB::table('pricing_packages')->where('package_name', $req_package_name)->where('pacakage_type', $req_pacakage_type)->update([
                    'package_amount' => $req_amount,
                    'package_description' => $req_desc,
                ]);
            } else {
                DB::table('pricing_packages')->insert([
                    'pacakage_type' => $req_pacakage_type,
                    'package_name' => $req_package_name,
                    'package_amount' => $req_amount,
                    'package_description' => $req_desc,
                    'service_text' => $serviceText,
                    'availibility' => $serviceOption,
                ]);

                DB::table('pricing_packages')->where('package_name', $req_package_name)->where('pacakage_type', $req_pacakage_type)->update([
                    'pacakage_type' => $req_pacakage_type,
                    'package_name' => $req_package_name,
                    'package_amount' => $req_amount,
                    'package_description' => $req_desc,
                ]);
            }
        }

        return Redirect::back()->with('alertMsg', 'Changes updated successfully!!')->with('type', 'alert-success');
    }



















    public function updateweeklyPackage(Request $request)
    {
        $req_package_type = 'weekly';
        $req_package_name = $request['package_name'];
        $req_amount = $request['amount'];
        $req_desc = $request['desc'];

        $serviceTexts = $request->input('service_text', []);
        $serviceOptions = $request->input('service_option', []);
        $req_service_id = $request->input('service_id', []);
        $totalServices = count($serviceTexts);

        for ($i = 0; $i < $totalServices; $i++) {
            $serviceText = $serviceTexts[$i];
            $serviceOption = $serviceOptions[$i];
            $service_serial = $req_service_id[$i];

            $check = DB::table('pricing_packages')->where('sno', $service_serial)->count();
            if ($check > 0) {
                DB::table('pricing_packages')->where('sno', $service_serial)->update([
                    'pacakage_type' => $req_package_type,
                    'package_name' => $req_package_name,
                    'package_amount' => $req_amount,
                    'package_description' => $req_desc,
                    'service_text' => $serviceText,
                    'availibility' => $serviceOption,
                ]);

                DB::table('pricing_packages')->where('pacakage_type', 'weekly')->update([
                    'pacakage_type' => $req_package_type,
                    'package_name' => $req_package_name,
                    'package_amount' => $req_amount,
                    'package_description' => $req_desc,
                ]);
            } else {
                DB::table('pricing_packages')->insert([
                    'pacakage_type' => $req_package_type,
                    'package_name' => $req_package_name,
                    'package_amount' => $req_amount,
                    'package_description' => $req_desc,
                    'service_text' => $serviceText,
                    'availibility' => $serviceOption,
                ]);

                DB::table('pricing_packages')->where('pacakage_type', 'weekly')->update([
                    'pacakage_type' => $req_package_type,
                    'package_name' => $req_package_name,
                    'package_amount' => $req_amount,
                    'package_description' => $req_desc,
                ]);
            }
        }

        return Redirect::back()->with('alertMsg', 'Changes updated successfully!!')->with('type', 'alert-success');
    }











    public function updatemonthlyPackage(Request $request)
    {
        $req_package_type = 'monthly';
        $req_package_name = $request['package_name'];
        $req_amount = $request['amount'];
        $req_desc = $request['desc'];

        $serviceTexts = $request->input('service_text', []);
        $serviceOptions = $request->input('service_option', []);
        $req_service_id = $request->input('service_id', []);
        $totalServices = count($serviceTexts);

        for ($i = 0; $i < $totalServices; $i++) {
            $serviceText = $serviceTexts[$i];
            $serviceOption = $serviceOptions[$i];
            $service_serial = $req_service_id[$i];

            $check = DB::table('pricing_packages')->where('sno', $service_serial)->count();
            if ($check > 0) {
                DB::table('pricing_packages')->where('sno', $service_serial)->update([
                    'pacakage_type' => $req_package_type,
                    'package_name' => $req_package_name,
                    'package_amount' => $req_amount,
                    'package_description' => $req_desc,
                    'service_text' => $serviceText,
                    'availibility' => $serviceOption,
                ]);

                DB::table('pricing_packages')->where('pacakage_type', 'monthly')->update([
                    'pacakage_type' => $req_package_type,
                    'package_name' => $req_package_name,
                    'package_amount' => $req_amount,
                    'package_description' => $req_desc,
                ]);
            } else {
                DB::table('pricing_packages')->insert([
                    'pacakage_type' => $req_package_type,
                    'package_name' => $req_package_name,
                    'package_amount' => $req_amount,
                    'package_description' => $req_desc,
                    'service_text' => $serviceText,
                    'availibility' => $serviceOption,
                ]);

                DB::table('pricing_packages')->where('pacakage_type', 'monthly')->update([
                    'pacakage_type' => $req_package_type,
                    'package_name' => $req_package_name,
                    'package_amount' => $req_amount,
                    'package_description' => $req_desc,
                ]);
            }
        }

        return Redirect::back()->with('alertMsg', 'Changes updated successfully!!')->with('type', 'alert-success');
    }











    public function updateyearlyPackage(Request $request)
    {
        $req_package_type = 'yearly';
        $req_package_name = $request['package_name'];
        $req_amount = $request['amount'];
        $req_desc = $request['desc'];

        $serviceTexts = $request->input('service_text', []);
        $serviceOptions = $request->input('service_option', []);
        $req_service_id = $request->input('service_id', []);
        $totalServices = count($serviceTexts);

        for ($i = 0; $i < $totalServices; $i++) {
            $serviceText = $serviceTexts[$i];
            $serviceOption = $serviceOptions[$i];
            $service_serial = $req_service_id[$i];

            $check = DB::table('pricing_packages')->where('sno', $service_serial)->count();
            if ($check > 0) {
                DB::table('pricing_packages')->where('sno', $service_serial)->update([
                    'pacakage_type' => $req_package_type,
                    'package_name' => $req_package_name,
                    'package_amount' => $req_amount,
                    'package_description' => $req_desc,
                    'service_text' => $serviceText,
                    'availibility' => $serviceOption,
                ]);

                DB::table('pricing_packages')->where('pacakage_type', 'yearly')->update([
                    'pacakage_type' => $req_package_type,
                    'package_name' => $req_package_name,
                    'package_amount' => $req_amount,
                    'package_description' => $req_desc,
                ]);
            } else {
                DB::table('pricing_packages')->insert([
                    'pacakage_type' => $req_package_type,
                    'package_name' => $req_package_name,
                    'package_amount' => $req_amount,
                    'package_description' => $req_desc,
                    'service_text' => $serviceText,
                    'availibility' => $serviceOption,
                ]);

                DB::table('pricing_packages')->where('pacakage_type', 'yearly')->update([
                    'pacakage_type' => $req_package_type,
                    'package_name' => $req_package_name,
                    'package_amount' => $req_amount,
                    'package_description' => $req_desc,
                ]);
            }
        }

        return Redirect::back()->with('alertMsg', 'Changes updated successfully!!')->with('type', 'alert-success');
    }















    public function DeletePackageService($deletingid)
    {
        DB::table('pricing_packages')->where('sno', $deletingid)->delete();
        return Redirect::back()->with('alertMsg', 'Deleted successfully!!')->with('type', 'alert-success');
    }






    public function manageCollaborators()
    {
        $all_collaborators = DB::table('collaborators')->orderByDesc('sno')->get();
        return view('admin.adminpages.collaborators', compact('all_collaborators'));
    }







    public function manageImageToGallery()
    {
        $full_gallery = DB::table('gallery')->orderByDesc('sno')->get();
        return view('admin.adminpages.project_gallery_setup', compact('full_gallery'));
    }






    public function manageServiceGallery()
    {
        $full_gallery = DB::table('service_gallery')->orderByDesc('sno')->get();
        return view('admin.adminpages.our_service_gallery', compact('full_gallery'));
    }

















    public function addNewFaq(Request $request)
    {
        $req_faq_type = $request['faq_type'];
        $req_title = $request['title'];
        $req_faq_answer = $request['faq_answer'];

        $insertFaq = DB::table('faqs')->insert([
            'faq_type' => $req_faq_type,
            'title' => $req_title,
            'answer' => $req_faq_answer,
        ]);

        if ($insertFaq) {
            return Redirect::back()->with('alertMsg', 'FAQ added successfully!!')->with('type', 'alert-success');
        } else {
            return Redirect::back()->with('alertMsg', 'Could not add! Try later.')->with('type', 'alert-danger');
        }
    }













    public function addNewCollaborator(Request $request)
    {
        $req_col_name = $request['col_name'];
        $req_designation = $request['designation'];
        $req_fblink = $request['fblink'];
        $req_twitlink = $request['twitlink'];
        $req_pinlink = $request['pinlink'];
        $req_linkedin_link = $request['linkedin_link'];
        $req_google_link = $request['google_link'];
        $req_about_text = $request['about_text'];


        if ($file = $request->file('image_file')) {
            $image_name = md5(rand(1000, 10000));
            $ext = strtolower($file->getClientOriginalExtension());
            $image_full_name = $image_name . '.' . $ext;
            $upload_path = 'website/colleborator/';
            $logo_image_url = '/website/colleborator/' . $image_full_name;
            $file->move($upload_path, $image_full_name);
        } else {
            $logo_image_url = '';
        }



        $insert = DB::table('collaborators')->insert([
            'col_name' => $req_col_name,
            'designation' => $req_designation,
            'image_file' => $logo_image_url,
            'fblink' => $req_fblink,
            'twitlink' => $req_twitlink,
            'pinlink' => $req_pinlink,
            'linkedin_link' => $req_linkedin_link,
            'google_link' => $req_google_link,
            'about_text' => $req_about_text,
        ]);

        if ($insert) {
            return Redirect::back()->with('alertMsg', 'New collaborator added successfully!!')->with('type', 'alert-success');
        } else {
            return Redirect::back()->with('alertMsg', 'Could not add! Try later.')->with('type', 'alert-danger');
        }
    }
















    public function addNewImageToGallery(Request $request)
    {
        $req_gallery_title = $request['gallery_title'];
        $req_gallery_link = $request['gallery_link'];


        if ($file = $request->file('gallery_image')) {
            $image_name = md5(rand(1000, 10000));
            $ext = strtolower($file->getClientOriginalExtension());
            $image_full_name = $image_name . '.' . $ext;
            $upload_path = 'website/gallery/';
            $logo_image_url = '/website/gallery/' . $image_full_name;
            $file->move($upload_path, $image_full_name);
        } else {
            $logo_image_url = '';
        }


        $insert = DB::table('gallery')->insert([
            'gallery_image' => $logo_image_url,
            'gallery_title' => $req_gallery_title,
            'gallery_link' => $req_gallery_link,
        ]);

        if ($insert) {
            return Redirect::back()->with('alertMsg', 'New image added to gallery successfully!!')->with('type', 'alert-success');
        } else {
            return Redirect::back()->with('alertMsg', 'Could not add! Try later.')->with('type', 'alert-danger');
        }
    }














    public function updateImageToGallery(Request $request)
    {
        $serial = $request['serial'];
        $req_gallery_title = $request['gallery_title'];
        $req_gallery_link = $request['gallery_link'];


        if ($file = $request->file('gallery_image')) {
            $image_name = md5(rand(1000, 10000));
            $ext = strtolower($file->getClientOriginalExtension());
            $image_full_name = $image_name . '.' . $ext;
            $upload_path = 'website/gallery/';
            $logo_image_url = '/website/gallery/' . $image_full_name;
            $file->move($upload_path, $image_full_name);
        } else {
            $logo_image_url = DB::table('gallery')->where('sno', $serial)->value('gallery_image');
        }


        $update = DB::table('gallery')->where('sno', $serial)->update([
            'gallery_image' => $logo_image_url,
            'gallery_title' => $req_gallery_title,
            'gallery_link' => $req_gallery_link,
        ]);

        if ($update) {
            return Redirect::back()->with('alertMsg', 'Updated successfully!!')->with('type', 'alert-success');
        } else {
            return Redirect::back()->with('alertMsg', 'Could not update! Try later.')->with('type', 'alert-danger');
        }
    }













    public function updateServiceGallery(Request $request)
    {
        if ($file = $request->file('image1')) {
            $image_name = md5(rand(1000, 10000));
            $ext = strtolower($file->getClientOriginalExtension());
            $image_full_name = $image_name . '.' . $ext;
            $upload_path = 'website/servicegallery/';
            $req_image_data1 = '/website/servicegallery/' . $image_full_name;
            $file->move($upload_path, $image_full_name);
        } else {
            $req_image_data1 = DB::table('gallery')->where('type', 'image1')->value('image_data');
        }

        if ($file = $request->file('image2')) {
            $image_name = md5(rand(1000, 10000));
            $ext = strtolower($file->getClientOriginalExtension());
            $image_full_name = $image_name . '.' . $ext;
            $upload_path = 'website/servicegallery/';
            $req_image_data2 = '/website/servicegallery/' . $image_full_name;
            $file->move($upload_path, $image_full_name);
        } else {
            $req_image_data2 = DB::table('gallery')->where('type', 'image2')->value('image_data');
        }

        if ($file = $request->file('image3')) {
            $image_name = md5(rand(1000, 10000));
            $ext = strtolower($file->getClientOriginalExtension());
            $image_full_name = $image_name . '.' . $ext;
            $upload_path = 'website/servicegallery/';
            $req_image_data3 = '/' . $image_full_name;
            $file->move($upload_path, $image_full_name);
        } else {
            $req_image_data3 = DB::table('gallery')->where('type', 'image3')->value('image_data');
        }

        if ($file = $request->file('image4')) {
            $image_name = md5(rand(1000, 10000));
            $ext = strtolower($file->getClientOriginalExtension());
            $image_full_name = $image_name . '.' . $ext;
            $upload_path = 'website/servicegallery/';
            $req_image_data4 = '/website/servicegallery/' . $image_full_name;
            $file->move($upload_path, $image_full_name);
        } else {
            $req_image_data4 = DB::table('gallery')->where('type', 'image4')->value('image_data');
        }

        if ($file = $request->file('image5')) {
            $image_name = md5(rand(1000, 10000));
            $ext = strtolower($file->getClientOriginalExtension());
            $image_full_name = $image_name . '.' . $ext;
            $upload_path = 'website/servicegallery/';
            $req_image_data5 = '/website/servicegallery/' . $image_full_name;
            $file->move($upload_path, $image_full_name);
        } else {
            $req_image_data5 = DB::table('gallery')->where('type', 'image5')->value('image_data');
        }

        if ($file = $request->file('image6')) {
            $image_name = md5(rand(1000, 10000));
            $ext = strtolower($file->getClientOriginalExtension());
            $image_full_name = $image_name . '.' . $ext;
            $upload_path = 'website/servicegallery/';
            $req_image_data6 = '/website/servicegallery/' . $image_full_name;
            $file->move($upload_path, $image_full_name);
        } else {
            $req_image_data6 = DB::table('gallery')->where('type', 'image6')->value('image_data');
        }







        $update = DB::table('service_gallery')->where('sno', 1)->update([
            'image1' => $req_image_data1,
            'image2' => $req_image_data2,
            'image3' => $req_image_data3,
            'image4' => $req_image_data4,
            'image5' => $req_image_data5,
            'image6' => $req_image_data6,
        ]);

        if ($update) {
            return Redirect::back()->with('alertMsg', 'Updated successfully!!')->with('type', 'alert-success');
        } else {
            return Redirect::back()->with('alertMsg', 'Could not update! Try later.')->with('type', 'alert-danger');
        }
    }




















    public function updateColleborator(Request $request)
    {
        $serial = $request['serial'];
        $req_col_name = $request['col_name'];
        $req_designation = $request['designation'];
        $req_fblink = $request['fblink'];
        $req_twitlink = $request['twitlink'];
        $req_pinlink = $request['pinlink'];
        $req_linkedin_link = $request['linkedin_link'];
        $req_google_link = $request['google_link'];
        $req_about_text = $request['about_text'];


        if ($file = $request->file('image_file')) {
            $image_name = md5(rand(1000, 10000));
            $ext = strtolower($file->getClientOriginalExtension());
            $image_full_name = $image_name . '.' . $ext;
            $upload_path = 'website/colleborator/';
            $logo_image_url = '/website/colleborator/' . $image_full_name;
            $file->move($upload_path, $image_full_name);
        } else {
            $logo_image_url = DB::table('collaborators')->where('sno', $serial)->value('image_file');
        }



        $insert = DB::table('collaborators')->where('sno', $serial)->update([
            'col_name' => $req_col_name,
            'designation' => $req_designation,
            'image_file' => $logo_image_url,
            'fblink' => $req_fblink,
            'twitlink' => $req_twitlink,
            'pinlink' => $req_pinlink,
            'linkedin_link' => $req_linkedin_link,
            'google_link' => $req_google_link,
            'about_text' => $req_about_text,
        ]);

        if ($insert) {
            return Redirect::back()->with('alertMsg', 'New collaborator added successfully!!')->with('type', 'alert-success');
        } else {
            return Redirect::back()->with('alertMsg', 'Could not add! Try later.')->with('type', 'alert-danger');
        }
    }















    public function updateFaq(Request $request)
    {
        $req_serial = $request['serial'];
        $req_faq_type = $request['faq_type'];
        $req_title = $request['title'];
        $req_faq_answer = $request['faq_answer'];

        $update = DB::table('faqs')->where('sno', $req_serial)->update([
            'faq_type' => $req_faq_type,
            'title' => $req_title,
            'answer' => $req_faq_answer,
        ]);

        if ($update) {
            return Redirect::back()->with('alertMsg', 'FAQ updated successfully!!')->with('type', 'alert-success');
        } else {
            return Redirect::back()->with('alertMsg', 'Could not update! Try later.')->with('type', 'alert-danger');
        }
    }







    public function deletefaq($faq_sno)
    {
        $delete = DB::table('faqs')->where('sno', $faq_sno)->delete();
        if ($delete) {
            return Redirect::back()->with('alertMsg', 'FAQ Deleted successfully!!')->with('type', 'alert-success');
        } else {
            return Redirect::back()->with('alertMsg', 'Could not Delete! Try later.')->with('type', 'alert-danger');
        }
    }









    public function getParticularPages(Request $request)
    {
        $page_type = $request['pageType'];
        $publications_data = DB::table('pagedata')->where('type', $page_type)->value('content');
        return $publications_data;
    }









    public function updatePageData(Request $request)
    {
        $req_select_page = $request['select_page'];
        $req_content = $request['content'];
        $update = DB::table('pagedata')->where('type', $req_select_page)->update(['content' => $req_content]);

        if ($update) {
            return Redirect::back()->with('alertMsg', 'Updated successfully!!')->with('type', 'alert-success');
        } else {
            return Redirect::back()->with('alertMsg', 'Could not update! Try later.')->with('type', 'alert-danger');
        }
    }











    public function showAllReviews()
    {
        $users_data = DB::table('users')->orderByDesc('sno')->get();
        $reviews_data = DB::table('reviews')->orderByDesc('sno')->get();
        return view('admin.adminpages.reviews', compact('users_data', 'reviews_data'));
    }





    public function showAllUsers()
    {
        $users_data = DB::table('users')->orderByDesc('sno')->get();
        $qualifications_data = DB::table('qualifications')->orderByDesc('sno')->get();
        return view('admin.adminpages.allusers', compact('users_data', 'qualifications_data'));
    }




    public function removeUser($user_id)
    {
        $delete = DB::table('users')->where('id_check', $user_id)->delete();
        if ($delete) {
            return Redirect::back()->with('alertMsg', 'User Is Permanantly Removed From The Website!!')->with('type', 'alert-success');
        } else {
            return Redirect::back()->with('alertMsg', 'Could not Remove! Try later.')->with('type', 'alert-danger');
        }
    }


    public function deleteReview($deleting_sno)
    {
        $delete = DB::table('reviews')->where('sno', $deleting_sno)->delete();
        if ($delete) {
            return Redirect::back()->with('alertMsg', 'Review Removed Successfully!!')->with('type', 'alert-success');
        } else {
            return Redirect::back()->with('alertMsg', 'Could not Remove! Try later.')->with('type', 'alert-danger');
        }
    }





    public function showUsersProfileData($user_id)
    {
        $users_data = DB::table('users')->where('id_check', $user_id)->get();
        $qualifications = DB::table('qualifications')->where('user_id', $user_id)->get();
        return response()->json([
            'users_table' => $users_data,
            'qualification_table' => $users_data,
        ]);
    }






    public function updateUserType(Request $request)
    {
        $req_serial = $request['serial'];
        $req_approval_type = $request['approval_type'];
        $update = DB::table('users')->where('id_check', $req_serial)->update(['approval' => $req_approval_type]);
        if ($update) {
            return Redirect::back()->with('alertMsg', 'User approval changed successfully!')->with('type', 'success');
        } else {
            return Redirect::back()->with('alertMsg', 'Could not change! Try later.')->with('type', 'danger');
        }
    }






    public function showAllSchedules()
    {
        $users_data = DB::table('users')->orderByDesc('sno')->get();
        $shedules_data = DB::table('shedules')->orderByDesc('sno')->get();
        return view('admin.adminpages.shedules', compact('users_data', 'shedules_data'));
    }





    public function deleteSchedule($deleting_sno)
    {
        $delete = DB::table('shedules')->where('sno', $deleting_sno)->delete();
        if ($delete) {
            return Redirect::back()->with('alertMsg', 'Schedule Removed Successfully!!')->with('type', 'alert-success');
        } else {
            return Redirect::back()->with('alertMsg', 'Could not Remove! Try later.')->with('type', 'alert-danger');
        }
    }




    public function showAllBookings()
    {
        $users_data = DB::table('users')->orderByDesc('sno')->get();
        $bookings_data = DB::table('bookings')->orderByDesc('sno')->get();
        $per_class_amount = DB::table('siteinfos')->where('id', 1)->value('per_class_amount');
        return view('admin.adminpages.bookings', compact('users_data', 'bookings_data', 'per_class_amount'));
    }





    public function deleteBooking($deleting_sno)
    {
        $delete = DB::table('bookings')->where('sno', $deleting_sno)->delete();
        if ($delete) {
            return Redirect::back()->with('alertMsg', 'Booking Removed Successfully!!')->with('type', 'alert-success');
        } else {
            return Redirect::back()->with('alertMsg', 'Could not Remove! Try later.')->with('type', 'alert-danger');
        }
    }



    public function showAllCourses()
    {
        $users_data = DB::table('users')->orderByDesc('sno')->get();
        $courses_data = DB::table('courses')->orderByDesc('sno')->get();
        return view('admin.adminpages.courses', compact('users_data', 'courses_data'));
    }





    public function deleteCourse($deleting_sno)
    {
        $delete = DB::table('courses')->where('sno', $deleting_sno)->delete();
        if ($delete) {
            return Redirect::back()->with('alertMsg', 'Course Removed Successfully!!')->with('type', 'alert-success');
        } else {
            return Redirect::back()->with('alertMsg', 'Could not Remove! Try later.')->with('type', 'alert-danger');
        }
    }





    public function showPaymentPage()
    {
        $users_data = DB::table('users')->orderByDesc('sno')->get();
        $payments_data = DB::table('payments')->orderByDesc('id')->get();
        $withdraw_requests = DB::table('withdraw_amounts')->orderByDesc('sno')->get();

        $now = Carbon::now();
        $today_income = DB::table('payments')
            ->whereDate('created_at', Carbon::today())
            ->sum('amount');
        $running_month_income = DB::table('payments')
            ->whereYear('created_at', $now->year)
            ->whereMonth('created_at', $now->month)
            ->sum('amount');
        $running_year_income = DB::table('payments')
            ->whereYear('created_at', $now->year)
            ->sum('amount');
        $entire_income = DB::table('payments')->sum('amount');


        $today_withdraw_amounts = DB::table('withdraw_amounts')->where('status', 'released')
            ->whereDate('updated_at', Carbon::today())
            ->sum('amount');
        $running_month_withdraw_amounts = DB::table('withdraw_amounts')->where('status', 'released')
            ->whereYear('updated_at', $now->year)
            ->whereMonth('updated_at', $now->month)
            ->sum('amount');
        $running_year_withdraw_amounts = DB::table('withdraw_amounts')->where('status', 'released')
            ->whereYear('updated_at', $now->year)
            ->sum('amount');
        $entire_withdraw_amounts = DB::table('withdraw_amounts')->where('status', 'released')->sum('amount');


        return view('admin.adminpages.payments', compact(
            'users_data',
            'payments_data',
            'withdraw_requests',

            'today_income',
            'running_month_income',
            'running_year_income',
            'entire_income',

            'today_withdraw_amounts',
            'running_month_withdraw_amounts',
            'running_year_withdraw_amounts',
            'entire_withdraw_amounts',

        ));
    }



    public function releasePayment($releasing_serial)
    {
        $user_id = DB::table('withdraw_amounts')->where('sno', $releasing_serial)->value('user_id');
        $user_paypal_email = DB::table('users')->where('id_check', $user_id)->value('paypal_email');
        $release = DB::table('withdraw_amounts')->where('sno', $releasing_serial)->update([
            'status' => 'released',
            'updated_at' => Carbon::now(),
        ]);


        // send payment through paypal from client_id to $user_paypal_email

        if ($release) {
            return Redirect::back()->with('alertMsg', 'Payment Released Successfully To USERID: ' . $user_id)->with('type', 'alert-success');
        } else {
            return Redirect::back()->with('alertMsg', 'Could not Release! Try later.')->with('type', 'alert-danger');
        }
    }















    public function showFaqPage()
    {
        $all_faqs = DB::table('faqs')->orderByDesc('sno')->get();
        return view('admin.adminpages.faqs', compact('all_faqs'));
    }











    public function addNewFaquestion(Request $request)
    {
        $req_faq_title = $request['faq_title'];
        $req_faq_desc = $request['faq_desc'];
        $insert = DB::table('faqs')->insert([
            'question' => $req_faq_title,
            'answer' => $req_faq_desc,
        ]);
        if ($insert) {
            return Redirect::back()->with('alertMsg', 'Added successfully!')->with('type', 'success');
        } else {
            return Redirect::back()->with('alertMsg', 'Could not add! Try later.')->with('type', 'danger');
        }
    }









    public function updateFaquestion(Request $request)
    {
        $req_serial = $request['faq_serial'];
        $req_faq_title = $request['faq_title'];
        $req_faq_desc = $request['faq_desc'];
        $update = DB::table('faqs')->where('sno', $req_serial)->update([
            'question' => $req_faq_title,
            'answer' => $req_faq_desc,
        ]);
        if ($update) {
            return Redirect::back()->with('alertMsg', 'Updated successfully!')->with('type', 'success');
        } else {
            return Redirect::back()->with('alertMsg', 'Could not update! Try later.')->with('type', 'danger');
        }
    }












    public function removeFaq($faq_serial)
    {
        $update = DB::table('faqs')->where('sno', $faq_serial)->delete();
        if ($update) {
            return Redirect::back()->with('alertMsg', 'Faq updated successfully!')->with('type', 'alert-success');
        } else {
            return Redirect::back()->with('alertMsg', 'Could not update! Try later.')->with('type', 'alert-danger');
        }
    }
    //
}
