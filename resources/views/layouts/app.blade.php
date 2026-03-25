<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Laravel') }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <!-- Scripts -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <link href="https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.3.0/dist/select2-bootstrap-5-theme.min.css" rel="stylesheet" />
    <link rel="stylesheet" href="{{ asset('css/custom.css') }}">
    <!-- <link rel="stylesheet" href="{{ mix('css/app.css') }}"> -->
</head>
<body class="antialiased">
    <div class="sidebar shadow-lg">
        <div class="sidebar-header">
            <h4>TODOLIST</h4>
        </div> 
        
        <div class="sidebar-menu">
            <a href="{{ route('dashboard') }}" class="sidebar-item {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                <i class="fas fa-th-large"></i> <span>Dashboard</span>
            </a>
            
            <a href="{{ route('projects.index') }}" class="sidebar-item {{ request()->routeIs('projects.*') ? 'active' : '' }}">
                <i class="fas fa-project-diagram"></i> <span>Projects</span>
            </a>

            <a href="{{ route('profile.edit') }}" class="sidebar-item {{ request()->routeIs('profile.*') ? 'active' : '' }}">
                <i class="fas fa-user-circle"></i> <span>Profile</span>
            </a>

            <div style="position: absolute; bottom: 30px; width: 100%; padding: 0 0.75rem;">
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <a href="{{ route('logout') }}" 
                       class="sidebar-item text-danger border-0"
                       onclick="confirmLogout(event)">
                        <i class="fas fa-sign-out-alt"></i> <span>Logout</span>
                    </a>
                </form>
            </div>
        </div>
    </div>

    <div class="main-content">
        <!-- Page Heading -->
        <header class="mb-4 p-3 d-flex justify-content-between align-items-center border-bottom" style="border-color: var(--border-dim) !important;">
            <div>
                @if (isset($header))
                    <h5 class="mb-0 fw-bold">{{ $header }}</h5>
                @else
                    <h5 class="mb-0 fw-bold">System Online</h5>
                @endif
            </div>
            <div class="user-info d-flex align-items-center">
                <div class="me-3">
                    <x-notification-bell />
                </div>
                <span class="me-3 fw-semibold text-secondary d-none d-md-block">{{ Auth::user()->name }}</span>
                <div class="rounded-circle d-flex align-items-center justify-content-center fw-bold" 
                     style="width: 42px; height: 42px; background: rgba(56, 189, 248, 0.1); color: var(--accent-primary); border: 1px solid var(--accent-primary);">
                    {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                </div>
            </div>
        </header>

        <!-- Page Content -->
        <main>
            {{ $slot ?? '' }}
            @yield('content')
        </main>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <script>
        function confirmLogout(event) {
            event.preventDefault();
            const target = event.target.closest('a') || event.target.closest('button');
            const form = target.closest('form');
            
            Swal.fire({
                title: 'Apakah Anda yakin?',
                text: "Sesi Anda akan berakhir!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#38bdf8',
                cancelButtonColor: '#f87171',
                confirmButtonText: 'Ya, Logout!',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    form.submit();
                }
            });
        }

        function confirmDelete(event, text = "Data yang dihapus tidak dapat dikembalikan!") {
            event.preventDefault();
            const target = event.target.closest('a') || event.target.closest('button');
            const form = target.closest('form');
            
            askConfirm(text).then((result) => {
                if (result.isConfirmed) {
                    form.submit();
                }
            });
        }

        function askConfirm(text = "Apakah Anda yakin?") {
            return Swal.fire({
                title: 'Apakah Anda yakin?',
                text: text,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#f87171',
                cancelButtonColor: '#64748b',
                confirmButtonText: 'Ya, Lanjutkan!',
                cancelButtonText: 'Batal'
            });
        }
    </script>
    @stack('scripts')
</body>
</html>