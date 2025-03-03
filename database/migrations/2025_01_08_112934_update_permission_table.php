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
        Schema::table('permissions', function (Blueprint $table) {
            $table->unsignedInteger('parent_id')->nullable()->after('id');
            $table->integer('level_sidebar')->after('parent_id');
            $table->integer('order_number')->after('level_sidebar');
            $table->boolean('is_label')->after('order_number');
            $table->boolean('has_page')->after('is_label');
            $table->string('code')->after('has_page');
            $table->string('icon')->nullable()->after('code');
            $table->string('text_sidebar')->after('name');
            $table->string('url_path')->nullable()->after('has_page');
            $table->string('slug')->after('url_path');
            $table->boolean('has_create')->default(false)->after('guard_name');
            $table->boolean('has_update')->default(false)->after('has_create');
            $table->boolean('has_read')->default(false)->after('has_update');
            $table->boolean('has_delete')->default(false)->after('has_read');
            $table->boolean('has_custom1')->default(false)->after('has_delete');
            $table->boolean('has_custom2')->default(false)->after('has_custom1');
            $table->boolean('has_custom3')->default(false)->after('has_custom2');
            $table->boolean('has_custom4')->default(false)->after('has_custom3');
            $table->boolean('has_custom5')->default(false)->after('has_custom4');

            $table->string('created_by')->nullable()->after('has_custom5');
            $table->string('updated_by')->nullable()->after('created_by');
            $table->softDeletes();
        });

        Schema::table('role_has_permissions', function(Blueprint $table){
            $table->boolean('is_create')->nullable()->default(null);
            $table->boolean('is_update')->nullable()->default(null);
            $table->boolean('is_read')->nullable()->default(null);
            $table->boolean('is_delete')->nullable()->default(null);
            $table->boolean('is_custom1')->nullable()->default(null);
            $table->boolean('is_custom2')->nullable()->default(null);
            $table->boolean('is_custom3')->nullable()->default(null);
            $table->boolean('is_custom4')->nullable()->default(null);
            $table->boolean('is_custom5')->nullable()->default(null);
        });

        Schema::table('roles', function(Blueprint $table){
            $table->string('created_by')->nullable()->after('guard_name');
            $table->string('updated_by')->nullable()->after('created_by');
            $table->softDeletes();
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
