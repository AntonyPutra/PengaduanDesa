<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('complaints', function (Blueprint $table) {
            $table->id();
            $table->string('name'); // <-- Pastikan baris ini ada!
            $table->string('phone');
            $table->enum('category', ['Infrastruktur', 'Kebersihan', 'Keamanan', 'Pelayanan Desa', 'Fasilitas Umum']);
            $table->string('title');
            $table->text('description');
            $table->string('photo')->nullable();
            $table->enum('status', ['Menunggu', 'Diproses', 'Selesai'])->default('Menunggu');
            $table->timestamps();
        });
    }

    public function down(): void {
        Schema::dropIfExists('complaints');
    }
}; 