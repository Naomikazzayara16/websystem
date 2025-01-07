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
            $table->string('id_employee', 36)->nullable();
            $table->string('role_guid')->nullable();
            $table->char('office_guid', 36)->nullable();
            $table->char('department_guid', 36)->nullable();
            $table->char('division_guid', 36)->nullable();
            $table->char('position_guid', 36)->nullable();
            $table->string('nik')->nullable();
            $table->string('name')->nullable();
            $table->date('birth_date')->nullable();
            $table->string('birth_place')->nullable();
            $table->string('religion')->nullable();
            $table->string('gender')->nullable();
            $table->string('npwp', 255)->nullable();
            $table->text('information')->nullable();
            $table->string('bank_account', 255)->nullable();
            $table->string('account_number')->nullable();
            $table->text('address')->nullable();
            $table->char('address_type', 36)->nullable();
            $table->boolean('is_main_address')->default(false);
            $table->string('village')->nullable();
            $table->string('city')->nullable();
            $table->string('postal_code', 5)->nullable();
            $table->boolean('marital_status')->default(false);
            $table->string('email')->unique();
            $table->string('phone_number')->nullable();
            $table->string('photo_url')->nullable();
            $table->integer('leave_entitlement')->default(15)->nullable();
            $table->date('start_contract')->nullable();
            $table->date('end_contract')->nullable();
            $table->string('status_employee', 255)->nullable();
            $table->timestamp('email_verified_at')->nullable();
            $table->string('password');
            $table->enum('status', ['active','deleted'])->default('active');
            $table->enum('type', ['Top Management', 'Middle Management', 'First Line Management', ''])->default('');
            $table->rememberToken();

            $table->string('created_by')->nullable();
            $table->string('updated_by')->nullable();
            $table->timestamps();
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
