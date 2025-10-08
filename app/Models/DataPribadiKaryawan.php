<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DataPribadiKaryawan extends Model
{
    protected $table = 'data_pribadi_karyawans';

    protected $fillable = [
        'user_id',
        'nama_lengkap',
        'jenis_kelamin',
        'departemen',
        'jabatan',
        'tanggal_lahir',
        'tempat_lahir',
        'alamat',
        'tanggal_mulai_bekerja',
        'tanggal_pensiun',
    ];

    protected $casts = [
        'tanggal_lahir' => 'date',
        'tanggal_mulai_bekerja' => 'date',
        'tanggal_pensiun' => 'date',
    ];

    /**
     * Get the user that owns the personal data
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}


