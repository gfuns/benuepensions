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
        Schema::create('workgroup_deductions', function (Blueprint $table) {
            $table->increments('id');
            $table->integer("workgroup_id")->unsigned();
            $table->string("deduction_name");
            $table->string("deduction_code");
            $table->integer("statutory")->default(0);
            $table->integer("union")->default(0);
            $table->integer("contributes_nlc")->default(0);
            $table->string("bank_code")->nullable();
            $table->string("bank")->nullable();
            $table->string("account_name")->nullable();
            $table->string("account_number")->nullable();
            $table->enum("status", ["active", "inactive"])->default("active");
            $table->integer("is_default")->default(0);
            $table->enum("config_type", ['Fixed', 'Percentage'])->default("Fixed");
            $table->double("percentage_computation", 12, 2)->default(0.00);
            $table->double("amount", 12, 2)->nullable();
            $table->timestamps();
            $table->foreign('workgroup_id')->references('id')->on('work_groups')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('workgroup_deductions');
    }
};
