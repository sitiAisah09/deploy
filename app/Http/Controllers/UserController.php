<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use App\Helpers\ActivityLogHelper; // ✅ Tambah helper

class UserController extends Controller
{
    public function index()
    {
        $users = User::all();
        return view('users.index', compact('users'));
    }

    public function create()
    {
        return view('users.create');
    }

    public function store(Request $request)
    {
    $request->validate([
        'name' => 'required|string|max:255',
        'email' => 'required|string|email|max:255|unique:users',
        'password' => 'required|string|min:8|confirmed',
        'tanggal_lahir' => 'nullable|date',
        'role' => 'required|in:admin,karyawan',
    ]);

    // Hitung tanggal pensiun otomatis jika tanggal lahir diisi
    $tanggalPensiun = null;
    if ($request->tanggal_lahir) {
        $tanggalPensiun = \Carbon\Carbon::parse($request->tanggal_lahir)->addYears(60)->toDateString();
    }

    $user = User::create([
        'name' => $request->name,
        'email' => $request->email,
        'password' => Hash::make($request->password),
        'tanggal_lahir' => $request->tanggal_lahir,
        'tanggal_pensiun' => $tanggalPensiun,
        'role' => $request->role,
    ]);

    // ✅ Catat log
    ActivityLogHelper::log("Menambahkan user baru: {$user->name} (oleh " . Auth::user()->name . ")");

    return redirect()->route('users.index')
        ->with('success', 'User berhasil ditambahkan!');
    }

   
    public function edit(User $user)
    {
        return view('users.edit', compact('user'));
    }

    public function update(Request $request, User $user)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,' . $user->id,
            'password' => 'nullable|string|min:8|confirmed',
            'tanggal_lahir' => 'nullable|date',
            'tanggal_pensiun' => 'nullable|date|after:today',
            'role' => 'required|in:admin,karyawan',
        ]);

        $user->name = $request->name;
        $user->email = $request->email;
        $user->tanggal_lahir = $request->tanggal_lahir;
        $user->tanggal_pensiun = $request->tanggal_pensiun;
        $user->role = $request->role;

        if ($request->filled('password')) {
            $user->password = Hash::make($request->password);
        }

        $user->save();

        // ✅ Catat log
        ActivityLogHelper::log("Mengubah data user: {$user->name} (oleh " . Auth::user()->name . ")");

        return redirect()->route('users.index')
            ->with('success', 'User berhasil diperbarui!');
    }

    public function destroy(User $user)
    {
        $deletedName = $user->name;
        $user->delete();

        // ✅ Catat log
        ActivityLogHelper::log("Menghapus user: {$deletedName} (oleh " . Auth::user()->name . ")");

        return redirect()->route('users.index')
            ->with('success', 'User berhasil dihapus!');
    }
}
