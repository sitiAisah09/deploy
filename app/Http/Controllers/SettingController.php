<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Setting;

class SettingController extends Controller
{
     public function index()
    {
        $settings = Setting::first();
        return view('settings.index', compact('settings'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'days_before' => 'required|integer|min:1',
            'retirement_age' => 'required|integer|min:40|max:80',
            'message_template' => 'required|string|max:500',
        ]);

        $settings = Setting::first() ?? new Setting();

        $settings->enable_notification = $request->has('enable_notification');
        $settings->days_before = $request->days_before;
        $settings->retirement_age = $request->retirement_age;
        $settings->message_template = $request->message_template;
        $settings->save();

        return redirect()->route('settings.index')->with('success', 'Pengaturan berhasil disimpan!');
    }
}
