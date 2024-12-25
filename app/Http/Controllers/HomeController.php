<?php

namespace App\Http\Controllers;

use App\Models\WorkGroup;
use Auth;
use Session;

class HomeController extends Controller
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
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index()
    {
        if (Auth::user()->userRole->role == "Super Admin") {
            return redirect()->route("admin.dashboard");
        } else {
            $workGroup = WorkGroup::find(Auth::user()->workgroup_id);
            Session::put("workGroup", $workGroup);
            return redirect()->route("wg.dashboard", [$workGroup->id]);
        }
    }

    /**
     * getWorkGroup
     *
     * @return void
     */
    public function getWorkGroup()
    {
        return Session::get('workGroup');
    }
}
