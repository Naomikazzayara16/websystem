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
        Schema::create('guidelines', function (Blueprint $table) {
            $table->id();
            $table->uuid('guid')->unique();
            
            // This is the corrected foreign key column
            $table->uuid('report_product_guid'); 
            
            $table->string('title');
            $table->text('content');
            $table->uuid('created_by')->nullable();
            $table->timestamps();

            // Foreign key constraint
            $table->foreign('report_product_guid')
                  ->references('guid')
                  ->on('report_products')
                  ->onDelete('cascade');
                  
            $table->foreign('created_by')->references('guid')->on('users')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
    */
    public function down(): void
    {
        Schema::dropIfExists('guidelines');
    }
};
