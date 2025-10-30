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
        Schema::create('damage_histories', function (Blueprint $table) {
            $table->char('guid', 36)->collation('utf8mb4_unicode_ci')->primary();
            $table->date('repair_date')->nullable();
            $table->bigInteger('repair_cost')->nullable();
            $table->string('description', 255);
            $table->date('date_of_damage');
            $table->unsignedInteger('status_damage_id')->nullable();
            $table->date('completion_date_of_repair')->nullable();

            $table->char('inventory_guid', 36)->collation('utf8mb4_unicode_ci');
            $table->char('user_repair_guid', 36)->nullable()->collation('utf8mb4_unicode_ci');
            $table->char('user_last_guid', 36)->nullable()->collation('utf8mb4_unicode_ci');
            // Legacy vendor reference (parameter_details). Kept for backward compatibility
            $table->unsignedInteger('vendor_id')->nullable();

            // New vendor reference to vendors table (by GUID)
            $table->char('vendor_guid', 36)->nullable()->collation('utf8mb4_unicode_ci');

            $table->string('created_by')->nullable();
            $table->string('updated_by')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->foreign('inventory_guid')->references('guid')->on('inventories')->onDelete('cascade');
            $table->foreign('user_repair_guid')->references('guid')->on('users')->onDelete('set null');
            $table->foreign('user_last_guid')->references('guid')->on('users')->onDelete('set null');
            $table->foreign('status_damage_id')->references('id')->on('parameter_details')->onDelete('set null');
            $table->foreign('vendor_id')->references('id')->on('parameter_details')->onDelete('set null');
            $table->foreign('vendor_guid')->references('guid')->on('vendors')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('damage_histories');
    }
};
