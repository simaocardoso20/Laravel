<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>CRM de Bandas de Música</title>

    <!-- CSS -->
    <link rel="stylesheet" href="{{ asset('assets/bootstrap.css') }}">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('css/auth-buttons.css') }}">
    <link rel="stylesheet" href="{{ asset('css/dashboard.css') }}">

    <!-- JS -->
    <script src="{{ asset('assets/bootstrap.js') }}" defer></script>

    <style>
        /* Garantir que a navbar fica no topo */
        body {
            margin: 0;
            padding: 0;
        }
        
        nav.navbar {
            position: relative;
            z-index: 1050 !important;
            width: 100%;
        }
        
        .main-content {
            position: relative;
            z-index: 1;
        }
    </style>
</head>

<body>
    <!-- Navbar -->
    @if (Route::has('login'))
        <nav class="navbar navbar-expand-lg navbar-light bg-light shadow-sm">
            <div class="container-fluid px-4 py-2">
                <a class="navbar-brand fw-bold fs-4" href="{{ route('home_name') }}">SOUNDSTACK</a>
                
                <div class="d-flex align-items-center gap-3">
                    @auth
                        <a href="{{ url('/dashboard') }}" class="btn btn-outline-primary btn-sm">
                            Dashboard
                        </a>
                        <form method="POST" action="{{ route('logout') }}" class="d-inline m-0">
                            @csrf
                            <button type="submit" class="btn btn-outline-danger btn-sm">Logout</button>
                        </form>
                    @else
                        <a href="{{ route('login') }}" class="btn btn-outline-primary btn-sm">
                            Log in
                        </a>

                        @if (Route::has('register'))
                            <a href="{{ route('register') }}" class="btn btn-primary btn-sm">
                                Register
                            </a>
                        @endif
                    @endauth
                </div>
            </div>
        </nav>
    @endif

    <!-- Conteúdo principal -->
    <div class="container main-content">
        @if (session('success'))
            <div class="alert alert-success mt-3">
                {{ session('success') }}
            </div>
        @endif

        @if (session('error'))
            <div class="alert alert-danger mt-3">
                {{ session('error') }}
            </div>
        @endif

        @yield('content')
    </div>

</body>

</html>