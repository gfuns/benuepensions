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
        Schema::create('gratuity_information', function (Blueprint $table) {
            $table->id();
            $table->integer("pensioner_id")->unsigned();
            $table->integer("workgroup_id")->unsigned();
            $table->double("total_gratuity", 12, 2);
            $table->double("pension_arrears", 12, 2);
            $table->double("pa_5years", 12, 2);
            $table->double("pa_30percent", 12, 2);
            $table->double("pa_150percent", 12, 2);
            $table->double("pa_142percent", 12, 2);
            $table->double("federal_share", 12, 2);
            $table->double("increment_arrears", 12, 2);
            $table->double("grand_total", 12, 2);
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
        Schema::dropIfExists('gratuity_information');
    }
};
