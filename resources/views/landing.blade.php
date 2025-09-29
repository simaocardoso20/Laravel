@extends('layouts.fe_landing')

@section('content')
<link rel="stylesheet" href="{{ asset('css/landing.css') }}">
<script src="{{ asset('js/landing.js') }}" defer></script>

<div class="landing-hero">
    <div class="overlay">
        <div class="hero-content">
            <h1 class="fade-in">SoundStack</h1>
            <a href="{{ route('home_name') }}" class="btn btn-explore fade-in delay-1">Explorar Bandas</a>
        </div>
    </div>
</div>
@endsection