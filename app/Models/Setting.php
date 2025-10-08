<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    use HasFactory;

    protected $fillable = [
        'enable_notification',
        'days_before',
        'message_template',
    ];

    protected $casts = [
        'enable_notification' => 'boolean',
    ];
}




