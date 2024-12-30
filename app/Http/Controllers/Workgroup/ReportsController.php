<?php

namespace App\Http\Controllers\Workgroup;

use App\Http\Controllers\Controller;
use App\Models\IncomingPensioners;
use App\Models\PersonalInformation;

class ReportsController extends Controller
{
    /**
     * allPensioners
     *
     * @return void
     */
    public function allPensioners($workgroup)
    {
        $pensioners = PersonalInformation::where("capture_status", "completed")->get();
        return view("workgroup.reports.all_pensioners", compact("pensioners"));
    }

    /**
     * capturedPensioners
     *
     * @return void
     */
    public function capturedPensioners($workgroup)
    {
        $pensioners = PersonalInformation::where("capture_status", "completed")->get();
        return view("workgroup.reports.captured_pensioners", compact("pensioners"));
    }

    /**
     * uncapturedPensioners
     *
     * @param mixed workgroup
     *
     * @return void
     */
    public function uncapturedPensioners($workgroup)
    {
        $pensioners = IncomingPensioners::withTrashed()->where("capture_status", "pending")->get();
        return view("workgroup.reports.uncaptured_pensioners", compact("pensioners"));
    }
}
