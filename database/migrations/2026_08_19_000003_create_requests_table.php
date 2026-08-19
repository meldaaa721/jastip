<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('requests')) {
            Schema::create('requests', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id')->nullable()->index();
            $table->string('title');
            $table->text('description')->nullable();
            $table->string('country')->nullable();
            $table->string('city')->nullable();
            $table->decimal('budget', 10, 2)->nullable();
            $table->string('status')->default('pending'); // pending, matched, canceled, purchased
            $table->timestamps();
        });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('requests');
    }
};
