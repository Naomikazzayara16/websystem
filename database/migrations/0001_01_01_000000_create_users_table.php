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
        Schema::create('users', function (Blueprint $table) {
            $table->uuid('guid')->primary();
            $table->text('fcm_token')->nullable();
            $table->char('role_guid', 36);
            $table->char('office_guid', 36)->nullable();
            $table->char('department_guid', 36)->nullable();
            $table->char('division_guid', 36)->nullable();
            $table->char('position_guid', 36)->nullable();
            $table->char('parent_guid', 36)->nullable();
            $table->string('nik')->nullable();
            $table->string('name')->nullable();
            $table->date('birth_date')->nullable();
            $table->string('religion')->nullable();
            $table->string('gender')->nullable();
            $table->string('npwp', 255)->nullable();
            $table->string('bank_account', 255)->nullable();
            $table->string('account_number')->nullable();
            $table->text('address')->nullable();
            $table->boolean('is_main_address')->default(false);
            $table->string('email')->unique();
            $table->string('phone_number')->nullable();
            $table->string('url_photo')->nullable();
            $table->string('url_signature')->nullable();
            $table->string('url_document')->nullable();
            $table->unsignedInteger('status_user_id');
            $table->unsignedInteger('status_type_id');
            $table->timestamp('email_verified_at')->nullable();
            $table->string('password');
            $table->rememberToken();

            $table->string('created_by')->nullable();
            $table->string('updated_by')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('password_reset_tokens', function (Blueprint $table) {
            $table->string('email')->primary();
            $table->string('token');
            $table->timestamp('created_at')->nullable();
        });

        // Schema::create('sessions', function (Blueprint $table) {
        //     $table->string('id')->primary();
        //     $table->foreignId('user_id')->nullable()->index();
        //     $table->string('ip_address', 45)->nullable();
        //     $table->text('user_agent')->nullable();
        //     $table->longText('payload');
        //     $table->integer('last_activity')->index();
        // });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('users');
        Schema::dropIfExists('password_reset_tokens');
        Schema::dropIfExists('sessions');
    }
};
