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
        Schema::create('payment_records', function (Blueprint $table) {
            $table->id();
            $table->integer("workgroup_id")->unsigned();
            $table->integer("workgroup_id")->unsigned();
            $table->integer("user_id")->unsigned();
            $table->integer("pensioner_id")->unsigned();
            $table->date("payment_date");
            $table->enum("payment_type", ["gratuity", "pension arrears"]);
            $table->string("pv_number");
            $table->string("bank");
            $table->string("account_number");
            $table->double("amount", 12, 2);
            $table->double("gratuity_balance", 12, 2);
            $table->double("arrears_balance", 12, 2);
            $table->double("net_balance", 12, 2);
            $table->timestamps();
            $table->foreign('workgroup_id')->references('id')->on('work_groups')->onDelete('cascade');
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
            $table->foreign('pensioner_id')->references('id')->on('personal_information')->onDelete('cascade');
            $table->foreign('workgroup_id')->references('id')->on('work_groups')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('payment_records');
    }
};
