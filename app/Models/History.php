<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class History extends Model
{
    use HasFactory;

    protected $table = 'histories'; // Nama tabel di database

    // Kolom yang bisa diisi
    protected $fillable = ['activity']; // Ganti sesuai field yang kamu tampilkan

    // (Optional) Jika pakai timestamp (created_at, updated_at)
    public $timestamps = true;
}
