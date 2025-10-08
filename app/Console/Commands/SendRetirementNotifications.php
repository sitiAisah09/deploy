<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Notification;
use App\Notifications\RetirementReminderNotification;

class SendRetirementNotifications extends Command
{
    protected $signature = 'app:send-retirement-notifications';

    protected $description = 'Kirim notifikasi peringatan pensiun ke karyawan yang mendekati pensiun';

    public function handle()
    {
        $settings = Setting::first();
        if (!$settings || !$settings->enable_notification) {
            $this->info('Notifikasi dimatikan atau settings belum dikonfigurasi.');
            return Command::SUCCESS;
        }

        $days = $settings->days_before ?? 30;
        $template = $settings->message_template ?: 'Halo {nama}, Anda akan pensiun pada {tanggal_pensiun} (sisa {hari_tinggal} hari).';

        $today = Carbon::today();
        $limit = $today->copy()->addDays($days);

        // Ambil semua user lalu hitung tanggal pensiun fallback jika kosong
        $retirementAge = $settings->retirement_age ?? 58;
        $users = User::all()->filter(function ($user) use ($today, $limit, $retirementAge) {
            $retirementDate = $user->tanggal_pensiun;
            if (!$retirementDate && $user->tanggal_lahir) {
                $retirementDate = $user->tanggal_lahir->copy()->addYears($retirementAge);
            }
            if (!$retirementDate) {
                return false;
            }
            return $retirementDate->betweenIncluded($today, $limit);
        });

        if ($users->isEmpty()) {
            $this->info('Tidak ada karyawan yang mendekati pensiun.');
            return Command::SUCCESS;
        }

        foreach ($users as $user) {
            $retirementDate = $user->tanggal_pensiun ?: $user->tanggal_lahir?->copy()->addYears($retirementAge);
            $hariTinggal = $today->diffInDays($retirementDate, false);
            $message = strtr($template, [
                '{nama}' => $user->name,
                '{tanggal_pensiun}' => optional($retirementDate)->format('Y-m-d'),
                '{hari_tinggal}' => (string) $hariTinggal,
            ]);

            Notification::send($user, new RetirementReminderNotification($message));
        }

        $this->info('Notifikasi pensiun terkirim ke ' . $users->count() . ' karyawan.');
        return Command::SUCCESS;
    }
}
