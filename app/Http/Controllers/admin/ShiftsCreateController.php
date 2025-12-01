<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Redirect;

class ShiftsCreateController extends Controller
{




    public function ShiftsCreatePage()
    {
        $shifts_data = DB::table('shifts')->get();
        return view('admin.adminpages.shifts_pages', compact('shifts_data'));
    }






    public function UploadSpecDayShifts(Request $request)
    {
        $req_date_value = $request['date_value'];
        $req_shift = json_encode($request['shift']);

        $carbonDate = Carbon::createFromFormat('m/d/Y', $req_date_value);
        $formattedDate = $carbonDate->format('jS M Y');

        $check_if_exists = DB::table('shifts')->where('shift_date', $req_date_value)->count();
        if ($check_if_exists > 0) {
            $update = DB::table('shifts')->where('shift_date', $req_date_value)->update([
                'shift_time' => $req_shift,
            ]);
            if ($update) {
                return Redirect::back()->with('alertMsg', 'Shifts been updated for ' . $formattedDate . ' date.')->with('type', 'success');
            } else {
                return Redirect::back()->with('alertMsg', 'Could Not Update Shift!')->with('type', 'danger');
            }
        } else {
            $insert = DB::table('shifts')->insert([
                'shift_time' => $req_shift,
                'shift_date' => $req_date_value,
            ]);
            if ($insert) {
                return Redirect::back()->with('alertMsg', 'Shifts been added for ' . $formattedDate . ' date.')->with('type', 'success');
            } else {
                return Redirect::back()->with('alertMsg', 'Could Not Update Shift!')->with('type', 'danger');
            }
        }
    }
    //
}
