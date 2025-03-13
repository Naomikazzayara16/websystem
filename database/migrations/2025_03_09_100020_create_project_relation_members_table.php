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
        Schema::create('project_relation_members', function (Blueprint $table) {
            $table->char('project_guid');
            $table->unsignedInteger('project_job_id');
            $table->char('pic_guid')->nullable();
            $table->boolean('is_main_member')->nullable()->default(true);
            $table->string('created_by')->nullable();
            $table->string('updated_by')->nullable();

            $table->timestamps();
            $table->softDeletes();

            $table->foreign('project_guid')->references('guid')->on('projects')->onDelete('cascade');
            $table->foreign('project_job_id')->references('id')->on('parameter_details')->onDelete('cascade');
            $table->foreign('pic_guid')->references('guid')->on('users')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('project_relation_members');
    }
};
