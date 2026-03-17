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
        Schema::create('transactions', function (Blueprint $table) {
            $table->id();
            // Relasi ke tabel users (Siapa yang minjam/ngembaliin)
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            
            // Relasi ke tabel products (Barang apa yang dipinjam/dikembalikan)
            $table->foreignId('product_id')->constrained('products')->onDelete('cascade');
            
            // Jenis transaksi: pinjam atau kembali
            $table->enum('type', ['pinjam', 'kembali']);
            
            // Jumlah barang yang dipinjam/dikembalikan
            $table->integer('quantity');
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('transactions');
    }
};
