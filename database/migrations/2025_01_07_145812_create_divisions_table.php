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
        Schema::create('divisions', function (Blueprint $table) {
            $table->uuid('guid')->primary();
            $table->String('code', 50)->nullable()->unique();
            $table->char('department_guid', 36);
            $table->char('parent_guid', 36)->nullable();
            $table->char('head_division_guid', 36)->nullable();
            $table->string('division_name');
            $table->text('description')->nullable();
            $table->enum('status', ['active', 'deleted'])->default('active');

            $table->string('created_by')->nullable();
            $table->string('updated_by')->nullable();
            $table->timestamps();

            $table->foreign('department_guid')->references('guid')->on('departments')->onDelete('cascade');
            $table->foreign('parent_guid')->references('guid')->on('divisions')->onDelete('cascade');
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