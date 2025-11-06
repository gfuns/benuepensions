<?php
namespace App\Http\Controllers\Workgroup;

use App\Exports\AllowanceChartExport;
use App\Exports\DeductionChartExport;
use App\Http\Controllers\Controller;
use App\Imports\ExtraAllowanceDataImport;
use App\Imports\ExtraDeductionDataImport;
use App\Models\ExtraAllowances;
use App\Models\ExtradeductionImport;
use App\Models\ExtraDeductions;
use App\Models\ExtrallowanceImport;
use App\Models\PensionInformation;
use App\Models\PersonalInformation;
use App\Models\WorkGroup;
use App\Models\WorkgroupAllowance;
use App\Models\WorkgroupDeduction;
use Auth;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Maatwebsite\Excel\Facades\Excel;

class HRController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function listExtraAllowances($workGroupId)
    {
        $extraAllowances = ExtraAllowances::where("workgroup_id", $workGroupId)->get();
        $trackingcode    = Str::random(6) . "-" . strtotime(now());
        return view("workgroup.hr.extra_allowances", compact("extraAllowances", "trackingcode", "workGroupId"));
    }

    public function downloadAllowanceChart($workGroupId)
    {
        $workgroup = WorkGroup::find($workGroupId)->workgroup;
        $filename  = $workgroup . "_Allowance_Chart_" . strtotime(now()) . ".xlsx";
        return Excel::download(new AllowanceChartExport($workGroupId), $filename);
    }

    public function UploadExtraAllowances(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'workgroup'        => 'required',
            'extra_allowances' => 'required',
            'tracking_code'    => 'required',
        ]);

        if ($validator->fails()) {
            $errors = $validator->errors()->all();
            $errors = implode("<br>", $errors);
            toast($errors, 'error');
            return back();
        }

        try {
            $import = new ExtraAllowanceDataImport($request->workgroup, $request->tracking_code);
            Excel::import($import, $request->file('extra_allowances')->store('extra_allowances'));

            $error = $import->getError();

            if (isset($error)) {
                toast($error, 'error');
                return back();
            }

            return redirect()->route("wg.screenExtraAllowanceUpload", [$request->workgroup, $request->tracking_code]);

        } catch (\Exception $e) {
            toast($e->getMessage(), 'error');
            return back();
        }
    }

    public function screenExtraAllowanceUpload($workgroupId, $trackingCode)
    {

        $extraAllowances = ExtrallowanceImport::where("tracking_code", $trackingCode)->where("imported", 0)->get();

        foreach ($extraAllowances as $ea) {
            $pensioner = PersonalInformation::where("file_number", $ea->file_number)->first();
            if (! isset($pensioner)) {
                $ea->comment = "Pensioner with the provided File Number Does Not Exist";
                $ea->save();
            } else {
                $ea->pensioner_id = $pensioner->id;
                if ($ea->percentage > 0) {
                    $pension = PensionInformation::where('pensioner_id', $pensioner->id)
                        ->value('current_monthly_pension') ?? 0;
                    $ea->amount = (double) (($ea->percentage / 100) * $pension);
                }
                $ea->save();
            }

            $allowance = WorkgroupAllowance::where("workgroup_id", $workgroupId)->where("id", $ea->allowance_id)->first();
            if (! isset($allowance)) {
                $ea->comment = "Allowance With the provided Allowance ID Does Not Exist.";
                $ea->save();
            }

            if (isset($pensioner) && isset($allowance)) {
                try {
                    $ea->imported = 1;
                    $ea->comment  = null;
                    $ea->save();

                } catch (\Exception $e) {
                    report($e);
                }
            }

        }

        return redirect()->route("wg.extraAllowanceUploadReport", [$workgroupId, $trackingCode]);
    }

    public function extraAllowanceUploadReport($workgroupId, $trackingCode)
    {
        $workgroupId         = ExtrallowanceImport::where("tracking_code", $trackingCode)->first()->workgroup_id;
        $uploadReport        = ExtrallowanceImport::orderBy("file_number", "asc")->where("tracking_code", $trackingCode)->get();
        $workgroupAllowances = WorkgroupAllowance::where("workgroup_id", $workgroupId)->get();
        $uploadErrors        = ExtrallowanceImport::where("tracking_code", $trackingCode)->where("imported", 0)->count();
        return view("workgroup.hr.allowance_upload_report", compact("uploadReport", "trackingCode", "workgroupAllowances", "uploadErrors", "workgroupId"));
    }

    public function resolveExtraAllowanceImportIssue(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'upload_id'   => 'required',
            'file_number' => 'required',
            'allowance'   => 'required',
            'tenure'      => 'required',
            'amount'      => 'required',
            'percentage'  => 'required',
            'workgroup'   => 'required',
        ]);

        if ($validator->fails()) {
            $errors = $validator->errors()->all();
            $errors = implode("<br>", $errors);
            toast($errors, 'error');
            return back();
        }

        $employeeExist = PersonalInformation::where("workgroup_id", $request->workgroup)->where("file_number", $request->file_number)->first();

        if (isset($employeeExist)) {
            $upload               = ExtrallowanceImport::find($request->upload_id);
            $upload->file_number  = $request->file_number;
            $upload->allowance_id = $request->allowance;
            $upload->tenure       = $request->tenure;
            $upload->amount       = $request->amount ?? 0;
            $upload->percentage   = $request->percentage ?? 0;
            if ($upload->save()) {
                toast('Changes made successfully.', 'success');
                return redirect()->route("wg.screenExtraAllowanceUpload", [$request->workgroup, $upload->tracking_code]);
            } else {
                toast('Something went wrong. Please try again', 'error');
                return back();
            }
        } else {
            toast('Employee with the provided Employee Number does not exist for this Work Group.', 'error');
            return back();
        }
    }

    public function finalizeExtraAllowanceUpload($workgroupId, $trackingCode)
    {
        try {
            DB::beginTransaction();

            $extraAllowances = ExtrallowanceImport::where("tracking_code", $trackingCode)->get();

            foreach ($extraAllowances as $ea) {
                $tenure                  = ($ea->tenure - 1);
                $allowance               = new ExtraAllowances;
                $allowance->workgroup_id = $ea->workgroup_id;
                $allowance->pensioner_id = $ea->pensioner_id;
                $allowance->allowance_id = $ea->allowance_id;
                $allowance->amount       = $ea->amount;
                $allowance->tenure       = $ea->tenure;
                $allowance->config_type  = $ea->config_type;
                $allowance->percentage   = $ea->percentage;
                $allowance->start_date   = date("Y-m-d");
                $allowance->end_date     = Carbon::now()->addMonths($tenure)->format('Y-m-d');
                $allowance->uploaded_by  = Auth::user()->id;
                $allowance->save();

                $ea->delete();

                DB::commit();
            }
            return redirect()->route("wg.listExtraAllowances", [$workgroupId])->with(["success" => "Extra Allowances Uploaded successfully."]);
        } catch (\Exception $e) {
            DB::rollback();
            toast($e->getMessage(), 'error');
            return back();
        }

    }

    public function terminateExtraAllowance($workgroupId, $id)
    {
        $ea = ExtraAllowances::where("workgroup_id", $workgroupId)->where("id", $id)->first();
        if (isset($ea)) {
            $ea->status           = "terminated";
            $ea->termination_date = now();
            $ea->terminated_by    = Auth::user()->id;
            $ea->save();

            toast("Extra Allowance Successfully Terminated", 'success');
            return back();
        } else {
            toast("Something Went Wrong. Allowance Not Found", 'error');
            return back();
        }
    }

    public function listExtraDeductions($workGroupId)
    {
        $extraDeductions = ExtraDeductions::where("workgroup_id", $workGroupId)->get();
        $trackingcode    = Str::random(6) . "-" . strtotime(now());
        return view("workgroup.hr.extra_deductions", compact("extraDeductions", "workGroupId", "trackingcode"));
    }

    public function downloadDeductionChart($workGroupId)
    {
        $workgroup = WorkGroup::find($workGroupId)->workgroup;
        $filename  = $workgroup . "_Deduction_Chart_" . strtotime(now()) . ".xlsx";
        return Excel::download(new DeductionChartExport($workGroupId), $filename);
    }

    public function UploadExtraDeductions(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'workgroup'        => 'required',
            'extra_deductions' => 'required',
            'tracking_code'    => 'required',
        ]);

        if ($validator->fails()) {
            $errors = $validator->errors()->all();
            $errors = implode("<br>", $errors);
            toast($errors, 'error');
            return back();
        }

        try {
            $import = new ExtraDeductionDataImport($request->workgroup, $request->tracking_code);
            Excel::import($import, $request->file('extra_deductions')->store('extra_deductions'));

            $error = $import->getError();

            if (isset($error)) {
                toast($error, 'error');
                return back();
            }

            return redirect()->route("wg.screenExtraDeductionUpload", [$request->workgroup, $request->tracking_code]);

        } catch (\Exception $e) {
            toast($e->getMessage(), 'error');
            return back();
        }
    }

    public function screenExtraDeductionUpload($workgroupId, $trackingCode)
    {

        $extraDeductions = ExtradeductionImport::where("tracking_code", $trackingCode)->where("imported", 0)->get();

        foreach ($extraDeductions as $ed) {
            $pensioner = PersonalInformation::where("file_number", $ed->file_number)->first();
            if (! isset($pensioner)) {
                $ed->comment = "Pensioner with the provided File Number Does Not Exist";
                $ed->save();
            } else {
                $ed->pensioner_id = $pensioner->id;
                if ($ed->percentage > 0) {
                    $pension = PensionInformation::where('pensioner_id', $pensioner->id)
                        ->value('current_monthly_pension') ?? 0;
                    $ed->amount = (double) (($ed->percentage / 100) * $pension);
                }
                $ed->save();
            }

            $deduction = WorkgroupDeduction::where("workgroup_id", (int) $workgroupId)->where("id", (int) $ed->deduction_id)->first();
            if (! isset($deduction)) {
                $ed->comment = "Deduction With the provided Deduction ID Does Not Exist.";
                $ed->save();
            }

            if (isset($pensioner) && isset($deduction)) {
                try {
                    $ed->imported = 1;
                    $ed->comment  = null;
                    $ed->save();

                } catch (\Exception $e) {
                    report($e);
                }
            }

        }

        return redirect()->route("wg.extraDeductionUploadReport", [$workgroupId, $trackingCode]);
    }

    public function extraDeductionUploadReport($workgroupId, $trackingCode)
    {
        $workgroupId         = ExtradeductionImport::where("tracking_code", $trackingCode)->first()->workgroup_id;
        $uploadReport        = ExtradeductionImport::orderBy("file_number", "asc")->where("tracking_code", $trackingCode)->get();
        $workgroupDeductions = WorkgroupDeduction::where("workgroup_id", $workgroupId)->get();
        $uploadErrors        = ExtradeductionImport::where("tracking_code", $trackingCode)->where("imported", 0)->count();
        return view("workgroup.hr.deduction_upload_report", compact("uploadReport", "trackingCode", "workgroupDeductions", "uploadErrors", "workgroupId"));
    }

    public function resolveExtraDeductionImportIssue(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'upload_id'   => 'required',
            'file_number' => 'required',
            'deduction'   => 'required',
            'tenure'      => 'required',
            'percentage'  => 'required',
            'amount'      => 'required',
            'workgroup'   => 'required',
        ]);

        if ($validator->fails()) {
            $errors = $validator->errors()->all();
            $errors = implode("<br>", $errors);
            toast($errors, 'error');
            return back();
        }

        $employeeExist = PersonalInformation::where("workgroup_id", $request->workgroup)->where("file_number", $request->file_number)->first();

        if (isset($employeeExist)) {
            $upload               = ExtradeductionImport::find($request->upload_id);
            $upload->file_number  = $request->file_number;
            $upload->deduction_id = $request->deduction;
            $upload->tenure       = $request->tenure;
            $upload->percentage   = $request->percentage;
            $upload->amount       = $request->amount;
            if ($upload->save()) {
                toast('Changes made successfully.', 'success');
                return redirect()->route("wg.screenExtraDeductionUpload", [$request->workgroup, $upload->tracking_code]);
            } else {
                toast('Something went wrong. Please try again', 'error');
                return back();
            }
        } else {
            toast('Employee with the provided Employee Number does not exist for this Work Group.', 'error');
            return back();
        }
    }

    public function finalizeExtraDeductionUpload($workgroupId, $trackingCode)
    {
        try {
            DB::beginTransaction();

            $extraDeductions = ExtradeductionImport::where("tracking_code", $trackingCode)->get();

            foreach ($extraDeductions as $ed) {
                $tenure                  = ($ed->tenure - 1);
                $deduction               = new ExtraDeductions;
                $deduction->workgroup_id = $ed->workgroup_id;
                $deduction->pensioner_id = $ed->pensioner_id;
                $deduction->deduction_id = $ed->deduction_id;
                $deduction->amount       = $ed->amount;
                $deduction->tenure       = $ed->tenure;
                $deduction->config_type  = $ed->config_type;
                $deduction->percentage   = $ed->percentage;
                $deduction->start_date   = date("Y-m-d");
                $deduction->end_date     = Carbon::now()->addMonths($tenure)->format('Y-m-d');
                $deduction->uploaded_by  = Auth::user()->id;
                $deduction->save();

                $ed->delete();

                DB::commit();
            }
            return redirect()->route("wg.listExtraDeductions", [$workgroupId])->with(["success" => "Extra Deductions Uploaded successfully."]);
        } catch (\Exception $e) {
            DB::rollback();
            toast($e->getMessage(), 'error');
            return back();
        }

    }

    public function terminateExtraDeduction($workgroupId, $id)
    {
        $ea = ExtraDeductions::where("workgroup_id", $workgroupId)->where("id", $id)->first();
        if (isset($ea)) {
            $ea->status           = "terminated";
            $ea->termination_date = now();
            $ea->terminated_by    = Auth::user()->id;
            $ea->save();

            toast("Extra Deduction Successfully Terminated", 'success');
            return back();
        } else {
            toast("Something Went Wrong. Deduction Not Found", 'error');
            return back();
        }
    }
}
