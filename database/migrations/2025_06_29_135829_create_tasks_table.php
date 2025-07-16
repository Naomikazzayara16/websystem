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
            $table->uuid('board_guid');
            $table->uuid('parent_task_guid')->nullable();
            $table->unsignedInteger('type_id');
            $table->unsignedInteger('level_id');
            $table->string('feature');
            $table->text('task');
            $table->unsignedInteger('category_id');
            $table->date('start_date');
            $table->date('due_date');
            $table->uuid('assignee_guid');
            $table->unsignedInteger('priority_id');
            $table->integer('percentage_progress')->default(0);
            $table->unsignedInteger('status_id');
            $table->string('requester');
            $table->date('request_date');
            $table->timestamps();
            $table->softDeletes();

            $table->foreign('board_guid')
                  ->references('guid')
                  ->on('boards')
                  ->onDelete('cascade');

            $table->foreign('parent_task_guid')
                  ->references('guid')
                  ->on('tasks')
                  ->onDelete('cascade');

            $table->foreign('assignee_guid')
                  ->references('guid')
                  ->on('users')
                  ->onDelete('cascade');

            $table->foreign('type_id')
                  ->references('id')
                  ->on('parameter_details')
                  ->onDelete('cascade');

            $table->foreign('level_id')
                  ->references('id')
                  ->on('parameter_details')
                  ->onDelete('cascade');

            $table->foreign('category_id')
                  ->references('id')
                  ->on('parameter_details')
                  ->onDelete('cascade');

            $table->foreign('priority_id')
                  ->references('id')
                  ->on('parameter_details')
                  ->onDelete('cascade');

            $table->foreign('status_id')
                  ->references('id')
                  ->on('parameter_details')
                  ->onDelete('cascade');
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
