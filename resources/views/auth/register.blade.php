<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register | ToDo List Premium</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/custom.css') }}">
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background-color: var(--bg-main);
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--text-primary);
        }
    </style>
</head>
<body>
    <div class="login-card">
        <div class="login-header text-center mb-5">
            <h2 class="fw-bold mb-2">Initialize Account</h2>
            <p class="text-secondary small">Request access credentials</p>
        </div>

        @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('register') }}">
            @csrf
            
            <div class="mb-3">
                <label class="form-label font-semibold">Full Name</label>
                <input type="text" name="name" class="form-control form-control-premium" value="{{ old('name') }}" placeholder="John Doe" required autofocus>
            </div>

            <div class="mb-3">
                <label class="form-label font-semibold">Email Address</label>
                <input type="email" name="email" class="form-control form-control-premium" value="{{ old('email') }}" placeholder="name@company.com" required>
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label font-semibold">Password</label>
                    <input type="password" name="password" class="form-control form-control-premium" placeholder="••••••••" required autocomplete="new-password">
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label font-semibold">Confirm Password</label>
                    <input type="password" name="password_confirmation" class="form-control form-control-premium" placeholder="••••••••" required autocomplete="new-password">
                </div>
            </div>

            <button type="submit" class="btn btn-premium mt-2">Create Account</button>
        </form>

        <div class="mt-4 text-center">
            <p class="text-muted">Already have an account? <a href="{{ route('login') }}" class="text-decoration-none">Sign In</a></p>
        </div>
    </div>
</body>
</html>
