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
        Schema::create('temp_pensioners', function (Blueprint $table) {
            $table->id();
            $table->integer("workgroup_id")->unsigned();
            $table->string("subhead_number")->nullable();
            $table->string("bippiis_number")->nullable();
            $table->string("file_number");
            $table->string("surname");
            $table->string("first_name");
            $table->string("other_names")->nullable();
            $table->string("annual_pension")->nullable();
            $table->string("monthly_pension")->nullable();
            $table->string("gratuity")->nullable();
            $table->string("bank")->nullable();
            $table->string("account_number")->nullable();
            $table->string("upload_session");
            $table->text("comment")->nullable();
            $table->integer("imported")->default(0);
            $table->timestamps();
            $table->foreign('workgroup_id')->references('id')->on('work_groups')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('temp_pensioners');
    }
};
