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
            $table->uuid('guid')->primary();
            $table->integer('id');
            $table->char('parameter_master_guid', 36);
            $table->char('parent_guid', 36)->nullable();
            $table->integer('order_number');
            $table->string('code')->nullable();
            $table->string('value1');
            $table->string('value2')->nullable();
            $table->text('description')->nullable();
            $table->enum('status', ['active', 'deleted']);
            $table->string('created_by')->nullable();
            $table->string('update_by')->nullable();
            $table->timestamps();

            $table->foreign('parameter_master_guid')->references('guid')->on('parameter_masters')->onDelete('cascade');
            $table->foreign('parent_guid')->references('guid')->on('parameter_details')->onDelete('cascade');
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