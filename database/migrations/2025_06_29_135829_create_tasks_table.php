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
        Schema::create('tasks', function (Blueprint $table) {
            $table->uuid('guid')->primary();
            
            $table->foreignUuid('project_guid')->constrained('projects', 'guid')->onDelete('cascade');
            $table->foreignUuid('board_guid')->constrained('boards', 'guid')->onDelete('cascade'); 
            $table->foreignUuid('developer_guid')->nullable()->constrained('users', 'guid')->onDelete('set null');
            $table->foreignUuid('requester_guid')->nullable()->constrained('users', 'guid')->onDelete('set null');
            $table->foreignUuid('assigned_to')->nullable()->constrained('users', 'guid')->onDelete('set null');

            $table->string('title');
            $table->text('description')->nullable();
            
            $table->date('start_date')->nullable();
            $table->date('due_date')->nullable();
            $table->date('request_date')->nullable();

            $table->unsignedTinyInteger('progress_percentage')->default(0);

            $table->unsignedInteger('type_id')->nullable();
            $table->unsignedInteger('level_id')->nullable();
            $table->unsignedInteger('feature_id')->nullable();
            $table->unsignedInteger('category_id')->nullable();
            $table->unsignedInteger('priority_id')->nullable();
            $table->unsignedInteger('status_id')->nullable();

            $table->string('status')->default('todo');
            $table->string('priority')->default('medium');

            $table->timestamps();
            $table->softDeletes();

            $table->foreign('type_id')->references('id')->on('parameter_details')->onDelete('set null');
            $table->foreign('level_id')->references('id')->on('parameter_details')->onDelete('set null');
            $table->foreign('feature_id')->references('id')->on('parameter_details')->onDelete('set null');
            $table->foreign('category_id')->references('id')->on('parameter_details')->onDelete('set null');
            $table->foreign('priority_id')->references('id')->on('parameter_details')->onDelete('set null');
            $table->foreign('status_id')->references('id')->on('parameter_details')->onDelete('set null');
        });
    }
    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tasks');
    }
};
