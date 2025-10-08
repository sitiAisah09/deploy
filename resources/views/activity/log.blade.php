@extends('layouts.app')

@section('content')
<style>
    /* ...style log aktivitas seperti sebelumnya... */
</style>

<div class="log-header d-flex justify-content-between align-items-center">
    <h3 class="mb-0">Log Aktivitas</h3>
    <span class="fw-bold">{{ Auth::user()->name }}</span>
</div>

<div class="log-search-bar">
    <div class="flex-grow-1">
        <input type="text" class="form-control" placeholder="Cari User...">
    </div>
    <div>
        <input type="datetime-local" class="form-control" value="{{ now()->format('Y-m-d\TH:i') }}">
    </div>
</div>

<div class="log-table-container">
    <table class="table log-table table-bordered mb-0">
        <thead>
            <tr>
                <th>ID Aktivitas</th>
                <th>Username</th>
                <th>Aksi</th>
                <th>Tanggal & Waktu</th>
            </tr>
        </thead>
        <tbody>
            @forelse($logs as $log)
            <tr>
                <td>{{ $log->id }}</td>
                <td>{{ $log->username }}</td>
                <td>{{ $log->action }}</td>
                <td>{{ $log->created_at }}</td>
            </tr>
            @empty
            <tr>
                <td colspan="4" class="text-center">Belum ada data aktivitas.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection