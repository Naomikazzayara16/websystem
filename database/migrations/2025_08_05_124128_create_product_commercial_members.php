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
            $table->id();
            $table->uuid('product_commercial_guid');
            $table->uuid('user_guid');

            $table->char('created_by')->nullable();
            $table->char('updated_by')->nullable();

        $table->timestamps();

            $table->foreign('product_commercial_guid')
                  ->references('guid')
                  ->on('product_commercials')
                  ->onDelete('cascade');

            $table->foreign('user_guid')
                  ->references('guid')
                  ->on('users')
                  ->onDelete('cascade');

            $table->unique(
                ['product_commercial_guid', 'user_guid'],
                'prod_comm_members_guids_unique'
            );

            $table->foreign('created_by')->references('guid')->on('users')->onDelete('set null');
            $table->foreign('updated_by')->references('guid')->on('users')->onDelete('set null');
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
