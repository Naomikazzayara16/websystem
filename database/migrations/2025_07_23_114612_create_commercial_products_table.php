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
            $table->string('name');
            $table->unsignedInteger('category_product_id');
            $table->string('code');
            $table->unsignedInteger('status_product_id')->nullable();
            $table->text('description')->nullable();
            $table->string('deck_file_url'); 
            $table->decimal('top_price', 15, 2);
            $table->decimal('bottom_price', 15, 2)->default(0);
            $table->string('version')->nullable();
            $table->char('pic_guid')->nullable(); 
            $table->char('product_owner_guid');        

            $table->char( 'created_by')->nullable(); 
            $table->char('updated_by')->nullable();             
            $table->date('publish_date')->nullable();

            $table->unsignedInteger('view_count')->default(0);
            $table->unsignedInteger('deal_count')->default(0);

            $table->string('url_demo')->nullable();
            $table->string('username_demo')->nullable();
            $table->string('password_demo')->nullable();
            $table->string('url_image')->nullable();
            $table->string('url_video')->nullable();
            
            $table->foreign('created_by')->references('guid')->on('users')->onDelete('set null');
            $table->foreign('updated_by')->references('guid')->on('users')->onDelete('set null');
            $table->foreign('pic_guid')->references('guid')->on('users')->onDelete('set null');
            $table->foreign('category_product_id')->references('id')->on('parameter_details')->onDelete('cascade');
            $table->foreign('status_product_id')->references('id')->on('parameter_details')->onDelete('cascade');

            $table->timestamps();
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
