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
            $table->enum('type', ['In Scope', 'Revision', 'New Features']);
            $table->enum('level', ['Moderate', 'Minor', 'Major']);
            $table->string('features');
            $table->text('task');
            $table->string('category');
            $table->date('start_date');
            $table->date('due_date');
            $table->uuid('assignee_guid');
            $table->enum('priority', ['low', 'medium', 'high']);
            $table->integer('percentage_progress')->default(0);
            $table->enum('status', ['In progress', 'Review', 'Done']);
            $table->uuid('requester_guid');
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

            $table->foreign('requester_guid')
                  ->references('guid')
                  ->on('users')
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
