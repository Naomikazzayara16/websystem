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
        Schema::create('offices', function (Blueprint $table) {
            $table->uuid('guid')->primary();
            $table->char('office_name', 100);
            $table->char('city', 20);
            $table->char('district', 30);
            $table->string('address');
            $table->String('village')->nullable();
            $table->String('province')->nullable();
            $table->String('country')->nullable();
            $table->char('phone', 20);
            $table->String('website', 50)->nullable();
            $table->String('socmed1', 50)->nullable();
            $table->String('socmed2', 50)->nullable();
            $table->String('socmed3', 50)->nullable();
            $table->String('latitude', 50);
            $table->String('longitude', 50);
            $table->enum('status', ['active', 'deleted'])->default('active');

            $table->string('created_by')->nullable();
            $table->string('updated_by')->nullable();
            $table->timestamps();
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