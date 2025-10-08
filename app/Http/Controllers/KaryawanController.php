<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Karyawan;
use Illuminate\Support\Facades\Validator;
use App\Helpers\ActivityLogHelper; //  panggil helper

class KaryawanController extends Controller
{
    public function index(Request $request)
    {
        $query = Karyawan::query();

        if ($request->has('search') && $request->search) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('nama_karyawan', 'like', "%{$search}%")
                  ->orWhere('id_karyawan', 'like', "%{$search}%")
                  ->orWhere('departemen', 'like', "%{$search}%")
                  ->orWhere('jabatan', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }

        $karyawans = $query->orderBy('id_karyawan', 'asc')->paginate(10);
        
        return view('email.karyawan', compact('karyawans'));
    }

    public function create()
    {
        return view('email.create');
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'id_karyawan' => 'required|string|max:255|unique:karyawans,id_karyawan',
            'nama_karyawan' => 'required|string|max:255',
            'departemen' => 'required|string|max:255',
            'jabatan' => 'required|string|max:255',
            'email' => 'required|email|unique:karyawans,email',
            'status_email' => 'required|in:Aktif,Nonaktif'
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        $karyawan = Karyawan::create([
            'id_karyawan' => $request->id_karyawan,
            'nama_karyawan' => $request->nama_karyawan,
            'departemen' => $request->departemen,
            'jabatan' => $request->jabatan,
            'email' => $request->email,
            'status_email' => $request->status_email,
            'terakhir_diperbarui' => now()
        ]);

        // ✅ Catat log
        ActivityLogHelper::log("Menambahkan karyawan baru: {$karyawan->nama_karyawan} ({$karyawan->id_karyawan})");

        return redirect()->route('email.karyawan')
            ->with('success', 'Email karyawan berhasil ditambahkan!');
    }

    public function show(Karyawan $karyawan)
    {
        return view('email.show', compact('karyawan'));
    }

    public function edit(Karyawan $karyawan)
    {
        return view('email.edit', compact('karyawan'));
    }

    public function update(Request $request, Karyawan $karyawan)
    {
        $validator = Validator::make($request->all(), [
            'id_karyawan' => 'required|string|max:255|unique:karyawans,id_karyawan,' . $karyawan->id,
            'nama_karyawan' => 'required|string|max:255',
            'departemen' => 'required|string|max:255',
            'jabatan' => 'required|string|max:255',
            'email' => 'required|email|unique:karyawans,email,' . $karyawan->id,
            'status_email' => 'required|in:Aktif,Nonaktif'
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        $karyawan->update([
            'id_karyawan' => $request->id_karyawan,
            'nama_karyawan' => $request->nama_karyawan,
            'departemen' => $request->departemen,
            'jabatan' => $request->jabatan,
            'email' => $request->email,
            'status_email' => $request->status_email,
            'terakhir_diperbarui' => now()
        ]);

        // ✅ Catat log
        ActivityLogHelper::log("Mengupdate karyawan: {$karyawan->nama_karyawan} ({$karyawan->id_karyawan})");

        return redirect()->route('email.karyawan')
            ->with('success', 'Email karyawan berhasil diperbarui!');
    }

    public function destroy(Karyawan $karyawan)
    {
        $nama = $karyawan->nama_karyawan;
        $idKaryawan = $karyawan->id_karyawan;

        $karyawan->delete();

        // ✅ Catat log
        ActivityLogHelper::log("Menghapus karyawan: {$nama} ({$idKaryawan})");
        
        return redirect()->route('email.karyawan')
            ->with('success', 'Email karyawan berhasil dihapus!');
    }
}
