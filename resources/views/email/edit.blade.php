@extends('layouts.app')

@section('content')
<style>
    .btn {
        font-size: 0.875rem;
        padding: 0.375rem 0.75rem;
    }
    .form-control, .form-select {
        font-size: 0.875rem;
    }
</style>
<div class="container-fluid">
    <!-- Header -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card bg-primary text-white">
                <div class="card-body">
                    <h1 class="card-title h3 mb-2">Edit Email Karyawan</h1>
                    <p class="card-text mb-0">Perbarui informasi email karyawan</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Back Button -->
    <div class="row mb-4">
        <div class="col-12">
            <a href="{{ route('email.karyawan') }}" class="btn btn-outline-secondary">
                <i class="bi bi-arrow-left"></i> Kembali ke Daftar Email Karyawan
            </a>
        </div>
    </div>

    <!-- Form Card -->
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card">
                <div class="card-body">
                    <form action="{{ route('email.update', $karyawan) }}" method="POST">
                        @csrf
                        @method('PUT')
                        
                        <div class="row">
                            <!-- ID Karyawan -->
                            <div class="col-12 mb-3">
                                <label for="id_karyawan" class="form-label">
                                    ID Karyawan <span class="text-danger">*</span>
                                </label>
                                <input type="text" 
                                       id="id_karyawan" 
                                       name="id_karyawan" 
                                       value="{{ old('id_karyawan', $karyawan->id_karyawan) }}"
                                       class="form-control @error('id_karyawan') is-invalid @enderror"
                                       placeholder="Masukkan ID Karyawan"
                                       required>
                                @error('id_karyawan')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Nama Karyawan -->
                            <div class="col-12 mb-3">
                                <label for="nama_karyawan" class="form-label">
                                    Nama Karyawan <span class="text-danger">*</span>
                                </label>
                                <input type="text" 
                                       id="nama_karyawan" 
                                       name="nama_karyawan" 
                                       value="{{ old('nama_karyawan', $karyawan->nama_karyawan) }}"
                                       class="form-control @error('nama_karyawan') is-invalid @enderror"
                                       placeholder="Masukkan Nama Karyawan"
                                       required>
                                @error('nama_karyawan')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Departemen -->
                            <div class="col-md-6 mb-3">
                                <label for="departemen" class="form-label">
                                    Departemen <span class="text-danger">*</span>
                                </label>
                                <select id="departemen" 
                                        name="departemen" 
                                        class="form-select @error('departemen') is-invalid @enderror"
                                        required>
                                    <option value="">Pilih Departemen</option>
                                    <option value="IT" {{ old('departemen', $karyawan->departemen) == 'IT' ? 'selected' : '' }}>IT</option>
                                    <option value="HR" {{ old('departemen', $karyawan->departemen) == 'HR' ? 'selected' : '' }}>HR</option>
                                    <option value="Finance" {{ old('departemen', $karyawan->departemen) == 'Finance' ? 'selected' : '' }}>Finance</option>
                                    <option value="Sales" {{ old('departemen', $karyawan->departemen) == 'Sales' ? 'selected' : '' }}>Sales</option>
                                    <option value="Marketing" {{ old('departemen', $karyawan->departemen) == 'Marketing' ? 'selected' : '' }}>Marketing</option>
                                    <option value="Operations" {{ old('departemen', $karyawan->departemen) == 'Operations' ? 'selected' : '' }}>Operations</option>
                                    <option value="Customer Service" {{ old('departemen', $karyawan->departemen) == 'Customer Service' ? 'selected' : '' }}>Customer Service</option>
                                </select>
                                @error('departemen')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Jabatan -->
                            <div class="col-md-6 mb-3">
                                <label for="jabatan" class="form-label">
                                    Jabatan <span class="text-danger">*</span>
                                </label>
                                <input type="text" 
                                       id="jabatan" 
                                       name="jabatan" 
                                       value="{{ old('jabatan', $karyawan->jabatan) }}"
                                       class="form-control @error('jabatan') is-invalid @enderror"
                                       placeholder="Masukkan Jabatan"
                                       required>
                                @error('jabatan')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Email -->
                            <div class="col-12 mb-3">
                                <label for="email" class="form-label">
                                    Email <span class="text-danger">*</span>
                                </label>
                                <input type="email" 
                                       id="email" 
                                       name="email" 
                                       value="{{ old('email', $karyawan->email) }}"
                                       class="form-control @error('email') is-invalid @enderror"
                                       placeholder="Masukkan Email Karyawan"
                                       required>
                                @error('email')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Status Email -->
                            <div class="col-12 mb-4">
                                <label for="status_email" class="form-label">
                                    Status Email <span class="text-danger">*</span>
                                </label>
                                <select id="status_email" 
                                        name="status_email" 
                                        class="form-select @error('status_email') is-invalid @enderror"
                                        required>
                                    <option value="">Pilih Status Email</option>
                                    <option value="Aktif" {{ old('status_email', $karyawan->status_email) == 'Aktif' ? 'selected' : '' }}>Aktif</option>
                                    <option value="Nonaktif" {{ old('status_email', $karyawan->status_email) == 'Nonaktif' ? 'selected' : '' }}>Nonaktif</option>
                                </select>
                                @error('status_email')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <!-- Form Actions -->
                        <div class="d-flex justify-content-end gap-2 pt-3 border-top">
                            <a href="{{ route('email.karyawan') }}" class="btn btn-secondary">
                                Batal
                            </a>
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-save"></i> Perbarui Email Karyawan
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

