<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('app_users')) {
            /*
             | Migration: create_app_users_table
             | Purpose: Lightweight users table for the app's development auth.
             | This table intentionally mirrors a typical users table but is
             | separate (app_users) to avoid changing the project's pre-existing
             | users table. Adjust if you want to use the primary users table.
             */
            Schema::create('app_users', function (Blueprint $table) {
                $table->id();
                $table->string('name');
                $table->string('email')->unique();
                $table->string('password');
                $table->string('role')->default('buyer');
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('app_users');
    }
};
