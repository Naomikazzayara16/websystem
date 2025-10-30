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
        Schema::create('rooms', function (Blueprint $table) {
            $table->uuid('guid')->primary();
            $table->string('room_name', 100);
            $table->string('floor', 20);
            $table->uuid('office_guid')->nullable(); // ✅ konsisten dengan offices.guid (uuid)
            $table->unsignedInteger('status_room_id')->nullable();
            $table->string('created_by', 255)->nullable();
            $table->string('updated_by', 255)->nullable();
            $table->timestamps();
            $table->softDeletes();

            // Foreign keys
            $table->foreign('office_guid')
                  ->references('guid')
                  ->on('offices')
                  ->onDelete('set null');

            $table->foreign('status_room_id')
                  ->references('id')
                  ->on('parameter_details')
                  ->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('rooms');
    }
};
