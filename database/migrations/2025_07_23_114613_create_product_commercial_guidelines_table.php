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
        Schema::create('product_commercial_guidelines', function (Blueprint $table) {
            $table->uuid('guid')->unique()->primary();            
            $table->char('product_commercial_guid'); 
            
            $table->string('title');
            $table->text('content');
            $table->char('created_by')->nullable();
            $table->char('updated_by')->nullable();

            // Foreign key constraint
            $table->foreign('product_commercial_guid')
                  ->references('guid')
                  ->on('product_commercials')
                  ->onDelete('cascade');

            $table->timestamps(); 
                  
            $table->foreign('created_by')->references('guid')->on('users')->onDelete('set null');
            $table->foreign('updated_by')->references('guid')->on('users')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
    */
    public function down(): void
{
    Schema::dropIfExists('product_commercial_guidelines');
}
};
