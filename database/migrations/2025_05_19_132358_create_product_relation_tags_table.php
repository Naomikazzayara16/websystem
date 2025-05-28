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
        Schema::create('product_relation_tags', function (Blueprint $table) {
            $table->increments('id')->primary();
            $table->char('product_guid');
            $table->char('product_tag_guid');

            $table->string('created_by')->nullable();
            $table->string('updated_by')->nullable();
            $table->softDeletes();
            $table->timestamps();

            $table->foreign('product_guid')->references('guid') ->on('products')->onDelete('cascade');
             $table->foreign('product_tag_guid')->references('guid') ->on('product_tags')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('product_relation_tags');
    }
};
