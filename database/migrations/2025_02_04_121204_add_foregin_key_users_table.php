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
        //FOREIGN KEY TABLE USER
        Schema::table('users', function(Blueprint $table){
            $table->foreign('status_user_id')->references('id')->on('parameter_details')->onDelete('cascade');
            $table->foreign('status_type_id')->references('id')->on('parameter_details')->onDelete('cascade');
            $table->foreign('office_guid')->references('guid')->on('offices')->onDelete('cascade');
            $table->foreign('department_guid')->references('guid')->on('departments')->onDelete('cascade');
            $table->foreign('division_guid')->references('guid')->on('divisions')->onDelete('cascade');
            $table->foreign('role_guid')->references('guid')->on('roles')->onDelete('cascade');
            $table->foreign('position_guid')->references('guid')->on('positions')->onDelete('cascade');
        });

        //FOREIGN KEY TABLE DEPARTMENT
        Schema::table('departments', function(Blueprint $table){
            $table->foreign('head_department_guid')->references('guid')->on('users')->onDelete('cascade');
        });

        //FOREIGN KEY TABLE DIVISION
        Schema::table('divisions', function(Blueprint $table){
            $table->foreign('head_division_guid')->references('guid')->on('users')->onDelete('cascade');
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
