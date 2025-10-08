<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ActivityLog extends Model
{
    protected $table = 'activity_logs';

    protected $fillable = [
        'username',
        'action',
        'created_at',
    ];

    public $timestamps = false; // Jika hanya pakai created_at, bukan updated_at
}