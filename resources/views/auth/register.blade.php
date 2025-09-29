@extends('layouts.fe_master')

@section('content')
<div class="d-flex justify-content-center mt-5">
    <div class="register-card p-4">
        <h2 class="mb-4 text-center" style="color: #4d704d;">Register</h2>
        <form method="POST" action="{{ route('register') }}">
            @csrf

            {{-- Name --}}
            <div class="mb-3">
                <label for="name" class="form-label">Name</label>
                <input type="text" class="form-control form-control-sm" id="name" name="name" value="{{ old('name') }}" required>
                @error('name')
                    <div class="text-danger small">{{ $message }}</div>
                @enderror
            </div>

            {{-- Email --}}
            <div class="mb-3">
                <label for="email" class="form-label">Email address</label>
                <input type="email" class="form-control form-control-sm" id="email" name="email" value="{{ old('email') }}" required>
                @error('email')
                    <div class="text-danger small">{{ $message }}</div>
                @enderror
            </div>

            {{-- Password --}}
            <div class="mb-3">
                <label for="password" class="form-label">Password</label>
                <input type="password" class="form-control form-control-sm" id="password" name="password" required>
                @error('password')
                    <div class="text-danger small">{{ $message }}</div>
                @enderror
            </div>

            {{-- Confirm Password --}}
            <div class="mb-3">
                <label for="password_confirmation" class="form-label">Confirm Password</label>
                <input type="password" class="form-control form-control-sm" id="password_confirmation" name="password_confirmation" required>
            </div>

            <input type="hidden" name="role" value="user">

            {{-- Buttons --}}
            <div class="d-flex flex-column gap-2 mt-3">
                <button type="submit" class="btn btn-register w-100">Register</button>
              
                <a href="{{ route('home_name') }}" class="btn btn-outline-secondary w-100">Back to Homepage</a>
            </div>
        </form>
    </div>
</div>

<style>
/* Card de registro */
.register-card {
    width: 100%;
    max-width: 400px;
    background-color: #ffffff;
    border-radius: 15px;
    box-shadow: 0 4px 15px rgba(0,0,0,0.2);
}

/* Labels com cor preta */
.register-card .form-label {
    color: #000000 !important;
    font-weight: 500;
}

/* Botão Register com preenchimento verde */
.btn-register {
    background-color: #4d704d;
    border-color: #4d704d;
    color: #ffffff;
    font-weight: 500;
    transition: all 0.3s ease;
}

.btn-register:hover {
    background-color: #3d5a3d;
    border-color: #3d5a3d;
    color: #ffffff;
}

/* Botão Back outline */
.register-card .btn-outline-secondary {
    color: #6c757d;
    border-color: #6c757d;
}

.register-card .btn-outline-secondary:hover {
    background-color: #6c757d;
    color: #ffffff;
}
</style>
@endsection