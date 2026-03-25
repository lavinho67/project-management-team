<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>TODOLIST | Premium Access</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/custom.css') }}">
    <style>
        body {
            background-color: var(--bg-main);
            color: var(--text-primary);
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
    </style>
</head>
<body class="antialiased">
    <div class="text-center">
        <h1 class="fw-bold mb-4" style="color: var(--accent-primary); letter-spacing: 4px;">TODOLIST</h1>
        <p class="text-secondary mb-5">Command Center Initialization</p>
        
        <div class="d-flex justify-content-center gap-3">
            @auth
                <a href="{{ url('/dashboard') }}" class="btn btn-premium px-5" style="width: auto;">DASHBOARD</a>
            @else
                <a href="{{ route('login') }}" class="btn btn-premium px-5" style="width: auto;">ENTER SYSTEM</a>
                
                @if (Route::has('register'))
                    <a href="{{ route('register') }}" class="btn btn-outline-primary px-5">INITIALIZE ACCOUNT</a>
                @endif
            @endauth
        </div>
    </div>
</body>
</html>
