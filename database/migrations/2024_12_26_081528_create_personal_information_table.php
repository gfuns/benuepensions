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
            $table->increments("id");
            $table->integer("workgroup_id")->unsigned();
            $table->integer("user_id")->unsigned();
            $table->string("subhead_number")->nullable();
            $table->string("bippiis_number")->nullable();
            $table->string("file_number");
            $table->string("surname");
            $table->string("first_name");
            $table->string("other_names")->nullable();
            $table->date("dob");
            $table->enum("gender", ["male", "female"]);
            $table->string("phone_number")->nullable();
            $table->string("passport")->nullable();
            $table->enum("category", ["life pensioner", "deceased"]);
            $table->enum("payroll_status", ["on payroll", "not on payroll"]);
            $table->longText("permanent_address");
            $table->longText("lga");
            $table->string("bank_code")->nullable();
            $table->string("bank")->nullable();
            $table->string("account_number")->nullable();
            $table->string("bvn")->nullable();
            $table->integer("face_capture")->default(0);
            $table->integer("biometrics")->default(0);
            $table->integer("verified")->default(0);
            $table->string('capture_location')->nullable();
            $table->timestamps();
            $table->foreign('workgroup_id')->references('id')->on('work_groups')->onDelete('cascade');
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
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
