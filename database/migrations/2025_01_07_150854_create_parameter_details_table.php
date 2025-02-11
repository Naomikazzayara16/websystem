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
        Schema::create('parameter_details', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('parameter_master_id');
            $table->unsignedInteger('parent_id')->nullable();
            $table->string('code')->nullable();
            $table->string('icon')->nullable();
            $table->string('value1');
            $table->string('value2')->nullable()->default(null);
            $table->string('value3')->nullable()->default(null);
            $table->text('description')->nullable();
            $table->integer('order_number');
            $table->string('created_by')->nullable();
            $table->string('update_by')->nullable();
            $table->timestamps();

            $table->foreign('parent_id')->references('id')->on('parameter_details')->onDelete('cascade');
            $table->foreign('parameter_master_id')->references('id')->on('parameter_masters')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('parameter_details');
    }
};