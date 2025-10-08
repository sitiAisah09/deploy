<?php

namespace App\Helpers;

use App\Models\ActivityLog;
use Illuminate\Support\Facades\Auth;

class ActivityLogHelper
{
    public static function log(string $action)
    {
        ActivityLog::create([
            'username'   => Auth::check() ? Auth::user()->name : 'Guest',
            'action'     => $action,
            'created_at' => now(),
        ]);
    }
}
