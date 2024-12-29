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
        Schema::create('nextof_kin', function (Blueprint $table) {
            $table->id();
            $table->integer("pensioner_id")->unsigned();
            $table->integer("workgroup_id")->unsigned();
            $table->string("surname");
            $table->string("first_name");
            $table->string("other_names")->nullable();
            $table->string("phone_number")->nullable();
            $table->string("relationship");
            $table->longText("contact_address");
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
        Schema::dropIfExists('nextof_kin');
    }
};
