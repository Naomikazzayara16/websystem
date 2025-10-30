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
        Schema::create('reimburse_detail', function (Blueprint $table) {
            $table->char('guid', 36)->primary();
            $table->string('description', 255)->nullable();
            $table->string('project', 255)->nullable();
            $table->bigInteger('amount');
            $table->unsignedInteger('status_reimburse_detail_id');
            $table->unsignedInteger('type_reimburse_id')->default(71);
            $table->char('reimburse_guid', 36);
            $table->bigInteger('reimbursed_amount')->default(0);
            $table->string('reason', 255)->nullable();
            $table->char('created_by', 36)->nullable();
            $table->char('updated_by', 36)->nullable();
            $table->timestamps();
            $table->softDeletes();

            // Foreign key constraints
            $table->foreign('status_reimburse_detail_id')->references('id')->on('parameter_details')->onDelete('restrict');
            $table->foreign('type_reimburse_id')->references('id')->on('parameter_details')->onDelete('restrict');
            $table->foreign('reimburse_guid')->references('guid')->on('reimburse')->onDelete('cascade');
            $table->foreign('created_by')->references('guid')->on('users')->onDelete('set null');
            $table->foreign('updated_by')->references('guid')->on('users')->onDelete('set null');

            // Add indexes for better performance
            $table->index('status_reimburse_detail_id');
            $table->index('type_reimburse_id');
            $table->index('reimburse_guid');
            $table->index('created_by');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('reimburse_detail');
    }
};