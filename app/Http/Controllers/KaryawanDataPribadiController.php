<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\DataPribadiKaryawan;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class KaryawanDataPribadiController extends Controller
{
    /**
     * Display the personal data form
     */
    public function index()
    {
        $user = Auth::user();
        $dataPribadi = DataPribadiKaryawan::where('user_id', $user->id)->first();
        
        return view('karyawan.kelola-data-pribadi', compact('dataPribadi'));
    }

    /**
     * Store or update personal data
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'nama_lengkap' => 'required|string|max:255',
            'jenis_kelamin' => 'required|in:Laki-laki,Perempuan',
            'departemen' => 'required|string|max:255',
            'jabatan' => 'required|string|max:255',
            'tanggal_lahir' => 'required|date',
            'tempat_lahir' => 'required|string|max:255',
            'alamat' => 'required|string',
            'tanggal_mulai_bekerja' => 'required|date',
            'tanggal_pensiun' => 'nullable|date|after:today',
        ], [
            'nama_lengkap.required' => 'Nama lengkap harus diisi.',
            'jenis_kelamin.required' => 'Jenis kelamin harus dipilih.',
            'jenis_kelamin.in' => 'Jenis kelamin harus Laki-laki atau Perempuan.',
            'departemen.required' => 'Departemen harus dipilih.',
            'jabatan.required' => 'Jabatan harus dipilih.',
            'tanggal_lahir.required' => 'Tanggal lahir harus diisi.',
            'tanggal_lahir.date' => 'Format tanggal lahir tidak valid.',
            'tempat_lahir.required' => 'Tempat lahir harus dipilih.',
            'alamat.required' => 'Alamat harus diisi.',
            'tanggal_mulai_bekerja.required' => 'Tanggal mulai bekerja harus diisi.',
            'tanggal_mulai_bekerja.date' => 'Format tanggal mulai bekerja tidak valid.',
            'tanggal_pensiun.date' => 'Format tanggal pensiun tidak valid.',
            'tanggal_pensiun.after' => 'Tanggal pensiun harus setelah hari ini.',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        $user = Auth::user();

        // Cek apakah data sudah ada (update) atau belum (create)
        $dataPribadi = DataPribadiKaryawan::where('user_id', $user->id)->first();

        if ($dataPribadi) {
            // Update existing data
            $dataPribadi->update([
                'nama_lengkap' => $request->nama_lengkap,
                'jenis_kelamin' => $request->jenis_kelamin,
                'departemen' => $request->departemen,
                'jabatan' => $request->jabatan,
                'tanggal_lahir' => $request->tanggal_lahir,
                'tempat_lahir' => $request->tempat_lahir,
                'alamat' => $request->alamat,
                'tanggal_mulai_bekerja' => $request->tanggal_mulai_bekerja,
                'tanggal_pensiun' => $request->tanggal_pensiun,
            ]);

            $message = 'Data pribadi berhasil diperbarui.';
        } else {
            // Create new data
            DataPribadiKaryawan::create([
                'user_id' => $user->id,
                'nama_lengkap' => $request->nama_lengkap,
                'jenis_kelamin' => $request->jenis_kelamin,
                'departemen' => $request->departemen,
                'jabatan' => $request->jabatan,
                'tanggal_lahir' => $request->tanggal_lahir,
                'tempat_lahir' => $request->tempat_lahir,
                'alamat' => $request->alamat,
                'tanggal_mulai_bekerja' => $request->tanggal_mulai_bekerja,
                'tanggal_pensiun' => $request->tanggal_pensiun,
            ]);

            $message = 'Data pribadi berhasil disimpan.';
        }

        return redirect()->back()->with('success', $message);
    }
}


