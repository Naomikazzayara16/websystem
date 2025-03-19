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
        Schema::table('companies', function (Blueprint $table) {
            $table->unsignedInteger('country_id')->after('address');
            $table->unsignedInteger('province_id')->after('country_id');
            $table->unsignedInteger('city_id')->after('province_id');
            $table->string('npwp', 50)->after('phone_number')->nullable();
            $table->string('url_website')->after('url_image')->nullable();
            $table->string('url_legal')->after('url_website')->nullable();

            $table->foreign('country_id')->references('id')->on('regions')->onDelete('cascade');
            $table->foreign('province_id')->references('id')->on('regions')->onDelete('cascade');
            $table->foreign('city_id')->references('id')->on('regions')->onDelete('cascade');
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
