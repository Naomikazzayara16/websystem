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
        Schema::create('inventories', function (Blueprint $table) {
            // Primary GUID
            $table->uuid('guid')->primary();

            // Basic info
            $table->string('inventories_name', 100);
            $table->string('brand', 45)->nullable();
            $table->date('purchase_date')->nullable();
            $table->bigInteger('price')->default(0);             // Harga perolehan
            $table->bigInteger('residual_value')->default(0);    // Nilai sisa
            $table->integer('useful_life')->default(0);          // Masa manfaat (tahun)
            $table->string('description', 255)->nullable();

            // Relasi ke parameter_details (status & kategori)
            $table->unsignedInteger('status_inventories_id')->nullable();
            $table->unsignedInteger('category_inventories_id')->nullable();

            // Foreign keys
            $table->uuid('user_guid')->nullable();  // Penanggung jawab
            $table->uuid('room_guid')->nullable();  // Lokasi

            // Media & dokumentasi
            $table->string('img_url', 255)->nullable();
            $table->string('existing_inventory_code', 100)->nullable();
            $table->string('dokumen_url', 255)->nullable();

            // Legacy vendor reference
            $table->unsignedInteger('vendor_id')->nullable();

            // New vendor reference
            $table->uuid('vendor_guid')->nullable();

            $table->timestamps();
            $table->softDeletes();

            // Foreign keys
            $table->foreign('status_inventories_id')
                  ->references('id')
                  ->on('parameter_details')
                  ->onDelete('set null');

            $table->foreign('category_inventories_id')
                  ->references('id')
                  ->on('parameter_details')
                  ->onDelete('set null');

            $table->foreign('vendor_id')
                  ->references('id')
                  ->on('parameter_details')
                  ->onDelete('set null');

            $table->foreign('vendor_guid')
                  ->references('guid')
                  ->on('vendors')
                  ->onDelete('set null');

            $table->foreign('user_guid')
                  ->references('guid')
                  ->on('users')
                  ->onDelete('set null');

            $table->foreign('room_guid')
                  ->references('guid')
                  ->on('rooms')
                  ->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('inventories');
    }
};
