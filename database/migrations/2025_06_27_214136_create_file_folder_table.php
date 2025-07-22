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
        Schema::create('file_folder', function (Blueprint $table) {
            $table->foreignUuid('folder_id')->constrained('folders')->onDelete('cascade');
            
            $table->uuid('file_id');
            $table->foreign('file_id')->references('guid')->on('files')->onDelete('cascade');

            $table->primary(['file_id', 'folder_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('file_folder');
    }
};
