<?php
namespace App\Services;

use App\Models\ExtraAllowances;
use App\Models\ExtraDeductions;
use App\Models\PensionInformation;
use App\Models\PersonalInformation;
use App\Models\WorkgroupAllowance;
use App\Models\WorkgroupDeduction;

class AppliedDeductionService
{
    /**
     * Calculates the payroll for a single employee based on the new rules.
     *
     * @param Employee $employee
     * @return array
     */
    public static function calculate(PersonalInformation $pensioner): array
    {

        // 1. Calculate Gross Pay
        $defaultAllowances = 0;
        $monthlyPension    = PensionInformation::where("pensioner_id", $pensioner->id)->first();
        if (isset($monthlyPension)) {
            $defaultAllowances = $monthlyPension->current_monthly_pension;
        }
        $extraAllowances = ExtraAllowances::where("pensioner_id", $pensioner->id)->where("status", "running")->sum("amount");
        $grossPay        = ($defaultAllowances + $extraAllowances);

        // 2. Define the 30% constraint
        $maxAllowedDeduction = $grossPay * 0.30;

        // 3. Apply Deduction Priority Logic
        $appliedDeductions     = collect();
        $skippedDeductions     = collect();
        $currentDeductionTotal = 0.0;

        // Priority 1: Default Deductions (Must be taken)
        $defaultDeduction = WorkgroupDeduction::where("workgroup_id", $pensioner->workgroup_id)->where("is_default", 1)->first();

        if (isset($defaultDeductions)) {

            if ($defaultDeduction->config_type == "Fixed") {
                $totalDefaultDeductions = $defaultDeduction->amount;
            } else {
                $totalDefaultDeductions = (($defaultDeduction->percentage_computation / 100) * $monthlyPension->current_monthly_pension);
            }

            if ($totalDefaultDeductions > $maxAllowedDeduction) {
                // CRITICAL EDGE CASE: Default deductions alone exceed the 30% limit.
                // The rule is contradictory ("must be taken" vs "cannot exceed").
                // Log this for manual review. We will proceed by taking them anyway,
                // as the "must be taken" rule is stronger.
                // \Log::critical("Payroll Rule Violation: Default deductions for Employee ID {$pensioner->id} (Amount: {$totalDefaultDeductions}) exceed the 30% limit (Max: {$maxAllowedDeduction}).", [
                //     'pensioner_id' => $pensioner->id,
                // ]);
                $currentDeductionTotal = $totalDefaultDeductions;
            } else {
                $currentDeductionTotal = $totalDefaultDeductions;
            }

        }

        // Priority 2: Extra Deductions (Take if space remains)
        $extraDeductions = ExtraDeductions::where("pensioner_id", $pensioner->id)->where("status", "running")->get();
        foreach ($extraDeductions as $deduction) {
            if (($currentDeductionTotal + $deduction->amount) <= $maxAllowedDeduction) {
                $currentDeductionTotal += $deduction->amount;
            } else {
                // \Log::critical("Payroll Rule Violation: Employee Extra deductions for Employee ID {$pensioner->id} (Amount: {$totalDefaultDeductions}) exceed the 30% limit (Max: {$maxAllowedDeduction}).", [
                //     'pensioner_id' => $pensioner->id,
                //     'deduction'   => $deduction->deduction->deduction_name,
                // ]);
            }
        }

        // 4. Calculate Final Net Pay
        $netPay = $grossPay - $currentDeductionTotal;

        return [
            'grossPay'       => $grossPay,
            'totalDeduction' => $currentDeductionTotal,
            'netPay'         => $netPay,
        ];

    }

    public static function getAppliedDeductions(float $grossPay, PersonalInformation $pensioner)
    {

        $defaultDeductions = WorkgroupAllowance::where("workgroup_id", $pensioner->workgroup_id)->where("is_default", 1)->get();
        $extraDeductions   = ExtraDeductions::where("pensioner_id", $pensioner->id)->where("status", "running")->get();

        $defaultAllowance = 0;
        $monthlyPension   = PensionInformation::where("pensioner_id", $pensioner->id)->first();
        if (isset($monthlyPension)) {
            $defaultAllowance = $monthlyPension->current_monthly_pension;
        }

        $standardizedDefaults = collect($defaultDeductions)->map(function ($deduction) use ($defaultAllowance) {
            return [
                'deduction_id' => $deduction->id,
                'deduction'    => $deduction->deduction_name,
                'amount'       => $defaultAllowance,
                'type'         => 'default', // Mark it as a default deduction
            ];
        });

        $standardizedExtras = collect($extraDeductions)->map(function ($deduction) {
            return [
                'deduction_id' => $deduction->deduction_id,
                'deduction'    => $deduction->deduction->deduction_name,
                'amount'       => $deduction->amount,
                'type'         => 'extra', // Mark it as an extra deduction
            ];
        });

        $maxAllowedDeduction   = $grossPay * 0.30;
        $appliedDeductions     = collect();
        $currentDeductionTotal = 0.0;

        // --- Priority 1: Default Deductions (MUST be taken) ---
        // We apply all defaults first, regardless of the cap, as per the rule.
        // The subsequent checks for extras and loans will handle the cap.
        $appliedDeductions     = $appliedDeductions->merge($standardizedDefaults);
        $currentDeductionTotal = $standardizedDefaults->sum('amount');

        // --- Priority 2: Extra Deductions (Take if space remains) ---
        foreach ($standardizedExtras as $deduction) {
            // Check if there is space left within the 30% cap
            if ($currentDeductionTotal + $deduction['amount'] <= $maxAllowedDeduction) {
                // It fits, so add it to our list.
                $appliedDeductions->push($deduction);
                $currentDeductionTotal += $deduction['amount'];
            }
            // If it doesn't fit, we do nothing and move to the next item.
        }

        // Return the final list as a simple array.
        return $appliedDeductions;
    }
}
