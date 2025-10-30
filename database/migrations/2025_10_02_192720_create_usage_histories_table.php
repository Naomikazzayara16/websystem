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
        Schema::create('usage_histories', function (Blueprint $table) {
            $table->uuid('guid')->primary();

            $table->uuid('old_user_guid')->nullable();
            $table->uuid('new_user_guid')->nullable();
            $table->uuid('old_room_guid')->nullable();
            $table->uuid('new_room_guid')->nullable(); // ✅ harus nullable untuk onDelete set null

            $table->date('date');
            $table->unsignedInteger('status_usage_id')->nullable();

            $table->uuid('inventory_guid');

            $table->string('created_by')->nullable();
            $table->string('updated_by')->nullable();
            $table->timestamps();
            $table->softDeletes();

            // Foreign keys
            $table->foreign('old_user_guid')
                  ->references('guid')->on('users')
                  ->onDelete('set null');

            $table->foreign('new_user_guid')
                  ->references('guid')->on('users')
                  ->onDelete('set null');

            $table->foreign('old_room_guid')
                  ->references('guid')->on('rooms')
                  ->onDelete('set null');

            $table->foreign('new_room_guid')
                  ->references('guid')->on('rooms')
                  ->onDelete('set null'); // ✅ sekarang aman

            $table->foreign('inventory_guid')
                  ->references('guid')->on('inventories')
                  ->onDelete('cascade');

            $table->foreign('status_usage_id')
                  ->references('id')->on('parameter_details')
                  ->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('usage_histories');
    }
};
