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
        Schema::table('tasks', function (Blueprint $table) {
            $table->dropForeign(['type_id']);
            $table->dropForeign(['level_id']);
            $table->dropForeign(['status_id']);
            $table->dropForeign(['category_id']);
            $table->dropForeign(['priority_id']);

            $table->renameColumn('type_id', 'type_task_id');
            $table->renameColumn('level_id', 'level_task_id');
            $table->renameColumn('status_id', 'status_task_id');
            $table->renameColumn('category_id', 'category_task_id');
            $table->renameColumn('priority_id', 'priority_task_id');

            $table->foreign('type_task_id')->references('id')->on('parameter_details')->onDelete('cascade');
            $table->foreign('level_task_id')->references('id')->on('parameter_details')->onDelete('cascade');
            $table->foreign('status_task_id')->references('id')->on('parameter_details')->onDelete('cascade');
            $table->foreign('category_task_id')->references('id')->on('parameter_details')->onDelete('cascade');
            $table->foreign('priority_task_id')->references('id')->on('parameter_details')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        //
    }
};
