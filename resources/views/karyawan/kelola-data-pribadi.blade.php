@extends('layouts.app')

@section('content')
<style>
    .gradient-bg {
        background: #2563eb;
        min-height: 100vh;
    }
    
    .form-card {
        background: white;
        border-radius: 15px;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
        padding: 2rem;
        margin: 2rem auto;
        max-width: 1200px;
    }
    
    .form-title {
        color: #2c3e50;
        font-weight: 600;
        margin-bottom: 2rem;
        border-bottom: 2px solid #e9ecef;
        padding-bottom: 1rem;
    }
    
    .form-group {
        margin-bottom: 1.5rem;
    }
    
    .form-label {
        font-weight: 500;
        color: #495057;
        margin-bottom: 0.5rem;
    }
    
    .form-control {
        border: 2px solid #e9ecef;
        border-radius: 8px;
        padding: 0.75rem 1rem;
        transition: all 0.3s ease;
    }
    
    .form-control:focus {
        border-color: #2563eb;
        box-shadow: 0 0 0 0.2rem rgba(37, 99, 235, 0.25);
    }
    
    .btn-save {
        background: #2563eb;
        border: none;
        border-radius: 8px;
        padding: 0.75rem 2rem;
        color: white;
        font-weight: 500;
        transition: all 0.3s ease;
    }
    
    .btn-save:hover {
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(37, 99, 235, 0.4);
        color: white;
    }
    
    .input-group-text {
        background: #f8f9fa;
        border: 2px solid #e9ecef;
        border-right: none;
    }
    
    .form-control.with-icon {
        border-left: none;
    }
    
    .calendar-icon, .dropdown-icon {
        color: #6c757d;
    }
</style>

<div class="gradient-bg">
    <div class="container">
        <!-- Form Card -->
        <div class="form-card">
                    <h4 class="form-title">Form Data Pribadi</h4>
                    
                    <form action="{{ route('karyawan.data-pribadi.store') }}" method="POST">
                        @csrf
                        <div class="row">
                            <!-- Left Column -->
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-label">Nama Lengkap</label>
                                    <input type="text" class="form-control" name="nama_lengkap" placeholder="isi nama lengkap Anda" value="{{ old('nama_lengkap', $dataPribadi->nama_lengkap ?? '') }}">
                                    @error('nama_lengkap')
                                        <div class="text-danger small mt-1">{{ $message }}</div>
                                    @enderror
                                </div>
                                
                                <div class="form-group">
                                    <label class="form-label">Jenis Kelamin</label>
                                    <select class="form-control" name="jenis_kelamin">
                                        <option value="">Pilih Jenis Kelamin</option>
                                        <option value="Laki-laki" {{ old('jenis_kelamin', $dataPribadi->jenis_kelamin ?? '') == 'Laki-laki' ? 'selected' : '' }}>Laki-laki</option>
                                        <option value="Perempuan" {{ old('jenis_kelamin', $dataPribadi->jenis_kelamin ?? '') == 'Perempuan' ? 'selected' : '' }}>Perempuan</option>
                                    </select>
                                    @error('jenis_kelamin')
                                        <div class="text-danger small mt-1">{{ $message }}</div>
                                    @enderror
                                </div>
                                
                                <div class="form-group">
                                    <label class="form-label">Departemen</label>
                                    <select class="form-control" name="departemen">
                                        <option value="">Pilih Departemen</option>
                                        <option value="IT" {{ old('departemen', $dataPribadi->departemen ?? '') == 'IT' ? 'selected' : '' }}>IT</option>
                                        <option value="HR" {{ old('departemen', $dataPribadi->departemen ?? '') == 'HR' ? 'selected' : '' }}>HR</option>
                                        <option value="Finance" {{ old('departemen', $dataPribadi->departemen ?? '') == 'Finance' ? 'selected' : '' }}>Finance</option>
                                        <option value="Marketing" {{ old('departemen', $dataPribadi->departemen ?? '') == 'Marketing' ? 'selected' : '' }}>Marketing</option>
                                        <option value="Sales" {{ old('departemen', $dataPribadi->departemen ?? '') == 'Sales' ? 'selected' : '' }}>Sales</option>
                                    </select>
                                    @error('departemen')
                                        <div class="text-danger small mt-1">{{ $message }}</div>
                                    @enderror
                                </div>
                                
                                <div class="form-group">
                                    <label class="form-label">Jabatan</label>
                                    <select class="form-control" name="jabatan">
                                        <option value="">Pilih Jabatan</option>
                                        <option value="Software Engineer" {{ old('jabatan', $dataPribadi->jabatan ?? '') == 'Software Engineer' ? 'selected' : '' }}>Software Engineer</option>
                                        <option value="System Administrator" {{ old('jabatan', $dataPribadi->jabatan ?? '') == 'System Administrator' ? 'selected' : '' }}>System Administrator</option>
                                        <option value="HR Specialist" {{ old('jabatan', $dataPribadi->jabatan ?? '') == 'HR Specialist' ? 'selected' : '' }}>HR Specialist</option>
                                        <option value="HR Manager" {{ old('jabatan', $dataPribadi->jabatan ?? '') == 'HR Manager' ? 'selected' : '' }}>HR Manager</option>
                                        <option value="Accountant" {{ old('jabatan', $dataPribadi->jabatan ?? '') == 'Accountant' ? 'selected' : '' }}>Accountant</option>
                                        <option value="Financial Analyst" {{ old('jabatan', $dataPribadi->jabatan ?? '') == 'Financial Analyst' ? 'selected' : '' }}>Financial Analyst</option>
                                        <option value="Marketing Manager" {{ old('jabatan', $dataPribadi->jabatan ?? '') == 'Marketing Manager' ? 'selected' : '' }}>Marketing Manager</option>
                                        <option value="Sales Executive" {{ old('jabatan', $dataPribadi->sales_executive ?? '') == 'Sales Executive' ? 'selected' : '' }}>Sales Executive</option>
                                    </select>
                                    @error('jabatan')
                                        <div class="text-danger small mt-1">{{ $message }}</div>
                                    @enderror
                                </div>
                                
                                <div class="form-group">
                                    <label class="form-label">Tanggal Pensiun</label>
                                    <div class="input-group">
                                        <input type="date" class="form-control with-icon" name="tanggal_pensiun" value="{{ old('tanggal_pensiun', $dataPribadi->tanggal_pensiun ?? '') }}">
                                        <span class="input-group-text">
                                            <i class="bi bi-calendar3 calendar-icon"></i>
                                        </span>
                                    </div>
                                    <small class="text-muted">Peringatan pensiun akan dikirim kepada karyawan</small>
                                    @error('tanggal_pensiun')
                                        <div class="text-danger small mt-1">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            
                            <!-- Right Column -->
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-label">Tanggal Lahir</label>
                                    <div class="input-group">
                                        <input type="date" class="form-control with-icon" name="tanggal_lahir" value="{{ old('tanggal_lahir', $dataPribadi->tanggal_lahir ?? '') }}">
                                        <span class="input-group-text">
                                            <i class="bi bi-calendar3 calendar-icon"></i>
                                        </span>
                                    </div>
                                    @error('tanggal_lahir')
                                        <div class="text-danger small mt-1">{{ $message }}</div>
                                    @enderror
                                </div>
                                
                                <div class="form-group">
                                    <label class="form-label">Tempat Lahir</label>
                                    <select class="form-control" name="tempat_lahir">
                                        <option value="">Pilih Tempat Lahir</option>
                                        <option value="Jakarta" {{ old('tempat_lahir', $dataPribadi->tempat_lahir ?? '') == 'Jakarta' ? 'selected' : '' }}>Jakarta</option>
                                        <option value="Bandung" {{ old('tempat_lahir', $dataPribadi->tempat_lahir ?? '') == 'Bandung' ? 'selected' : '' }}>Bandung</option>
                                        <option value="Surabaya" {{ old('tempat_lahir', $dataPribadi->tempat_lahir ?? '') == 'Surabaya' ? 'selected' : '' }}>Surabaya</option>
                                        <option value="Medan" {{ old('tempat_lahir', $dataPribadi->tempat_lahir ?? '') == 'Medan' ? 'selected' : '' }}>Medan</option>
                                        <option value="Semarang" {{ old('tempat_lahir', $dataPribadi->tempat_lahir ?? '') == 'Semarang' ? 'selected' : '' }}>Semarang</option>
                                        <option value="Yogyakarta" {{ old('tempat_lahir', $dataPribadi->tempat_lahir ?? '') == 'Yogyakarta' ? 'selected' : '' }}>Yogyakarta</option>
                                        <option value="Palembang" {{ old('tempat_lahir', $dataPribadi->tempat_lahir ?? '') == 'Palembang' ? 'selected' : '' }}>Palembang</option>
                                        <option value="Makassar" {{ old('tempat_lahir', $dataPribadi->tempat_lahir ?? '') == 'Makassar' ? 'selected' : '' }}>Makassar</option>
                                    </select>
                                    @error('tempat_lahir')
                                        <div class="text-danger small mt-1">{{ $message }}</div>
                                    @enderror
                                </div>
                                
                                <div class="form-group">
                                    <label class="form-label">Alamat</label>
                                    <textarea class="form-control" name="alamat" rows="3" placeholder="isi alamat Anda">{{ old('alamat', $dataPribadi->alamat ?? '') }}</textarea>
                                    @error('alamat')
                                        <div class="text-danger small mt-1">{{ $message }}</div>
                                    @enderror
                                </div>
                                
                                <div class="form-group">
                                    <label class="form-label">Tanggal Mulai Bekerja</label>
                                    <div class="input-group">
                                        <input type="date" class="form-control with-icon" name="tanggal_mulai_bekerja" value="{{ old('tanggal_mulai_bekerja', $dataPribadi->tanggal_mulai_bekerja ?? '') }}">
                                        <span class="input-group-text">
                                            <i class="bi bi-calendar3 calendar-icon"></i>
                                        </span>
                                    </div>
                                    <small class="text-muted">Peringatan pensiun akan dikirim kepada karyawan</small>
                                    @error('tanggal_mulai_bekerja')
                                        <div class="text-danger small mt-1">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>
                        
                        <!-- Save Button -->
                        <div class="text-end mt-4">
                            <button type="submit" class="btn btn-save">
                                <i class="bi bi-save me-2"></i>
                                Simpan Data
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection

