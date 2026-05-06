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
        Schema::create('surveys', function (Blueprint $table) {
            $table->id();
            $table->string('judul'); // judul survei
            $table->enum('kategori', ['Mahasiswa','Dosen','Staf','Alumni','Stakeholder','Mitra Kerjasama','Pakar/Ahli']); // simpan kategori sebagai JSON (misalnya: ["mahasiswa", "dosen"])
            $table->text('deskripsi')->nullable(); // Deskripsi survey (opsional)
            $table->string('link_google_form'); // link embed Google Form
            $table->enum('status', ['OnGoing', 'Done', 'Expired'])->default('OnGoing');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('surveys');
    }
};
