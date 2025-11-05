<?php
namespace App\Http\Controllers\Workgroup;

use App\Http\Controllers\Controller;
use App\Models\Banks;
use App\Models\EmploymentInformation;
use App\Models\GratuityInformation;
use App\Models\IncomingPensioners;
use App\Models\Lga;
use App\Models\NextofKin;
use App\Models\PaymentConfig;
use App\Models\PaymentRecords;
use App\Models\PensionInformation;
use App\Models\PersonalInformation;
use App\Models\UploadedDocuments;
use App\Models\User;
use Auth;
use DateTime;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class DataEntryController extends Controller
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
        $params    = [
            "awaitingCapture"   => IncomingPensioners::whereNull("user_id")->where("capture_status", "pending")->count(),
            "incompleteCapture" => IncomingPensioners::where("user_id", Auth::user()->id)->where("capture_status", "pending")->count(),
            "captured"          => PersonalInformation::where("user_id", Auth::user()->id)->where("capture_status", 'completed')->count(),
        ];
        return view("entrystaff.dashboard", compact("params", "workGroup"));

    }

    /**
     * changePassword
     *
     * @return void
     */
    public function changePassword()
    {
        return view("entrystaff.change_password");
    }

    /**
     * newPensionerCapture
     *
     * @return void
     */
    public function newPensionerCapture($workgroup)
    {
        $pensioner = null;
        return view("entrystaff.new_capture", compact("pensioner", "workgroup"));
    }

    /**
     * initiateDataCapture
     *
     * @param Request request
     *
     * @return void
     */
    public function initiateDataCapture(Request $request)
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

        $pensioner = IncomingPensioners::withTrashed()->where("file_number", $request->file_number)->where("workgroup_id", $request->workgroup_id)->first();
        if (isset($pensioner)) {
            if ($pensioner->capture_status == "pending") {
                if (! isset($pensioner->user_id)) {
                    $workgroup = $request->workgroup_id;
                    return view("entrystaff.new_capture", compact("pensioner", "workgroup"));

                } else {
                    toast('Please Use The Resume Pensioner Capture Option.', 'error');
                    return back();
                }
            } else {
                toast('The pensioner with the provided file number has already been captured.', 'error');
                return back();
            }
        } else {
            toast('We could not find a pensioner with the provided file number.', 'error');
            return back();
        }
    }

    /**
     * personalInformation
     *
     * @param mixed workgroup
     * @param mixed id
     *
     * @return void
     */
    public function personalInformation($workgroup, $id)
    {
        $pensioner = IncomingPensioners::find($id);
        $lgas      = Lga::all();
        return view("entrystaff.personal_information", compact("workgroup", "pensioner", "lgas"));
    }

    /**
     * storePersonalInfo
     *
     * @param Request request
     *
     * @return void
     */
    public function storePersonalInfo(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'upload_id'         => 'required',
            'permanent_address' => 'required',
            'nok_surname'       => 'required',
            'nok_first_name'    => 'required',
            'gender'            => 'required',
            'life_status'       => 'required',
            'nok_relationship'  => 'required',
            'payroll_status'    => 'required',
            'nok_address'       => 'required',
            'dob'               => 'required',
            'lga_origin'        => 'required',
        ]);

        if ($validator->fails()) {
            $errors = $validator->errors()->all();
            $errors = implode("<br>", $errors);
            toast($errors, 'error');
            return back();
        }

        DB::beginTransaction();
        try {

            $pensioner = IncomingPensioners::find($request->upload_id);
            if (isset($pensioner)) {
                $personalInfo                    = new PersonalInformation;
                $personalInfo->workgroup_id      = $pensioner->workgroup_id;
                $personalInfo->user_id           = Auth::user()->id;
                $personalInfo->file_number       = $pensioner->file_number;
                $personalInfo->bippiis_number    = $pensioner->bippiis_number;
                $personalInfo->surname           = $pensioner->surname;
                $personalInfo->first_name        = $pensioner->first_name;
                $personalInfo->other_names       = isset($request->other_names) ? $request->other_names : $pensioner->other_names;
                $personalInfo->dob               = $this->formatDate($request->dob);
                $personalInfo->lga               = $request->lga_origin;
                $personalInfo->phone_number      = $request->phone_number;
                $personalInfo->gender            = $request->gender;
                $personalInfo->permanent_address = $request->permanent_address;
                $personalInfo->category          = $request->life_status;
                $personalInfo->payroll_status    = $request->payroll_status;
                $personalInfo->capture_location  = Auth::user()->location_assigned;
                $personalInfo->save();

                $nokInfo                  = new NextofKin;
                $nokInfo->pensioner_id    = $personalInfo->id;
                $nokInfo->surname         = $request->nok_surname;
                $nokInfo->first_name      = $request->nok_first_name;
                $nokInfo->other_names     = $request->nok_other_names;
                $nokInfo->phone_number    = $request->nok_phone;
                $nokInfo->contact_address = $request->nok_address;
                $nokInfo->relationship    = $request->nok_relationship;
                $nokInfo->save();

                $pensioner->user_id         = Auth::user()->id;
                $pensioner->capture_tracker = "employment info";
                $pensioner->save();

                DB::commit();

                return redirect()->route("de.employmentInformation", [$pensioner->workgroup_id, $personalInfo->id]);

            } else {
                toast('Something Went Wrong. Please Try Again Later.', 'error');
                return back();
            }
        } catch (\Exception $e) {
            DB::rollback();
            report($e);
            toast('Something went wrong. Please try again' . $e->getMessage(), 'error');
            return back();
        }
    }

    /**
     * employmentInformation
     *
     * @param mixed workGroup
     * @param mixed id
     *
     * @return void
     */
    public function employmentInformation($workgroup, $id)
    {
        $pensioner = PersonalInformation::find($id);
        $lgas      = Lga::all();
        return view("entrystaff.employment_information", compact("workgroup", "pensioner", "lgas"));
    }

    /**
     * storeEmploymentInfo
     *
     * @param Request request
     *
     * @return void
     */

    public function storeEmploymentInfo(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'pensioner_id'     => 'required',
            'appointment_date' => 'required',
            'years'            => 'required',
            'month'            => 'required',
            'last_promotion'   => 'required',
            'classification'   => 'required',
            'retirement_date'  => 'required',
            'rank'             => 'required',
            'lga_retired'      => 'required',
            'grade_level'      => 'required',
            'step'             => 'required',
        ]);

        if ($validator->fails()) {
            $errors = $validator->errors()->all();
            $errors = implode("<br>", $errors);
            toast($errors, 'error');
            return back();
        }

        DB::beginTransaction();
        try {

            $pensioner = PersonalInformation::find($request->pensioner_id);
            if (isset($pensioner)) {
                $employmentInfo                   = new EmploymentInformation;
                $employmentInfo->pensioner_id     = $pensioner->id;
                $employmentInfo->appointment_date = $this->formatDate($request->appointment_date);
                $employmentInfo->retirement_date  = $this->formatDate($request->retirement_date);
                $employmentInfo->promotion_date   = $this->formatDate($request->last_promotion);
                $employmentInfo->lga_retired      = $request->lga_retired;
                $employmentInfo->grade_level      = $request->grade_level;
                $employmentInfo->step             = $request->step;
                $employmentInfo->classification   = $request->classification;
                $employmentInfo->years_served     = $request->years;
                $employmentInfo->months_served    = $request->month;
                $employmentInfo->rank             = $request->rank;
                $employmentInfo->save();

                $data                  = IncomingPensioners::where("file_number", $pensioner->file_number)->first();
                $data->capture_tracker = "pension info";
                $data->save();

                DB::commit();

                return redirect()->route("de.pensionInformation", [$pensioner->workgroup_id, $pensioner->id]);

            } else {
                toast('Something Went Wrong. Please Try Again Later.', 'error');
                return back();
            }
        } catch (\Exception $e) {
            DB::rollback();
            report($e);
            toast('Something went wrong. Please try again' . $e->getMessage(), 'error');
            return back();
        }
    }

    /**
     * pensionInformation
     *
     * @param mixed workgroup
     * @param mixed id
     *
     * @return void
     */
    public function pensionInformation($workgroup, $id)
    {
        $pensioner = PersonalInformation::find($id);
        $banks     = Banks::all();
        return view("entrystaff.pension_information", compact("workgroup", "pensioner", "banks"));
    }

    /**
     * storePensionInfo
     *
     * @param Request request
     *
     * @return void
     */
    public function storePensionInfo(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'pensioner_id'            => 'required',
            'annual_pension'          => 'required',
            'initial_monthly_pension' => 'required',
            'current_monthly_pension' => 'required',
            'bank'                    => 'required',
            'account_number'          => 'required',
            'bvn'                     => 'required',
        ]);

        if ($validator->fails()) {
            $errors = $validator->errors()->all();
            $errors = implode("<br>", $errors);
            toast($errors, 'error');
            return back();
        }

        DB::beginTransaction();
        try {

            $pensioner = PersonalInformation::find($request->pensioner_id);
            if (isset($pensioner)) {
                $pensionInfo                          = new PensionInformation;
                $pensionInfo->pensioner_id            = $pensioner->id;
                $pensionInfo->annual_pension          = $request->annual_pension;
                $pensionInfo->initial_monthly_pension = $request->initial_monthly_pension;
                $pensionInfo->current_monthly_pension = $request->current_monthly_pension;
                $pensionInfo->save();

                $pensioner->bank           = $request->bank;
                $pensioner->account_number = $request->account_number;
                $pensioner->bvn            = $request->bvn;
                $pensioner->save();

                $data                  = IncomingPensioners::where("file_number", $pensioner->file_number)->first();
                $data->capture_tracker = "gratuity info";
                $data->save();

                DB::commit();

                return redirect()->route("de.gratuityInformation", [$pensioner->workgroup_id, $pensioner->id]);

            } else {
                toast('Something Went Wrong. Please Try Again Later.', 'error');
                return back();
            }
        } catch (\Exception $e) {
            DB::rollback();
            report($e);
            toast('Something went wrong. Please try again' . $e->getMessage(), 'error');
            return back();
        }
    }

    /**
     * gratuityInformation
     *
     * @param mixed workgroup
     * @param mixed id
     *
     * @return void
     */
    public function gratuityInformation($workgroup, $id)
    {
        $pensioner = PersonalInformation::find($id);
        return view("entrystaff.gratuity_information", compact("workgroup", "pensioner"));
    }

    /**
     * storeGratuityInfo
     *
     * @param Request request
     *
     * @return void
     */
    public function storeGratuityInfo(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'pensioner_id'            => 'required',
            'total_gratuity'          => 'required',
            'pension_arrears5'        => 'required',
            'pension_arrears'         => 'required',
            'pension_arrears150'      => 'required',
            'pension_arrears30'       => 'required',
            'federal_share'           => 'required',
            'pension_arrears142'      => 'required',
            'other_increment_arrears' => 'required',
            'grand_total'             => 'required',
        ]);

        if ($validator->fails()) {
            $errors = $validator->errors()->all();
            $errors = implode("<br>", $errors);
            toast($errors, 'error');
            return back();
        }

        DB::beginTransaction();
        try {

            $pensioner = PersonalInformation::find($request->pensioner_id);
            if (isset($pensioner)) {
                $gratuityInfo                    = new GratuityInformation;
                $gratuityInfo->pensioner_id      = $pensioner->id;
                $gratuityInfo->total_gratuity    = $request->total_gratuity;
                $gratuityInfo->pension_arrears   = $request->pension_arrears;
                $gratuityInfo->pa_5years         = $request->pension_arrears5;
                $gratuityInfo->pa_30percent      = $request->pension_arrears30;
                $gratuityInfo->pa_150percent     = $request->pension_arrears150;
                $gratuityInfo->pa_142percent     = $request->pension_arrears142;
                $gratuityInfo->federal_share     = $request->federal_share;
                $gratuityInfo->increment_arrears = $request->other_increment_arrears;
                $gratuityInfo->grand_total       = preg_replace("/,/", "", $request->grand_total);
                $gratuityInfo->save();

                $data                  = IncomingPensioners::where("file_number", $pensioner->file_number)->first();
                $data->capture_tracker = "document upload";
                $data->save();

                DB::commit();

                return redirect()->route("de.documentUpload", [$pensioner->workgroup_id, $pensioner->id]);

            } else {
                toast('Something Went Wrong. Please Try Again Later.', 'error');
                return back();
            }
        } catch (\Exception $e) {
            DB::rollback();
            report($e);
            toast('Something went wrong. Please try again' . $e->getMessage(), 'error');
            return back();
        }
    }

    /**
     * documentUpload
     *
     * @param mixed workgroup
     * @param mixed id
     *
     * @return void
     */
    public function documentUpload($workgroup, $id)
    {
        $pensioner = PersonalInformation::find($id);
        $documents = UploadedDocuments::where("pensioner_id", $id)->get();
        return view("entrystaff.document_uploads", compact("workgroup", "pensioner", "documents"));
    }

    public function storeDocument(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'pensioner_id'   => 'required',
            'document_title' => 'required',
            'document'       => 'image|mimes:jpeg,png,jpg|max:200',
        ]);

        if ($validator->fails()) {
            $errors = $validator->errors()->all();
            $errors = implode("<br>", $errors);
            toast($errors, 'error');
            return back();
        }

        DB::beginTransaction();
        try {

            $pensioner = PersonalInformation::find($request->pensioner_id);
            if (isset($pensioner)) {
                $document                 = new UploadedDocuments;
                $document->pensioner_id   = $pensioner->id;
                $document->user_id        = Auth::user()->id;
                $document->document_title = $request->document_title;
                if ($request->has('document')) {
                    $image    = $request->file('document');
                    $filename = "/images/pensionerdocs/" . time() . "." . $image->getClientOriginalName();
                    $path     = public_path('/images/pensionerdocs/');
                    $image->move($path, $filename);
                }
                $document->document = $filename;
                $document->save();

                $data                  = IncomingPensioners::where("file_number", $pensioner->file_number)->first();
                $data->capture_tracker = "preview";
                $data->save();

                DB::commit();

                return redirect()->route("de.preview", [$pensioner->workgroup_id, $pensioner->id]);

            } else {
                toast('Something Went Wrong. Please Try Again Later.', 'error');
                return back();
            }
        } catch (\Exception $e) {
            DB::rollback();
            report($e);
            toast('Something went wrong. Please try again' . $e->getMessage(), 'error');
            return back();
        }
    }

    /**
     * initiatePreview
     *
     * @param Request request
     *
     * @return void
     */
    public function initiatePreview(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'pensioner_id' => 'required',
        ]);

        if ($validator->fails()) {
            $errors = $validator->errors()->all();
            $errors = implode("<br>", $errors);
            toast($errors, 'error');
            return back();
        }

        $pensioner = PersonalInformation::find($request->pensioner_id);
        return redirect()->route("de.previewCapture", [$pensioner->workgroup_id, $pensioner->id]);
    }

    /**
     * previewCapture
     *
     * @param mixed workgroup
     * @param mixed id
     *
     * @return void
     */
    public function previewCapture($workgroup, $id)
    {
        $pensioner = PersonalInformation::find($id);
        $documents = UploadedDocuments::where("pensioner_id", $id)->get();
        return view("entrystaff.preview_capture", compact("workgroup", "pensioner", "documents"));
    }

    /**
     * finalizeCapture
     *
     * @param Request request
     *
     * @return void
     */
    public function finalizeCapture(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'pensioner_id' => 'required',
        ]);

        if ($validator->fails()) {
            $errors = $validator->errors()->all();
            $errors = implode("<br>", $errors);
            toast($errors, 'error');
            return back();
        }

        DB::beginTransaction();
        try {

            $pensioner            = PersonalInformation::find($request->pensioner_id);
            $data                 = IncomingPensioners::where("file_number", $pensioner->file_number)->first();
            $data->capture_status = "captured";
            $data->save();

            $data->delete();

            DB::commit();

            toast('Pensioner Information Captured Successfully.', 'success');
            return redirect()->route("de.capturedPensioners", [$pensioner->workgroup_id]);

        } catch (\Exception $e) {
            DB::rollback();
            report($e);
            toast('Something went wrong. Please try again' . $e->getMessage(), 'error');
            return back();
        }

    }

    /**
     * resumePensionerCapture
     *
     * @return void
     */
    public function resumePensionerCapture($workgroup)
    {
        $pensioner = null;
        return view("entrystaff.resume_capture", compact("pensioner", "workgroup"));
    }

    /**
     * trackDataCapture
     *
     * @param Request request
     *
     * @return void
     */
    public function trackDataCapture(Request $request)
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

        $data = IncomingPensioners::withTrashed()->where("file_number", $request->file_number)->where("workgroup_id", $request->workgroup_id)->first();
        if (isset($data)) {
            if ($data->capture_status == "pending") {
                if ($data->capture_tracker == "employment info") {
                    $pensioner = PersonalInformation::where("file_number", $data->file_number)->first();
                    return redirect()->route("de.employmentInformation", [$pensioner->workgroup_id, $pensioner->id]);

                } else if ($data->capture_tracker == "pension info") {
                    $pensioner = PersonalInformation::where("file_number", $data->file_number)->first();
                    return redirect()->route("de.pensionInformation", [$pensioner->workgroup_id, $pensioner->id]);

                } else if ($data->capture_tracker == "gratuity info") {
                    $pensioner = PersonalInformation::where("file_number", $data->file_number)->first();
                    return redirect()->route("de.gratuityInformation", [$pensioner->workgroup_id, $pensioner->id]);

                } else if ($data->capture_tracker == "document upload") {
                    $pensioner = PersonalInformation::where("file_number", $data->file_number)->first();
                    return redirect()->route("de.documentUpload", [$pensioner->workgroup_id, $pensioner->id]);

                } else if ($data->capture_tracker == "preview") {
                    $pensioner = PersonalInformation::where("file_number", $data->file_number)->first();
                    return redirect()->route("de.preview", [$pensioner->workgroup_id, $pensioner->id]);
                }
            } else {
                toast('The pensioner with the provided file number has already been captured.', 'error');
                return back();
            }
        } else {
            toast('We could not find a pensioner with the provided file number.', 'error');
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
        $pensioners = PersonalInformation::where("user_id", Auth::user()->id)->where("capture_status", 'completed')->get();
        return view("entrystaff.captured_pensioners", compact("pensioners"));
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
        return view("entrystaff.pensioner_details", compact("pensioner", "documents"));
    }

    /**
     * findPensioner
     *
     * @return void
     */
    public function findPensioner($workgroup)
    {
        $pensioner = null;
        return view("entrystaff.find_pensioner", compact("pensioner", "workgroup"));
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

        $pensioner = PersonalInformation::where("file_number", $request->file_number)->where("workgroup_id", $request->workgroup_id)->where("capture_status", 'completed')->first();
        if (isset($pensioner)) {
            $captureStatus = IncomingPensioners::withTrashed()->where("file_number", $pensioner->file_number)->first();
            if ($captureStatus->capture_status != "captured") {
                toast("This Pensioner's Data Capture Process Is Yet To Be Completed. Please Complete Data Capture", 'error');
                return back();
            }

            $workgroup = $request->workgroup_id;
            return view("entrystaff.find_pensioner", compact("pensioner", "workgroup"));

        } else {
            toast('We could not find a pensioner with the provided file number.', 'error');
            return redirect()->route("de.findPensioner", [$request->workgroup_id]);
        }
    }

    /**
     * initiatePensionerPayments
     *
     * @return void
     */
    public function initiatePensionerPayments($workgroup)
    {
        return view("entrystaff.initiate_payments", compact("workgroup"));
    }

    /**
     * retrievePensionerConfig
     *
     * @param Request request
     *
     * @return void
     */
    public function retrievePensionerConfig(Request $request)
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

        $pensioner = PersonalInformation::where("file_number", $request->file_number)->where("workgroup_id", $request->workgroup_id)->first();
        if (isset($pensioner)) {

            $captureStatus = IncomingPensioners::withTrashed()->where("file_number", $pensioner->file_number)->first();
            if ($captureStatus->capture_status != "captured") {
                toast("This Pensioner's Data Capture Process Is Yet To Be Completed. Please Complete Data Capture", 'error');
                return back();
            }

            $config = PaymentConfig::where("pensioner_id", $pensioner->id)->first();
            if (isset($config)) {
                return redirect()->route("de.documentPensionerPayment", [$pensioner->workgroup_id, $pensioner->id]);

            } else {
                return redirect()->route("de.paymentConfigSetup", [$pensioner->workgroup_id, $pensioner->id]);
            }
        } else {
            toast('We could not find a pensioner with the provided file number.', 'error');
            return back();
        }
    }

    /**
     * paymentConfigSetup
     *
     * @param mixed workgroup
     * @param mixed id
     *
     * @return void
     */
    public function paymentConfigSetup($workgroup, $id)
    {
        $pensioner = PersonalInformation::find($id);
        return view("entrystaff.config_setup", compact("pensioner"));
    }

    /**
     * storePaymentConfiguration
     *
     * @param Request request
     *
     * @return void
     */
    public function storePaymentConfiguration(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'pensioner_id'     => 'required',
            'gratuity_owed'    => 'required', // Total Gratuity Owed
            'arrears_owed'     => 'required', //Total Pension Arrears Owed
            'amount_collected' => 'required', // Amount Collected After Retirement
        ]);

        if ($validator->fails()) {
            $errors = $validator->errors()->all();
            $errors = implode("<br>", $errors);
            toast($errors, 'error');
            return back();
        }

        $status          = null;
        $gratuityOwed    = preg_replace("/,/", "", $request->gratuity_owed);
        $arrearsOwed     = preg_replace("/,/", "", $request->arrears_owed);
        $amountCollected = preg_replace("/,/", "", $request->amount_collected);

        //We Get The Total Amount Arrears Pensioner is Owed
        $totalAmountOwed = (float) ($gratuityOwed + $arrearsOwed);

        //We Substract Overtime From Total Gratuity Owed
        $balance = (float) ($gratuityOwed - $amountCollected);

        //If Total Gratuity Owed is Less Than The Overtime
        if ($balance < 0) {
            $gratuityBalance = 0;                              // Total Gratuity Owed is Exhausted and Control Moves to Pension Arrears
            $computedArrears = ($arrearsOwed - abs($balance)); //We Subtract d rem overtime from Pension Arrears

            //If Pension Arrears is Less than the remaining Overtime
            if ($computedArrears < 0) {
                $arrearsBalance = 0;                     //Pension Arrears is Exhausted
                $overpayment    = abs($computedArrears); // We Keep Record of the Overtime Balance
                $status         = "blocked";
            } else {
                $arrearsBalance = $computedArrears;
                $overpayment    = 0;
                $status         = "active";
            }

        } else {
            $gratuityBalance = $balance;     //Gratuity balance is (Total Grtuity Owed - Overtime )
            $arrearsBalance  = $arrearsOwed; //Total Pension Arrears Remains Unchanged
            $overpayment     = 0;
            $status          = "active"; //Amount Collected After Retirement Has Been Totally Deducted
        }

        $pensioner                = PersonalInformation::find($request->pensioner_id);
        $config                   = new PaymentConfig;
        $config->pensioner_id     = $pensioner->id;
        $config->user_id          = Auth::user()->id;
        $config->gratuity_owed    = $gratuityBalance;
        $config->arrears_owed     = $arrearsBalance;
        $config->gratuity_running = $gratuityBalance;
        $config->arrears_running  = $arrearsBalance;
        $config->total_running    = ($gratuityBalance + $arrearsBalance);
        $config->total            = $totalAmountOwed;
        $config->amount_collected = $amountCollected;
        $config->overpayment      = $overpayment;
        $config->status           = $status;
        if ($config->save()) {
            return redirect()->route("de.documentPensionerPayment", [$pensioner->workgroup_id, $pensioner->id]);
        } else {
            toast('Something Went Wrong. Please Try Again Later.', 'error');
            return back();
        }

        if ($overpay < 0) {                //If Total Gratuity Owed is Less Than The Overtime
            $bal_tgo      = 0;                 // Total Gratuity Owed is Exhausted and Control Moves to Pension Arrears
            $bal_tpa_calc = $overpay + $t_p_a; //We Subtract d rem overtime from Pension Arrears

            if ($bal_tpa_calc < 0) {  //If Pension Arrears is Less than the remaining Overtime
                $bal_tpa = 0;             //Pension Arrears is Exhausted
                $bal_acr = $bal_tpa_calc; // We Keep Record of the Overtime Balance
                $status  = "Blocked";
            } else {
                $bal_tpa = $bal_tpa_calc;
                $bal_acr = 0;
                $status  = "Active";
            }
        } else {
            $bal_tgo = $overpay; //Gratuity balance is (Total Grtuity Owed - Overtime )
            $bal_tpa = $t_p_a;   //Total Pension Arrears Remains Unchanged
            $bal_acr = 0;
            $status  = "Active"; //Amount Collected After Retirement Has Been Totally Deducted
        }

    }

    /**
     * documentPensionerPayment
     *
     * @param mixed workgroup
     * @param mixed id
     *
     * @return void
     */
    public function documentPensionerPayment($workgroup, $id)
    {
        $pensioner = PersonalInformation::find($id);
        $config    = PaymentConfig::where("pensioner_id", $pensioner->id)->first();
        $banks     = Banks::all();
        if ($config->status == "active") {
            return view("entrystaff.document_payment", compact("pensioner", "banks"));
        } else if ($config->status == "blocked") {
            $totals  = (float) ($pensioner->gratuity->total_gratuity + $pensioner->gratuity->pension_arrears);
            $balance = (float) ($totals - $config->amount_collected);
            return view("entrystaff.blocked_file", compact("pensioner", "totals", "balance"));
        } else {
            $paymentHistory = PaymentRecords::where("pensioner_id", $pensioner->id)->get();
            $totalGratuity  = PaymentRecords::where("pensioner_id", $pensioner->id)->where("payment_type", "gratuity")->sum("amount");
            $totalArrears   = PaymentRecords::where("pensioner_id", $pensioner->id)->where("payment_type", "pension arrears")->sum("amount");
            return view("entrystaff.closed_file", compact("paymentHistory", "pensioner", "totalGratuity", "totalArrears"));
        }

    }

    /**
     * storePaymentRecord
     *
     * @param Request request
     *
     * @return void
     */
    public function storePaymentRecord(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'pensioner_id' => 'required',
            'payment_date' => 'required',
            'payment_type' => 'required',
            'pv_number'    => 'required',
            'amount_paid'  => 'required',
        ]);

        if ($validator->fails()) {
            $errors = $validator->errors()->all();
            $errors = implode("<br>", $errors);
            toast($errors, 'error');
            return back();
        }

        $amount    = $request->amount_paid;
        $pensioner = PersonalInformation::find($request->pensioner_id);
        if (isset($pensioner)) {
            try {
                DB::beginTransaction();

                $config = PaymentConfig::where("pensioner_id", $pensioner->id)->first();

                if ($request->payment_type == "gratuity") {
                    $arrearsBalance  = $config->arrears_running;
                    $previousBalance = $config->gratuity_running;
                    if ($previousBalance <= 0) {
                        toast('Gratuity Owed This Pensioner Is 0. Request Failed', 'error');
                        return back();
                    } else {
                        $gratuityBalance          = (float) ($config->gratuity_running - $amount);
                        $config->gratuity_running = $gratuityBalance;
                        $config->total_running    = ($gratuityBalance + $arrearsBalance);
                        $config->save();
                    }

                } else if ($request->payment_type == "pension arrears") {
                    $gratuityBalance = $config->gratuity_running;
                    $previousBalance = $config->arrears_running;
                    if ($previousBalance <= 0) {
                        toast('Pension Arrears Owed This Pensioner Is 0. Request Failed', 'error');
                        return back();
                    } else {
                        $arrearsBalance          = (float) ($config->arrears_running - $amount);
                        $config->arrears_running = $arrearsBalance;
                        $config->total_running   = ($gratuityBalance + $arrearsBalance);
                        $config->save();
                    }

                } else {
                    toast('Something went wrong. Please try again later', 'error');
                    return back();
                }

                if ($arrearsBalance <= 0 && $gratuityBalance <= 0) {
                    $config->status = 'closed';
                    $config->save();
                } else if ($previousBalance < $amount) {
                    $config->status = 'blocked';
                    $config->save();
                }

                $payment                   = new PaymentRecords;
                $payment->pensioner_id     = $pensioner->id;
                $payment->workgroup_id     = $pensioner->workgroup_id;
                $payment->user_id          = Auth::user()->id;
                $payment->payment_date     = $this->formatDate($request->payment_date);
                $payment->payment_type     = $request->payment_type;
                $payment->pv_number        = $request->pv_number;
                $payment->bank             = $pensioner->bank;
                $payment->account_number   = $pensioner->account_number;
                $payment->amount           = $request->amount_paid;
                $payment->gratuity_balance = $gratuityBalance;
                $payment->arrears_balance  = $arrearsBalance;
                $payment->net_balance      = ($gratuityBalance + $arrearsBalance);
                $payment->save();

                DB::commit();

                toast('Pensioner Payment Record Documented Successfully.', 'success');
                return back();

            } catch (\Exception $e) {
                DB::rollback();
                report($e);

                toast('Something went wrong. Please try again later', 'error');
                return back();
            }

        } else {
            toast('We could not find a pensioner with the provided file number.', 'error');
            return back();
        }

    }

    /**
     * initiatePensionerPaymentsView
     *
     * @param mixed workgroup
     *
     * @return void
     */
    public function initiatePensionerPaymentsView($workgroup)
    {
        return view("entrystaff.view_payments", compact("workgroup"));
    }

    /**
     * retrievePensionerPayments
     *
     * @param Request request
     *
     * @return void
     */
    public function retrievePensionerPayments(Request $request)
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

        $pensioner = PersonalInformation::where("file_number", $request->file_number)->where("workgroup_id", $request->workgroup_id)->first();
        if (isset($pensioner)) {
            $captureStatus = IncomingPensioners::withTrashed()->where("file_number", $pensioner->file_number)->first();
            if ($captureStatus->capture_status != "captured") {
                toast("This Pensioner's Data Capture Process Is Yet To Be Completed. Please Complete Data Capture", 'error');
                return back();
            }

            return redirect()->route("de.viewPensionerPaymentsHistory", [$pensioner->workgroup_id, $pensioner->id]);
            return view("entrystaff.pensioner_payments", compact("paymentHistory", "pensioner", "totalGratuity", "totalArrears"));
        } else {
            toast('We could not find a pensioner with the provided file number.', 'error');
            return back();
        }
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
                    return view("entrystaff.pensioner_payments", compact("paymentHistory", "pensioner", "totalGratuity", "totalArrears"));
                } else if ($config->status == "blocked") {
                    $totals  = (float) ($pensioner->gratuity->total_gratuity + $pensioner->gratuity->pension_arrears);
                    $balance = (float) ($totals - $config->amount_collected);
                    return view("entrystaff.blocked_file", compact("pensioner", "totals", "balance"));
                } else {
                    $paymentHistory = PaymentRecords::where("pensioner_id", $pensioner->id)->get();
                    $totalGratuity  = PaymentRecords::where("pensioner_id", $pensioner->id)->where("payment_type", "gratuity")->sum("amount");
                    $totalArrears   = PaymentRecords::where("pensioner_id", $pensioner->id)->where("payment_type", "pension arrears")->sum("amount");
                    return view("entrystaff.closed_file", compact("paymentHistory", "pensioner", "totalGratuity", "totalArrears"));
                }
            } else {
                return redirect()->route("de.paymentConfigSetup", [$pensioner->workgroup_id, $pensioner->id]);
            }
        } else {
            toast('We could not find a pensioner with the provided file number.', 'error');
            return back();
        }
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
        return view("entrystaff.print_slip", compact("pensioner", "qrcodeURL"));
    }

    /**
     * editPensionerDetails
     *
     * @param mixed workgroup
     * @param mixed id
     *
     * @return void
     */
    public function editPensionerDetails($workgroup, $id)
    {
        $pensioner = PersonalInformation::find($id);
        return view("entrystaff.update_details", compact("pensioner"));
    }

    /**
     * updatePensionerDetails
     *
     * @param Request request
     *
     * @return void
     */
    public function updatePensionerDetails(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'pensioner_id'      => 'required',
            'phone_number'      => 'required',
            'permanent_address' => 'required',
            'nok_phone_number'  => 'required',
            'nok_address'       => 'required',
        ]);

        if ($validator->fails()) {
            $errors = $validator->errors()->all();
            $errors = implode("<br>", $errors);
            toast($errors, 'error');
            return back();
        }

        try {
            DB::beginTransaction();
            $pensioner = PersonalInformation::find($request->pensioner_id);
            if (isset($pensioner)) {

                $pensioner->phone_number      = $request->phone_number;
                $pensioner->permanent_address = $request->permanent_address;
                $pensioner->save();

                $nok = NextofKin::where("pensioner_id", $pensioner->id)->first();
                if (isset($nok)) {
                    $nok->phone_number    = $request->nok_phone_number;
                    $nok->contact_address = $request->nok_address;
                    $nok->save();
                }

                DB::commit();

                toast('Pensioner Information Updated Successfully.', 'success');
                return back();
            } else {
                toast('We could not find a pensioner with the provided file number.', 'error');
                return back();
            }

        } catch (\Exception $e) {
            DB::rollback();
            report($e);

            toast('We could not find a pensioner with the provided file number.', 'error');
            return back();
        }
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
