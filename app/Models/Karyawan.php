<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Karyawan extends Model
{
    protected $fillable = [
        'id_karyawan',
        'nama_karyawan',
        'departemen',
        'jabatan',
        'email',
        'status_email',
        'terakhir_diperbarui'
    ];

    protected $casts = [
        'terakhir_diperbarui' => 'datetime',
    ];
}
