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
        Schema::create('extradeduction_imports', function (Blueprint $table) {
            $table->id();
            $table->integer("workgroup_id")->unsigned();
            $table->integer("deduction_id");
            $table->integer("pensioner_id")->unsigned()->nullable();
            $table->string("tracking_code");
            $table->string("file_number");
            $table->enum("config_type", ["Fixed", "Percentage"]);
            $table->double("amount", 12, 2);
            $table->double("percentage", 12, 2);
            $table->integer("tenure");
            $table->enum("deduction_type", ["deduction", "loan"])->default("deduction");
            $table->integer("imported")->default(0);
            $table->text("comment")->nullable();
            $table->timestamps();
            $table->foreign('workgroup_id')->references('id')->on('work_groups')->onDelete('cascade');
            $table->foreign('pensioner_id')->references('id')->on('personal_information')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('extradeduction_imports');
    }
};
