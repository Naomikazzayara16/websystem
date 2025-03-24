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
        Schema::create('leads', function (Blueprint $table) {
            $table->char('guid')->primary();
            $table->string('leads_number', 50);
            $table->string('leads_name')->nullable();
            $table->char('office_guid');
            $table->char('company_guid');
            $table->char('client_guid');
            $table->char('network_guid');
            $table->char('pic_guid');
            $table->unsignedInteger('type_leads_id');
            $table->unsignedInteger('category_leads_id');
            $table->unsignedInteger('top_leads_id');
            $table->text('description')->nullable();
            $table->unsignedInteger('status_leads_id');
            $table->string('created_by')->nullable();
            $table->string('updated_by')->nullable();

            $table->timestamps();
            $table->softDeletes();


            $table->foreign('office_guid')->references('guid')->on('offices')->onDelete('cascade');
            $table->foreign('company_guid')->references('guid')->on('companies')->onDelete('cascade');
            $table->foreign('network_guid')->references('guid')->on('networks')->onDelete('cascade');
            $table->foreign('client_guid')->references('guid')->on('clients')->onDelete('cascade');
            $table->foreign('pic_guid')->references('guid')->on('users')->onDelete('cascade');
            $table->foreign('category_leads_id')->references('id')->on('parameter_details')->onDelete('cascade');
            $table->foreign('type_leads_id')->references('id')->on('parameter_details')->onDelete('cascade');
            $table->foreign('top_leads_id')->references('id')->on('parameter_details')->onDelete('cascade');
            $table->foreign('status_leads_id')->references('id')->on('parameter_details')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('leads');
    }
};
