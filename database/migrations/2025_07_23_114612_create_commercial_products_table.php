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
        Schema::create('product_commercials', function (Blueprint $table) {
            $table->uuid('guid')->unique()->primary();
            $table->char('product_owner_guid');
            $table->char('pic_guid')->nullable(); 
            $table->unsignedInteger('category_product_id');
            $table->unsignedInteger('status_product_id')->nullable();
            $table->string('code')->unique();
            $table->string('name');
            $table->string('version')->nullable();
            $table->decimal('bottom_price', 15, 2)->default(0);
            $table->decimal('top_price', 15, 2);
            $table->date('publish_date')->nullable();
            $table->string('username_demo')->nullable();
            $table->string('password_demo')->nullable();
            $table->string('url_demo')->nullable();
            $table->string('url_deck_file')->nullable(); 
            $table->string('url_image')->nullable();
            $table->string('url_video')->nullable();
            $table->integer('view_count')->default(0);
            $table->integer('deal_count')->default(0);
            $table->text('description')->nullable();
            
            $table->string('created_by')->nullable();
            $table->string('updated_by')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->foreign('pic_guid')->references('guid')->on('users')->onDelete('cascade');
            $table->foreign('product_owner_guid')->references('guid')->on('users')->onDelete('cascade');
            $table->foreign('category_product_id')->references('id')->on('parameter_details')->onDelete('cascade');
            $table->foreign('status_product_id')->references('id')->on('parameter_details')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('product_commercials');
    }
};
