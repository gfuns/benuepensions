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
        Schema::create('payment_files', function (Blueprint $table) {
            $table->increments('id');
            $table->integer("workgroup_id")->unsigned();
            $table->integer('payroll_id')->unsigned()->nullable();
            $table->string("period");
            $table->text("file_name");
            $table->text("memo");
            $table->enum("payment_type", ["pension", "deductions"]);
            $table->enum("classification", ["uploaded", "payroll"]);
            $table->enum("validation", ["pending", "in-progress", "completed"])->default("pending");
            $table->enum("processing", ["pending", "in-progress", "completed"])->default("pending");
            $table->enum("gateway", ["etranzact", "paystack"])->nullable();
            $table->string("timestamp")->nullable();
            $table->enum("status", ['initiated', 'validating', 'in-progress', 'completed', 'failed'])->default("initiated");
            $table->timestamps();
            $table->foreign('workgroup_id')->references('id')->on('work_groups')->onDelete('cascade');
            $table->foreign('payroll_id')->references('id')->on('payroll_summaries')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('payment_files');
    }
};
