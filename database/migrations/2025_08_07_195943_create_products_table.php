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
        Schema::create('products', function (Blueprint $table) {
            $table->uuid('guid')->primary();
            $table->unsignedInteger('category_product_id');
            $table->string('code')->unique();
            $table->string('product_name');
            $table->decimal('basic_price', 12,2)->nullable();
            $table->decimal('advance_price', 12,2)->nullable();
            $table->decimal('enterprise_price', 12,2)->nullable();
            $table->string('url_image')->nullable();
            $table->text('description')->nullable();
            $table->string('created_by')->nullable();
            $table->string('updated_by')->nullable();
            
            $table->timestamps();
            $table->softDeletes();

            $table->foreign('category_product_id')->references('id')->on('parameter_details')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
