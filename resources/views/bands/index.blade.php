@extends('layouts.fe_master')

@section('content')
<div class="container mt-4">
    <h1 class="mb-4">Bands</h1>

    <div class="d-flex justify-content-between mb-3">
        <a href="{{ route('home_name') }}" class="btn btn-secondary">Back to Homepage</a>

        @auth
            @if(auth()->user()->role === 'admin')
                <a href="{{ route('bands.create') }}" class="btn btn-primary">Create New Band</a>
            @endif
        @endauth
    </div>

    @if(count($bands) > 0)
        <div class="row g-4">
            @foreach($bands as $band)
                <div class="col-md-4">
                    <div class="card h-100 shadow-sm" style="background-color:white; color:black;">
                        @if($band->photo)
                            <img src="{{ asset($band->photo) }}" class="card-img-top" alt="{{ $band->name }}" style="object-fit:cover; max-height:200px;">
                        @else
                            <div class="card-img-top bg-light text-center p-5 text-muted">
                                No photo
                            </div>
                        @endif
                        <div class="card-body">
                            <h5 class="card-title">{{ $band->name }}</h5>
                            @php
                                $albumCount = DB::table('albums')->where('band_id', $band->id)->count();
                            @endphp
                            <p class="card-text"><strong>Albums:</strong> {{ $albumCount }}</p>
                        </div>
                        <div class="card-footer d-flex justify-content-between">
                            <div>
                                @auth
                                    <a href="{{ route('bands.edit', $band->id) }}" class="btn btn-dark btn-sm me-1">Edit</a>
                                    <a href="{{ route('bands.show', $band->id) }}" class="btn btn-info btn-sm">View</a>
                                @endauth
                            </div>
                            <div>
                                @auth
                                    @if(auth()->user()->role === 'admin')
                                        <form action="{{ route('bands.destroy', $band->id) }}" method="POST" style="display:inline-block;">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" onclick="return confirm('Are you sure?')" class="btn btn-danger btn-sm">Delete</button>
                                        </form>
                                    @endif
                                @endauth
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @else
        <p class="text-muted">No bands found.</p>
    @endif
</div>
@endsection
