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
            $table->string('code', 50)->unique();
            $table->string('office_name');
            $table->unsignedInteger('country_id');
            $table->unsignedInteger('province_id');
            $table->unsignedInteger('city_id');
            $table->string('address')->nullable();
            $table->char('phone', 20)->nullable();
            $table->String('website', 50)->nullable();
            $table->String('socmed1', 50)->nullable();
            $table->String('socmed2', 50)->nullable();
            $table->String('socmed3', 50)->nullable();
            $table->string('url_image')->nullable();
            $table->String('latitude', 50);
            $table->String('longitude', 50);

            $table->string('created_by')->nullable();
            $table->string('updated_by')->nullable();
            $table->timestamps();
            $table->softDeletes();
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