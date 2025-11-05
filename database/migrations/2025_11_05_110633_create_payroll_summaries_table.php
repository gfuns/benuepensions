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
        Schema::create('payroll_summaries', function (Blueprint $table) {
            $table->increments('id');
            $table->integer("workgroup_id")->unsigned();
            $table->string("period");
            $table->integer("head_count");
            $table->double("gross_pay", 12, 2);
            $table->double("total_deductions", 12, 2);
            $table->double("net_pay", 12, 2);
            $table->enum("status", ['awaiting approval', 'awaiting payment', 'payments in progress', 'completed', 'failed', 'rejected'])->default("awaiting approval");
            $table->enum("approval_flow", ['initiated', 'awaiting review', 'awaiting approval', 'awaiting authorization', 'authorized', 'rejected during review', 'rejected during approval', 'authorization denied'])->default("initiated");
            $table->integer("created_by")->unsigned()->nullable();
            $table->integer("inspected_by")->unsigned()->nullable();
            $table->integer("reviewed_by")->unsigned()->nullable();
            $table->integer("authorized_by")->unsigned()->nullable();
            $table->timestamp("date_created")->nullable();
            $table->timestamp("inspection_date")->nullable();
            $table->timestamp("review_date")->nullable();
            $table->timestamp("authorization_date")->nullable();
            $table->timestamps();
            $table->foreign('workgroup_id')->references('id')->on('work_groups')->onDelete('cascade');
            $table->foreign('created_by')->references('id')->on('users')->onDelete('cascade');
            $table->foreign('inspected_by')->references('id')->on('users')->onDelete('cascade');
            $table->foreign('reviewed_by')->references('id')->on('users')->onDelete('cascade');
            $table->foreign('authorized_by')->references('id')->on('users')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('payroll_summaries');
    }
};
