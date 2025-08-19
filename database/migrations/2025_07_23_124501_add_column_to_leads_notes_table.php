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
        Schema::table('leads_notes', function (Blueprint $table) {
            $table->unsignedInteger('status_notes_id')->after('leads_guid');

            $table->foreign('status_notes_id')->references('id')->on('parameter_details')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('leads_notes', function (Blueprint $table) {
            //
        });
    }
};
