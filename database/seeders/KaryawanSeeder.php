<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Karyawan;

class KaryawanSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $karyawans = [
            [
                'id_karyawan' => '101',
                'nama_karyawan' => 'Budi Sudinnan',
                'departemen' => 'IT',
                'jabatan' => 'Software Engineer',
                'email' => 'Budi@gmail.com',
                'status_email' => 'Aktif',
                'terakhir_diperbarui' => now()->subDays(5)
            ],
            [
                'id_karyawan' => '102',
                'nama_karyawan' => 'Cahyo Nur',
                'departemen' => 'HR',
                'jabatan' => 'HR Specialist',
                'email' => 'Cahyo@gmail.com',
                'status_email' => 'Aktif',
                'terakhir_diperbarui' => now()->subDays(2)
            ],
            [
                'id_karyawan' => '103',
                'nama_karyawan' => 'Rudi Ahmadjaya',
                'departemen' => 'Finance',
                'jabatan' => 'Accountant',
                'email' => 'Rudi@gmail.com',
                'status_email' => 'Aktif',
                'terakhir_diperbarui' => now()->subDays(10)
            ],
            [
                'id_karyawan' => '104',
                'nama_karyawan' => 'Sari Indah',
                'departemen' => 'Marketing',
                'jabatan' => 'Marketing Manager',
                'email' => 'Sari@gmail.com',
                'status_email' => 'Aktif',
                'terakhir_diperbarui' => now()->subDays(3)
            ],
            [
                'id_karyawan' => '105',
                'nama_karyawan' => 'Ahmad Fauzi',
                'departemen' => 'Operations',
                'jabatan' => 'Operations Manager',
                'email' => 'Ahmad@gmail.com',
                'status_email' => 'Aktif',
                'terakhir_diperbarui' => now()->subDays(7)
            ],
            [
                'id_karyawan' => '106',
                'nama_karyawan' => 'Anelmalani',
                'departemen' => 'Sales',
                'jabatan' => 'Sales Executive',
                'email' => 'Anel@gmail.com',
                'status_email' => 'Nonaktif',
                'terakhir_diperbarui' => now()->subDays(1)
            ],
            [
                'id_karyawan' => '107',
                'nama_karyawan' => 'Dewi Sartika',
                'departemen' => 'Customer Service',
                'jabatan' => 'Customer Service Representative',
                'email' => 'Dewi@gmail.com',
                'status_email' => 'Aktif',
                'terakhir_diperbarui' => now()->subDays(4)
            ],
            [
                'id_karyawan' => '108',
                'nama_karyawan' => 'Eko Prasetyo',
                'departemen' => 'IT',
                'jabatan' => 'System Administrator',
                'email' => 'Eko@gmail.com',
                'status_email' => 'Aktif',
                'terakhir_diperbarui' => now()->subDays(6)
            ],
            [
                'id_karyawan' => '109',
                'nama_karyawan' => 'Fitri Rahayu',
                'departemen' => 'Finance',
                'jabatan' => 'Financial Analyst',
                'email' => 'Fitri@gmail.com',
                'status_email' => 'Aktif',
                'terakhir_diperbarui' => now()->subDays(8)
            ],
            [
                'id_karyawan' => '110',
                'nama_karyawan' => 'Gunawan Sari',
                'departemen' => 'HR',
                'jabatan' => 'HR Manager',
                'email' => 'Gunawan@gmail.com',
                'status_email' => 'Aktif',
                'terakhir_diperbarui' => now()->subDays(9)
            ]
        ];

        foreach ($karyawans as $karyawan) {
            Karyawan::create($karyawan);
        }
    }
}
