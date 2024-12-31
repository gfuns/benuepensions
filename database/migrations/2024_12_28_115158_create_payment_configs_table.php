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
        Schema::create('payment_configs', function (Blueprint $table) {
            $table->id();
            $table->integer("pensioner_id")->unsigned();
            $table->integer("workgroup_id")->unsigned();
            $table->integer("user_id")->unsigned();
            $table->double("gratuity_owed", 12, 2);
            $table->double("arrears_owed", 12, 2);
            $table->double("total", 12, 2);
            $table->double("amount_collected", 12, 2);
            $table->double("overpayment", 12, 2);
            $table->double("gratuity_running", 12, 2);
            $table->double("arrears_running", 12, 2);
            $table->double("total_running", 12, 2);
            $table->enum("status", ["active", "closed", "blocked"]);
            $table->timestamps();
            $table->foreign('pensioner_id')->references('id')->on('personal_information')->onDelete('cascade');
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
            $table->foreign('workgroup_id')->references('id')->on('work_groups')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('payment_configs');
    }
};
