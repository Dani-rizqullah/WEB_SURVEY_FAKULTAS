<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Survey extends Model
{
    use HasFactory;

    // Tentukan kolom-kolom yang bisa diisi secara massal
    protected $fillable = [
        'judul',
        'kategori',
        'deskripsi',
        'link_google_form',
        'status',
    ];

    public function instrumens()
    {
        return $this->hasMany(Instrumen::class);
    }

}
