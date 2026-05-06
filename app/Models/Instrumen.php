<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Instrumen extends Model
{
    use HasFactory;

    protected $fillable = [
        'survey_id',
        'judul',
        'deskripsi',
        'upload_method',
        'file_path',
        'link_drive',
        'views',
    ];
    public function survey()
    {
        return $this->belongsTo(Survey::class);
    }
}
