@extends('layouts.main')

@section('content')
<main class="home-main">
    <div class="home-content">
        <h1>WARNER &amp; SPENCER</h1>
        <p class="subtitle">TEMPAT PENCARIAN PARFUM TERBAIK</p>
        <a href="{{ url('/katalog') }}" class="btn-primary">Mulai Jelajah</a>
    </div>
</main>
@endsection