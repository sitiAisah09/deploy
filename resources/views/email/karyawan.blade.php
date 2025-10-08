@extends('layouts.app')

@section('content')
<style>
    .pagination {
        font-size: 14px;
    }
    .pagination .page-link {
        padding: 0.375rem 0.75rem;
        font-size: 0.875rem;
    }
    .pagination .page-item .page-link {
        border-radius: 0.25rem;
        margin: 0 0.125rem;
    }
</style>
<div class="container-fluid">
    <!-- Header -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card bg-primary text-white">
                <div class="card-body">
                    <h1 class="card-title h3 mb-2">Kelola Email Karyawan</h1>
                    <p class="card-text mb-0">Manajemen email karyawan</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Search and Add Button -->
    <div class="row mb-4">
        <div class="col-md-8">
            <form method="GET" action="{{ route('email.karyawan') }}">
                <div class="input-group">
                    <span class="input-group-text">
                        <i class="bi bi-search"></i>
                    </span>
                    <input type="text" 
                           name="search" 
                           value="{{ request('search') }}"
                           placeholder="Cari Karyawan..." 
                           class="form-control">
                </div>
            </form>
        </div>
        <div class="col-md-4 text-end">
            <a href="{{ route('email.create') }}" class="btn btn-success">
                <i class="bi bi-plus-circle"></i> Tambah Email
            </a>
        </div>
    </div>

    <!-- Success/Error Messages -->
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <!-- Table -->
    <div class="card">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>ID Karyawan</th>
                            <th>Nama Karyawan</th>
                            <th>Departemen</th>
                            <th>Jabatan</th>
                            <th>Email</th>
                            <th>Status Email</th>
                            <th>Terakhir Diperbarui</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($karyawans as $karyawan)
                        <tr>
                            <td class="fw-bold">{{ $karyawan->id_karyawan }}</td>
                            <td>{{ $karyawan->nama_karyawan }}</td>
                            <td>{{ $karyawan->departemen }}</td>
                            <td>{{ $karyawan->jabatan }}</td>
                            <td>{{ $karyawan->email }}</td>
                            <td>
                                <span class="badge {{ $karyawan->status_email == 'Aktif' ? 'bg-success' : 'bg-danger' }}">
                                    {{ $karyawan->status_email }}
                                </span>
                            </td>
                            <td>{{ $karyawan->terakhir_diperbarui ? $karyawan->terakhir_diperbarui->format('d-m-Y') : '-' }}</td>
                            <td>
                                <div class="btn-group" role="group">
                                    <a href="{{ route('email.edit', $karyawan) }}" 
                                       class="btn btn-sm btn-outline-primary">
                                        <i class="bi bi-pencil"></i> Edit
                                    </a>
                                    <form action="{{ route('email.destroy', $karyawan) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" 
                                                class="btn btn-sm btn-outline-danger"
                                                onclick="return confirm('Apakah Anda yakin ingin menghapus email karyawan ini?')">
                                            <i class="bi bi-trash"></i> Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="8" class="text-center py-5">
                                <div class="text-muted">
                                    <i class="bi bi-inbox display-4 d-block mb-3"></i>
                                    <h5>Tidak ada data karyawan</h5>
                                    <p>Mulai dengan menambahkan email karyawan baru</p>
                                </div>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Pagination -->
    @if($karyawans->hasPages())
    <div class="d-flex justify-content-center mt-4">
        <nav aria-label="Page navigation">
            {{ $karyawans->links('pagination::bootstrap-4') }}
        </nav>
    </div>
    @endif
</div>
@endsection

