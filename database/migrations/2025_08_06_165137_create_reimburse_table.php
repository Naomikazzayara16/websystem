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
        Schema::create('reimburse', function (Blueprint $table) {
            $table->char('guid', 36)->primary();
            $table->unsignedInteger('status_reimburse_id')->default(73); // Default: Draft (ID 73)
            $table->bigInteger('total_amount')->default(0);
            $table->string('title', 255);
            $table->string('code')->unique();
            $table->unsignedInteger('category_reimburse_id')->default(69); // Default: Pre-approved (ID 69)
            $table->timestamp('approve_at')->nullable();
            $table->char('approved_by_guid', 36)->nullable();
            $table->timestamp('paid_at')->nullable();
            $table->char('paid_by_guid', 36)->nullable();
            $table->char('created_by', 36)->nullable();
            $table->char('updated_by', 36)->nullable();
            $table->timestamps();
            $table->softDeletes();

            // Foreign key constraints
            $table->foreign('status_reimburse_id')->references('id')->on('parameter_details')->onDelete('restrict');
            $table->foreign('category_reimburse_id')->references('id')->on('parameter_details')->onDelete('restrict');
            $table->foreign('approved_by_guid')->references('guid')->on('users')->onDelete('set null');
            $table->foreign('paid_by_guid')->references('guid')->on('users')->onDelete('set null');
            $table->foreign('created_by')->references('guid')->on('users')->onDelete('set null');
            $table->foreign('updated_by')->references('guid')->on('users')->onDelete('set null');

            // Add indexes for better performance
            $table->index('status_reimburse_id');
            $table->index('category_reimburse_id');
            $table->index('created_by');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('reimburse');
    }
};