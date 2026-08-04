<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
{
    Schema::create('orders', function (Blueprint $table) {
        $table->id();
        $table->string('nama_barang');
        $table->string('kategori');
        $table->string('brand')->nullable();
        $table->string('lokasi')->nullable();
        $table->decimal('harga', 12, 2);
        $table->text('keterangan')->nullable();
        $table->string('status')->default('Diproses');
        $table->timestamps();
    });
}
};
