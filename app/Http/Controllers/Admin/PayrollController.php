<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\banks;
use App\Models\WorkGroup;
use App\Models\WorkgroupAllowance;
use App\Models\WorkgroupDeduction;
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
     * paychartConfiguration
     *
     * @return void
     */
    public function paychartConfiguration()
    {
        $workgroups = WorkGroup::all();
        return view("admin.paychart_config", compact("workgroups"));
    }

    /**
     * workgroupAllowances
     *
     * @param mixed id
     *
     * @return void
     */
    public function workgroupAllowances($id)
    {
        $workGroup  = WorkGroup::find($id);
        $allowances = WorkgroupAllowance::where("workgroup_id", $id)->get();
        return view("admin.workgroup_allowances", compact("workGroup", "allowances"));
    }

    /**
     * storeWorkgroupAllowance
     *
     * @param Request request
     *
     * @return void
     */
    public function storeWorkgroupAllowance(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'allowance_name' => 'required',
            'allowance_code' => 'required',
            'workgroup_id'   => 'required',
        ]);

        if ($validator->fails()) {
            $errors = $validator->errors()->all();
            $errors = implode("<br>", $errors);
            toast($errors, 'error');
            return back();
        }

        $allowanceExist = WorkgroupAllowance::where("workgroup_id", $request->workgroup_id)->where("allowance_name", $request->allowance_name)->where("allowance_code", $request->allowance_code)->first();

        if (isset($allowanceExist)) {
            toast('The Selected Allowance already exist for this Work Group.', 'success');
            return back();
        } else {
            try {

                $allowance                 = new WorkgroupAllowance;
                $allowance->workgroup_id   = $request->workgroup_id;
                $allowance->allowance_name = $request->allowance_name;
                $allowance->allowance_code = $request->allowance_code;
                if ($allowance->save()) {
                    toast('Allowance Created Successfully.', 'success');
                    return back();
                } else {
                    toast('Something Went Wrong.', 'error');
                    return back();
                }

            } catch (\Exception $e) {
                report($e);
                toast($e->getMessage(), 'error');
                return back();

            }
        }
    }

    /**
     * updateWorkgroupAllowance
     *
     * @param Request request
     *
     * @return void
     */
    public function updateWorkgroupAllowance(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'allowance_name' => 'required',
            'allowance_code' => 'required',
            'allowance_id'   => 'required',
        ]);

        if ($validator->fails()) {
            $errors = $validator->errors()->all();
            $errors = implode("<br>", $errors);
            toast($errors, 'error');
            return back();
        }

        $allowance      = WorkgroupAllowance::find($request->allowance_id);
        $allowanceExist = WorkgroupAllowance::where("id", "!=", $request->allowance_id)->where("workgroup_id", $allowance->workgroup_id)->where("allowance_name", $request->allowance_name)->where("allowance_code", $request->allowance_code)->first();
        if (isset($allowanceExist)) {
            toast('The Selected Allowance already exist for this Work Group.', 'success');
            return back();
        }

        $allowance->allowance_name = $request->allowance_name;
        $allowance->allowance_code = $request->allowance_code;
        if ($allowance->save()) {
            toast('Allowance Updated Successfully.', 'success');
            return back();
        } else {
            toast('Something Went Wrong.', 'error');
            return back();
        }
    }

    /**
     * WorkgroupDeductions
     *
     * @param mixed id
     *
     * @return void
     */
    public function WorkgroupDeductions($id)
    {
        $workGroup  = WorkGroup::find($id);
        $deductions = WorkgroupDeduction::where("workgroup_id", $id)->get();
        $banks      = Banks::all();
        return view("admin.workgroup_deductions", compact("workGroup", "deductions", "banks"));
    }

    /**
     * storeWorkgroupDeduction
     *
     * @param Request request
     *
     * @return void
     */
    public function storeWorkgroupDeduction(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'deduction_name'     => 'required',
            'deduction_code'     => 'required',
            'statutory'          => 'required',
            'union'              => 'required',
            'contributes_to_nlc' => 'required',
            'workgroup_id'       => 'required',
            'config_type'        => 'required',
            'amount'             => 'required_if:config_type,Fixed',
            'percentage'         => 'required_if:exam_id,Percentage',
            'bank'               => 'nullable',
            'account_name'       => 'required_with:bank',
            'account_number'     => 'required_with:bank',
        ]);

        if ($validator->fails()) {
            $errors = $validator->errors()->all();
            $errors = implode("<br>", $errors);
            toast($errors, 'error');
            return back();
        }

        $deductionExist = WorkgroupDeduction::where("workgroup_id", $request->workgroup_id)->where("deduction_name", $request->deduction_name)->where("deduction_code", $request->deduction_code)->first();

        if (isset($deductionExist)) {
            return back()->with(["error" => "The Selected Deduction already exist for this Work Group."]);
        } else {
            try {

                $deduction                         = new WorkgroupDeduction;
                $deduction->workgroup_id           = $request->workgroup_id;
                $deduction->deduction_name         = $request->deduction_name;
                $deduction->deduction_code         = $request->deduction_code;
                $deduction->statutory              = $request->statutory;
                $deduction->union                  = $request->union;
                $deduction->contributes_nlc        = $request->contributes_to_nlc;
                $deduction->config_type            = $request->config_type;
                $deduction->amount                 = $request->config_type == "Fixed" ? $request->amount : 0;
                $deduction->percentage_computation = $request->config_type == "Percentage" ? $request->percentage : 0;
                if (isset($request->bank)) {
                    $bank                      = Banks::find($request->bank);
                    $deduction->bank_code      = $bank->bank_code;
                    $deduction->bank           = $bank->bank_name;
                    $deduction->account_name   = $request->account_name;
                    $deduction->account_number = $request->account_number;
                }
                if ($deduction->save()) {
                    toast('Deduction Created Successfully.', 'success');
                    return back();
                } else {
                    toast('Something went wrong.', 'error');
                    return back();
                }
            } catch (\Exception $e) {
                report($e);
                toast($e->getMessage(), 'error');
                return back();
            }
        }
    }

    /**
     * updateWorkgroupDeduction
     *
     * @param Request request
     *
     * @return void
     */
    public function updateWorkgroupDeduction(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'deduction_name'     => 'required',
            'deduction_code'     => 'required',
            'statutory'          => 'required',
            'union'              => 'required',
            'contributes_to_nlc' => 'required',
            'deduction_id'       => 'required',
            'config_type'        => 'required',
            'amount'             => 'required_if:config_type,Fixed',
            'percentage'         => 'required_if:exam_id,Percentage',
            'bank'               => 'nullable',
            'account_name'       => 'required_with:bank',
            'account_number'     => 'required_with:bank',
        ]);

        if ($validator->fails()) {
            $errors = $validator->errors()->all();
            $errors = implode("<br>", $errors);
            toast($errors, 'error');
            return back();
        }

        $deduction      = WorkgroupDeduction::find($request->deduction_id);
        $deductionExist = WorkgroupDeduction::where("id", "!=", $request->deduction_id)->where("workgroup_id", $deduction->workgroup_id)->where("deduction_name", $request->deduction_name)->where("deduction_code", $request->deduction_code)->first();
        if (isset($deductionExist)) {
            toast('The Selected Deduction already exist for this Work Group.', 'error');
            return back();
        }

        $deduction->deduction_name         = $request->deduction_name;
        $deduction->deduction_code         = $request->deduction_code;
        $deduction->statutory              = $request->statutory;
        $deduction->union                  = $request->union;
        $deduction->contributes_nlc        = $request->contributes_to_nlc;
        $deduction->config_type            = $request->config_type;
        $deduction->amount                 = $request->config_type == "Fixed" ? $request->amount : 0;
        $deduction->percentage_computation = $request->config_type == "Percentage" ? $request->percentage : 0;
        $deduction->bank                   = $request->bank;
        $deduction->account_name           = $request->account_name;
        $deduction->account_number         = $request->account_number;
        if ($deduction->save()) {
            toast('Deduction Updated Successfully.', 'success');
            return back();
        } else {
            toast('Something went wrong.', 'error');
            return back();
        }
    }
}
