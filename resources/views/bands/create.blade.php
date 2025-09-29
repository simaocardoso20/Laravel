@extends('layouts.fe_master')

@section('content')
<div class="container mt-4">
    <h1>Create New Band</h1>

    <form action="{{ route('bands.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <!-- Nome da Banda -->
        <div class="mb-3">
            <label for="name" class="form-label">Band Name</label>
            <input type="text" class="form-control" id="name" name="name" required>
        </div>

        <hr>

        <h4>First Album</h4>

        <div class="mb-3">
            <label for="album_name" class="form-label">Album Name</label>
            <input type="text" class="form-control" id="album_name" name="album_name" required>
        </div>

        <div class="mb-3">
            <label for="release_date" class="form-label">Release Date</label>
            <input type="date" class="form-control" id="release_date" name="release_date" required>
        </div>

        <div class="mb-3">
            <label for="image" class="form-label">Album Cover</label>
            <input type="file" class="form-control" id="image" name="image" required>
        </div>

        <button type="submit" class="btn btn-primary">Create Band & Album</button>
    </form>
</div>
@endsection
