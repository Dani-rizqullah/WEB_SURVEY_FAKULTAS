<?php

// database/migrations/xxxx_xx_xx_xxxxxx_create_instrumens_table.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateInstrumensTable extends Migration
{
    public function up()
    {
        Schema::create('instrumens', function (Blueprint $table) {
            $table->id(); // Kolom ID
            $table->foreignId('survey_id')->constrained()->onDelete('cascade'); // Kolom survey_id
            $table->string('judul'); // Kolom judul
            $table->text('deskripsi')->nullable(); // Kolom deskripsi
            $table->enum('upload_method', ['upload', 'drive']); // Kolom metode upload
            $table->string('link_drive')->nullable(); // Kolom link Google Drive
            $table->string('file_path')->nullable(); // Kolom path file
            $table->timestamps(); // Kolom created_at dan updated_at
        });
    }

    public function down()
    {
        Schema::dropIfExists('instrumens');
    }
}