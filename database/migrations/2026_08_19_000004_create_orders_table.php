<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('orders')) {
            Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('request_id')->nullable()->index();
            $table->unsignedBigInteger('traveler_id')->nullable()->index();
            $table->decimal('total', 12, 2)->nullable();
            $table->string('status')->default('created'); // created, paid, shipped, delivered, canceled
            $table->timestamps();
        });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
