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
    @stack('styles')
</head>
<body class="antialiased">
    <div class="sidebar shadow-lg">
        <div class="sidebar-header">
            <h4>Task Management</h4>
        </div> 
        
        <div class="sidebar-menu">
            <a href="{{ route('dashboard') }}" class="sidebar-item {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                <i class="fas fa-th-large"></i> <span>Dashboard</span>
            </a>
            
            <a href="{{ route('projects.index') }}" class="sidebar-item {{ request()->routeIs('projects.*') ? 'active' : '' }}">
                <i class="fas fa-project-diagram"></i> <span>Projects</span>
            </a>
            
            <a href="{{ route('chart.index') }}" class="sidebar-item {{ request()->routeIs('chart.index') ? 'active' : '' }}"> 
                <i class="fas fa-chart-bar"></i> <span>Analytics</span>
            </a>
            <a href="{{ route('calendar.index') }}" class="sidebar-item {{ request()->routeIs('calendar.index') ? 'active' : '' }}">
                <i class="fas fa-calendar"></i> <span>Calendar</span>
            </a>

            @if(Auth::user()->hasRole('admin') || Auth::user()->isManagerOfAnyProject())
            <a href="{{ route('monitoring.index') }}" class="sidebar-item {{ request()->routeIs('monitoring.index') ? 'active' : '' }}">
                <i class="fas fa-chart-line"></i> <span>Monitoring</span>
            </a>
            @endif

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
            <div class="d-flex align-items-center">
                <button class="btn btn-link text-secondary border-0 shadow-none d-lg-none me-2 p-0" id="sidebarToggle" style="font-size: 1.3rem;">
                    <i class="fas fa-bars"></i>
                </button>
                @if (isset($header))
                    <h5 class="mb-0 fw-bold">{{ $header }}</h5>
                @else
                    <h5 class="mb-0 fw-bold">System Online</h5>
                @endif
            </div>
            <div class="user-info d-flex align-items-center">
                @if(request()->routeIs('dashboard'))
                <!-- Global Search -->
                <div class="position-relative me-4 d-none d-lg-block">
                    <div class="input-group input-group-sm" style="width: 300px;">
                        <span class="input-group-text bg-transparent border-end-0" style="border-color: var(--border-bright);">
                            <i class="fas fa-search text-secondary"></i>
                        </span>
                        <input type="text" 
                            id="globalSearch" 
                            placeholder="Search tasks, projects or members..." 
                            class="form-control border-start-0 ps-0" 
                            style="border-color: var(--border-bright); background: rgba(15, 23, 42, 0.5) !important;">
                    </div>
                    
                    <div id="searchResults" class="position-absolute end-0 mt-2 shadow-lg rounded-3 hidden" 
                        style="width: 400px; background: var(--bg-card); border: 1px solid var(--border-bright); z-index: 1100; max-height: 500px; overflow-y: auto;">
                        <div class="p-3 border-bottom" style="border-color: var(--border-dim) !important;">
                            <h6 class="mb-0 fw-bold text-secondary small text-uppercase">Search Results</h6>
                        </div>
                        <div id="searchResultsContent">
                            <!-- Results will appear here -->
                        </div>
                    </div>
                </div>
                @endif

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
    <script>
        // Mobile sidebar toggle
        document.getElementById('sidebarToggle')?.addEventListener('click', function() {
            const sidebar = document.querySelector('.sidebar');
            const overlay = document.getElementById('sidebarOverlay');
            sidebar.classList.toggle('show');
            if (sidebar.classList.contains('show')) {
                if (!overlay) {
                    const ov = document.createElement('div');
                    ov.id = 'sidebarOverlay';
                    ov.style.cssText = 'position:fixed;top:0;left:0;width:100%;height:100%;background:rgba(0,0,0,0.5);z-index:999;';
                    ov.addEventListener('click', function() {
                        sidebar.classList.remove('show');
                        this.remove();
                    });
                    document.body.appendChild(ov);
                }
            } else {
                overlay?.remove();
            }
        });

        @if(request()->routeIs('dashboard'))
        // Global Search Logic
        const searchInput = document.getElementById('globalSearch');
        const searchResults = document.getElementById('searchResults');
        const searchResultsContent = document.getElementById('searchResultsContent');
        const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
        let debounceTimer;
        
        if (searchInput) {
            searchInput.addEventListener('input', function() {
                clearTimeout(debounceTimer);
                const query = this.value.trim();
                
                if (query.length < 2) {
                    searchResults.classList.add('hidden');
                    return;
                }

                // Show loading state
                searchResultsContent.innerHTML = '<div class="p-4 text-center text-secondary"><i class="fas fa-spinner fa-spin me-2"></i>Searching...</div>';
                searchResults.classList.remove('hidden');
                
                debounceTimer = setTimeout(() => {
                    fetch(`/api/search?q=${encodeURIComponent(query)}`, {
                        method: 'GET',
                        headers: {
                            'Accept': 'application/json',
                            'X-Requested-With': 'XMLHttpRequest',
                            'X-CSRF-TOKEN': csrfToken || ''
                        },
                        credentials: 'same-origin'
                    })
                    .then(response => {
                        if (!response.ok) {
                            return response.text().then(text => {
                                console.error('Search response error:', response.status, text.substring(0, 200));
                                throw new Error(`Search failed (${response.status})`);
                            });
                        }
                        return response.json();
                    })
                    .then(data => {
                        if (data.error) {
                            console.error('Search backend error:', data.error);
                        }
                        renderResults(data);
                        searchResults.classList.remove('hidden');
                    })
                    .catch(err => {
                        console.error('Search error:', err);
                        searchResultsContent.innerHTML = '<div class="p-4 text-center text-danger"><i class="fas fa-exclamation-triangle me-2"></i>Search error. Please try again.</div>';
                        searchResults.classList.remove('hidden');
                    });
                }, 300);
            });

            // ESC key to close
            searchInput.addEventListener('keydown', function(e) {
                if (e.key === 'Escape') {
                    searchResults.classList.add('hidden');
                    searchInput.blur();
                }
            });

            function renderResults(data) {
                let html = '';
                
                // Tasks section
                if (data.tasks && data.tasks.length > 0) {
                    html += `<div class="p-2 border-bottom" style="background: rgba(255,255,255,0.02); border-color: var(--border-dim) !important;">
                                <span class="text-secondary small fw-bold">📋 TASKS (${data.tasks.length})</span>
                            </div>`;
                    data.tasks.forEach(task => {
                        const projectName = task.project ? task.project.nama : 'Unknown Project';
                        html += `
                            <a href="/tasks/${task.id}" class="d-block p-3 text-decoration-none border-bottom search-result-item" style="border-color: var(--border-dim) !important;">
                                <div class="fw-semibold mb-1" style="color: var(--text-primary);">${escapeHtml(task.judul)}</div>
                                <div class="small text-secondary">${escapeHtml(projectName)} · ${escapeHtml(task.status || '')}</div>
                            </a>
                        `;
                    });
                }
                
                // Projects section
                if (data.projects && data.projects.length > 0) {
                    html += `<div class="p-2 border-bottom" style="background: rgba(255,255,255,0.02); border-color: var(--border-dim) !important;">
                                <span class="text-secondary small fw-bold">📁 PROJECTS (${data.projects.length})</span>
                            </div>`;
                    data.projects.forEach(project => {
                        html += `
                            <a href="/projects/${project.id}" class="d-block p-3 text-decoration-none border-bottom search-result-item" style="border-color: var(--border-dim) !important;">
                                <div class="fw-semibold mb-1" style="color: var(--text-primary);">${escapeHtml(project.nama)}</div>
                                <div class="small text-secondary">${escapeHtml(project.deskripsi?.substring(0, 60) || 'No description')}</div>
                            </a>
                        `;
                    });
                }
                
                // Members section
                if (data.members && data.members.length > 0) {
                    html += `<div class="p-2 border-bottom" style="background: rgba(255,255,255,0.02); border-color: var(--border-dim) !important;">
                                <span class="text-secondary small fw-bold">👤 MEMBERS (${data.members.length})</span>
                            </div>`;
                    data.members.forEach(member => {
                        html += `
                            <a href="/profile/${member.id}" class="d-block p-3 text-decoration-none border-bottom search-result-item" style="border-color: var(--border-dim) !important;">
                                <div class="fw-semibold mb-1" style="color: var(--text-primary);">${escapeHtml(member.name)}</div>
                                <div class="small text-secondary">${escapeHtml(member.email)}</div>
                            </a>
                        `;
                    });
                }
                
                const totalResults = (data.tasks?.length || 0) + (data.projects?.length || 0) + (data.members?.length || 0);
                if (totalResults === 0) {
                    html = `<div class="p-4 text-center text-secondary">
                                <i class="fas fa-search me-2"></i>No results found for "<strong>${escapeHtml(data.query)}</strong>"
                             </div>`;
                }
                
                searchResultsContent.innerHTML = html;
            }
            
            function escapeHtml(text) {
                if (!text) return '';
                const div = document.createElement('div');
                div.textContent = text;
                return div.innerHTML;
            }
            
            // Close dropdown when clicking outside
            document.addEventListener('click', function(e) {
                if (!searchInput.contains(e.target) && !searchResults.contains(e.target)) {
                    searchResults.classList.add('hidden');
                }
            });
        }
        @endif
    </script>
    <style>
        .hidden { display: none !important; }
        .search-result-item { transition: background 0.2s; }
        .search-result-item:hover { background: rgba(56, 189, 248, 0.08) !important; }
    </style>
    @push('scripts')
    <script>
    // Minta izin browser untuk notifikasi
    if ('Notification' in window) {
        if (Notification.permission !== 'granted' && Notification.permission !== 'denied') {
            Notification.requestPermission();
        }
    }

    // Cek deadline task saat halaman dimuat
// 🔥 PERBAIKAN: Tambahkan log untuk debugging
function checkDeadlines() {
    console.log('Checking deadlines...'); // Debug
    
    fetch('/api/deadline-reminders')
        .then(response => response.json())
        .then(data => {
            console.log('API Response:', data); // Debug: lihat response dari server
            
            if (data.notifications && data.notifications.length > 0) {
                console.log('Found notifications:', data.notifications.length); // Debug
                
                data.notifications.forEach(notif => {
                    console.log('Showing notification for task:', notif.task_id); // Debug
                    showNotification(notif.title, notif.body, notif.url);
                    
                    // Beritahu backend bahwa notifikasi sudah ditampilkan agar tidak muncul lagi
                    fetch('/api/deadline-reminders/mark-notified', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                            'Accept': 'application/json'
                        },
                        body: JSON.stringify({ task_id: notif.task_id, type: notif.type })
                    }).catch(err => console.error('Error marking notification:', err));
                });
            } else {
                console.log('No notifications found or already notified'); // Debug
            }
        })
        .catch(error => {
            console.error('Error fetching deadlines:', error);
        });
}

    function showNotification(title, body, url) {
        if (Notification.permission === 'granted') {
            const notification = new Notification(title, {
                body: body,
                icon: '/favicon.ico',
                badge: '/favicon.ico'
            });
            
            notification.onclick = function() {
                window.focus();
                window.location.href = url;
                notification.close();
            };
            
            // Tutup notifikasi setelah 10 detik
            setTimeout(() => notification.close(), 10000);
        }
    }
    
    // Jalankan saat halaman dimuat
    document.addEventListener('DOMContentLoaded', function() {
        checkDeadlines();
    });
</script>
@endpush

    @stack('scripts')
</body>
</html>