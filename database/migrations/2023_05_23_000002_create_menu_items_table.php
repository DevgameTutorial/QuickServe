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
        Schema::create('menu_items', function (Blueprint $table) {
            $table->id();
            $table->string('name'); // Nama menu
            $table->string('image')->nullable(); // Gambar utama menu
            $table->text('additional_images')->nullable(); // JSON untuk menyimpan multiple gambar tambahan
            $table->unsignedBigInteger('category_id'); // Kategori menu
            $table->unsignedBigInteger('price'); // Harga menu
            $table->unsignedBigInteger('discount_price')->default(0); // Harga diskon
            $table->text('description')->nullable(); // Deskripsi menu
            $table->unsignedBigInteger('is_available')->default(1); // 1 = Tersedia, 0 = Tidak Tersedia
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('menu_items');
    }
};
