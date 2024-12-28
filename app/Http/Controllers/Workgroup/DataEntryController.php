<?php

namespace App\Http\Controllers\Workgroup;

use App\Http\Controllers\Controller;
use App\Models\EmploymentInformation;
use App\Models\GratuityInformation;
use App\Models\IncomingPensioners;
use App\Models\Lga;
use App\Models\NextofKin;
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
     * dashboard
     *
     * @return void
     */
    public function dashboard()
    {

        $workGroup = app('WorkGroup')->getWorkGroup();
        $params = [
            "awaitingCapture" => IncomingPensioners::whereNull("user_id")->where("capture_status", "pending")->count(),
            "incompleteCapture" => IncomingPensioners::where("user_id", Auth::user()->id)->where("capture_status", "pending")->count(),
            "captured" => PersonalInformation::where("user_id", Auth::user()->id)->count(),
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
    public function newPensionerCapture()
    {
        $pensioner = null;
        return view("entrystaff.new_capture", compact("pensioner"));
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
            'file_number' => 'required',
        ]);

        if ($validator->fails()) {
            $errors = $validator->errors()->all();
            $errors = implode("<br>", $errors);
            toast($errors, 'error');
            return back();
        }

        $pensioner = IncomingPensioners::withTrashed()->where("file_number", $request->file_number)->first();
        if (isset($pensioner)) {
            if ($pensioner->capture_status == "pending") {
                if (!isset($pensioner->user_id)) {
                    return view("entrystaff.new_capture", compact("pensioner"));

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
        return view("entrystaff.personal_information", compact("workgroup", "pensioner"));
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
            'upload_id' => 'required',
            'permanent_address' => 'required',
            'nok_surname' => 'required',
            'nok_first_name' => 'required',
            'gender' => 'required',
            'life_status' => 'required',
            'nok_relationship' => 'required',
            'payroll_status' => 'required',
            'nok_address' => 'required',
            'dob' => 'required',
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
                $personalInfo = new PersonalInformation;
                $personalInfo->workgroup_id = $pensioner->workgroup_id;
                $personalInfo->user_id = Auth::user()->id;
                $personalInfo->file_number = $pensioner->file_number;
                $personalInfo->bippiis_number = $pensioner->bippiis_number;
                $personalInfo->surname = $pensioner->surname;
                $personalInfo->first_name = $pensioner->first_name;
                $personalInfo->other_names = isset($request->other_names) ? $request->other_names : $pensioner->other_names;
                $personalInfo->dob = $this->formatDate($request->dob);
                $personalInfo->phone_number = $request->phone_number;
                $personalInfo->gender = $request->gender;
                $personalInfo->permanent_address = $request->permanent_address;
                $personalInfo->category = $request->life_status;
                $personalInfo->payroll_status = $request->payroll_status;
                $personalInfo->save();

                $nokInfo = new NextofKin;
                $nokInfo->pensioner_id = $personalInfo->id;
                $nokInfo->surname = $request->nok_surname;
                $nokInfo->first_name = $request->nok_first_name;
                $nokInfo->other_names = $request->nok_other_names;
                $nokInfo->phone_number = $request->nok_phone;
                $nokInfo->contact_address = $request->nok_address;
                $nokInfo->relationship = $request->nok_relationship;
                $nokInfo->save();

                $pensioner->user_id = Auth::user()->id;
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
        $lgas = Lga::all();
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
            'pensioner_id' => 'required',
            'appointment_date' => 'required',
            'years' => 'required',
            'month' => 'required',
            'last_promotion' => 'required',
            'classification' => 'required',
            'retirement_date' => 'required',
            'rank' => 'required',
            'lga_retired' => 'required',
            'lga_origin' => 'required',
            'grade_level' => 'required',
            'step' => 'required',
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
                $employmentInfo = new EmploymentInformation;
                $employmentInfo->pensioner_id = $pensioner->id;
                $employmentInfo->appointment_date = $this->formatDate($request->appointment_date);
                $employmentInfo->retirement_date = $this->formatDate($request->retirement_date);
                $employmentInfo->promotion_date = $this->formatDate($request->last_promotion);
                $employmentInfo->lga_retired = $request->lga_retired;
                $employmentInfo->lga_origin = $request->lga_origin;
                $employmentInfo->grade_level = $request->grade_level;
                $employmentInfo->step = $request->step;
                $employmentInfo->classification = $request->classification;
                $employmentInfo->years_served = $request->years;
                $employmentInfo->months_served = $request->month;
                $employmentInfo->rank = $request->rank;
                $employmentInfo->save();

                $data = IncomingPensioners::where("file_number", $pensioner->file_number)->first();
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
        return view("entrystaff.pension_information", compact("workgroup", "pensioner"));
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
            'pensioner_id' => 'required',
            'annual_pension' => 'required',
            'initial_monthly_pension' => 'required',
            'current_monthly_pension' => 'required',
            'bank' => 'required',
            'account_number' => 'required',
            'bvn' => 'required',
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
                $pensionInfo = new PensionInformation;
                $pensionInfo->pensioner_id = $pensioner->id;
                $pensionInfo->annual_pension = $request->annual_pension;
                $pensionInfo->initial_monthly_pension = $request->initial_monthly_pension;
                $pensionInfo->current_monthly_pension = $request->current_monthly_pension;
                $pensionInfo->save();

                $pensioner->bank = $request->bank;
                $pensioner->account_number = $request->account_number;
                $pensioner->bvn = $request->bvn;
                $pensioner->save();

                $data = IncomingPensioners::where("file_number", $pensioner->file_number)->first();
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
            'pensioner_id' => 'required',
            'total_gratuity' => 'required',
            'pension_arrears5' => 'required',
            'pension_arrears' => 'required',
            'pension_arrears150' => 'required',
            'pension_arrears30' => 'required',
            'federal_share' => 'required',
            'pension_arrears142' => 'required',
            'other_increment_arrears' => 'required',
            'grand_total' => 'required',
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
                $gratuityInfo = new GratuityInformation;
                $gratuityInfo->pensioner_id = $pensioner->id;
                $gratuityInfo->total_gratuity = $request->total_gratuity;
                $gratuityInfo->pension_arrears = $request->pension_arrears;
                $gratuityInfo->pa_5years = $request->pension_arrears5;
                $gratuityInfo->pa_30percent = $request->pension_arrears30;
                $gratuityInfo->pa_150percent = $request->pension_arrears150;
                $gratuityInfo->pa_142percent = $request->pension_arrears142;
                $gratuityInfo->federal_share = $request->federal_share;
                $gratuityInfo->increment_arrears = $request->other_increment_arrears;
                $gratuityInfo->grand_total = preg_replace("/,/", "", $request->grand_total);
                $gratuityInfo->save();

                $data = IncomingPensioners::where("file_number", $pensioner->file_number)->first();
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
            'pensioner_id' => 'required',
            'document_title' => 'required',
            'document' => 'image|mimes:jpeg,png,jpg|max:200',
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
                $document = new UploadedDocuments;
                $document->pensioner_id = $pensioner->id;
                $document->user_id = Auth::user()->id;
                $document->document_title = $request->document_title;
                if ($request->has('document')) {
                    $image = $request->file('document');
                    $filename = "/images/pensionerdocs/" . time() . "." . $image->getClientOriginalName();
                    $path = public_path('/images/pensionerdocs/');
                    $image->move($path, $filename);
                }
                $document->document = $filename;
                $document->save();

                $data = IncomingPensioners::where("file_number", $pensioner->file_number)->first();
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

            $pensioner = PersonalInformation::find($request->pensioner_id);
            $data = IncomingPensioners::where("file_number", $pensioner->file_number)->first();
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
    public function resumePensionerCapture()
    {
        $pensioner = null;
        return view("entrystaff.resume_capture", compact("pensioner"));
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
            'file_number' => 'required',
        ]);

        if ($validator->fails()) {
            $errors = $validator->errors()->all();
            $errors = implode("<br>", $errors);
            toast($errors, 'error');
            return back();
        }

        $data = IncomingPensioners::withTrashed()->where("file_number", $request->file_number)->first();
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
        $pensioners = PersonalInformation::where("user_id", Auth::user()->id)->get();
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
    public function findPensioner()
    {
        $pensioner = null;
        return view("entrystaff.find_pensioner", compact("pensioner"));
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
            'file_number' => 'required',
        ]);

        if ($validator->fails()) {
            $errors = $validator->errors()->all();
            $errors = implode("<br>", $errors);
            toast($errors, 'error');
            return back();
        }

        $pensioner = PersonalInformation::where("file_number", $request->file_number)->first();
        if (isset($pensioner)) {
            return view("entrystaff.find_pensioner", compact("pensioner"));

        } else {
            toast('We could not find a pensioner with the provided file number.', 'error');
            return back();
        }
    }

    public function pensionerPayments()
    {
        return view("entrystaff.pensioner_payments");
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
        $date = str_replace('/', '-', $date);
        $newDate = date('Y-m-d', strtotime($date));
        $formattedDate = new DateTime($newDate);
        return $formattedDate;
    }
}
