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
        Schema::create('project_activities', function (Blueprint $table) {
            $table->uuid('guid')->primary();
            $table->char('project_guid');
            $table->char('pic_guid');
            $table->unsignedInteger('type_activity_id');
            $table->dateTime('date');
            $table->dateTime('due_date')->nullable();
            $table->string('title');
            $table->text('description')->nullable();
            $table->string('url_document')->nullable();
            $table->string('created_by')->nullable();
            $table->string('updated_by')->nullable();

            $table->timestamps();
            $table->softDeletes();

            $table->foreign('project_guid')->references('guid')->on('projects')->onDelete('cascade');
            $table->foreign('pic_guid')->references('guid')->on('users')->onDelete('cascade');
            $table->foreign('type_activity_id')->references('id')->on('parameter_details')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('project_activities');
    }
};
