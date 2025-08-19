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
        Schema::table('leads_documents', function (Blueprint $table) {
            $table->dropColumn('document_name');

            $table->unsignedInteger('type_document_id')->after('leads_guid');
            $table->text('title')->after('type_document_id');
            $table->char('sender_guid')->after('title')->nullable();
            $table->dateTime('send_date')->after('sender_guid')->nullable();

            $table->foreign('type_document_id')->references('id')->on('parameter_details')->onDelete('cascade');
            $table->foreign('sender_guid')->references('guid')->on('users')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        //
    }
};
