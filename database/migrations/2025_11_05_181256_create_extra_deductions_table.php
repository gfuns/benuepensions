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
        Schema::create('extra_deductions', function (Blueprint $table) {
            $table->id();
            $table->integer("workgroup_id")->unsigned();
            $table->integer("pensioner_id")->unsigned();
            $table->integer("deduction_id")->unsigned();
            $table->enum("config_type", ["Fixed", "Percentage"]);
            $table->double("amount", 12, 2);
            $table->double("percentage", 12, 2);
            $table->integer("tenure");
            $table->date("start_date");
            $table->date("end_date");
            $table->integer("uploaded_by")->unsigned();
            $table->timestamp("termination_date")->nullable();
            $table->integer("terminated_by")->unsigned()->nullable();
            $table->enum("status", ["running", "terminated"])->default("running");
            $table->timestamps();
            $table->foreign('workgroup_id')->references('id')->on('work_groups')->onDelete('cascade');
            $table->foreign('pensioner_id')->references('id')->on('personal_information')->onDelete('cascade');
            $table->foreign('deduction_id')->references('id')->on('workgroup_deductions')->onDelete('cascade');
            $table->foreign('uploaded_by')->references('id')->on('users')->onDelete('cascade');
            $table->foreign('terminated_by')->references('id')->on('users')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('extra_deductions');
    }
};
