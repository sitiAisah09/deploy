@extends('layouts.app')

@section('content')
<div class="container">
    <h1 class="mb-4">Notifikasi</h1>

    <ul class="list-group">
        @forelse($notifications as $notif)
            <li class="list-group-item d-flex justify-content-between align-items-start">
                <div>
                    {{-- Pesan notifikasi --}}
                    {{ $notif->data['message'] ?? 'Notifikasi baru' }}
                </div>
                <small class="text-muted">
                    {{-- Waktu --}}
                    {{ \Carbon\Carbon::parse($notif->created_at)->diffForHumans() }}
                </small>
            </li>
        @empty
            <li class="list-group-item text-center text-muted">
                Tidak ada notifikasi
            </li>
        @endforelse
    </ul>
</div>
@endsection
