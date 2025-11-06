<?php
namespace App\Http\Controllers;

use App\Models\PensionInformation;
use App\Models\PersonalInformation;

class AjaxController extends Controller
{
    public function getAmountByPercentage($pensionerId, $percentage)
    {
        $computedAmount = 0;
        $pensioner      = PersonalInformation::find($pensionerId);
        if (isset($pensioner)) {
            $pension = PensionInformation::where('pensioner_id', $pensioner->id)
                ->value('current_monthly_pension') ?? 0;
            $computedAmount = (double) (($percentage / 100) * $pension);
        }

        return response()->json($computedAmount);
    }

}
