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
        Schema::create('product_type_features', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('type_product_id');
            $table->unsignedInteger('feature_product_id');
            $table->string('created_by')->nullable();
            $table->string('updated_by')->nullable();
            
            $table->timestamps();
            $table->softDeletes();

            $table->foreign('feature_product_id')->references('id')->on('product_features')->onDelete('cascade');
            $table->foreign('type_product_id')->references('id')->on('product_types')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('product_type_features');
    }
};
