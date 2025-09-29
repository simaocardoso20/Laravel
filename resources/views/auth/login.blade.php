@extends('layouts.fe_master')

@section('content')
<div class="d-flex justify-content-center py-5">
    <div class="login-card p-4">
        <h2 class="mb-4 text-center" style="color: #4d704d;">Login</h2>
        <form method="POST" action="{{ route('login') }}">
            @csrf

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

            {{-- Buttons --}}
            <div class="d-flex flex-column gap-2 mt-4">
                <button type="submit" class="btn btn-login w-100">Login</button>
                
                <a href="{{ route('password.request') }}" class="btn btn-link text-center p-1">
                    Forgot Your Password?
                </a>
                
                <div class="text-center mt-2">
                    <span class="text-muted small">Don't have an account?</span>
                    <a href="{{ route('register') }}" class="text-decoration-none fw-semibold" style="color: #4d704d;">
                        Register here
                    </a>
                </div>
                
                <a href="{{ route('home_name') }}" class="btn btn-outline-secondary w-100 mt-2">Back to Homepage</a>
            </div>
        </form>
    </div>
</div>

<style>
/* Card de login */
.login-card {
    width: 100%;
    max-width: 400px;
    background-color: #ffffff;
    border-radius: 15px;
    box-shadow: 0 4px 15px rgba(0,0,0,0.2);
}

/* Labels com cor preta */
.login-card .form-label {
    color: #000000 !important;
    font-weight: 500;
}

/* Botão Login com preenchimento verde */
.btn-login {
    background-color: #4d704d;
    border-color: #4d704d;
    color: #ffffff;
    font-weight: 500;
    transition: all 0.3s ease;
}

.btn-login:hover {
    background-color: #3d5a3d;
    border-color: #3d5a3d;
    color: #ffffff;
}

/* Link Forgot Password */
.login-card .btn-link {
    color: #6c757d;
    text-decoration: none;
    font-size: 0.9rem;
}

.login-card .btn-link:hover {
    color: #4d704d;
    text-decoration: underline;
}

/* Botão Back outline */
.login-card .btn-outline-secondary {
    color: #6c757d;
    border-color: #6c757d;
}

.login-card .btn-outline-secondary:hover {
    background-color: #6c757d;
    color: #ffffff;
}

/* Inputs */
.login-card .form-control:focus {
    border-color: #4d704d;
    box-shadow: 0 0 0 0.2rem rgba(77, 112, 77, 0.25);
}
</style>
@endsection