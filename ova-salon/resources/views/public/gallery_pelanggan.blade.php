@extends('layouts.app-public')

@section('content')

<section class="pelanggan-page">
    <h2>Galeri Pelanggan</h2>

    <div class="pelanggan-grid">
        @foreach($galleries as $g)
            @if($g->image)
                <div class="pelanggan-card">
                    <img src="{{ asset('uploads/'.$g->image) }}">
                </div>
            @endif
        @endforeach
    </div>
</section>

@endsection