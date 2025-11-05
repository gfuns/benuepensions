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
        Schema::create('workgroup_allowances', function (Blueprint $table) {
            $table->increments('id');
            $table->integer("workgroup_id")->unsigned();
            $table->string("allowance_name");
            $table->string("allowance_code");
            $table->enum("status", ['active', 'deactivated'])->default('active');
            $table->integer("is_default")->default(0);
            $table->timestamps();
            $table->foreign('workgroup_id')->references('id')->on('work_groups')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('workgroup_allowances');
    }
};
