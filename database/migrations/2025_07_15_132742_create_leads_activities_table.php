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
        Schema::create('leads_activities', function (Blueprint $table) {
            $table->uuid('guid')->primary();
            $table->char('leads_guid', 36);
            $table->char('pic_guid');
            $table->unsignedInteger('job_activity_id');
            $table->unsignedInteger('status_activity_id');
            $table->unsignedInteger('parent_id')->nullable();
            $table->string('title');
            $table->text('description')->nullable();
            $table->dateTime('start_date');
            $table->dateTime('end_date');
            $table->string('created_by')->nullable();
            $table->string('updated_by')->nullable();

            $table->timestamps();
            $table->softDeletes();

            $table->foreign('leads_guid')->references('guid')->on('leads')->onDelete('cascade');
            $table->foreign('pic_guid')->references('guid')->on('users')->onDelete('cascade');
            $table->foreign('job_activity_id')->references('id')->on('parameter_details')->onDelete('cascade');
            $table->foreign('status_activity_id')->references('id')->on('parameter_details')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('leads_activities');
    }
};
