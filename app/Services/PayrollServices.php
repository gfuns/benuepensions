<?php
namespace App\Services;

use App\Jobs\PaystackInitiation;
use App\Models\AllowanceBreakdown;
use App\Models\DeductionBreakdown;
use App\Models\ExtraAllowances;
use App\Models\PaymentBreakdown;
use App\Models\PaymentFiles;
use App\Models\PaymentHistory;
use App\Models\PaymentProcessors;
use App\Models\PayrollDisapprovals;
use App\Models\PayrollSummaries;
use App\Models\PensionInformation;
use App\Models\PersonalInformation;
use App\Models\User;
use App\Models\WorkgroupAllowance;
use App\Services\AppliedDeductionService;
use App\Services\ServiceFee;
use Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class PayrollServices
{
    public static function preparePayroll($workgroup, $paygroup, $year, $month)
    {

        try {

            $gateway = PaymentProcessors::where("status", "active")
                ->value('gateway') ?? "etranzact";

            $tracker = strtotime(now()) . "{$workgroup}" . Str::random(10);
            $period  = $month . ", " . $year;

            DB::beginTransaction();

            $headCount       = 0;
            $grossPay        = 0;
            $netPay          = 0;
            $totalDeductions = 0;

            $headCount  = null;
            $pensioners = null;

            $pensioners = PersonalInformation::where("workgroup_id", $workgroup)->where('payroll_status', 'on payroll')
                ->whereHas('config', function ($query) {
                    $query->where('status', 'active');
                })
                ->get();

            $headCount = count($pensioners);

            $payrollSummary                   = new PayrollSummaries;
            $payrollSummary->workgroup_id     = $workgroup;
            $payrollSummary->period           = $month . ", " . $year;
            $payrollSummary->head_count       = $headCount;
            $payrollSummary->gross_pay        = $grossPay;
            $payrollSummary->total_deductions = $totalDeductions;
            $payrollSummary->net_pay          = $netPay;
            $payrollSummary->status           = "awaiting approval";
            $payrollSummary->approval_flow    = "initiated";
            $payrollSummary->created_by       = Auth::user()->id;
            $payrollSummary->save();

            $fileName = "BENUE PAY - " . preg_replace("/,/", "", $payrollSummary->period) . " Pension Payment";

            $paymentFile                 = new PaymentFiles;
            $paymentFile->workgroup_id   = $payrollSummary->workgroup_id;
            $paymentFile->payroll_id     = $payrollSummary->id;
            $paymentFile->period         = $payrollSummary->period;
            $paymentFile->payment_type   = "pension";
            $paymentFile->file_name      = $fileName;
            $paymentFile->memo           = preg_replace("/,/", "", $payrollSummary->period) . " Pension Payment";
            $paymentFile->classification = "payroll";
            $paymentFile->validation     = "pending";
            $paymentFile->processing     = "pending";
            $paymentFile->status         = "initiated";
            $paymentFile->gateway        = $gateway;
            $paymentFile->save();

            foreach ($pensioners as $pensioner) {
                $computation = AppliedDeductionService::calculate($pensioner);

                $pensionerGrossPay   = $computation["grossPay"];
                $pensionerDeductions = $computation["totalDeduction"];
                $pensionerNetPay     = $computation["netPay"];

                $grossPay += $pensionerGrossPay;
                $netPay += $pensionerNetPay;
                $totalDeductions += $pensionerDeductions;

                $paymentHistory                 = new PaymentHistory;
                $paymentHistory->workgroup_id   = $pensioner->workgroup_id;
                $paymentHistory->file_id        = $paymentFile->id;
                $paymentHistory->pensioner_id   = $pensioner->id;
                $paymentHistory->unique_id      = $pensioner->file_number;
                $paymentHistory->bank_code      = $pensioner->bank_code;
                $paymentHistory->bank_name      = $pensioner->bank;
                $paymentHistory->account_number = $pensioner->account_number;
                $paymentHistory->account_name   = $pensioner->surname . ", " . $pensioner->first_name . " " . $pensioner->other_names;
                $paymentHistory->amount         = $pensionerNetPay;
                $paymentHistory->narration      = $paymentFile->file_name;
                $paymentHistory->save();

            }

            PayrollSummaries::where('id', $payrollSummary->id)->update([
                "gross_pay"        => $grossPay,
                "total_deductions" => $totalDeductions,
                "net_pay"          => $netPay,
            ]);

            $successSweep = self::generateBreakdown($workgroup, $paymentFile);

            if ($successSweep === true) {

                DB::commit();

                return [
                    "status"    => "successfull",
                    "message"   => "Payroll Preparion Successful",
                    "payrollId" => $paymentFile->payroll_id,
                ];

            } else {
                DB::rollback();
                return [
                    "status"    => "failed",
                    "message"   => "Something went wrong.",
                    "payrollId" => null,
                ];
            }

        } catch (\Throwable $e) {
            report($e->getMessage());
            DB::rollback();
            return [
                "status"    => "failed",
                "message"   => $e->getMessage(),
                "payrollId" => null,
            ];
        }
    }

    public static function generateBreakdown($workgroupId, PaymentFiles $file)
    {

        try {

            $pensioners = PaymentHistory::where("file_id", $file->id)->where("allow_payment", 1)->get();

            $fileName = $file->period . " Pension Payment";

            foreach ($pensioners as $pensioner) {

                $emp               = PersonalInformation::find($pensioner->pensioner_id);
                $defaultAllowances = WorkgroupAllowance::where("workgroup_id", $emp->workgroup_id)->where("is_default", 1)->get();
                $extraAllowances   = ExtraAllowances::where("pensioner_id", $emp->id)->where("status", "running")->get();

                $defaultAllowance = PensionInformation::where('pensioner_id', $emp->id)
                    ->value('current_monthly_pension') ?? 0;

                // Merge Allowances
                $allAllowances = collect($defaultAllowances)->map(function ($allowance) use ($defaultAllowance) {
                    return [
                        'allowance_id' => $allowance->id,
                        'allowance'    => $allowance->allowance_name,
                        'amount'       => $defaultAllowance,
                        'type'         => 'default', // Mark it as a default allowance
                    ];
                })->merge(
                    collect($extraAllowances)->map(function ($allowance) {
                        return [
                            'allowance_id' => $allowance->allowance_id,
                            'allowance'    => $allowance->allowance->allowance_name,
                            'amount'       => $allowance->amount,
                            'type'         => 'extra', // Mark it as an extra allowance
                        ];
                    })
                );

                if (count($defaultAllowances) > 0 && count($allAllowances) > 0) {

                    $grossPay = $allAllowances->sum('amount');

                    $appliedDeductions = AppliedDeductionService::getAppliedDeductions($grossPay, $emp);

                    $totalDeductions = $appliedDeductions->sum('amount');

                    $pb                   = new PaymentBreakdown;
                    $pb->pensioner_id     = $emp->id;
                    $pb->file_id          = $file->id;
                    $pb->workgroup_id     = $emp->workgroup_id;
                    $pb->period           = $file->period;
                    $pb->file_number      = $emp->file_number;
                    $pb->full_name        = $emp->surname . ", " . $emp->first_name . "" . $emp->other_names;
                    $pb->workgroup        = $emp->workgroup->workgroup;
                    $pb->bank             = $emp->bank;
                    $pb->bank_code        = $emp->bank_code;
                    $pb->bvn              = $emp->bvn;
                    $pb->account_number   = $emp->account_number;
                    $pb->narration        = $file->file_name;
                    $pb->gross_pay        = $grossPay;
                    $pb->total_deductions = $totalDeductions;
                    $pb->net_pay          = ($grossPay - $totalDeductions);
                    $pb->save();

                    foreach ($allAllowances as $da) {
                        $ab                       = new AllowanceBreakdown;
                        $ab->payment_breakdown_id = $pb->id;
                        $ab->pensioner_id         = $pb->pensioner_id;
                        $ab->period               = $pb->period;
                        $ab->allowance_id         = $da["allowance_id"];
                        $ab->amount               = $da["amount"];
                        $ab->save();
                    }

                    foreach ($appliedDeductions as $dd) {
                        $db                       = new DeductionBreakdown;
                        $db->payment_breakdown_id = $pb->id;
                        $db->pensioner_id         = $pb->pensioner_id;
                        $db->period               = $pb->period;
                        $db->deduction_id         = $dd["deduction_id"];
                        $db->amount               = $dd["amount"];
                        $db->save();
                    }

                }
            }
            return true;
        } catch (\Throwable $e) {
            report($e->getMessage());
            return false;
        }

    }

    public static function payrollRejection($payrollId, $reason, $comment, $status, $role)
    {
        try {

            DB::beginTransaction();

            $payroll                = PayrollSummaries::find($payrollId);
            $payroll->approval_flow = $status;

            if ($role == "reviewer") {
                $payroll->inspection_date = now();
                $payroll->inspected_by    = Auth::user()->id;
            } else if ($role == "approver") {
                $payroll->review_date = now();
                $payroll->reviewed_by = Auth::user()->id;
            } else if ($role == "authorizer") {
                $payroll->authorization_date = now();
                $payroll->authorized_by      = Auth::user()->id;
            }

            $payroll->save();

            $logRejection             = new PayrollDisapprovals;
            $logRejection->user_id    = Auth::user()->id;
            $logRejection->payroll_id = $payroll->id;
            $logRejection->user_role  = $role;
            $logRejection->reason     = $reason;
            $logRejection->comment    = $comment;
            $logRejection->save();

            DB::commit();

            return [
                "status"  => "successfull",
                "message" => "Payroll Rejected Successfully",
            ];

        } catch (\Throwable $e) {
            DB::rollback();

            report($e->getMessage());
            return [
                "status"  => "failed",
                "message" => $e->getMessage(),
            ];

        }
    }

    public static function authorizePayroll($payrollId)
    {
        try {

            DB::beginTransaction();

            $payroll                     = PayrollSummaries::find($payrollId);
            $payroll->status             = "payments in progress";
            $payroll->approval_flow      = "authorized";
            $payroll->authorization_date = now();
            $payroll->authorized_by      = Auth::user()->id;
            $payroll->save();

            $file             = PaymentFiles::where("payroll_id", $payrollId)->first();
            $file->status     = "validating";
            $file->validation = "in-progress";
            $file->save();

            //Add Payment Files

            $successSweep = self::sweepPayments($file);

            if ($successSweep === true) {

                $validRecipients = PaymentHistory::where("file_id", $file->id)->get();

                if (count($validRecipients) < 1) {
                    return [
                        "status"  => "failed",
                        "message" => "Cannot Process this payment because there are no valid recipients.",
                    ];
                }

                //Deduct BDIC Service Fee
                $serviceFee = ServiceFee::deductServiceFee($payroll->workgroup_id, $file->id, $payroll->head_count, $file->gateway);

                if ($serviceFee["status"] == "successfull") {

                    //Handles Connection To Etranzact Gateway
                    // SoftPayInitiation::dispatchSync($pf->id);
                    PaystackInitiation::dispatchSync($payroll->id);

                    DB::commit();

                    return [
                        "status"  => "successfull",
                        "message" => "Payment Details Passed To Etranzact For Disbursements.",
                    ];
                } else {

                    DB::rollback();

                    return [
                        "status"  => "failed",
                        "message" => "Something Went Wrong Processing Payments.",
                    ];
                }

            } else {
                DB::rollback();
                return [
                    "status"  => "failed",
                    "message" => "Something Went Wrong Processing Payments.",
                ];
            }

        } catch (\Exception $e) {
            DB::rollback();
            report($e);
            return [
                "status"  => "failed",
                "message" => "Something Went Wrong Processing Payments.",
            ];
        }
    }

    /**
     * sweepPayments
     *
     * @param mixed workgroupId
     * @param mixed fileId
     *
     * @return void
     */
    public static function sweepPayments(PaymentFiles $file)
    {

        try {

            $beneficiaries = PaymentHistory::where("file_id", $file->id)->get();

            foreach ($beneficiaries as $ben) {
                if ($ben->allow_payment == 0) {
                    $ben->delete();
                    PaymentBreakdown::where("file_id", $file->id)->where("pensioner_id", $ben->pensioner_id)->delete();
                }
            }

            return true;
        } catch (\Exception $e) {
            \Log::error($e->getMessage());
            return false;
        }
    }

}
