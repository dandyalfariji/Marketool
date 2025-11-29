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
    Schema::create('heroes', function (Blueprint $table) {
        $table->id();
        $table->string('title')->nullable(); // Tambahkan ->nullable() // Untuk "Selamat Datang, Tim Marketing!"
        $table->string('image_url'); // Untuk path gambar
        $table->timestamps(); // Ini akan membuat kolom created_at dan updated_at
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('heroes');
    }
};
