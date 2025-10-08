@extends('layouts.app')

@section('content')
<div class="container-fluid p-4">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header bg-white d-flex justify-content-between align-items-center py-3">
                    <h5 class="mb-0 text-gray-800">
                        <i class="bi bi-gear-fill me-2"></i>Pengaturan Notifikasi Pensiun
                    </h5>
                </div>
                <div class="card-body p-4">
                    @if(session('success'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    <form method="POST" action="{{ route('settings.update') }}" class="needs-validation" novalidate>
                        @csrf
                        @method('PUT')

                        <!-- Notifikasi Pensiun -->
                        <div class="mb-4">
                            <div class="form-check form-switch">
                                <input class="form-check-input" 
                                       type="checkbox" 
                                       id="enable_notification" 
                                       name="enable_notification" 
                                       value="1"
                                       {{ old('enable_notification', $settings->enable_notification ?? true) ? 'checked' : '' }}>
                                <label class="form-check-label" for="enable_notification">
                                    <strong>Aktifkan Notifikasi Pensiun</strong>
                                    <small class="text-muted d-block">Mengirim notifikasi peringatan pensiun kepada karyawan</small>
                                </label>
                            </div>
                        </div>

                        <!-- Hari Sebelum Pensiun -->
                        <div class="mb-4">
                            <label for="days_before" class="form-label">Hari Sebelum Pensiun</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light">
                                    <i class="bi bi-calendar"></i>
                                </span>
                                <input type="number" 
                                       class="form-control @error('days_before') is-invalid @enderror" 
                                       id="days_before" 
                                       name="days_before" 
                                       value="{{ old('days_before', $settings->days_before ?? 30) }}" 
                                       min="1"
                                       max="365"
                                       required>
                                <span class="input-group-text">hari</span>
                                @error('days_before')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>
                            <small class="text-muted">Notifikasi akan dikirim X hari sebelum tanggal pensiun karyawan</small>
                        </div>

                        <!-- Usia Pensiun Default -->
                        <div class="mb-4">
                            <label for="retirement_age" class="form-label">Usia Pensiun (tahun)</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light">
                                    <i class="bi bi-hourglass-split"></i>
                                </span>
                                <input type="number"
                                       class="form-control @error('retirement_age') is-invalid @enderror"
                                       id="retirement_age"
                                       name="retirement_age"
                                       value="{{ old('retirement_age', $settings->retirement_age ?? 58) }}"
                                       min="40" max="80" required>
                                <span class="input-group-text">tahun</span>
                                @error('retirement_age')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <small class="text-muted">Jika tanggal pensiun karyawan kosong, sistem hitung dari tanggal lahir + usia ini</small>
                        </div>

                        <!-- Template Pesan Pensiun -->
                        <div class="mb-4">
                            <label for="message_template" class="form-label">Template Pesan Notifikasi Pensiun</label>
                            <textarea class="form-control @error('message_template') is-invalid @enderror" 
                                      id="message_template" 
                                      name="message_template" 
                                      rows="4" 
                                      placeholder="Masukkan template pesan notifikasi pensiun..."
                                      required>{{ old('message_template', $settings->message_template ?? '') }}</textarea>
                            @error('message_template')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                @enderror
                            <small class="text-muted">Gunakan {nama} untuk nama karyawan, {tanggal_pensiun} untuk tanggal pensiun, {hari_tinggal} untuk sisa hari</small>
                        </div>

                        <!-- Submit Button -->
                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-primary py-2">
                                <i class="bi bi-save me-2"></i>Simpan Pengaturan
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .card {
        border: none;
        box-shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.075);
        border-radius: 0.5rem;
    }

    .card-header {
        border-bottom: 1px solid #e9ecef;
    }

    .form-label {
        font-weight: 500;
        color: #495057;
        margin-bottom: 0.5rem;
    }

    .form-check-input:checked {
        background-color: #3498db;
        border-color: #3498db;
    }

    .btn-primary {
        background-color: #3498db;
        border-color: #3498db;
    }

    .btn-primary:hover {
        background-color: #2980b9;
        border-color: #2980b9;
    }

    .invalid-feedback {
        font-size: 0.875rem;
    }

    @media (max-width: 768px) {
        .card-body {
            padding: 1.25rem;
        }
    }
</style>
@endsection