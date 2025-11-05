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
        Schema::create('payment_breakdowns', function (Blueprint $table) {
            $table->increments("id");
            $table->integer("workgroup_id")->unsigned();
            $table->integer("file_id")->unsigned();
            $table->integer("pensioner_id")->unsigned();
            $table->string("period");
            $table->text("file_number");
            $table->text("full_name");
            $table->string("workgroup");
            $table->string("bank");
            $table->string("bank_code");
            $table->string("account_number");
            $table->string("bvn");
            $table->double("gross_pay", 12, 2);
            $table->double("total_deductions", 12, 2);
            $table->double("net_pay", 12, 2);
            $table->text("status")->nullable();
            $table->text("narration")->nullable();
            $table->text("comment")->nullable();
            $table->timestamps();
            $table->foreign('workgroup_id')->references('id')->on('work_groups')->onDelete('cascade');
            $table->foreign('file_id')->references('id')->on('payment_files')->onDelete('cascade');
            $table->foreign('pensioner_id')->references('id')->on('personal_information')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('payment_breakdowns');
    }
};
