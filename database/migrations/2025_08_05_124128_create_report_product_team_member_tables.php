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
        Schema::create('product_team_members', function (Blueprint $table) {
            $table->id(); 
            $table->uuid('report_product_guid');

            $table->uuid('user_guid');
            

            $table->timestamps();

            $table->foreign('report_product_guid')
                  ->references('guid')
                  ->on('report_products')
                  ->onDelete('cascade');

            $table->foreign('user_guid')
                  ->references('guid')
                  ->on('users')
                  ->onDelete('cascade');

            $table->unique(['report_product_guid', 'user_guid']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('product_team_members');
    }
};
