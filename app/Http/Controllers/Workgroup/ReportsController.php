<?php

namespace App\Http\Controllers\Workgroup;

use App\Http\Controllers\Controller;
use App\Models\IncomingPensioners;
use App\Models\Lga;
use App\Models\PersonalInformation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class ReportsController extends Controller
{
    /**
     * allPensioners
     *
     * @return void
     */
    public function allPensioners($workgroup)
    {
        $pensioners = PersonalInformation::where("workgroup_id", $workgroup)->where("capture_status", "completed")->get();
        return view("workgroup.reports.all_pensioners", compact("pensioners"));
    }

    /**
     * capturedPensioners
     *
     * @return void
     */
    public function capturedPensioners($workgroup)
    {
        $pensioners = PersonalInformation::where("workgroup_id", $workgroup)->where("capture_status", "completed")->get();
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
        $pensioners = IncomingPensioners::withTrashed()->where("workgroup_id", $workgroup)->where("capture_status", "pending")->get();
        return view("workgroup.reports.uncaptured_pensioners", compact("pensioners"));
    }

    /**
     * verifiedPensioners
     *
     * @param mixed workgroup
     *
     * @return void
     */
    public function verifiedPensioners($workgroup)
    {
        $pensioners = PersonalInformation::where("workgroup_id", $workgroup)->where("capture_status", "completed")->where("verified", 1)->get();
        return view("workgroup.reports.verified_pensioners", compact("pensioners"));
    }

    /**
     * unverifiedPensioners
     *
     * @param mixed workgroup
     *
     * @return void
     */
    public function unverifiedPensioners($workgroup)
    {
        $pensioners = PersonalInformation::where("workgroup_id", $workgroup)->where("capture_status", "completed")->where("verified", 0)->get();
        return view("workgroup.reports.unverified_pensioners", compact("pensioners"));
    }

    /**
     * pensionerByCategory
     *
     * @param mixed workgroup
     * @param mixed category
     *
     * @return void
     */
    public function pensionerByCategory($workgroup, $category)
    {
        $category = $category == 1 ? "life pensioner" : "deceased";
        $pensioners = PersonalInformation::where("workgroup_id", $workgroup)->where("capture_status", "completed")->where("category", $category)->get();
        return view("workgroup.reports.categorized_pensioners", compact("pensioners", "category"));
    }

    /**
     * pensionerByClassification
     *
     * @param mixed workgroup
     * @param mixed classification
     *
     * @return void
     */
    public function pensionerByClassification($workgroup, $classification)
    {
        $classification = $classification == 1 ? "Local Government Staff" : "Primary School Teacher";
        $pensioners = PersonalInformation::where("workgroup_id", $workgroup)->where("capture_status", "completed")
            ->whereHas('employment', function ($query) use ($classification) {
                $query->where('classification', $classification);
            })->get();
        return view("workgroup.reports.classified_pensioners", compact("pensioners", "classification"));
    }

    /**
     * pensionerByCatPay
     *
     * @param mixed workgroup
     * @param mixed category
     * @param mixed payroll
     *
     * @return void
     */
    public function pensionerByCatPay($workgroup, $category, $payroll)
    {
        $category = $category == 1 ? "life pensioner" : "deceased";
        $payroll = $payroll == 1 ? "on payroll" : "not on payroll";
        $pensioners = PersonalInformation::where("workgroup_id", $workgroup)->where("capture_status", "completed")->where("category", $category)->where("payroll_status", $payroll)->get();
        return view("workgroup.reports.pensioners_by_catpay", compact("pensioners", "category", "payroll"));
    }

    /**
     * pensionerByCatClass
     *
     * @param mixed workgroup
     * @param mixed category
     * @param mixed classification
     *
     * @return void
     */
    public function pensionerByCatClass($workgroup, $category, $classification)
    {
        $category = $category == 1 ? "life pensioner" : "deceased";
        $classification = $classification == 1 ? "Local Government Staff" : "Primary School Teacher";
        $pensioners = PersonalInformation::where("workgroup_id", $workgroup)->where("capture_status", "completed")
            ->where("category", $category)
            ->whereHas('employment', function ($query) use ($classification) {
                $query->where('classification', $classification);
            })->get();
        return view("workgroup.reports.pensioners_by_catclass", compact("pensioners", "category", "classification"));
    }

    /**
     * overPaidPensioners
     *
     * @param mixed workgroup
     *
     * @return void
     */
    public function overPaidPensioners($workgroup)
    {
        $pensioners = PersonalInformation::where("workgroup_id", $workgroup)->where("capture_status", "completed")
            ->whereHas('config', function ($query) {
                $query->where('overpayment', ">", 0);
            })->get();
        return view("workgroup.reports.overpaid_pensioners", compact("pensioners"));
    }

    /**
     * closedFiles
     *
     * @param mixed workgroup
     *
     * @return void
     */
    public function closedFiles($workgroup)
    {
        $pensioners = PersonalInformation::where("workgroup_id", $workgroup)->where("capture_status", "completed")
            ->whereHas('config', function ($query) {
                $query->where('status', "closed");
            })->get();
        return view("workgroup.reports.closed_files", compact("pensioners"));
    }

    /**
     * pensionerByVeriPay
     *
     * @param mixed workgroup
     * @param mixed verification
     * @param mixed payroll
     *
     * @return void
     */
    public function pensionerByVeriPay($workgroup, $verification, $payroll)
    {
        $verStatus = $verification == 1 ? "Verified" : "Unverified";
        $payroll = $payroll == 1 ? "on payroll" : "not on payroll";
        $pensioners = PersonalInformation::where("workgroup_id", $workgroup)->where("capture_status", "completed")
            ->where("verified", $verification)
            ->where("payroll_status", $payroll)
            ->get();
        return view("workgroup.reports.pensioners_by_veripay", compact("pensioners", "verStatus", "payroll"));
    }

    /**
     * pensionerByVeriClass
     *
     * @param mixed workgroup
     * @param mixed verification
     * @param mixed classification
     *
     * @return void
     */
    public function pensionerByVeriClass($workgroup, $verification, $classification)
    {
        $verStatus = $verification == 1 ? "Verified" : "Unverified";
        $classification = $classification == 1 ? "Local Government Staff" : "Primary School Teacher";
        $pensioners = PersonalInformation::where("workgroup_id", $workgroup)->where("capture_status", "completed")
            ->where("verified", $verification)
            ->whereHas('employment', function ($query) use ($classification) {
                $query->where('classification', $classification);
            })->get();
        return view("workgroup.reports.pensioners_by_vericlass", compact("pensioners", "verStatus", "classification"));
    }

    /**
     * pensionerByPayroll
     *
     * @param mixed workgroup
     * @param mixed payroll
     *
     * @return void
     */
    public function pensionerByPayroll($workgroup, $payroll)
    {
        $payroll = $payroll == 1 ? "on payroll" : "not on payroll";
        $pensioners = PersonalInformation::where("workgroup_id", $workgroup)->where("capture_status", "completed")
            ->where("payroll_status", $payroll)
            ->get();
        return view("workgroup.reports.pensioners_by_payroll", compact("pensioners", "payroll"));
    }

    /**
     * pensionerByLgaOrigin
     *
     * @param mixed workgroup
     *
     * @return void
     */
    public function pensionerByLgaOrigin($workgroup)
    {
        $lgas = Lga::all();
        return view("workgroup.reports.pensioners_lga_origin", compact("workgroup", "lgas"));
    }

    public function searchByLgaOrigin(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'lga_origin' => 'required',
            'workgroup_id' => 'required',
        ]);

        if ($validator->fails()) {
            $errors = $validator->errors()->all();
            $errors = implode("<br>", $errors);
            toast($errors, 'error');
            return back();
        }

        return redirect()->route("report.fetchByLgaOrigin", [$request->workgroup_id, $request->lga_origin]);
    }

    /**
     * fetchByLgaOrigin
     *
     * @param mixed workgroup
     * @param mixed lga
     *
     * @return void
     */
    public function fetchByLgaOrigin($workgroup, $lgaOrigin)
    {
        $pensioners = PersonalInformation::where("workgroup_id", $workgroup)->where("capture_status", "completed")
            ->where("lga", $lgaOrigin)
            ->get();
        $lgas = Lga::all();
        return view("workgroup.reports.pensioners_lga_origin", compact("pensioners", "lgaOrigin", "lgas", "workgroup"));
    }

    /**
     * pensionerByLgaRetirement
     *
     * @param mixed workgroup
     *
     * @return void
     */
    public function pensionerByLgaRetirement($workgroup)
    {
        $lgas = Lga::all();
        return view("workgroup.reports.pensioners_lga_retirement", compact("workgroup", "lgas"));
    }

    /**
     * searchByLgaRetirement
     *
     * @param Request request
     *
     * @return void
     */
    public function searchByLgaRetirement(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'lga_retirement' => 'required',
            'workgroup_id' => 'required',
        ]);

        if ($validator->fails()) {
            $errors = $validator->errors()->all();
            $errors = implode("<br>", $errors);
            toast($errors, 'error');
            return back();
        }

        return redirect()->route("report.fetchByLgaRetirement", [$request->workgroup_id, $request->lga_retirement]);
    }

    /**
     * fetchByLgaRetirement
     *
     * @param mixed workgroup
     * @param mixed lgaRetired
     *
     * @return void
     */
    public function fetchByLgaRetirement($workgroup, $lgaRetired)
    {
        $pensioners = PersonalInformation::where("workgroup_id", $workgroup)->where("capture_status", "completed")
            ->whereHas('employment', function ($query) use ($lgaRetired) {
                $query->where('lga_retired', $lgaRetired);
            })->get();
        $lgas = Lga::all();
        return view("workgroup.reports.pensioners_lga_retirement", compact("pensioners", "lgaRetired", "lgas", "workgroup"));
    }

    /**
     * pensionerByGender
     *
     * @param mixed workgroup
     *
     * @return void
     */
    public function pensionerByGender($workgroup)
    {
        return view("workgroup.reports.pensioners_by_gender", compact("workgroup"));
    }

    /**
     * searchByGender
     *
     * @param Request request
     *
     * @return void
     */
    public function searchByGender(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'gender' => 'required',
            'workgroup_id' => 'required',
        ]);

        if ($validator->fails()) {
            $errors = $validator->errors()->all();
            $errors = implode("<br>", $errors);
            toast($errors, 'error');
            return back();
        }

        return redirect()->route("report.fetchByGender", [$request->workgroup_id, $request->gender]);
    }

    /**
     * fetchByGender
     *
     * @param mixed workgroup
     * @param mixed gender
     *
     * @return void
     */
    public function fetchByGender($workgroup, $gender)
    {
        $pensioners = PersonalInformation::where("workgroup_id", $workgroup)->where("capture_status", "completed")
            ->where('gender', $gender)->get();
        return view("workgroup.reports.pensioners_by_gender", compact("pensioners", "gender", "workgroup"));
    }
}
