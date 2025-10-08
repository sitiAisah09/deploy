<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ActivityLog;

class ActivityLogController extends Controller
{
    public function index()
    {
        // Ambil semua log aktivitas, urutkan terbaru
        $logs = ActivityLog::orderBy('created_at', 'desc')->get();

        // Kirim ke view
        return view('activity.log', compact('logs'));
    }
}