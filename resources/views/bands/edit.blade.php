@extends('layouts.fe_master')

@section('content')
<div class="d-flex justify-content-center mt-5">
    <div class="p-4" style="width: 100%; max-width: 450px; background-color: #2c2c2c; border-radius: 15px; box-shadow: 0 4px 15px rgba(0,0,0,0.5);">
        <h1 class="mb-4 text-white text-center">Edit Band</h1>
        <form action="{{ route('bands.update', $band->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            {{-- Band Name --}}
            <div class="mb-3">
                <label for="name" class="form-label text-white">Band Name</label>
                <input type="text" class="form-control form-control-sm" id="name" name="name"
                       value="{{ $band->name }}" required>
            </div>

            {{-- Photo --}}
            <div class="mb-3">
                <label for="photo" class="form-label text-white">Photo</label>

                {{-- Mostrar imagem atual --}}
                @if ($band->photo)
                    <div class="mb-2 text-center">
                        <img src="{{ asset($band->photo) }}" alt="{{ $band->name }}" style="max-width:150px; border-radius:8px;">
                    </div>
                @endif

                {{-- Input file customizado --}}
                <div class="input-group" style="background-color:white; padding:2px; border-radius:4px;">
                    <input type="file" class="form-control d-none" id="photo" name="photo"
                           onchange="document.getElementById('file-name').textContent = this.files[0]?.name || ''">
                    <button type="button" class="btn btn-secondary" style="background-color:white; color:black;"
                            onclick="document.getElementById('photo').click()">
                        Choose File
                    </button>
                    <span id="file-name" class="ms-2"></span>
                </div>
            </div>

            {{-- Botões --}}
            <div class="d-flex gap-2 justify-content-center mt-3">
                <button type="submit" class="btn btn-primary">Update Band</button>
                <a href="{{ route('bands.index') }}" class="btn btn-secondary">Back to Bands</a>
            </div>
        </form>
    </div>
</div>
@endsection
