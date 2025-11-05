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
        Schema::create('allowance_breakdowns', function (Blueprint $table) {
            $table->increments("id");
            $table->integer("payment_breakdown_id")->unsigned();
            $table->integer("pensioner_id")->unsigned();
            $table->string("period");
            $table->integer("allowance_id")->unsigned();
            $table->double("amount", 12, 2);
            $table->timestamps();
            $table->foreign('payment_breakdown_id')->references('id')->on('payment_breakdowns')->onDelete('cascade');
            $table->foreign('pensioner_id')->references('id')->on('personal_information')->onDelete('cascade');
            $table->foreign('allowance_id')->references('id')->on('workgroup_allowances')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('allowance_breakdowns');
    }
};
