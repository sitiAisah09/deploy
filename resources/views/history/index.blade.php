@extends('layouts.app')

@section('content')
<div class="container">
    <h1>History</h1>
    <div class="card">
        <div class="card-body">
            @if($histories->isEmpty())
                <p>Tidak ada history</p>
            @else
                <ul>
                    @foreach($histories as $history)
                        <li>{{ $history->activity }} - {{ $history->created_at }}</li>
                    @endforeach
                </ul>
            @endif
        </div>
    </div>
</div>
@endsection
