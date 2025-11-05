<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\RetiringOfficer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class CivilServiceController extends Controller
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
     * getRetiringOfficers
     *
     * @return void
     */
    public function getRetiringOfficers(Request $year)
    {
        $validator = Validator::make($request->all(), [
            'workgroup' => 'required|numeric',
            'year'      => 'required|numeric',
        ]);

        if ($validator->fails()) {
            $errors = $validator->errors()->all();
            $errors = implode("<br>", $errors);
            toast($errors, 'error');
            return back();
        }
        if ($request->workgroup == 1) {
            //State Pension Commission

            $baseUrl = env("CS_BASE_URL") . "/" . $request->year;

            $response = Http::accept('application/json')->withHeaders([
                'Authorization' => "Bearer " . env('CS_BEARER'),
            ])->get($baseUrl);

            $employees = $response->collect("data");

            dd($employees);

        } else {
            //Local Government Pension Commission

        }
        $retiringOfficer = new RetiringOfficer;
    }
}
