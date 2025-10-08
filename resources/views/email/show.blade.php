@extends('layouts.app')

@section('content')
<style>
    .btn {
        font-size: 0.875rem;
        padding: 0.375rem 0.75rem;
    }
</style>
<div class="container-fluid">
    <!-- Header -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card bg-primary text-white">
                <div class="card-body">
                    <h1 class="card-title h3 mb-2">Detail Email Karyawan</h1>
                    <p class="card-text mb-0">Informasi lengkap email karyawan</p>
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

    <!-- Detail Card -->
    <div class="row justify-content-center">
        <div class="col-lg-10">
            <div class="card">
                <!-- Header Card -->
                <div class="card-header bg-light">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h2 class="h4 mb-1">{{ $karyawan->nama_karyawan }}</h2>
                            <p class="text-muted mb-0">{{ $karyawan->jabatan }} - {{ $karyawan->departemen }}</p>
                        </div>
                        <div>
                            <span class="badge {{ $karyawan->status_email == 'Aktif' ? 'bg-success' : 'bg-danger' }} fs-6">
                                {{ $karyawan->status_email }}
                            </span>
                        </div>
                    </div>
                </div>

                <!-- Content Card -->
                <div class="card-body">
                    <div class="row">
                        <!-- ID Karyawan -->
                        <div class="col-md-6 mb-4">
                            <div class="card bg-light">
                                <div class="card-body">
                                    <h5 class="card-title text-muted small">ID Karyawan</h5>
                                    <p class="card-text h5 mb-0">{{ $karyawan->id_karyawan }}</p>
                                </div>
                            </div>
                        </div>

                        <!-- Email -->
                        <div class="col-md-6 mb-4">
                            <div class="card bg-light">
                                <div class="card-body">
                                    <h5 class="card-title text-muted small">Email</h5>
                                    <p class="card-text h5 mb-0">{{ $karyawan->email }}</p>
                                </div>
                            </div>
                        </div>

                        <!-- Departemen -->
                        <div class="col-md-6 mb-4">
                            <div class="card bg-light">
                                <div class="card-body">
                                    <h5 class="card-title text-muted small">Departemen</h5>
                                    <p class="card-text h5 mb-0">{{ $karyawan->departemen }}</p>
                                </div>
                            </div>
                        </div>

                        <!-- Jabatan -->
                        <div class="col-md-6 mb-4">
                            <div class="card bg-light">
                                <div class="card-body">
                                    <h5 class="card-title text-muted small">Jabatan</h5>
                                    <p class="card-text h5 mb-0">{{ $karyawan->jabatan }}</p>
                                </div>
                            </div>
                        </div>

                        <!-- Status Email -->
                        <div class="col-md-6 mb-4">
                            <div class="card bg-light">
                                <div class="card-body">
                                    <h5 class="card-title text-muted small">Status Email</h5>
                                    <span class="badge {{ $karyawan->status_email == 'Aktif' ? 'bg-success' : 'bg-danger' }} fs-6">
                                        {{ $karyawan->status_email }}
                                    </span>
                                </div>
                            </div>
                        </div>

                        <!-- Terakhir Diperbarui -->
                        <div class="col-md-6 mb-4">
                            <div class="card bg-light">
                                <div class="card-body">
                                    <h5 class="card-title text-muted small">Terakhir Diperbarui</h5>
                                    <p class="card-text h5 mb-0">
                                        {{ $karyawan->terakhir_diperbarui ? $karyawan->terakhir_diperbarui->format('d F Y, H:i') : 'Belum pernah diperbarui' }}
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Timestamps -->
                    <div class="mt-4 pt-4 border-top">
                        <h5 class="mb-3">Informasi Sistem</h5>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <div class="card bg-info bg-opacity-10">
                                    <div class="card-body">
                                        <h6 class="card-title text-info">Dibuat Pada</h6>
                                        <p class="card-text">{{ $karyawan->created_at->format('d F Y, H:i') }}</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6 mb-3">
                                <div class="card bg-warning bg-opacity-10">
                                    <div class="card-body">
                                        <h6 class="card-title text-warning">Diperbarui Pada</h6>
                                        <p class="card-text">{{ $karyawan->updated_at->format('d F Y, H:i') }}</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Action Buttons -->
                <div class="card-footer bg-light">
                    <div class="d-flex justify-content-end gap-2">
                        <a href="{{ route('email.karyawan') }}" class="btn btn-secondary">
                            Kembali
                        </a>
                        <a href="{{ route('email.edit', $karyawan) }}" class="btn btn-primary">
                            <i class="bi bi-pencil"></i> Edit Email Karyawan
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

