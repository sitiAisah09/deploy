@extends('layouts.app')

@section('content')
<style>
   .profile-header {
    background: linear-gradient(135deg,  #2563eb); /* biru gradasi */
    color: white;
    padding: 2rem;
    border-radius: 12px;
    margin-bottom: 2rem;
    box-shadow: 0 4px 12px rgba(0,0,0,0.15);
}
.profile-avatar {
    width: 120px;
    height: 120px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    background: rgba(255, 255, 255, 0.15); /* transparan tipis, biar nyatu */
    color: white; /* ikon jadi putih */
    font-size: 4rem;
    
}

.btn-update {
    background: linear-gradient(135deg, #3498db;);
    border: none;
    padding: 0.75rem 2rem;
    font-weight: 500;
    transition: all 0.2s;
    color: white;
    border-radius: 8px;
}

.btn-update:hover {
    background: linear-gradient(135deg, #3498db;);
    transform: translateY(-1px);
}

.btn-danger {
    background: linear-gradient(135deg, #e53935, #b71c1c);
    border: none;
    color: white;
    border-radius: 8px;
}

.btn-danger:hover {
    background: linear-gradient(135deg, #c62828, #8e0000);
}

    .alert {
        border: none;
        border-radius: 6px;
        padding: 1rem 1.5rem;
        margin-bottom: 1.5rem;
    }

    .alert-success {
        background: #d4edda;
        color: #155724;
        border-left: 4px solid #28a745;
    }
</style>

<div class="container-fluid">
    @if(session('status'))
        <div class="alert alert-success">
            <i class="bi bi-check-circle me-2"></i>{{ session('status') }}
        </div>
    @endif

    <!-- Profile Header -->
    <div class="profile-header d-flex align-items-center">
        <div class="d-flex align-items-center gap-4">
            <div class="profile-avatar">
                 <i class="bi bi-person-circle"></i>
            </div>
            <div>
                <h2 class="mb-1">{{ Auth::user()->name }}</h2>
                <p class="mb-0 opacity-75">{{ Auth::user()->email }}</p>
            </div>
        </div>
    </div>

    <div class="row">
        <!-- Profile Information -->
        <div class="col-md-6 mb-4">
            <div class="profile-card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5><i class="bi bi-person me-2"></i>Informasi Profil</h5>
                </div>
                <div class="card-body">
                    <form method="post" action="{{ route('profile.update') }}" class="space-y-6">
                        @csrf
                        @method('patch')

                        <div class="mb-3">
                            <label for="name" class="form-label">Nama</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light">
                                    <i class="bi bi-person"></i>
                                </span>
                                <input type="text" 
                                       class="form-control @error('name') is-invalid @enderror" 
                                       id="name" 
                                       name="name" 
                                       value="{{ old('name', Auth::user()->name) }}" 
                                       required>
                                @error('name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="email" class="form-label">Email</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light">
                                    <i class="bi bi-envelope"></i>
                                </span>
                                <input type="email" 
                                       class="form-control @error('email') is-invalid @enderror" 
                                       id="email" 
                                       name="email" 
                                       value="{{ old('email', Auth::user()->email) }}" 
                                       required>
                                @error('email')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="d-grid">
                            <button type="submit" class="btn btn-primary btn-update">
                                <i class="bi bi-check-lg me-2"></i>Simpan Perubahan
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Update Password -->
        <div class="col-md-6 mb-4">
            <div class="profile-card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5><i class="bi bi-shield-lock me-2"></i>Update Password</h5>
                </div>
                <div class="card-body">
                    <form method="post" action="{{ route('password.update') }}" class="space-y-6">
                        @csrf
                        @method('put')

                        <div class="mb-3">
                            <label for="current_password" class="form-label">Password Saat Ini</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light">
                                    <i class="bi bi-key"></i>
                                </span>
                                <input type="password" 
                                       class="form-control @error('current_password') is-invalid @enderror" 
                                       id="current_password" 
                                       name="current_password" 
                                       required>
                                @error('current_password')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="password" class="form-label">Password Baru</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light">
                                    <i class="bi bi-lock"></i>
                                </span>
                                <input type="password" 
                                       class="form-control @error('password') is-invalid @enderror" 
                                       id="password" 
                                       name="password" 
                                       required>
                                @error('password')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="password_confirmation" class="form-label">Konfirmasi Password Baru</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light">
                                    <i class="bi bi-lock-fill"></i>
                                </span>
                                <input type="password" 
                                       class="form-control"
                                       id="password_confirmation" 
                                       name="password_confirmation" 
                                       required>
                            </div>
                        </div>

                        <div class="d-grid">
                            <button type="submit" class="btn btn-primary btn-update">
                                <i class="bi bi-shield-check me-2"></i>Update Password
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Delete Account -->
        <div class="col-12">
            <div class="profile-card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="text-danger"><i class="bi bi-exclamation-triangle me-2"></i>Hapus Akun</h5>
                </div>
                <div class="card-body">
                    <p class="text-muted">Setelah akun Anda dihapus, semua sumber daya dan data akan dihapus secara permanen.</p>
                    <form method="post" action="{{ route('profile.destroy') }}" class="space-y-6">
                        @csrf
                        @method('delete')
                        <button type="submit" class="btn btn-danger" 
                                onclick="return confirm('Apakah Anda yakin ingin menghapus akun?')">
                            <i class="bi bi-trash me-2"></i>Hapus Akun
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
