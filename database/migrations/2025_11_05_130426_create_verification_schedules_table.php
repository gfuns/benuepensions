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
        Schema::create('verification_schedules', function (Blueprint $table) {
            $table->increments("id");
            $table->integer("workgroup_id")->unsigned();
            $table->string("period");
            $table->string("month");
            $table->string("year");
            $table->date("commencement_date");
            $table->date("closing_date");
            $table->enum("status", ["scheduled", "on going", "closed", "cancelled"])->default("scheduled");
            $table->timestamps();
            $table->foreign('workgroup_id')->references('id')->on('work_groups')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('verification_schedules');
    }
};
