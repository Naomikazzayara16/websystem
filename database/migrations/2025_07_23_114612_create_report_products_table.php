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
        Schema::create('report_products', function (Blueprint $table) {
            $table->id();
            $table->uuid('guid')->unique();
            $table->string('name');
            $table->unsignedInteger('category_id');
            $table->unsignedInteger('code')->nullable();
            $table->unsignedInteger('status_id')->nullable();
            $table->text('description')->nullable();
            $table->uuid('deck_file_guid')->nullable(); 
            $table->decimal('top_price', 15, 2);
            $table->decimal('bottom_price', 15, 2)->default(0); // New price column
            $table->string('version')->nullable();
            $table->uuid('pic_guid')->nullable(); 
            $table->uuid('created_by')->nullable(); 
            $table->uuid('updated_by')->nullable(); 
            $table->date('publish_date')->nullable();

            $table->string('product_owner')->nullable();            
            $table->unsignedInteger('view_count')->default(0);
            $table->unsignedInteger('deal_count')->default(0);

            $table->string('demo_url')->nullable();
            $table->string('demo_username')->nullable();
            $table->string('demo_password')->nullable();
            $table->string('image_url')->nullable();
            $table->string('video_url')->nullable();
            
            $table->foreign('created_by')->references('guid')->on('users')->onDelete('set null');
            $table->foreign('updated_by')->references('guid')->on('users')->onDelete('set null');
            $table->foreign('pic_guid')->references('guid')->on('users')->onDelete('set null');
            $table->foreign('category_id')->references('id')->on('parameter_details')->onDelete('cascade');
            $table->foreign('status_id')->references('id')->on('parameter_details')->onDelete('cascade');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('report_products');
    }
};
