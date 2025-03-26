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
        Schema::create('attendances', function (Blueprint $table) {
            $table->char('guid', 36)->primary();
            $table->char('user_guid', 36);
            $table->char('office_guid', 36)->nullable();
            $table->string('longitude');
            $table->string('latitude');
            $table->dateTime('check_in');
            $table->dateTime('check_out')->nullable();
            $table->string('url_selfie')->nullable();
            $table->string('reason')->nullable();
            $table->string('created_by')->nullable();
            $table->string('updated_by')->nullable();

            $table->timestamps();
            $table->softDeletes();

            $table->foreign('office_guid')->references('guid')->on('offices')->onDelete('cascade');
            $table->foreign('user_guid')->references('guid')->on('users')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('attendances');
    }
};
