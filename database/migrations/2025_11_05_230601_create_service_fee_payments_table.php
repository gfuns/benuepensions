<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('service_fee_payments', function (Blueprint $table) {
            $table->id();
            $table->integer("workgroup_id")->unsigned();
            $table->integer("file_id")->unsigned()->nullable();
            $table->integer("head_count");
            $table->double("service_fee", 12, 2);
            $table->double("total_fee", 12, 2);
            $table->text("narration");
            $table->string("bank_code");
            $table->string("bank_name");
            $table->string("account_name");
            $table->string("account_number");
            $table->string("status");
            $table->string("gateway");
            $table->timestamps();
            $table->foreign('workgroup_id')->references('id')->on('work_groups')->onDelete('cascade');
            $table->foreign('file_id')->references('id')->on('payment_files')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('service_fee_payments');
    }
};
