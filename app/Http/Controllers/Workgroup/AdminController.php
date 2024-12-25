<?php

namespace App\Http\Controllers\Workgroup;

use App\Http\Controllers\Controller;
use App\Models\IncomingPensioners;
use App\Models\User;
use App\Models\UserRoles;
use App\Models\WorkGroup;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

class AdminController extends Controller
{

    /**
     * dashboard
     *
     * @return void
     */
    public function dashboard()
    {
        $params = [
            "schools" => 0,
            "currentYear" => 0,
            "revenue" => 0,
            "students" => 0,
        ];
        $workGroup = app('WorkGroup')->getWorkGroup();
        return view("workgroup.dashboard", compact("params", "workGroup"));
    }

    /**
     * administrators
     *
     * @return void
     */
    public function administrators()
    {
        $administrators = User::all();
        $userRoles = UserRoles::all();
        $workgroups = WorkGroup::all();
        return view("workgroup.administrators", compact("administrators", "userRoles", "workgroups"));
    }

    public function storeAdmin(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'surname' => 'required',
            'first_name' => 'required',
            'email' => 'required|unique:users',
            'workgroup' => 'required',
            'assigned_role' => 'required',
        ]);

        if ($validator->fails()) {
            $errors = $validator->errors()->all();
            $errors = implode("<br>", $errors);
            toast($errors, 'error');
            return back();
        }

        $password = $request->first_name . "1#";

        $admin = new User;
        $admin->surname = $request->surname;
        $admin->first_name = $request->first_name;
        $admin->other_names = $request->other_names;
        $admin->email = $request->email;
        $admin->phone = $request->phone_number;
        $admin->workgroup_id = $request->workgroup;
        $admin->role_id = $request->assigned_role;
        $admin->password = Hash::make($password);
        $admin->token = Str::random(16);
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
            'admin_id' => 'required|numeric',
            'surname' => 'required',
            'first_name' => 'required',
            'email' => 'required',
            'assigned_role' => 'required',
        ]);

        if ($validator->fails()) {
            $errors = $validator->errors()->all();
            $errors = implode("<br>", $errors);
            toast($errors, 'error');
            return back();
        }

        $admin = User::find($request->admin_id);
        $admin->surname = $request->surname;
        $admin->first_name = $request->first_name;
        $admin->other_names = $request->other_names;
        $admin->email = $request->email;
        $admin->phone = $request->phone_number;
        $admin->role_id = $request->assigned_role;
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
        $admin = User::find($id);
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
        $admin = User::find($id);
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
    public function incomingPensioners()
    {
        alert()->info("This Feature will be live soon.");
        return back();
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
