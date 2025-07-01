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
        Schema::table('leads', function (Blueprint $table) {
            $table->string('client_email')->nullable()->after('status_leads_id');
            $table->decimal('price', 12,2)->default(0)->after('client_email');
            $table->string('quotation_number')->nullable()->after('price');
            $table->char('sender_guid', 36)->nullable()->after('quotation_number');
            $table->dateTime('quotation_publish')->nullable()->after('sender_guid');
            $table->boolean('portofolio_publish')->default(false)->after('quotation_publish');

            $table->foreign('sender_guid')->references('guid')->on('users')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('leads', function (Blueprint $table) {
            //
        });
    }
};
