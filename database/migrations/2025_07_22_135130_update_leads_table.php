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
            $table->dropForeign(['type_leads_id']);
            $table->dropForeign(['status_leads_id']);
            $table->dropForeign(['top_leads_id']);
            $table->dropForeign(['sender_guid']);
            $table->dropColumn('type_leads_id');
            $table->dropColumn('top_leads_id');
            $table->dropColumn('client_email');
            $table->dropColumn('quotation_number');
            $table->dropColumn('quotation_publish');
            $table->dropColumn('portofolio_publish');
            $table->dropColumn('sender_guid');
            $table->dropColumn('status_leads_id');
            $table->dropColumn('price');

            $table->unsignedInteger('status_leads_id')->after('category_leads_id');
            $table->dateTime('start_date')->after('status_leads_id');
            $table->dateTime('end_date')->after('start_date');
            $table->decimal('price', 12,2)->after('end_date');
            $table->text('description')->nullable()->change();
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
