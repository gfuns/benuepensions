<?php
namespace App\Http\Controllers\Workgroup;

use App\Http\Controllers\Controller;
use App\Models\Banks;
use App\Models\PayrollSummaries;
use App\Models\WorkGroup;
use App\Models\WorkgroupAllowance;
use App\Models\WorkgroupDeduction;
use App\Services\PayrollServices;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class PayrollController extends Controller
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

    /**
     * allowances
     *
     * @param mixed id
     *
     * @return void
     */
    public function allowances($id)
    {
        $workGroup  = WorkGroup::find($id);
        $allowances = WorkgroupAllowance::where("workgroup_id", $id)->get();
        return view("workgroup.allowances", compact("workGroup", "allowances"));
    }

    /**
     * deductions
     *
     * @param mixed id
     *
     * @return void
     */
    public function deductions($id)
    {
        $workGroup  = WorkGroup::find($id);
        $deductions = WorkgroupDeduction::where("workgroup_id", $id)->get();
        $banks      = Banks::all();
        return view("workgroup.deductions", compact("workGroup", "deductions", "banks"));
    }

    /**
     * payrollSummaries
     *
     * @param mixed id
     *
     * @return void
     */
    public function payrollSummaries($id)
    {
        $workGroup        = WorkGroup::find($id);
        $payrollSummaries = PayrollSummaries::orderBy("id", "desc")->where("workgroup_id", $id)->get();
        return view("workgroup.payroll.summaries", compact("workGroup", "payrollSummaries"));
    }

    /**
     * preparePayroll
     *
     * @param mixed id
     *
     * @return void
     */
    // Payroll Preparation Functions Starts Here

    public function preparePayroll($workgroupId)
    {
        $pendingPayroll = PayrollSummaries::where("workgroup_id", $workgroupId)->whereNotIn("approval_flow", ["initiated", "authorized"])->get();
        return view("workgroup.payroll.preparation", compact("workgroupId", "pendingPayroll"));
    }

    public function configurePayroll(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'month'     => 'required',
            'year'      => 'required',
            'workgroup' => 'required',
            'paygroup'  => 'required',
        ]);

        if ($validator->fails()) {
            $errors = $validator->errors()->all();
            $errors = implode("<br>", $errors);
            toast($errors, 'error');
            return back();
        }

        //Call Payroll Preparation Service to Prepare the Payroll For Inspection
        $payroll = PayrollServices::preparePayroll($request->workgroup, $request->paygroup, $request->year, $request->month);

        //Redirect To Confirmation Page is Payroll Preparation is Successful
        if ($payroll["status"] == "successfull") {
            return redirect()->route("wg.finalizePayrollPreparation", [$payroll["payrollId"]]);
        } else {
            toast('Something Went Wrong.', 'error');
            return back();
        }

    }

    /**
     * finalizePayrollPreparation
     *
     * @param mixed id
     *
     * @return void
     */
    public function finalizePayrollPreparation($id)
    {
        $payrol        = PaymentFiles::find($id);
        $beneficiaries = PaymentHistory::where("file_id", $payrol->id)->get();
        return view("workgroup.payroll.finalize_payrol", compact("payrol", "beneficiaries"));
    }

    /**
     * submitPayroll
     *
     * @param Request request
     *
     * @return void
     */
    public function submitPayroll(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'file_id'   => 'required',
            'workgroup' => 'required',
        ]);

        if ($validator->fails()) {
            $errors = $validator->errors()->all();
            $errors = implode("<br>", $errors);
            toast($errors, 'error');
            return back();
        }

        try {
            $paymentFile         = PaymentFiles::find($request->file_id);
            $paymentFile->status = "awaiting inspection";
            $paymentFile->save();

            $user = Auth::user();
            Mail::to($user)->send(new PayrollInitiationMail($user, $paymentFile));

            $user = User::where('payrol_rights', 'inspection')
                ->whereHas('workgroupTasks', function ($query) use ($workgroup) {
                    $query->where('workgroup_id', $workgroup);
                })
                ->first();
            if (isset($user)) {
                Mail::to($user)->send(new PayrollInspectionMail($user, $paymentFile));
            }

        } catch (\Throwable $e) {
            report($e);
        } finally {
            return redirect()->route("payrol.preparePayrol", [$request->workgroup])->with([
                "success" => "Payroll Submitted Successfully.",
            ]);
        }

    }

    /**
     * payrollPrepDetails
     *
     * @param mixed id
     *
     * @return void
     */
    public function payrollPrepDetails($workgroupId, $id)
    {
        $payrol = PaymentFiles::find($id);

        $beneficiaries = PaymentHistory::where("file_id", $payrol->id)->get();
        return view("workgroup.payroll.preparation_details", compact("payrol", "beneficiaries"));
    }

    // Payroll Preparation Functions Ends Here

}
