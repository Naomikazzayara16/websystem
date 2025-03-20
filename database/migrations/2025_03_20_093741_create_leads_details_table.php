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
        Schema::create('leads_details', function (Blueprint $table) {
            $table->char('guid')->primary();
            $table->char('leads_guid');
            $table->unsignedInteger('type_leads_detail_id');
            $table->text('notes');
            $table->string('url_document')->nullable();
            $table->string('created_by')->nullable();
            $table->string('updated_by')->nullable();

            $table->timestamps();
            $table->softDeletes();

            $table->foreign('leads_guid')->references('guid')->on('leads')->onDelete('cascade');
            $table->foreign('type_leads_detail_id')->references('id')->on('parameter_details')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('leads_details');
    }
};
