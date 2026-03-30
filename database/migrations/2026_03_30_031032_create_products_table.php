<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void {
    Schema::create('products', function (Blueprint $table) {
        $table->id();
        $table->string('name');       // Nama Barang
        $table->string('category');   // Kategori (Makanan, Minuman, dll)
        $table->integer('price');      // Harga
        $table->integer('stock');      // Stok
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
