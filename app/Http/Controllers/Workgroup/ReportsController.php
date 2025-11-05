<?php
namespace App\Http\Controllers\Workgroup;

use App\Http\Controllers\Controller;
use App\Models\AuditTrails;
use App\Models\AuthenticationLogs;
use App\Models\IncomingPensioners;
use App\Models\Lga;
use App\Models\PaymentRecords;
use App\Models\PersonalInformation;
use DateTime;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use \Carbon\Carbon;

class ReportsController extends Controller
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
        $category   = $category == 1 ? "life pensioner" : "deceased";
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
        $pensioners     = PersonalInformation::where("workgroup_id", $workgroup)->where("capture_status", "completed")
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
        $category   = $category == 1 ? "life pensioner" : "deceased";
        $payroll    = $payroll == 1 ? "on payroll" : "not on payroll";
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
        $category       = $category == 1 ? "life pensioner" : "deceased";
        $classification = $classification == 1 ? "Local Government Staff" : "Primary School Teacher";
        $pensioners     = PersonalInformation::where("workgroup_id", $workgroup)->where("capture_status", "completed")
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
        $verStatus  = $verification == 1 ? "Verified" : "Unverified";
        $payroll    = $payroll == 1 ? "on payroll" : "not on payroll";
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
        $verStatus      = $verification == 1 ? "Verified" : "Unverified";
        $classification = $classification == 1 ? "Local Government Staff" : "Primary School Teacher";
        $pensioners     = PersonalInformation::where("workgroup_id", $workgroup)->where("capture_status", "completed")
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
        $payroll    = $payroll == 1 ? "on payroll" : "not on payroll";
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
            'lga_origin'   => 'required',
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
            'workgroup_id'   => 'required',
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
            'gender'       => 'required',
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

    /**
     * pensionerByRetirementDate
     *
     * @param mixed workgroup
     *
     * @return void
     */
    public function pensionerByRetirementDate($workgroup)
    {
        return view("workgroup.reports.pensioners_by_retirementdate", compact("workgroup"));
    }

    /**
     * searchByRetirementDate
     *
     * @param Request request
     *
     * @return void
     */
    public function searchByRetirementDate(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'workgroup_id' => 'required',
            'start_date'   => 'required',
            'end_date'     => 'required',
        ]);

        if ($validator->fails()) {
            $errors = $validator->errors()->all();
            $errors = implode("<br>", $errors);
            toast($errors, 'error');
            return back();
        }

        $startDate = $this->cleanDate($request->start_date);
        $endDate   = $this->cleanDate($request->end_date);

        return redirect()->route("report.fetchByRetirementDate", [$request->workgroup_id, $startDate, $endDate]);
    }

    /**
     * fetchByRetirementDate
     *
     * @param mixed workgroup
     * @param mixed gender
     *
     * @return void
     */
    public function fetchByRetirementDate($workgroup, $startDate, $endDate)
    {
        $startDate  = $this->purifyDate($startDate);
        $endDate    = $this->purifyDate($endDate);
        $pensioners = PersonalInformation::where("workgroup_id", $workgroup)->where("capture_status", "completed")
            ->whereHas('employment', function ($query) use ($startDate, $endDate) {
                $query->whereBetween('retirement_date', [$startDate, $endDate]);
            })->get();
        return view("workgroup.reports.pensioners_by_retirementdate", compact("pensioners", "startDate", "endDate", "workgroup"));
    }

    /**
     * pensionerByBalances
     *
     * @param mixed workgroup
     *
     * @return void
     */
    public function pensionerByBalances($workgroup)
    {
        return view("workgroup.reports.pensioners_balance_summary", compact("workgroup"));
    }

    /**
     * searchByPensionerBalances
     *
     * @param Request request
     *
     * @return void
     */
    public function searchByPensionerBalances(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'workgroup_id' => 'required',
        ]);

        if (isset($request->minimum_balance) || isset($request->maximum_balance)) {
            $validator = Validator::make($request->all(), [
                'workgroup_id'    => 'required',
                'minimum_balance' => 'required|numeric',
                'maximum_balance' => 'required|numeric',
            ]);
        }

        if ($validator->fails()) {
            $errors = $validator->errors()->all();
            $errors = implode("<br>", $errors);
            toast($errors, 'error');
            return back();
        }

        $paymentType    = $request->payment_type;
        $minimumBalance = $request->minimum_balance;
        $maximumBalance = $request->maximum_balance;

        if ($maximumBalance < $minimumBalance) {
            toast('Maximum Balance must be greater than Minimum Balance.', 'error');
            return back();
        }

        return redirect()->route("report.fetchByBalances", [$request->workgroup_id, $paymentType, $minimumBalance, $maximumBalance]);

    }

    /**
     * fetchByBalances
     *
     * @param mixed workgroup
     * @param mixed paymentType
     * @param mixed minimumBalance
     * @param mixed maximumBalance
     *
     * @return void
     */
    public function fetchByBalances($workgroup, $paymentType = null, $minBalance = null, $maxBalance = null)
    {

        $paymentType = $paymentType == "null" ? null : $paymentType;

        if (isset($paymentType) && isset($minBalance) && isset($maxBalance)) {
            $payType    = $paymentType == "gratuity" ? "gratuity_running" : "arrears_running";
            $pensioners = PersonalInformation::where("workgroup_id", $workgroup)->where("capture_status", "completed")
                ->whereHas('config', function ($query) use ($payType, $minBalance, $maxBalance) {
                    $query->whereBetween($payType, [$minBalance, $maxBalance]);
                })->get();

        } else if (isset($paymentType) && ! isset($minBalance) && ! isset($maxBalance)) {
            $payType    = $paymentType == "gratuity" ? "gratuity_running" : "arrears_running";
            $pensioners = PersonalInformation::where("workgroup_id", $workgroup)->where("capture_status", "completed")
                ->whereHas('config', function ($query) use ($payType, $minBalance, $maxBalance) {
                    $query->where($payType, '>', 0);
                })->get();

        } elseif (! isset($paymentType) && isset($minBalance) && isset($maxBalance)) {
            $pensioners = PersonalInformation::where("workgroup_id", $workgroup)->where("capture_status", "completed")
                ->whereHas('config', function ($query) use ($minBalance, $maxBalance) {
                    $query->whereBetween("total_running", [$minBalance, $maxBalance]);
                })->get();
        } else {

            $pensioners = PersonalInformation::where("workgroup_id", $workgroup)->where("capture_status", "completed")
                ->whereHas('config', function ($query) {
                    $query->where('total_running', ">", 0);
                })->get();

        }

        return view("workgroup.reports.pensioners_balance_summary", compact("workgroup", "pensioners", "paymentType", "maxBalance", "minBalance"));
    }

    /**
     * pensionerPayments
     *
     * @param mixed workgroup
     *
     * @return void
     */
    public function pensionerPayments($workgroup)
    {
        return view("workgroup.reports.pensioners_payments", compact("workgroup"));
    }

    /**
     * searchPensionerPayments
     *
     * @param Request request
     *
     * @return void
     */
    public function searchPensionerPayments(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'workgroup_id' => 'required',
        ]);

        if (isset($request->start_date) || isset($request->end_date)) {
            $validator = Validator::make($request->all(), [
                'workgroup_id' => 'required',
                'start_date'   => 'required',
                'end_date'     => 'required',
            ]);
        }

        if ($validator->fails()) {
            $errors = $validator->errors()->all();
            $errors = implode("<br>", $errors);
            toast($errors, 'error');
            return back();
        }

        $paymentType = $request->payment_type;
        $startDate   = isset($request->start_date) ? $this->cleanDate($request->start_date) : $request->start_date;
        $endDate     = isset($request->end_date) ? $this->cleanDate($request->end_date) : $request->end_date;

        if ($startDate > $endDate) {
            toast('End Date must be a date after Start Date.', 'error');
            return back();
        }

        return redirect()->route("report.fetchPaymentRecords", [$request->workgroup_id, $paymentType, $startDate, $endDate]);
    }

    /**
     * fetchPaymentRecords
     *
     * @param mixed workgroup
     * @param mixed paymentType
     * @param mixed startDate
     * @param mixed endDate
     *
     * @return void
     */
    public function fetchPaymentRecords($workgroup, $paymentType = null, $startDate = null, $endDate = null)
    {

        $paymentType = $paymentType == "null" ? null : $paymentType;
        $startDate   = isset($startDate) ? $this->purifyDate($startDate) : $startDate;
        $endDate     = isset($endDate) ? $this->purifyDate($endDate) : $endDate;

        if (isset($paymentType) && isset($startDate) && isset($endDate)) {
            $pensioners = PaymentRecords::where("workgroup_id", $workgroup)->where("payment_type", $paymentType)->whereBetween('created_at', [$startDate, $endDate])->get();

        } else if (isset($paymentType) && ! isset($startDate) && ! isset($endDate)) {
            $startDate  = Carbon::today()->startOfMonth();
            $endDate    = Carbon::today()->endOfMonth();
            $pensioners = PaymentRecords::where("workgroup_id", $workgroup)->where("payment_type", $paymentType)->whereBetween('created_at', [$startDate, $endDate])->get();

        } elseif (! isset($paymentType) && isset($startDate) && isset($endDate)) {
            $pensioners = PaymentRecords::where("workgroup_id", $workgroup)->whereBetween('created_at', [$startDate, $endDate])->get();
        } else {
            $startDate  = Carbon::today()->startOfMonth();
            $endDate    = Carbon::today()->endOfMonth();
            $pensioners = PaymentRecords::where("workgroup_id", $workgroup)->whereBetween('created_at', [$startDate, $endDate])->get();

        }

        return view("workgroup.reports.pensioners_payments", compact("workgroup", "pensioners", "paymentType", "startDate", "endDate"));
    }

    /**
     * authenticationReport
     *
     * @param mixed workgroup
     *
     * @return void
     */
    public function authenticationReport($workgroup)
    {
        return view("workgroup.reports.authentication_report", compact("workgroup"));
    }

    /**
     * searchUserAuths
     *
     * @param Request request
     *
     * @return void
     */
    public function searchUserAuths(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'workgroup_id' => 'required',
        ]);

        if (isset($request->start_date) || isset($request->end_date)) {
            $validator = Validator::make($request->all(), [
                'workgroup_id' => 'required',
                'start_date'   => 'required',
                'end_date'     => 'required',
            ]);
        }

        if ($validator->fails()) {
            $errors = $validator->errors()->all();
            $errors = implode("<br>", $errors);
            toast($errors, 'error');
            return back();
        }

        $eventType = $request->event_type;
        $startDate = isset($request->start_date) ? $this->cleanDate($request->start_date) : $request->start_date;
        $endDate   = isset($request->end_date) ? $this->cleanDate($request->end_date) : $request->end_date;

        if ($startDate > $endDate) {
            toast('End Date must be a date after Start Date.', 'error');
            return back();
        }

        return redirect()->route("report.fetchUserAuths", [$request->workgroup_id, $eventType, $startDate, $endDate]);
    }

    /**
     * fetchUserAuths
     *
     * @param mixed workgroup
     * @param mixed eventType
     * @param mixed startDate
     * @param mixed endDate
     *
     * @return void
     */
    public function fetchUserAuths($workgroup, $eventType = null, $startDate = null, $endDate = null)
    {

        $eventType = $eventType == "null" ? null : $eventType;
        $startDate = isset($startDate) ? $this->purifyDate($startDate) : $startDate;
        $endDate   = isset($endDate) ? $this->purifyDate($endDate) : $endDate;

        if (isset($eventType) && isset($startDate) && isset($endDate)) {
            $activities = AuthenticationLogs::where("workgroup_id", $workgroup)->where("event", $eventType)->whereBetween('created_at', [$startDate, $endDate])->get();

        } else if (isset($eventType) && ! isset($startDate) && ! isset($endDate)) {
            $startDate  = Carbon::today()->startOfMonth();
            $endDate    = Carbon::today()->endOfMonth();
            $activities = AuthenticationLogs::where("workgroup_id", $workgroup)->where("event", $eventType)->whereBetween('created_at', [$startDate, $endDate])->get();

        } elseif (! isset($eventType) && isset($startDate) && isset($endDate)) {
            $activities = AuthenticationLogs::where("workgroup_id", $workgroup)->whereBetween('created_at', [$startDate, $endDate])->get();
        } else {
            $startDate  = Carbon::today()->startOfMonth();
            $endDate    = Carbon::today()->endOfMonth();
            $activities = AuthenticationLogs::where("workgroup_id", $workgroup)->whereBetween('created_at', [$startDate, $endDate])->get();

        }

        return view("workgroup.reports.authentication_report", compact("workgroup", "activities", "eventType", "startDate", "endDate"));
    }

    /**
     * auditTrailReport
     *
     * @param mixed workgroup
     *
     * @return void
     */
    public function auditTrailReport($workgroup)
    {
        return view("workgroup.reports.audit_trails", compact("workgroup"));
    }

    /**
     * searchAuditTrails
     *
     * @param Request request
     *
     * @return void
     */
    public function searchAuditTrails(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'workgroup_id' => 'required',
        ]);

        if (isset($request->start_date) || isset($request->end_date)) {
            $validator = Validator::make($request->all(), [
                'workgroup_id' => 'required',
                'start_date'   => 'required',
                'end_date'     => 'required',
            ]);
        }

        if ($validator->fails()) {
            $errors = $validator->errors()->all();
            $errors = implode("<br>", $errors);
            toast($errors, 'error');
            return back();
        }

        $eventType = $request->event_type;
        $startDate = isset($request->start_date) ? $this->cleanDate($request->start_date) : $request->start_date;
        $endDate   = isset($request->end_date) ? $this->cleanDate($request->end_date) : $request->end_date;

        if ($startDate > $endDate) {
            toast('End Date must be a date after Start Date.', 'error');
            return back();
        }

        return redirect()->route("report.fetchAuditTrails", [$request->workgroup_id, $eventType, $startDate, $endDate]);
    }

    /**
     * fetchAuditTrails
     *
     * @param mixed workgroup
     * @param mixed eventType
     * @param mixed startDate
     * @param mixed endDate
     *
     * @return void
     */
    public function fetchAuditTrails($workgroup, $eventType = null, $startDate = null, $endDate = null)
    {

        $eventType = $eventType == "null" ? null : $eventType;
        $startDate = isset($startDate) ? $this->purifyDate($startDate) : $startDate;
        $endDate   = isset($endDate) ? $this->purifyDate($endDate) : $endDate;

        if (isset($eventType) && isset($startDate) && isset($endDate)) {
            $activities = AuditTrails::where("tags", $workgroup)->where("event", $eventType)->whereBetween('created_at', [$startDate, $endDate])->get();

        } else if (isset($eventType) && ! isset($startDate) && ! isset($endDate)) {
            $startDate  = Carbon::today()->startOfMonth();
            $endDate    = Carbon::today()->endOfMonth();
            $activities = AuditTrails::where("tags", $workgroup)->where("event", $eventType)->whereBetween('created_at', [$startDate, $endDate])->get();

        } elseif (! isset($eventType) && isset($startDate) && isset($endDate)) {
            $activities = AuditTrails::where("tags", $workgroup)->whereBetween('created_at', [$startDate, $endDate])->get();
        } else {
            $startDate  = Carbon::today()->startOfMonth();
            $endDate    = Carbon::today()->endOfMonth();
            $activities = AuditTrails::where("tags", $workgroup)->whereBetween('created_at', [$startDate, $endDate])->get();

        }

        if ($eventType == "created") {
            $eventType = "New Record Creation";
        } else if ($eventType == "updated") {
            $eventType = "Record Update";
        } else if ($eventType == "deleted") {
            $eventType = "Record Deletion";
        } else if ($eventType == "restored") {
            $eventType = "Record Restoration";
        } else {
            $eventType = "Record Retrieval";
        }

        return view("workgroup.reports.audit_trails", compact("workgroup", "activities", "eventType", "startDate", "endDate"));
    }

    /**
     * cleanDate
     *
     * @param mixed date
     *
     * @return void
     */
    public function cleanDate($date)
    {
        $newDate = preg_replace("|/|", "-", $date);
        return $newDate;
    }

    /**
     * purifyDate
     *
     * @param mixed date
     *
     * @return void
     */
    public function purifyDate($date)
    {
        $date    = preg_replace("|-|", "/", $date);
        $newDate = $this->formatDate($date);
        return $newDate;
    }

    /**
     * formatDate
     *
     * @param mixed date
     *
     * @return void
     */
    public function formatDate($date)
    {
        $date          = str_replace('/', '-', $date);
        $newDate       = date('Y-m-d', strtotime($date));
        $formattedDate = new DateTime($newDate);
        return $formattedDate;
    }
}
