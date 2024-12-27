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
        Schema::create('pension_information', function (Blueprint $table) {
            $table->id();
            $table->integer("pensioner_id")->unsigned();
            $table->double("annual_pension", 12, 2);
            $table->double("initial_monthly_pension", 12, 2);
            $table->double("current_monthly_pension", 12, 2);
            $table->timestamps();
            $table->foreign('pensioner_id')->references('id')->on('personal_information')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pension_information');
    }
};
