<?php
namespace App\Http\Controllers\Workgroup;

use App\Http\Controllers\Controller;
use App\Imports\importPensioners;
use App\Models\Banks;
use App\Models\EmploymentInformation;
use App\Models\GratuityInformation;
use App\Models\IncomingPensioners;
use App\Models\Lga;
use App\Models\PaymentConfig;
use App\Models\PaymentRecords;
use App\Models\PensionInformation;
use App\Models\PersonalInformation;
use App\Models\TempPensioners;
use App\Models\UploadedDocuments;
use App\Models\User;
use App\Models\UserRoles;
use App\Models\VerificationSchedule;
use App\Models\WorkGroup;
use Auth;
use Excel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

class AdminController extends Controller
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
     * dashboard
     *
     * @return void
     */
    public function dashboard()
    {

        $workGroup = app('WorkGroup')->getWorkGroup();
        if (Auth::user()->UserRole->role == "Data Entry Staff") {
            return redirect()->route("de.dashboard", [$workGroup->id]);
        }

        $params = [
            "uncapturedPensioners" => IncomingPensioners::where("workgroup_id", $workGroup->id)->count(),
            "capturedPensioners"   => PersonalInformation::where("workgroup_id", $workGroup->id)->where("capture_status", 'completed')->count(),
            "onPayroll"            => PersonalInformation::where("workgroup_id", $workGroup->id)->where("payroll_status", "on payroll")->count(),
            "verified"             => PersonalInformation::where("workgroup_id", $workGroup->id)->where("capture_status", 'completed')->where("verified", 1)->count(),
            "unVerified"           => PersonalInformation::where("workgroup_id", $workGroup->id)->where("capture_status", 'completed')->where("verified", 0)->count(),
            "totalGratuity"        => PaymentRecords::where("workgroup_id", $workGroup->id)->where("payment_type", "gratuity")->sum("amount"),
            "totalPension"         => PaymentRecords::where("workgroup_id", $workGroup->id)->where("payment_type", "pension arrears")->sum("amount"),
            "gratuityOwed"         => GratuityInformation::where("workgroup_id", $workGroup->id)->sum("total_gratuity"),
            "pensionOwed"          => GratuityInformation::where("workgroup_id", $workGroup->id)->sum("pension_arrears"),
            "monthlyPension"       => PensionInformation::where("workgroup_id", $workGroup->id)->sum("current_monthly_pension"),
            "overpayment"          => PaymentConfig::where("workgroup_id", $workGroup->id)->sum("overpayment"),
            "closedFiled"          => PaymentConfig::where("workgroup_id", $workGroup->id)->where("status", "closed")->count(),
        ];
        return view("workgroup.dashboard", compact("params", "workGroup"));
    }

    /**
     * changePassword
     *
     * @return void
     */
    public function changePassword()
    {
        return view("workgroup.change_password");
    }

    /**
     * updatePassword
     *
     * @param Request request
     *
     * @return void
     */
    public function updatePassword(Request $request)
    {

        $validator = Validator::make($request->all(), [
            'current_password'      => 'required',
            'new_password'          => 'required',
            'password_confirmation' => 'required',
        ]);

        if ($validator->fails()) {
            $errors = $validator->errors()->all();
            $errors = implode("<br>", $errors);
            toast($errors, 'error');
            return back();
        }

        $user = Auth::user();

        if (! Hash::check($request->current_password, $user->password)) {
            toast('Invalid Current Password Provided.', 'error');
            return back();
        } else {
            if ($request->new_password != $request->password_confirmation) {
                toast('Your Newly Seleted Passwords Do Not Match.', 'error');
                return back();
            } else {
                $user->password = Hash::make($request->new_password);
                $user->save();
            }
        }

        if ($user->save()) {
            toast('Password Successfully Updated.', 'success');
            return back();
        } else {
            toast('Something went wrong. Please try again', 'error');
            return back();
        }

    }

    /**
     * administrators
     *
     * @return void
     */
    public function administrators()
    {
        $wg             = app('WorkGroup')->getWorkGroup();
        $administrators = User::where("workgroup_id", $wg->id)->get();
        $userRoles      = UserRoles::where("role", "!=", "Super Admin")->get();
        return view("workgroup.administrators", compact("administrators", "userRoles", "wg"));
    }

    /**
     * storeAdmin
     *
     * @param Request request
     *
     * @return void
     */
    public function storeAdmin(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'surname'           => 'required',
            'first_name'        => 'required',
            'email'             => 'required|unique:users',
            'workgroup'         => 'required',
            'assigned_role'     => 'required',
            'location_assigned' => 'required',
            'payroll_rights'    => 'nullable',
        ]);

        if ($validator->fails()) {
            $errors = $validator->errors()->all();
            $errors = implode("<br>", $errors);
            toast($errors, 'error');
            return back();
        }

        $password = $request->first_name . "1#";

        $admin                    = new User;
        $admin->surname           = $request->surname;
        $admin->first_name        = $request->first_name;
        $admin->other_names       = $request->other_names;
        $admin->email             = $request->email;
        $admin->phone             = $request->phone_number;
        $admin->workgroup_id      = $request->workgroup;
        $admin->payroll_rights    = $request->payroll_rights;
        $admin->role_id           = $request->assigned_role;
        $admin->location_assigned = $request->location_assigned;
        $admin->password          = Hash::make($password);
        $admin->token             = Str::random(16);
        if ($admin->save()) {
            toast('Administrator Added Successfully', 'success');
            return back();
        } else {
            toast('Something went wrong. Please try again', 'error');
            return back();

        }
    }

    /**
     * updateAdmin
     *
     * @return void
     */
    public function updateAdmin(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'admin_id'          => 'required|numeric',
            'surname'           => 'required',
            'first_name'        => 'required',
            'email'             => 'required',
            'assigned_role'     => 'required',
            'location_assigned' => 'required',
            'payroll_rights'    => 'nullable',
        ]);

        if ($validator->fails()) {
            $errors = $validator->errors()->all();
            $errors = implode("<br>", $errors);
            toast($errors, 'error');
            return back();
        }

        $admin                    = User::find($request->admin_id);
        $admin->surname           = $request->surname;
        $admin->first_name        = $request->first_name;
        $admin->other_names       = $request->other_names;
        $admin->email             = $request->email;
        $admin->phone             = $request->phone_number;
        $admin->payroll_rights    = $request->payroll_rights;
        $admin->role_id           = $request->assigned_role;
        $admin->location_assigned = $request->location_assigned;
        if ($admin->save()) {
            toast('Administrator Updated Successfully', 'success');
            return back();
        } else {
            toast('Something went wrong. Please try again', 'error');
            return back();

        }
    }

    /**
     * suspendAdmin
     *
     * @param mixed id
     *
     * @return void
     */
    public function suspendAdmin($id)
    {
        $admin         = User::find($id);
        $admin->status = "suspended";
        if ($admin->save()) {
            toast('Administrator Account Suspended', 'success');
            return back();
        } else {
            toast('Something went wrong. Please try again', 'error');
            return back();

        }
    }

    /**
     * activateAdmin
     *
     * @param mixed id
     *
     * @return void
     */
    public function activateAdmin($id)
    {
        $admin         = User::find($id);
        $admin->status = "active";
        if ($admin->save()) {
            toast('Administrator Account Activated', 'success');
            return back();
        } else {
            toast('Something went wrong. Please try again', 'error');
            return back();

        }
    }

    /**
     * uncapturedPensioners
     *
     * @return void
     */
    public function uncapturedPensioners()
    {
        $uncapturedPensioners = IncomingPensioners::all();
        return view("workgroup.uncaptured_pensioners", compact("uncapturedPensioners"));
    }

    /**
     * importPensioners
     *
     * @param Request request
     *
     * @return void
     */
    public function importPensioners(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'pensioners' => 'required',
            'workgroup'  => 'required',
        ]);

        if ($validator->fails()) {
            $errors = $validator->errors()->all();
            $errors = implode("<br>", $errors);
            toast($errors, 'error');
            return back();
        }

        try {
            $uploadSession = strtoupper(Str::random(16));
            $import        = new importPensioners($request->workgroup, $uploadSession);
            Excel::import($import, $request->file('pensioners')->store('pensioners'));

            $error = $import->getError();

            if (isset($error)) {
                dd($error);
                toast($error, 'error');
                return back();
            }

            return redirect()->route("wg.screenPensionerUpload", [$request->workgroup, $uploadSession]);

        } catch (\Exception $e) {
            toast($e->getMessage(), 'error');
            return back();
        }
    }

    /**
     * screenPensionerUpload
     *
     * @param mixed workgroup
     * @param mixed uploadSession
     *
     * @return void
     */
    public function screenPensionerUpload($workgroup, $uploadSession)
    {
        $pensioners = TempPensioners::where("workgroup_id", $workgroup)->where("upload_session", $uploadSession)->where("imported", 0)->get();
        foreach ($pensioners as $pens) {
            //Check if File Number Already Exist
            $fileExist = DB::table('personal_information')
                ->where('file_number', $pens->file_number)
                ->union(
                    DB::table('incoming_pensioners')->where('file_number', $pens->file_number)
                )->exists();

            if ($fileExist === true) {
                $pens->comment = "A User Already Exist for the provided File Number";
                $pens->save();
            }

            //Check if Account Number Already Exist
            $accountNoExist = DB::table('personal_information')
                ->where('account_number', $pens->account_number)
                ->union(
                    DB::table('incoming_pensioners')->where('account_number', $pens->account_number)
                )->exists();

            if ($accountNoExist === true) {
                $pens->comment = "A User Already Exist with the provided Account Number";
                $pens->save();
            }

            if ($accountNoExist === false && $fileExist === false) {
                $pens->imported = 1;
                $pens->comment  = null;
                $pens->save();

            }

        }

        return redirect()->route("wg.pensionerUploadReport", [$workgroup, $uploadSession]);
    }

    /**
     * pensionerUploadReport
     *
     * @param mixed uploadSession
     * @param mixed $workgroup
     *
     * @return void
     */
    public function pensionerUploadReport($workgroup, $uploadSession)
    {
        $uploadedPensioners = TempPensioners::where("workgroup_id", $workgroup)->where("upload_session", $uploadSession)->get();
        $uploadErrors       = TempPensioners::where("workgroup_id", $workgroup)->where("upload_session", $uploadSession)->where("imported", 0)->count();
        return view("workgroup.pensioner_upload_report", compact("uploadSession", "uploadedPensioners", "uploadErrors", "workgroup"));
    }

    /**
     * updatePensionerUploadData
     *
     * @param Request request
     *
     * @return void
     */
    public function updatePensionerUploadData(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'upload_id'      => 'required',
            'account_number' => 'required',
            'file_number'    => 'required',
        ]);

        if ($validator->fails()) {
            $errors = $validator->errors()->all();
            $errors = implode("<br>", $errors);
            toast($errors, 'error');
            return back();
        }

        $pensioner                 = TempPensioners::find($request->upload_id);
        $pensioner->account_number = $request->account_number;
        $pensioner->file_number    = $request->file_number;
        if ($pensioner->save()) {
            toast('Update Successful', 'success');
            return redirect()->route("wg.screenPensionerUpload", [$pensioner->workgroup_id, $pensioner->upload_session]);
        } else {
            toast('Something went wrong. Please try again', 'error');
            return back();
        }
    }

    /**
     * finalizePensionerDataUpload
     *
     * @param mixed workgroup
     * @param mixed uploadSession
     *
     * @return void
     */
    public function finalizePensionerDataUpload($workgroup, $uploadSession)
    {
        try {
            DB::beginTransaction();

            $uploadedPensioners = TempPensioners::where("workgroup_id", $workgroup)->where("upload_session", $uploadSession)->get();

            foreach ($uploadedPensioners as $pens) {
                $pensioner                  = new IncomingPensioners;
                $pensioner->workgroup_id    = $pens->workgroup_id;
                $pensioner->subhead_number  = $pens->subhead_number;
                $pensioner->bippiis_number  = $pens->file_number;
                $pensioner->file_number     = $pens->file_number;
                $pensioner->surname         = $pens->surname;
                $pensioner->first_name      = $pens->first_name;
                $pensioner->other_names     = $pens->other_names;
                $pensioner->annual_pension  = $pens->annual_pension;
                $pensioner->monthly_pension = (double) ($pens->annual_pension / 12);
                $pensioner->gratuity        = $pens->gratuity;
                $pensioner->bank            = $pens->bank;
                $pensioner->account_number  = $pens->account_number;
                $pensioner->save();

                $pens->delete();

            }

            DB::commit();

            toast('Pensioners Data Uploaded Successful.', 'success');
            return redirect()->route("wg.uncapturedPensioners", [$workgroup]);
        } catch (\Exception $e) {
            DB::rollback();
            report($e);

            toast('Something went wrong. Please try again', 'error');
            return back();
        }
    }

    /**
     * capturedPensioners
     *
     * @param mixed workgroup
     *
     * @return void
     */
    public function capturedPensioners($workgroup)
    {
        $pensioners = PersonalInformation::where("capture_status", 'completed')->get();
        return view("workgroup.captured_pensioners", compact("pensioners"));
    }

    /**
     * pensionerDetails
     *
     * @param mixed workgroup
     * @param mixed id
     *
     * @return void
     */
    public function pensionerDetails($workgroup, $id)
    {
        $pensioner = PersonalInformation::find($id);
        $documents = UploadedDocuments::where("pensioner_id", $id)->get();
        return view("workgroup.pensioner_details", compact("pensioner", "documents"));
    }

    /**
     * printPensionerSlip
     *
     * @param mixed workgroup
     * @param mixed id
     *
     * @return void
     */
    public function printPensionerSlip($workgroup, $id)
    {
        $pensioner = PersonalInformation::find($id);
        $qrcodeURL = route("qrcode.pensioner", [$pensioner->id]);
        return view("workgroup.print_slip", compact("pensioner", "qrcodeURL"));
    }

    /**
     * viewPensionerPaymentsHistory
     *
     * @param mixed workgroup
     * @param mixed id
     *
     * @return void
     */
    public function viewPensionerPaymentsHistory($workgroup, $id)
    {
        $pensioner = PersonalInformation::find($id);
        if (isset($pensioner)) {
            $config = PaymentConfig::where("pensioner_id", $pensioner->id)->first();
            if (isset($config)) {
                if ($config->status == "active") {
                    $paymentHistory = PaymentRecords::where("pensioner_id", $pensioner->id)->get();
                    $totalGratuity  = PaymentRecords::where("pensioner_id", $pensioner->id)->where("payment_type", "gratuity")->sum("amount");
                    $totalArrears   = PaymentRecords::where("pensioner_id", $pensioner->id)->where("payment_type", "pension arrears")->sum("amount");
                    return view("workgroup.pensioner_payments", compact("paymentHistory", "pensioner", "totalGratuity", "totalArrears"));
                } else if ($config->status == "blocked") {
                    $totals  = (float) ($pensioner->gratuity->total_gratuity + $pensioner->gratuity->pension_arrears);
                    $balance = (float) ($totals - $config->amount_collected);
                    return view("workgroup.blocked_file", compact("pensioner", "totals", "balance"));
                } else {
                    $paymentHistory = PaymentRecords::where("pensioner_id", $pensioner->id)->get();
                    $totalGratuity  = PaymentRecords::where("pensioner_id", $pensioner->id)->where("payment_type", "gratuity")->sum("amount");
                    $totalArrears   = PaymentRecords::where("pensioner_id", $pensioner->id)->where("payment_type", "pension arrears")->sum("amount");
                    return view("workgroup.closed_file", compact("paymentHistory", "pensioner", "totalGratuity", "totalArrears"));
                }
            } else {
                toast('No Payment Configuration Found For This Pensioner.', 'error');
                return back();
            }
        } else {
            toast('We could not find a pensioner with the provided file number.', 'error');
            return back();
        }
    }

    /**
     * findPensioner
     *
     * @return void
     */
    public function findPensioner($workgroup)
    {
        $pensioner = null;
        return view("workgroup.find_pensioner", compact("pensioner", "workgroup"));
    }

    /**
     * searchPensioner
     *
     * @param Request request
     *
     * @return void
     */
    public function searchPensioner(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'file_number'  => 'required',
            'workgroup_id' => 'required',
        ]);

        if ($validator->fails()) {
            $errors = $validator->errors()->all();
            $errors = implode("<br>", $errors);
            toast($errors, 'error');
            return back();
        }

        $pensioner = PersonalInformation::where("file_number", $request->file_number)->where("workgroup_id", $request->workgroup_id)
            ->where("capture_status", 'completed')->first();
        if (isset($pensioner)) {
            $workgroup = $request->workgroup_id;
            return view("workgroup.find_pensioner", compact("pensioner", "workgroup"));

        } else {
            toast('We could not find a pensioner with the provided file number.', 'error');
            return redirect()->route("wg.findPensioner", [$request->workgroup_id]);
        }
    }

    /**
     * verificationConfig
     *
     * @return void
     */
    public function verificationConfig($id)
    {
        $schedules = VerificationSchedule::orderBy("id", "desc")->get();
        return view("workgroup.verification_schedule", compact("schedules", "id"));
    }

    /**
     * storeVerificationSchedule
     *
     * @param Request request
     *
     * @return void
     */
    public function storeVerificationSchedule(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'month'             => 'required',
            'year'              => 'required',
            'commencement_date' => 'required',
            'closing_date'      => 'required',
            'workgroup_id'      => 'required',
        ]);

        if ($validator->fails()) {
            $errors = $validator->errors()->all();
            $errors = implode("<br>", $errors);
            toast($errors, 'error');
            return back();
        }

        try {

            DB::beginTransaction();

            $closePrevious = VerificationSchedule::whereIn("status", ["scheduled", "on going"])->update(["status" => "closed"]);

            $schedule                    = new VerificationSchedule;
            $schedule->workgroup_id      = $request->workgroup_id;
            $schedule->period            = $request->month . ", " . $request->year;
            $schedule->month             = $request->month;
            $schedule->year              = $request->year;
            $schedule->commencement_date = $request->commencement_date;
            $schedule->closing_date      = $request->closing_date;
            $schedule->save();

            DB::commit();
            toast('Schedule Created Successfully.', 'success');
            return back();

        } catch (\Throwable $e) {
            DB::rollback();
            report($e);
            toast('Something Went Wrong. Please Try Again', 'error');
            return back();
        }
    }

    public function updateVerificationSchedule(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'month'             => 'required',
            'year'              => 'required',
            'commencement_date' => 'required',
            'closing_date'      => 'required',
            'schedule_id'       => 'required',
        ]);

        if ($validator->fails()) {
            $errors = $validator->errors()->all();
            $errors = implode("<br>", $errors);
            toast($errors, 'error');
            return back();
        }

        $schedule                    = VerificationSchedule::find($request->schedule_id);
        $schedule->period            = $request->month . ", " . $request->year;
        $schedule->month             = $request->month;
        $schedule->year              = $request->year;
        $schedule->commencement_date = $request->commencement_date;
        $schedule->closing_date      = $request->closing_date;
        if ($schedule->save()) {
            toast('Schedule Updated Successfully.', 'success');
            return back();
        } else {
            toast('Something Went Wrong. Please Try Again.', 'error');
            return back();
        }
    }

    /**
     * viewPaymentRecords
     *
     * @param mixed workgroup
     *
     * @return void
     */
    public function viewPaymentRecords($workgroup)
    {
        $pensioners = PersonalInformation::where("workgroup_id", $workgroup)->where("capture_status", 'completed')->get();
        return view("workgroup.payment_records", compact("pensioners", "workgroup"));
    }

    /**
     * editPensionerDetails
     *
     * @param mixed id
     *
     * @return void
     */
    public function editPensionerDetails($id)
    {
        $persData       = PersonalInformation::find($id);
        $pensionData    = PensionInformation::where("pensioner_id", $id)->first();
        $gratuityData   = GratuityInformation::where("pensioner_id", $id)->first();
        $employmentData = EmploymentInformation::where("pensioner_id", $id)->first();
        $lgas           = Lga::all();
        $banks          = Banks::all();
        return view("workgroup.edit_pensioner", compact("persData", "pensionData", "gratuityData", "lgas", "banks", 'employmentData'));
    }

    /**
     * updatePersonalDetails
     *
     * @param Request request
     *
     * @return void
     */
    public function updatePersonalDetails(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'pensioner_id'       => 'required',
            'file_number'        => 'required',
            'surname'            => 'required',
            'first_name'         => 'required',
            'other_names'        => 'nullable',
            'gender'             => 'required',
            'date_of_birth'      => 'required',
            'phone_number'       => 'required',
            'pensioner_category' => 'required',
            'payroll_status'     => 'required',
            'permanent_address'  => 'required',
            'lga'                => 'required',
            'bank'               => 'required',
            'account_number'     => 'required',
            'bvn'                => 'required',
        ]);

        if ($validator->fails()) {
            $errors = $validator->errors()->all();
            $errors = implode("<br>", $errors);
            toast($errors, 'error');
            return back();
        }

        $persData                    = PersonalInformation::find($request->pensioner_id);
        $persData->file_number       = $request->file_number;
        $persData->surname           = $request->surname;
        $persData->first_name        = $request->first_name;
        $persData->other_names       = $request->other_names;
        $persData->gender            = $request->gender;
        $persData->dob               = $request->date_of_birth;
        $persData->phone_number      = $request->phone_number;
        $persData->category          = $request->pensioner_category;
        $persData->payroll_status    = $request->payroll_status;
        $persData->permanent_address = $request->permanent_address;
        $persData->lga               = $request->lga;
        $persData->bank              = $request->bank;
        $persData->account_number    = $request->account_number;
        $persData->bvn               = $request->bvn;
        if ($persData->save()) {
            toast('Pensioner Personal Information Updated Successfully.', 'success');
            return back();
        } else {
            toast('Something Went Wrong. Please Try Again Later.', 'error');
            return back();
        }
    }

    /**
     * updateEmploymentInfo
     *
     * @param Request request
     *
     * @return void
     */
    public function updateEmploymentInfo(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'pensioner_id'     => 'required',
            'appointment_date' => 'required',
            'grade_level'      => 'required',
            'last_step'        => 'required',
            'promotion_date'   => 'required',
            'retirement_date'  => 'required',
            'lga_retired'      => 'required',
            'rank'             => 'required',
            'years_served'     => 'required',
            'months_served'    => 'nullable',
            'classification'   => 'required',
        ]);

        if ($validator->fails()) {
            $errors = $validator->errors()->all();
            $errors = implode("<br>", $errors);
            toast($errors, 'error');
            return back();
        }

        $employmentData                   = EmploymentInformation::where("pensioner_id", $request->pensioner_id)->first();
        $employmentData->appointment_date = $request->appointment_date;
        $employmentData->grade_level      = $request->grade_level;
        $employmentData->step             = $request->last_step;
        $employmentData->promotion_date   = $request->promotion_date;
        $employmentData->retirement_date  = $request->retirement_date;
        $employmentData->lga_retired      = $request->lga_retired;
        $employmentData->rank             = $request->rank;
        $employmentData->years_served     = str_ireplace("Years", "", $request->years_served);
        $employmentData->months_served    = str_ireplace("Months", "", $request->months_served);
        $employmentData->classification   = $request->classification;
        if ($employmentData->save()) {
            toast('Pensioner Employment Information Updated Successfully.', 'success');
            return back();
        } else {
            toast('Something Went Wrong. Please Try Again Later.', 'error');
            return back();
        }
    }

    /**
     * updateMonthlyPension
     *
     * @param Request request
     *
     * @return void
     */
    public function updateMonthlyPension(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'pensioner_id'            => 'required',
            'annual_pension'          => 'required|numeric',
            'initial_monthly_pension' => 'required|numeric',
            'current_monthly_pension' => 'required|numeric',
        ]);

        if ($validator->fails()) {
            $errors = $validator->errors()->all();
            $errors = implode("<br>", $errors);
            toast($errors, 'error');
            return back();
        }

        $pensionData                          = PensionInformation::where("pensioner_id", $request->pensioner_id)->first();
        $pensionData->annual_pension          = $request->annual_pension;
        $pensionData->initial_monthly_pension = $request->initial_monthly_pension;
        $pensionData->current_monthly_pension = $request->current_monthly_pension;
        if ($pensionData->save()) {
            toast('Pensioner Monthly Pension Information Updated Successfully.', 'success');
            return back();
        } else {
            toast('Something Went Wrong. Please Try Again Later.', 'error');
            return back();
        }
    }

    /**
     * updateGratuityDetails
     *
     * @param Request request
     *
     * @return void
     */
    public function updateGratuityDetails(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'pensioner_id'        => 'required',
            'total_gratuity'      => 'required|numeric',
            'pension_arrears'     => 'required|numeric',
            'death_arrears'       => 'required|numeric',
            'pension_arrears_30'  => 'required|numeric',
            'pension_arrears_142' => 'required|numeric',
            'pension_arrears_150' => 'required|numeric',
            'federal_share'       => 'required|numeric',
            'increment_arrears'   => 'required|numeric',
        ]);

        if ($validator->fails()) {
            $errors = $validator->errors()->all();
            $errors = implode("<br>", $errors);
            toast($errors, 'error');
            return back();
        }

        $grandTotal = ($request->total_gratuity + $request->pension_arrears + $request->death_arrears + $request->pension_arrears_30 + $request->pension_arrears_142 + $request->pension_arrears_150 + $request->federal_share + $request->increment_arrears);

        $gratuityData                    = GratuityInformation::where("pensioner_id", $request->pensioner_id)->first();
        $gratuityData->total_gratuity    = $request->total_gratuity;
        $gratuityData->pension_arrears   = $request->pension_arrears;
        $gratuityData->pa_5years         = $request->death_arrears;
        $gratuityData->pa_30percent      = $request->pension_arrears_30;
        $gratuityData->pa_142percent     = $request->pension_arrears_142;
        $gratuityData->pa_150percent     = $request->pension_arrears_150;
        $gratuityData->federal_share     = $request->federal_share;
        $gratuityData->increment_arrears = $request->increment_arrears;
        $gratuityData->grand_total       = $grandTotal;
        if ($gratuityData->save()) {
            toast('Pensioner Gratuity Information Updated Successfully.', 'success');
            return back();
        } else {
            toast('Something Went Wrong. Please Try Again Later.', 'error');
            return back();
        }
    }

    /**
     * payroll
     *
     * @return void
     */
    public function payroll()
    {
        alert()->info("This Feature will be live soon.");
        return back();
    }

    /**
     * incomingPensioners
     *
     * @return void
     */
    public function incomingPensioners($workgroup)
    {
        $year = request()->retirement_year ?? date("Y");

        if ($workgroup == 1) {

            //State Pension Commission
            $baseUrl  = env("CS_BASE_URL") . "/" . $year;
            $response = Http::accept('application/json')->withHeaders([
                'Authorization' => "Bearer " . env('CS_BEARER'),
            ])->get($baseUrl);

            $retiringOfficers = $response->collect("data");

        } else {

            //Local Government Pension Commission
            $baseUrl  = env("CS_BASE_URL") . "/" . $year;
            $response = Http::accept('application/json')->withHeaders([
                'Authorization' => "Bearer " . env('CS_BEARER'),
            ])->get($baseUrl);

            $retiringOfficers = $response->collect("data");

        }

        // foreach ($retiringOfficers as $ret) {
        //     dd($ret);
        // }
        // $retiringOfficers = RetiringOfficer::where("workgroup_id", $workgroup)->whereYear("retirement_date", $year)->get();
        return view("workgroup.retiring_officers", compact("retiringOfficers", "year"));
    }

    /**
     * reports
     *
     * @return void
     */
    public function reports()
    {
        return view("workgroup.reports.index");
    }
}
