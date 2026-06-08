@extends('layouts.app-public')

@section('content')

<section class="galeri-page">
    <h2>Galeri Salon</h2>

    <div class="galeri-page-grid">
        @foreach($galleries as $g)
            <div class="galeri-page-card">
                <img src="{{ asset('storage/'.$g->foto) }}">
            </div>
        @endforeach
    </div>
</section>

@endsection