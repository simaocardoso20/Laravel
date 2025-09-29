@extends('layouts.fe_master')

@section('content')
<div class="container mt-4">
    <h1 class="mb-4">Albums</h1>

    <div class="d-flex justify-content-between mb-3">
        <a href="{{ route('home_name') }}" class="btn btn-secondary">Back to Homepage</a>

        @auth
            @if(auth()->user()->role === 'admin')
                <a href="{{ route('albums.create') }}" class="btn btn-primary">Create New Album</a>
            @endif
        @endauth
    </div>

    @if (count($albums) > 0)
        <div class="row g-4">
            @foreach ($albums as $album)
                <div class="col-md-4">
                    <div class="card h-100 shadow-sm">
                        {{-- Imagem do album --}}
                        @if ($album->image)
                            <img src="{{ asset($album->image) }}" class="card-img-top" alt="{{ $album->name }}" style="object-fit:cover; max-height:200px;">
                        @else
                            <div class="card-img-top bg-light text-center p-5 text-muted">
                                No image
                            </div>
                        @endif

                        {{-- Corpo do card --}}
                        <div class="card-body">
                            <h5 class="card-title">{{ $album->name }}</h5>
                            <p class="card-text"><strong>Band:</strong> {{ $album->band_name }}</p>
                            <p class="card-text"><strong>Release Date:</strong> {{ date('d-m-Y', strtotime($album->release_date)) }}</p>
                        </div>

                        {{-- Footer do card apenas com botões de edição/apagamento para usuários autenticados/admin --}}
                        <div class="card-footer d-flex justify-content-between">
                            <div class="d-flex gap-1">
                                @auth
                                    <a href="{{ route('albums.edit', $album->id) }}" class="btn btn-dark btn-sm">Edit</a>
                                @endauth
                            </div>
                            <div>
                                @auth
                                    @if(auth()->user()->role === 'admin')
                                        <form action="{{ route('albums.destroy', $album->id) }}" method="POST" style="display:inline-block;">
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
        <p class="text-muted">No albums found.</p>
    @endif
</div>
@endsection
