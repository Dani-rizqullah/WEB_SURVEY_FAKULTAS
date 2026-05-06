<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('reports', function (Blueprint $table) {
            $table->id();
            $table->string('judul'); // Judul laporan
            $table->text('deskripsi')->nullable(); // Deskripsi laporan (opsional)
            // Metode upload: 'upload' jika file diupload langsung, 'drive' jika menggunakan link drive
            $table->enum('kategori', ['Survey', 'Monev', 'Akreditasi']);
            $table->string('upload_method')->default('upload');
            $table->string('file_path')->nullable(); // Jika diupload langsung, simpan path file
            $table->string('link_drive')->nullable(); // Jika menggunakan link drive, simpan URL-nya
            $table->unsignedInteger('views')->default(0); // Jumlah tampilan laporan
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('reports');
    }
};
