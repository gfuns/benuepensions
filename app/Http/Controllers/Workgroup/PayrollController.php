<?php
namespace App\Http\Controllers\Workgroup;

use App\Http\Controllers\Controller;
use App\Mail\PayrollApprovalRejection as PayrollApprovalRejection;
use App\Mail\PayrollApprovalRequest as PayrollApprovalRequest;
use App\Mail\PayrollAuthorizationRejection as PayrollAuthorizationRejection;
use App\Mail\PayrollAuthorizationRequest as PayrollAuthorizationRequest;
use App\Mail\PayrollPreparationMail as PayrollPreparationMail;
use App\Mail\PayrollReviewRejection as PayrollReviewRejection;
use App\Mail\PayrollReviewRequest as PayrollReviewRequest;
use App\Models\Banks;
use App\Models\PaymentFiles;
use App\Models\PaymentHistory;
use App\Models\PaymentProcessors;
use App\Models\PayrollSummaries;
use App\Models\WorkGroup;
use App\Models\WorkgroupAllowance;
use App\Models\WorkgroupDeduction;
use App\Services\PayrollServices;
use Auth;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Mail;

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
        $payrollSummaries = PayrollSummaries::orderBy("id", "desc")->where("workgroup_id", $id)->whereNotIn("approval_flow", ["initiated"])->get();
        return view("workgroup.payroll.summaries", compact("workGroup", "payrollSummaries"));
    }

    /**
     * showPayrollSummary
     *
     * @param mixed workgroupId
     * @param mixed payrollId
     *
     * @return void
     */
    public function showPayrollSummary($workgroupId, $payrollId)
    {
        $payroll       = PayrollSummaries::find($payrollId);
        $paymentFile   = PaymentFiles::where("payroll_id", $payrollId)->first();
        $beneficiaries = PaymentHistory::where("file_id", $paymentFile->id)->get();
        return view("workgroup.payroll.summary_details", compact("beneficiaries", "payroll"));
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
        $pendingPayroll = PayrollSummaries::orderBy("id", "desc")->where("workgroup_id", $workgroupId)->whereNotIn("approval_flow", ["authorized"])->get();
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
        $payroll       = PayrollSummaries::find($id);
        $beneficiaries = PaymentHistory::where("file_id", $payroll->id)->get();
        return view("workgroup.payroll.finalize", compact("payroll", "beneficiaries"));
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
            'payroll_id' => 'required',
            'workgroup'  => 'required',
        ]);

        if ($validator->fails()) {
            $errors = $validator->errors()->all();
            $errors = implode("<br>", $errors);
            toast($errors, 'error');
            return back();
        }

        try {
            $payroll                = PayrollSummaries::find($request->payroll_id);
            $payroll->approval_flow = "awaiting review";
            $payroll->save();

            $user = Auth::user();
            Mail::to($user)->send(new PayrollPreparationMail($user, $payroll));

            $user = User::where('workgroup_id', $request->workgroup)->where('payroll_rights', 'review')->first();
            if (isset($user)) {
                Mail::to($user)->send(new PayrollReviewRequest($user, $payroll));
            }

        } catch (\Throwable $e) {
            report($e);
        } finally {
            return redirect()->route("wg.preparePayroll", [$request->workgroup])->with([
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
        $payroll        = PayrollSummaries::find($id);
        $beneficiaries  = PaymentHistory::where("file_id", $payroll->id)->get();
        $accountBalance = $this->getAccountBalance();
        return view("workgroup.payroll.preparation_details", compact("payroll", "beneficiaries", "accountBalance"));
    }

    // Payroll Preparation Functions Ends Here

    // Payroll Reviews Functions Starts Here
    public function payrollReviews($workgroupId)
    {
        $pendingPayroll = PayrollSummaries::orderBy("id", "desc")->where("workgroup_id", $workgroupId)->whereIn("approval_flow", ["awaiting review", "awaiting approval", "awaiting authorization", "rejected during review", "rejected during approval", "authorization denied"])->get();
        return view("workgroup.payroll.reviews", compact("pendingPayroll"));
    }

    /**
     * reviewerApprovePayroll
     *
     * @param Request request
     *
     * @return void
     */
    public function reviewerApprovePayroll(Request $request)
    {

        $validator = Validator::make($request->all(), [
            'payroll_id' => 'required',
        ]);

        if ($validator->fails()) {
            $errors = $validator->errors()->all();
            $errors = implode("<br>", $errors);
            toast($errors, 'error');
            return back();
        }

        $payroll                  = PayrollSummaries::find($request->payroll_id);
        $payroll->approval_flow   = "awaiting approval";
        $payroll->inspection_date = now();
        $payroll->inspected_by    = Auth::user()->id;
        if ($payroll->save()) {

            try {

                $user = User::where('workgroup_id', $payroll->workgroup_id)->where('payroll_rights', 'approval')->first();

                if (isset($user)) {
                    Mail::to($user)->send(new PayrollApprovalRequest($user, $payroll));
                }

            } catch (\Exception $e) {
                report($e);
            } finally {
                toast('Payroll Reviewed and Accepted Successfully.', 'success');
                return redirect()->route("wg.payrollReviews", [$payroll->workgroup_id]);
            }
        } else {
            toast('Something went wrong please try again.', 'error');
            return back();
        }
    }

    /**
     * reviewerDenyApproval
     *
     * @param Request request
     *
     * @return void
     */
    public function reviewerDenyApproval(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'workgroup_id' => 'required',
            'payroll_id'   => 'required',
            'reason'       => 'required',
            'comment'      => 'required',
        ]);

        if ($validator->fails()) {
            $errors = $validator->errors()->all();
            $errors = implode("<br>", $errors);
            toast($errors, 'error');
            return back();
        }

        $status = "rejected during review";
        $role   = "reviewer";

        $payroll = PayrollServices::payrollRejection($request->payroll_id, $request->reason, $request->comment, $status, $role);

        if ($payroll["status"] == "successfull") {
            try {
                $user = User::where('workgroup_id', $request->workgroup_id)->where('payroll_rights', 'preparation')->first();

                if (isset($user)) {
                    Mail::to($user)->send(new PayrollReviewRejection($user, $payrol));
                }

            } catch (\Exception $e) {
                report($e);
            } finally {
                toast('Payroll Rejected Successfully.', 'success');
                return redirect()->route("wg.payrollReviews", [$request->workgroup_id]);
            }
        } else {
            toast('Something Went Wrong.', 'error');
            return back();
        }
    }

    // Payroll Reviews Functions Ends Here

    // Payroll Approval Functions Starts Here

    public function payrollApprovals($workgroupId)
    {
        $pendingPayroll = PayrollSummaries::where("workgroup_id", $workgroupId)->whereIn("approval_flow", ["awaiting approval", "awaiting authorization", "rejected during approval", "authorization denied"])->get();
        return view("workgroup.payroll.approvals", compact("pendingPayroll"));
    }

    /**
     * approverApprovePayroll
     *
     * @param Request request
     *
     * @return void
     */
    public function approverApprovePayroll(Request $request)
    {

        $validator = Validator::make($request->all(), [
            'payroll_id' => 'required',
        ]);

        if ($validator->fails()) {
            $errors = $validator->errors()->all();
            $errors = implode("<br>", $errors);
            toast($errors, 'error');
            return back();
        }

        $payroll                = PayrollSummaries::find($request->payroll_id);
        $payroll->approval_flow = "awaiting authorization";
        $payroll->review_date   = now();
        $payroll->reviewed_by   = Auth::user()->id;
        if ($payroll->save()) {
            try {

                $user = User::where('workgroup_id', $request->workgroup_id)->where('payrol_rights', 'authorization')->first();

                if (isset($user)) {
                    Mail::to($user)->send(new PayrollAuthorizationRequest($user, $payroll));
                }

            } catch (\Exception $e) {
                report($e);
            } finally {
                toast('Payroll Accepted Successfully.', 'success');
                return redirect()->route("wg.payrollApprovals", [$payroll->workgroup_id]);
            }
        } else {
            toast('Something went wrong please try again.', 'error');
            return back();
        }
    }

    /**
     * approverDenyApproval
     *
     * @param Request request
     *
     * @return void
     */
    public function approverDenyApproval(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'workgroup_id' => 'required',
            'payroll_id'   => 'required',
            'reason'       => 'required',
            'comment'      => 'required',
        ]);

        if ($validator->fails()) {
            $errors = $validator->errors()->all();
            $errors = implode("<br>", $errors);
            toast($errors, 'error');
            return back();
        }

        $status = "rejected during approval";
        $role   = "approver";

        $payroll = PayrollServices::payrollRejection($request->payroll_id, $request->reason, $request->comment, $status, $role);

        if ($payroll["status"] == "successfull") {
            try {
                $user = User::where('workgroup_id', $request->workgroup_id)->where('payrol_rights', 'inspection')->first();

                if (isset($user)) {
                    Mail::to($user)->send(new PayrollApprovalRejection($user, $payrol));
                }

            } catch (\Exception $e) {
                report($e);
            } finally {
                toast('Payroll Rejected Successfully.', 'success');
                return redirect()->route("wg.payrollApprovals", [$request->workgroup_id]);
            }
        } else {
            toast('Something Went Wrong.', 'error');
            return back();
        }
    }

    // Payroll Approval Functions Ends Here

    /**
     * payrollAuthorization
     *
     * @param mixed workgroupId
     *
     * @return void
     */
    public function payrollAuthorization($workgroupId)
    {
        $pendingPayroll = PayrollSummaries::where("workgroup_id", $workgroupId)->whereIn("approval_flow", ["awaiting authorization", "authorization denied"])->get();
        return view("workgroup.payroll.authorization", compact("pendingPayroll"));
    }

    public function getAccountBalance()
    {
        return 1000000;
    }

    /**
     * authorizePayroll
     *
     * @param Request request
     *
     * @return void
     */
    public function authorizePayroll(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'payroll_id'   => 'required',
            'workgroup_id' => 'required',
        ]);

        if ($validator->fails()) {
            $errors = $validator->errors()->all();
            $errors = implode("<br>", $errors);
            toast($errors, 'error');
            return back();
        }

        $processor = PaymentProcessors::where("status", "active")->first();
        $gateway   = $processor->gateway;

        $payrollStatus = PayrollSummaries::find($request->payroll_id);

        if (isset($payrollStatus) && $payrollStatus->approval_flow == "authorized") {

            toast("Payment Details Passed To {$processor->processor} For Disbursements.", 'success');
            return redirect()->route("wg.payrollSummaries", [$request->workgroup_id]);
        } else {

            $payroll = PayrollServices::authorizePayroll($request->payroll_id);
            if ($payroll["status"] == "successfull") {

                toast("Payment Details Passed To {$processor->processor} For Disbursements.", 'success');
                return redirect()->route("wg.payrollSummaries", [$request->workgroup_id]);

            } else {
                toast($payroll["message"], 'error');
                return back();
            }

        }
    }

    /**
     * denyAuthorization
     *
     * @param Request request
     *
     * @return void
     */
    public function denyAuthorization(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'workgroup_id' => 'required',
            'payroll_id'   => 'required',
            'reason'       => 'required',
            'comment'      => 'required',
        ]);

        if ($validator->fails()) {
            $errors = $validator->errors()->all();
            $errors = implode("<br>", $errors);
            toast($errors, 'error');
            return back();
        }

        $status = "authorization denied";
        $role   = "authorizer";

        $payroll = PayrollServices::payrollRejection($request->payroll_id, $request->reason, $request->comment, $status, $role);

        if ($payroll["status"] == "successfull") {
            try {
                $user = User::where('workgroup_id', $request->workgroup_id)->where('payroll_rights', 'approval')->first();

                if (isset($user)) {
                    Mail::to($user)->send(new PayrollAuthorizationRejection($user, $payrol));
                }

            } catch (\Exception $e) {
                report($e);
            } finally {
                toast('Payroll Rejected Successfully.', 'success');
                return redirect()->route("wg.payrollAuthorization", [$request->workgroup_id]);
            }
        } else {
            toast('Something Went Wrong.', 'error');
            return back();
        }
    }

}
