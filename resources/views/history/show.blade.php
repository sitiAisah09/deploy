@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Detail History</h1>
    <p><strong>Aktivitas:</strong> {{ $history->activity }}</p>
    <p><strong>Waktu:</strong> {{ $history->created_at->format('d-m-Y H:i:s') }}</p>
    <p><strong>Detail:</strong> {{ $history->details }}</p>
</div>
@endsection
