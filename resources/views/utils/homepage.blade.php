@extends('layouts.fe_master')

@section('content')
<div class="dashboard-container text-center mt-5">
    <h1 class="mb-5" style="color: #ffffffff; font-weight: 700;">CRM Music Bands</h1>

    <div class="row justify-content-center g-4">
        <div class="col-md-4">
            <a href="{{ route('albums.index') }}" class="dashboard-card">
                <h3>Albums</h3>
                <p>Manage all registered albums</p>
            </a>
        </div>
        <div class="col-md-4">
            <a href="{{ route('bands.index') }}" class="dashboard-card">
                <h3>Bands</h3>
                <p>Manage all registered bands</p>
            </a>
        </div>
    </div>
</div>
@endsection
