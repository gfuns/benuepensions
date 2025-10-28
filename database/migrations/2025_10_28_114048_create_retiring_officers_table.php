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
        Schema::create('retiring_officers', function (Blueprint $table) {
            $table->increments("id");
            $table->integer("workgroup_id")->unsigned();
            $table->string("subhead_number")->unique();
            $table->string("surname");
            $table->string("first_name");
            $table->string("other_names")->nullable();
            $table->string("gender");
            $table->string("email")->nullable();
            $table->string("phone_number");
            $table->date("date_of_birth");
            $table->date("employment_date");
            $table->date("confirmation_date");
            $table->date("retirement_date");
            $table->string("current_mda");
            $table->string("current_step");
            $table->string("current_rank");
            $table->text("passport")->nullable();
            $table->timestamps();
            $table->foreign('workgroup_id')->references('id')->on('work_groups')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('retiring_officers');
    }
};
