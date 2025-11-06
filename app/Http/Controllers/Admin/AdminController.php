<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Banks;
use App\Models\FeeConfig;
use App\Models\PlatformFeatures;
use App\Models\User;
use App\Models\UserPermissions;
use App\Models\UserRoles;
use App\Models\WorkGroup;
use Auth;
use Coderatio\SimpleBackup\SimpleBackup;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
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
        $workgroups = WorkGroup::all();
        return view("admin.dashboard", compact("workgroups"));
    }

    /**
     * changePassword
     *
     * @return void
     */
    public function changePassword()
    {
        return view("admin.change_password");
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
     * platformFeatures
     *
     * @return void
     */
    public function platformFeatures()
    {
        $features = PlatformFeatures::all();
        return view("admin.platform_features", compact("features"));
    }

    /**
     * manageRoles
     *
     * @return void
     */
    public function manageRoles()
    {
        $userRoles = UserRoles::all();
        return view("admin.manage_roles", compact("userRoles"));
    }

    /**
     * storeRole
     *
     * @param Request request
     *
     * @return void
     */
    public function storeRole(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'role' => 'required|unique:user_roles',
        ]);

        if ($validator->fails()) {
            $errors = $validator->errors()->all();
            $errors = implode("<br>", $errors);
            toast($errors, 'error');
            return back();
        }

        $role       = new UserRoles;
        $role->role = $request->role;
        if ($role->save()) {
            toast('User Role Created Successfully', 'success');
            return back();
        } else {
            toast('Something went wrong. Please try again', 'error');
            return back();
        }
    }

    /**
     * updateRole
     *
     * @param Request request
     *
     * @return void
     */
    public function updateRole(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'role_id' => 'required|numeric',
            'role'    => 'required',
        ]);

        if ($validator->fails()) {
            $errors = $validator->errors()->all();
            $errors = implode("<br>", $errors);
            toast($errors, 'error');
            return back();
        }

        $parseRole = UserRoles::where("role", $request->role)->where("id", "!=", $request->role_id)->count();
        if ($parseRole > 0) {
            toast('The provided user role is already allocated.', 'error');
            return back();
        }

        $role       = UserRoles::find($request->role_id);
        $role->role = $request->role;
        if ($role->save()) {
            toast('User Role Updated Successfully', 'success');
            return back();
        } else {
            toast('Something went wrong. Please try again', 'error');
            return back();
        }
    }

    /**
     * managePermissions
     *
     * @param mixed id
     *
     * @return void
     */
    public function managePermissions($id)
    {
        $role             = UserRoles::find($id);
        $platformFeatures = PlatformFeatures::all();
        return view('admin.manage_permissions', compact('role', 'platformFeatures'));
    }

    /**
     * grantFeaturePermission
     *
     * @param mixed role
     * @param mixed feature
     *
     * @return void
     */
    public function grantFeaturePermission($role, $feature)
    {
        $permission             = new UserPermissions;
        $permission->role_id    = $role;
        $permission->feature_id = $feature;
        if ($permission->save()) {
            toast('Feature Permission Granted', 'success');
            return back();
        } else {
            toast('Something went wrong. Please try again', 'error');
            return back();
        }
    }

    /**
     * revokeFeaturePermission
     *
     * @param mixed role
     * @param mixed feature
     *
     * @return void
     */
    public function revokeFeaturePermission($role, $feature)
    {
        $permission = UserPermissions::where("role_id", $role)->where("feature_id", $feature)->first();
        if ($permission->delete()) {
            toast('Feature Permission Revoked', 'success');
            return back();
        } else {
            toast('Something went wrong. Please try again', 'error');
            return back();
        }
    }

    /**
     * grantCreatePermission
     *
     * @param mixed role
     * @param mixed feature
     *
     * @return void
     */
    public function grantCreatePermission($role, $feature)
    {
        $permission             = UserPermissions::where("role_id", $role)->where("feature_id", $feature)->first();
        $permission->can_create = 1;
        if ($permission->save()) {
            toast('Can Create Permission Granted', 'success');
            return back();
        } else {
            toast('Something went wrong. Please try again', 'error');
            return back();
        }
    }

    /**
     * revokeCreatePermission
     *
     * @param mixed role
     * @param mixed feature
     *
     * @return void
     */
    public function revokeCreatePermission($role, $feature)
    {
        $permission             = UserPermissions::where("role_id", $role)->where("feature_id", $feature)->first();
        $permission->can_create = 0;
        if ($permission->save()) {
            toast('Can Create Permission Revoked', 'success');
            return back();
        } else {
            toast('Something went wrong. Please try again', 'error');
            return back();
        }
    }

    /**
     * grantEditPermission
     *
     * @param mixed role
     * @param mixed feature
     *
     * @return void
     */
    public function grantEditPermission($role, $feature)
    {
        $permission           = UserPermissions::where("role_id", $role)->where("feature_id", $feature)->first();
        $permission->can_edit = 1;
        if ($permission->save()) {
            toast('Can Edit Permission Granted', 'success');
            return back();
        } else {
            toast('Something went wrong. Please try again', 'error');
            return back();
        }
    }

    /**
     * revokeEditPermission
     *
     * @param mixed role
     * @param mixed feature
     *
     * @return void
     */
    public function revokeEditPermission($role, $feature)
    {
        $permission           = UserPermissions::where("role_id", $role)->where("feature_id", $feature)->first();
        $permission->can_edit = 0;
        if ($permission->save()) {
            toast('Can Edit Permission Revoked', 'success');
            return back();
        } else {
            toast('Something went wrong. Please try again', 'error');
            return back();
        }
    }

    /**
     * grantDeletePermission
     *
     * @param mixed role
     * @param mixed feature
     *
     * @return void
     */
    public function grantDeletePermission($role, $feature)
    {
        $permission             = UserPermissions::where("role_id", $role)->where("feature_id", $feature)->first();
        $permission->can_delete = 1;
        if ($permission->save()) {
            toast('Can Delete Permission Granted', 'success');
            return back();
        } else {
            toast('Something went wrong. Please try again', 'error');
            return back();
        }
    }

    /**
     * revokeDeletePermission
     *
     * @param mixed role
     * @param mixed feature
     *
     * @return void
     */
    public function revokeDeletePermission($role, $feature)
    {
        $permission             = UserPermissions::where("role_id", $role)->where("feature_id", $feature)->first();
        $permission->can_delete = 0;
        if ($permission->save()) {
            toast('Can Delete Permission Revoked', 'success');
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
        $administrators = User::all();
        $userRoles      = UserRoles::all();
        $workgroups     = WorkGroup::all();
        return view("admin.administrators", compact("administrators", "userRoles", "workgroups"));
    }

    public function storeAdmin(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'surname'        => 'required',
            'first_name'     => 'required',
            'email'          => 'required|unique:users',
            'workgroup'      => 'required',
            'assigned_role'  => 'required',
            'payroll_rights' => 'nullable',
        ]);

        if ($validator->fails()) {
            $errors = $validator->errors()->all();
            $errors = implode("<br>", $errors);
            toast($errors, 'error');
            return back();
        }

        $password = $request->first_name . "1#";

        $admin                 = new User;
        $admin->surname        = $request->surname;
        $admin->first_name     = $request->first_name;
        $admin->other_names    = $request->other_names;
        $admin->email          = $request->email;
        $admin->phone          = $request->phone_number;
        $admin->workgroup_id   = $request->workgroup;
        $admin->payroll_rights = $request->payroll_rights;
        $admin->role_id        = $request->assigned_role;
        $admin->password       = Hash::make($password);
        $admin->token          = Str::random(16);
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
            'admin_id'       => 'required|numeric',
            'surname'        => 'required',
            'first_name'     => 'required',
            'email'          => 'required',
            'assigned_role'  => 'required',
            'payroll_rights' => 'nullable',
        ]);

        if ($validator->fails()) {
            $errors = $validator->errors()->all();
            $errors = implode("<br>", $errors);
            toast($errors, 'error');
            return back();
        }

        $admin                 = User::find($request->admin_id);
        $admin->surname        = $request->surname;
        $admin->first_name     = $request->first_name;
        $admin->other_names    = $request->other_names;
        $admin->email          = $request->email;
        $admin->phone          = $request->phone_number;
        $admin->payroll_rights = $request->payroll_rights;
        $admin->role_id        = $request->assigned_role;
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
     * workGroups
     *
     * @return void
     */

    public function workGroups()
    {
        $workgroups = WorkGroup::all();
        return view("admin.workgroups", compact("workgroups"));
    }

    /**
     * storeWorkGroup
     *
     * @param Request request
     *
     * @return void
     */
    public function storeWorkGroup(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'workgroup' => 'required',
            'code'      => 'required',
        ]);

        if ($validator->fails()) {
            $errors = $validator->errors()->all();
            $errors = implode("<br>", $errors);
            toast($errors, 'error');
            return back();
        }

        $wg            = new WorkGroup;
        $wg->workgroup = $request->workgroup;
        $wg->code      = $request->code;
        if ($wg->save()) {
            toast('Work Group Created Successfully', 'success');
            return back();
        } else {
            toast('Something went wrong. Please try again', 'error');
            return back();
        }
    }

    /**
     * updateWorkGroup
     *
     * @param Request request
     *
     * @return void
     */
    public function updateWorkGroup(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'workgroup_id' => 'required',
            'workgroup'    => 'required',
            'code'         => 'required',
        ]);

        if ($validator->fails()) {
            $errors = $validator->errors()->all();
            $errors = implode("<br>", $errors);
            toast($errors, 'error');
            return back();
        }

        $wg            = WorkGroup::find($request->workgroup_id);
        $wg->workgroup = $request->workgroup;
        $wg->code      = $request->code;
        if ($wg->save()) {
            toast('Work Group Updated Successfully', 'success');
            return back();
        } else {
            toast('Something went wrong. Please try again', 'error');
            return back();
        }
    }

    /**
     * transactionFee
     *
     * @return void
     */
    public function transactionFee()
    {
        $banks   = Banks::all();
        $feeData = FeeConfig::first();
        return view("admin.transaction_fee", compact("feeData", "banks"));
    }

    /**
     * updateTransactionFee
     *
     * @param Request request
     *
     * @return void
     */
    public function updateTransactionFee(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'transaction_fee' => 'required|numeric',
            'bank'            => 'required',
            'account_name'    => 'required',
            'account_number'  => 'required',
        ]);

        if ($validator->fails()) {
            $errors = $validator->errors()->all();
            $errors = implode("<br>", $errors);
            toast($errors, 'error');
            return back();
        }

        $bank = Banks::find($request->bank);

        $serviceFee                 = FeeConfig::first();
        $serviceFee->service_fee    = $request->transaction_fee;
        $serviceFee->bank_code      = $bank->bank_code;
        $serviceFee->bank           = $bank->bank_name;
        $serviceFee->account_name   = $request->account_name;
        $serviceFee->account_number = $request->account_number;
        if ($serviceFee->save()) {
            toast('Transaction Fee Updated successfully.', 'success');
            return back();
        } else {
            toast('Something Went Wrong. Please try again later.', 'error');
            return back();
        }

    }

    /**
     * databaseBackup
     *
     * @return void
     */
    public function databaseBackup()
    {
        $simpleBackup = SimpleBackup::start()
            ->setDbHost(env('DB_HOST'))
            ->setDbName(env('DB_DATABASE'))
            ->setDbUser(env('DB_USERNAME'))
            ->setDbPassword(env('DB_PASSWORD'))
            ->then()->downloadAfterExport();
    }

}
