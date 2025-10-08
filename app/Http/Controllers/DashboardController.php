<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use App\Models\User;
use App\Models\Karyawan;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        // Statistik dashboard sesuai UI
        if ($user->role == 'admin') {
            // Untuk Admin - tetap dari tabel users
            $totalSuperAdmin = User::where('role', 'admin')->count();
            $totalKaryawan = User::where('role', 'karyawan')->count();
            $totalDepartemen = User::where('role', 'admindepartemen')->count();
            $emailKaryawan = User::where('role', 'karyawan')->whereNotNull('email')->count();
            $totalAdmin = User::where('role', 'admindepartemen')->count();
            $emailNonaktif = User::where('role', 'karyawan')->whereNull('email')->count();
            // Untuk Admin - ambil dari tabel karyawans (semua data email)
            $totalEmailKaryawan = Karyawan::count(); // Total semua email karyawan
            $emailKaryawan = Karyawan::where('status_email', 'Aktif')->count(); // Email aktif
            $emailNonaktif = Karyawan::where('status_email', 'Nonaktif')->count(); // Email nonaktif
            
            // Tetap untuk admin (jika diperlukan)
            $totalSuperAdmin = User::where('role', 'admin')->count();
            $totalDepartemen = User::where('role', 'admindepartemen')->count();
            $totalAdmin = User::where('role', 'admindepartemen')->count();
            $totalKaryawan = 0; // Tidak digunakan untuk admin departemen
        } else {
            // Untuk Karyawan - data minimal
            $totalSuperAdmin = 0;
            $totalKaryawan = 0;
            $totalDepartemen = 0;
            $emailKaryawan = 0;
            $totalAdmin = 0;
            $emailNonaktif = 0;
            $totalEmailKaryawan = 0;
        }

        // Dummy data chart (ganti dengan data asli jika ada)
        $labels = ['Figma', 'Sketch', 'XD', 'PS', 'AI', 'CorelDRAW', 'InDesign', 'Canva', 'Webflow', 'Affinity', 'Marker', 'Figma'];
        $data2020 = [60, 40, 70, 30, 90, 100, 80, 50, 60, 70, 80, 90];
        $data2021 = [80, 60, 50, 40, 70, 90, 100, 60, 80, 90, 70, 60];
        $data2022 = [90, 70, 80, 60, 50, 80, 90, 100, 70, 60, 90, 100];

        return view('dashboard', compact(
            'totalKaryawan',
            'totalDepartemen',
            'emailKaryawan',
            'totalSuperAdmin',
            'totalAdmin',
            'emailNonaktif',
            'totalEmailKaryawan',
            'labels',
            'data2020',
            'data2021',
            'data2022'
        ));
    }
}