<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class Admin extends Authenticatable
{
    use HasFactory, Notifiable;

    // Tentukan nama tabel jika berbeda dari konvensi
    protected $table = 'admins';

    // Tentukan kolom yang dapat diisi
    protected $fillable = [
        'username',
        'password',
    ];

    // Tentukan kolom yang harus di-hash
    protected $hidden = [
        'password',
    ];

    // Jika Anda menggunakan Laravel 8 atau lebih baru, Anda bisa menambahkan ini untuk mengatur timestamp
    public $timestamps = true;

    // Jika Anda ingin menggunakan hashing password secara otomatis saat menyimpan
    public function setPasswordAttribute($password)
    {
        $this->attributes['password'] = bcrypt($password);
    }
}