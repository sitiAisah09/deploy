<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use App\Notifications\ResetPasswordNotification;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'tanggal_lahir',
        'tanggal_pensiun',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'tanggal_lahir' => 'date',
        'tanggal_pensiun' => 'date',
    ];

    // Method untuk mengecek apakah user mendekati pensiun
    public function isNearRetirement($daysBefore = 30)
    {
        if (!$this->tanggal_pensiun) {
            return false;
        }
        
        $today = now();
        $retirementDate = $this->tanggal_pensiun;
        $daysUntilRetirement = $today->diffInDays($retirementDate, false);
        
        return $daysUntilRetirement <= $daysBefore && $daysUntilRetirement >= 0;
    }

    /**
     * Kirim notifikasi reset password kustom (Bahasa Indonesia).
     */
    public function sendPasswordResetNotification($token)
    {
        $this->notify(new ResetPasswordNotification($token));
    }
}
