<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('inventories_depreciation', function (Blueprint $table) {
            $table->id();

            // Relasi ke inventori
            $table->uuid('inventory_guid');
            $table->foreign('inventory_guid')
                  ->references('guid')
                  ->on('inventories')
                  ->onDelete('cascade');

            // Depresiasi per tahun
            $table->integer('year_number');               // Tahun ke-1, ke-2, dst
            $table->bigInteger('depreciation_amount');    // Beban depresiasi per tahun
            $table->bigInteger('accumulated_depreciation'); // Akumulasi depresiasi
            $table->bigInteger('book_value');             // Nilai buku sisa

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('inventories_depreciation');
    }
};
