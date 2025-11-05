<?php
namespace App\Services;

use App\Models\FeeConfig;
use App\Models\ServiceFeePayments;

class ServiceFee
{

    public static function deductServiceFee($workgroupId, $fileId, $headCount, $gateway)
    {
        try {

            $feeData = FeeConfig::first();

            $serviceFee                 = new ServiceFeePayments;
            $serviceFee->workgroup_id   = $workgroupId;
            $serviceFee->file_id        = $fileId;
            $serviceFee->head_count     = $headCount;
            $serviceFee->service_fee    = $feeData->service_fee;
            $serviceFee->total_fee      = ($feeData->service_fee * $headCount);
            $serviceFee->narration      = "Transaction Service Fee";
            $serviceFee->bank_code      = $feeData->bank_code;
            $serviceFee->bank_name      = $feeData->bank;
            $serviceFee->account_name   = $feeData->account_name;
            $serviceFee->account_number = $feeData->account_number;
            $serviceFee->status         = "pending";
            $serviceFee->gateway        = $gateway;
            $serviceFee->save();

            return [
                "status"  => "successfull",
                "message" => "Service Fee Computed Successfully.",
            ];

        } catch (\Throwable $e) {
            report($e);

            return [
                "status"  => "failed",
                "message" => "Something Went Wrong Processing Payments",
            ];
        }
    }
}
