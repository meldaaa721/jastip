<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('travelers')) {
            Schema::create('travelers', function (Blueprint $table) {
            $table->id();
            // use unsignedBigInteger for broader compatibility with existing users table
            $table->unsignedBigInteger('user_id')->nullable()->index();
            $table->string('display_name');
            $table->string('home_country')->nullable();
            $table->string('city')->nullable();
            $table->boolean('active')->default(true);
            $table->decimal('rating', 3, 2)->nullable();
            $table->timestamps();
        });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('travelers');
    }
};
