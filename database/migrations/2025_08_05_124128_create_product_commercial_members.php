<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * Creates a pivot table to establish a many-to-many relationship
     * between report_products and users (as team members).
     */
    public function up(): void
    {
        Schema::create('product_commercial_members', function (Blueprint $table) {
            $table->increments('id');
            $table->char('product_commercial_guid');
            $table->char('member_product_guid');

            $table->string('created_by')->nullable();
            $table->string('updated_by')->nullable();

            $table->timestamps();
            $table->softDeletes();

            $table->foreign('product_commercial_guid')->references('guid')->on('product_commercials')->onDelete('cascade');
            $table->foreign('member_product_guid')->references('guid')->on('users')->onDelete('cascade');
            $table->unique(['product_commercial_guid', 'member_product_guid'], 'product_commercial_member_guid_unique');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('product_commercial_members');
    }
};
