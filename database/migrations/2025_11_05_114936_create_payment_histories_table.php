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
        Schema::create('payment_histories', function (Blueprint $table) {
            $table->id();
            $table->integer("workgroup_id")->unsigned();
            $table->integer("file_id")->unsigned();
            $table->integer("pensioner_id")->unsigned()->nullable();
            $table->string("unique_id");
            $table->integer("bank_id")->nullable();
            $table->string("bank_code");
            $table->string("bank_name")->nullable();
            $table->string("account_number");
            $table->string("account_name");
            $table->double("amount", 12, 2);
            $table->text("narration");
            $table->enum("validation", ["pending", "in-progress", "completed", "failed"])->default("pending");
            $table->enum("processing", ["pending", "in-progress", "completed", "failed", "reversed"])->default("pending");
            $table->enum("paystack_status", ["processing", "successful", "failed", "reversed"])->nullable();
            $table->text("comment")->nullable();
            $table->integer("allow_payment")->default(1);
            $table->timestamps();
            $table->foreign('workgroup_id')->references('id')->on('work_groups')->onDelete('cascade');
            $table->foreign('file_id')->references('id')->on('payment_files')->onDelete('cascade');
            $table->foreign('pensioner_id')->references('id')->on('personal_information')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('payment_histories');
    }
};
