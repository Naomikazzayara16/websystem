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
        Schema::create('projects', function (Blueprint $table) {
            $table->uuid('guid')->primary();
            $table->string('project_number', 50)->unique();
            $table->char('project_name', 100);
            $table->char('office_guid')->nullable();
            $table->char('company_guid')->nullable();
            $table->char('client_guid')->nullable();
            $table->char('commercial_guid')->nullable();
            $table->char('pic_guid')->nullable();
            $table->char('pm_guid')->nullable();
            $table->unsignedInteger('type_project_id')->nullable();
            $table->unsignedInteger('category_project_id')->nullable();
            $table->unsignedInteger('top_project_id')->nullableb();
            $table->dateTime('start_date');
            $table->dateTime('due_date');
            $table->dateTime('end_date')->nullable();
            $table->string('url_image')->nullable();
            $table->text('description')->nullable();
            $table->double('progress')->default(0.00);
            $table->unsignedInteger('status_project_id')->nullable();
            $table->string('created_by')->nullable();
            $table->string('updated_by')->nullable();

            $table->timestamps();
            $table->softDeletes();

            $table->foreign('office_guid')->references('guid')->on('offices')->onDelete('cascade');
            $table->foreign('company_guid')->references('guid')->on('companies')->onDelete('cascade');
            $table->foreign('client_guid')->references('guid')->on('clients')->onDelete('cascade');
            $table->foreign('commercial_guid')->references('guid')->on('users')->onDelete('cascade');
            $table->foreign('pic_guid')->references('guid')->on('users')->onDelete('cascade');
            $table->foreign('pm_guid')->references('guid')->on('users')->onDelete('cascade');
            $table->foreign('category_project_id')->references('id')->on('parameter_details')->onDelete('cascade');
            $table->foreign('type_project_id')->references('id')->on('parameter_details')->onDelete('cascade');
            $table->foreign('top_project_id')->references('id')->on('parameter_details')->onDelete('cascade');
            $table->foreign('status_project_id')->references('id')->on('parameter_details')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('projects');
    }
};
