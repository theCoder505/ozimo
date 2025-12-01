<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Redirect;
use PhpOffice\PhpPresentation\IOFactory;
use Imagick;


class pptxController extends Controller
{





    public function showPPTXPage()
    {
        $pptx_slides_data = DB::table('pptx_slides')->orderByDesc('sno')->get();
        $all_ppt_categories = DB::table('ppt_categories')->orderByDesc('sno')->get();
        return view('admin.adminpages.powerpointpage', compact('pptx_slides_data', 'all_ppt_categories'));
    }




    public function addNewPptx(Request $request)
    {
        $req_pptx_category = $request['pptx_category'];
        $req_pptx_title = $request['pptx_title'];


        if ($request->hasFile('pptx_slides')) {
            $upload_path = 'website/pptxslides/';
            $ppt_final_images = [];

            foreach ($request->file('pptx_slides') as $file) {
                $file_name = md5(uniqid()) . '.' . $file->getClientOriginalExtension();
                $file->move($upload_path, $file_name);
                $ppt_final_images[] = $upload_path . $file_name;
            }
        }


        $check = DB::table('pptx_slides')->where('ppt_title', $req_pptx_title)->count();
        if ($check > 1) {
            return Redirect::back()->with('alertMsg', 'Already a file exists at same title!')->with('type', 'alert-danger');
        } else {
            $insert = DB::table('pptx_slides')->insert([
                'ppt_category' => $req_pptx_category,
                'ppt_title' => $req_pptx_title,
                'ppt_slide_images' => json_encode($ppt_final_images),
            ]);

            if ($insert) {
                return Redirect::back()->with('alertMsg', 'Powerpoint Added Successfully!!')->with('type', 'alert-success');
            } else {
                return Redirect::back()->with('alertMsg', 'Could not add!')->with('type', 'alert-danger');
            }
        }
    }









    public function UpdateExistingPptx(Request $request)
    {
        $update_serial = $request['pptx_serial'];
        $req_pptx_category = $request['ppt_category'];
        $req_pptx_title = $request['ppt_title'];

        if ($request->hasFile('pptx_slides')) {
            $upload_path = 'website/pptxslides/';
            $ppt_final_images = [];

            foreach ($request->file('pptx_slides') as $file) {
                $file_name = md5(uniqid()) . '.' . $file->getClientOriginalExtension();
                $file->move($upload_path, $file_name);
                $ppt_final_images[] = $upload_path . $file_name;
            }
        }else{
            $ppt_final_images = DB::table('pptx_slides')->where('sno', $update_serial)->value('ppt_slide_images');
        }

        $update = DB::table('pptx_slides')->where('sno', $update_serial)->update([
            'ppt_category' => $req_pptx_category,
            'ppt_title' => $req_pptx_title,
            'ppt_slide_images' => json_encode($ppt_final_images),
        ]);

        if ($update) {
            return Redirect::back()->with('alertMsg', 'Powerpoint Updated Successfully!!')->with('type', 'alert-success');
        } else {
            return Redirect::back()->with('alertMsg', 'Could not update!')->with('type', 'alert-danger');
        }
    }










    public function removePptx($removing_sno)
    {
        $delete = DB::table('pptx_slides')->where('sno', $removing_sno)->delete();
        if ($delete) {
            return Redirect::back()->with('alertMsg', 'Powerpoint Removed Successfully!!')->with('type', 'alert-success');
        } else {
            return Redirect::back()->with('alertMsg', 'Could not Remove! Try later.')->with('type', 'alert-danger');
        }
    }








    public function showPPTData($ppt_serial)
    {
        $data = DB::table('pptx_slides')->where('sno', $ppt_serial)->value('ppt_slide_images');
        return json_decode($data);
    }













    public function addNewPPTCategory(Request $request)
    {
        $category_name = $request['category_name'];
        $check = DB::table('ppt_categories')->where('category_name', $category_name)->count();
        if ($check > 1) {
            return Redirect::back()->with('alertMsg', 'Same Category Exists!')->with('type', 'alert-danger');
        } else {
            $insert = DB::table('ppt_categories')->insert([
                'category_name' => $category_name,
            ]);

            if ($insert) {
                return Redirect::back()->with('alertMsg', 'New Category Added Successfully!!')->with('type', 'alert-success');
            } else {
                return Redirect::back()->with('alertMsg', 'Could not add!')->with('type', 'alert-danger');
            }
        }
    }








    public function updatePPTCategory(Request $request)
    {
        $category_serial = $request['category_serial'];
        $category_name = $request['category_name'];
        $update = DB::table('ppt_categories')->where('sno', $category_serial)->update([
            'category_name' => $category_name,
        ]);
        if ($update) {
            return Redirect::back()->with('alertMsg', 'New Category Updated Successfully!!')->with('type', 'alert-success');
        } else {
            return Redirect::back()->with('alertMsg', 'Could not update!')->with('type', 'alert-danger');
        }
    }











    public function removePPTCategory($serial)
    {
        $delete = DB::table('ppt_categories')->where('sno', $serial)->delete();
        if ($delete) {
            return Redirect::back()->with('alertMsg', 'Category Removed Successfully!!')->with('type', 'alert-success');
        } else {
            return Redirect::back()->with('alertMsg', 'Could not Remove! Try later.')->with('type', 'alert-danger');
        }
    }

    //
}
