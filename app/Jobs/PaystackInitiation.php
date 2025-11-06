<?php
namespace App\Jobs;

use App\Models\PaymentFiles;
use App\Models\PaymentHistory;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class PaystackInitiation implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;
    public $fileId;
    /**
     * Create a new job instance.
     */
    public function __construct($fileId)
    {
        $this->fileId = $fileId;
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        $paymentFile = PaymentFiles::find($this->fileId);
        // \Log::info($paymentFile);

        if (isset($paymentFile)) {
            // Prepare records for Paystack Transfers By Updating paystack column from null to processing
            $beneficiaries = PaymentHistory::whereNull("paystack_status")->where("workgroup_id", $paymentFile->workgroup_id)
                ->where("file_id", $paymentFile->id)
                ->where("amount", ">", 0)
                ->update(["validation" => "in-progress", "processing" => "in-progress", "paystack_status" => "processing"]);

            //Allow CRON Job to disburse payments from PaystackDisbursement Controller
        }
    }
}
