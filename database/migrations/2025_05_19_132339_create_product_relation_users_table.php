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
        Schema::create('product_relation_users', function (Blueprint $table) {
            $table->increments('id')->primary();
            $table->char('product_guid');
            $table->char('user_guid');

            $table->string('created_by')->nullable();
            $table->string('updated_by')->nullable();
            $table->softDeletes();
            $table->timestamps();

            $table->foreign('product_guid')->references('guid') ->on('products')->onDelete('cascade');
             $table->foreign('user_guid')->references('guid') ->on('users')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('product_relation_users');
    }
};
