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
        Schema::create('employment_information', function (Blueprint $table) {
            $table->id();
            $table->integer("pensioner_id")->unsigned();
            $table->integer("workgroup_id")->unsigned();
            $table->date("appointment_date");
            $table->date("promotion_date");
            $table->date("retirement_date");
            $table->string("lga_retired");
            $table->string("rank");
            $table->string("grade_level");
            $table->string("step");
            $table->string("years_served");
            $table->string("months_served");
            $table->string("classification");
            $table->timestamps();
            $table->foreign('pensioner_id')->references('id')->on('personal_information')->onDelete('cascade');
            $table->foreign('workgroup_id')->references('id')->on('work_groups')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('employment_information');
    }
};
