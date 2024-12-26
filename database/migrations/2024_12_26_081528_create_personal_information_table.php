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
        Schema::create('personal_information', function (Blueprint $table) {
            $table->integer("workgroup_id")->unsigned();
            $table->string("subhead_number")->nullable();
            $table->string("bippiis_number")->nullable();
            $table->string("file_number");
            $table->string("surname");
            $table->string("first_name");
            $table->string("other_names")->nullable();
            $table->date("dob");
            $table->string("phone_number")->nullable();
            $table->enum("category", ["life pensioner", "deceased"]);
            $table->enum("payroll_status", ["on payroll", "not on payroll"]);
            $table->longText("permanent_address");
            $table->longText("lga");
            $table->string("bank");
            $table->string("account_number");
            $table->timestamps();
            $table->foreign('workgroup_id')->references('id')->on('work_groups')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('personal_information');
    }
};
