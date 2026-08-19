<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('users')) {
            /*
             | Migration: create_users_table (guarded)
             | Note: This migration is guarded to avoid recreating or modifying
             | an existing users table in environments where the app already
             | has a different users schema. Use this motion only for local/dev.
             */
            Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('email')->unique();
            $table->string('password');
            $table->string('role')->default('buyer'); // buyer, traveler, admin
            $table->string('phone')->nullable();
            $table->timestamps();
        });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('users');
    }
};
