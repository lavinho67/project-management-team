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
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />

    <!-- Tailwind & Alpine Setup -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Inter', 'sans-serif'],
                        serif: ['Inter', 'sans-serif'],
                    },
                    colors: {
                        editorial: {
                            bg: '#FAFAF8',
                            card: '#FFFFFF',
                            border: '#E8E4DC',
                            primary: '#1a1a18',
                            secondary: '#6b6860',
                            accent: '#9a957e'
                        }
                    }
                }
            }
        }
    </script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    @stack('styles')

    <style>
        /* Base overrides to prevent select2/sweetalert clashes with tailwind */
        [x-cloak] {
            display: none !important;
        }

        .select2-container--default .select2-selection--single {
            border: 1px solid #E8E4DC !important;
            border-radius: 0.125rem !important;
            height: 42px !important;
            display: flex !important;
            align-items: center !important;
            box-shadow: none !important;
        }
    </style>
</head>

<body class="antialiased bg-[#FAFAF8] text-[#1a1a18] font-sans font-light h-screen flex overflow-hidden"
    x-data="{ sidebarOpen: false }">

    <!-- Mobile Sidebar Overlay -->
    <div x-show="sidebarOpen" x-transition.opacity class="fixed inset-0 bg-black bg-opacity-50 z-40 lg:hidden"
        @click="sidebarOpen = false" x-cloak></div>

    <!-- Sidebar -->
    <nav :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'"
        class="fixed inset-y-0 left-0 z-50 w-64 bg-[#FAFAF8] border-r border-[#E8E4DC] transform transition-transform duration-300 lg:translate-x-0 lg:static lg:flex-shrink-0 flex flex-col pt-8">
        <div class="px-8 pb-8 flex items-center justify-between">
            <div>
                <h4 class="font-serif font-bold text-xl text-[#1a1a18]">Task Management</h4>
                <!-- <div class="text-[10px] uppercase tracking-widest text-[#9a957e]">Editorial Design</div> -->
            </div>
            <!-- Close mobile sidebar -->
            <button @click="sidebarOpen = false" class="lg:hidden text-[#6b6860]">
                <i class="fas fa-times"></i>
            </button>
        </div>

        <div class="flex-1 px-4 space-y-1 overflow-y-auto">
            <a href="{{ route('dashboard') }}"
                class="flex items-center px-4 py-2.5 rounded-sm {{ request()->routeIs('dashboard') ? 'bg-[#1a1a18] text-[#FAFAF8] bg-opacity-5 font-semibold text-blue-600' : 'text-[#6b6860] hover:bg-[#E8E4DC] hover:bg-opacity-30' }}">
                <i class="fas fa-th-large w-5 text-center mr-3"></i> <span class="text-sm">Dashboard</span>
            </a>

            <a href="{{ route('projects.index') }}"
                class="flex items-center px-4 py-2.5 rounded-sm {{ request()->routeIs('projects.*') ? 'bg-[#1a1a18] text-[#FAFAF8] bg-opacity-5 font-semibold text-blue-600' : 'text-[#6b6860] hover:bg-[#E8E4DC] hover:bg-opacity-30' }}">
                <i class="fas fa-project-diagram w-5 text-center mr-3"></i> <span class="text-sm">Projects</span>
            </a>

            <a href="{{ route('chart.index') }}"
                class="flex items-center px-4 py-2.5 rounded-sm {{ request()->routeIs('chart.index') ? 'bg-[#1a1a18] text-[#FAFAF8] bg-opacity-5 font-semibold text-blue-600' : 'text-[#6b6860] hover:bg-[#E8E4DC] hover:bg-opacity-30' }}">
                <i class="fas fa-chart-bar w-5 text-center mr-3"></i> <span class="text-sm">Analytics</span>
            </a>

            <a href="{{ route('calendar.index') }}"
                class="flex items-center px-4 py-2.5 rounded-sm {{ request()->routeIs('calendar.index') ? 'bg-[#1a1a18] text-[#FAFAF8] bg-opacity-5 font-semibold text-blue-600' : 'text-[#6b6860] hover:bg-[#E8E4DC] hover:bg-opacity-30' }}">
                <i class="fas fa-calendar w-5 text-center mr-3"></i> <span class="text-sm">Calendar</span>
            </a>

            @if(Auth::user()->hasRole('admin') || Auth::user()->isManagerOfAnyProject())
                <a href="{{ route('overview.index') }}"
                    class="flex items-center px-4 py-2.5 rounded-sm {{ request()->routeIs('overview.index') ? 'bg-[#1a1a18] text-[#FAFAF8] bg-opacity-5 font-semibold text-blue-600' : 'text-[#6b6860] hover:bg-[#E8E4DC] hover:bg-opacity-30' }}">
                    <i class="fas fa-chart-line w-5 text-center mr-3"></i> <span class="text-sm">Overview</span>
                </a>
            @endif


        </div>

        <div class="p-4 border-t border-[#E8E4DC]">
            <div x-data="{ userMenuOpen: false }" class="relative">
                <button @click="userMenuOpen = !userMenuOpen" @click.away="userMenuOpen = false"
                    class="w-full flex items-center justify-between p-2 rounded-sm hover:bg-[#E8E4DC] hover:bg-opacity-30 transition focus:outline-none">
                    <div class="flex items-center gap-3 truncate">
                        <div
                            class="w-8 h-8 rounded-full flex items-center justify-center font-bold bg-[#1a1a18] text-[#FAFAF8] text-xs shadow-sm shrink-0">
                            {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                        </div>
                        <div class="text-left truncate">
                            <div class="text-sm font-medium text-[#1a1a18] leading-tight truncate">
                                {{ Auth::user()->name }}
                            </div>
                            <div class="text-[10px] text-[#6b6860] mt-0.5 truncate">{{ Auth::user()->email }}</div>
                        </div>
                    </div>
                    <i class="fas fa-chevron-up text-[10px] text-[#9a957e] transition-transform duration-200 shrink-0 ml-2"
                        :class="{ 'rotate-180': userMenuOpen }"></i>
                </button>

                <!-- Dropdown Menu -->
                <div x-show="userMenuOpen" x-transition:enter="transition ease-out duration-100"
                    x-transition:enter-start="transform opacity-0 scale-95 translate-y-2"
                    x-transition:enter-end="transform opacity-100 scale-100 translate-y-0"
                    x-transition:leave="transition ease-in duration-75"
                    x-transition:leave-start="transform opacity-100 scale-100 translate-y-0"
                    x-transition:leave-end="transform opacity-0 scale-95 translate-y-2"
                    class="absolute bottom-full left-0 w-full mb-2 bg-white border border-[#E8E4DC] rounded-sm shadow-lg overflow-hidden py-1 z-50"
                    x-cloak>

                    <a href="{{ route('profile.edit') }}"
                        class="block px-4 py-2 text-sm text-[#1a1a18] hover:bg-[#FAFAF8] flex items-center transition">
                        <i class="fas fa-user-circle w-5 text-center mr-3 text-[#6b6860]"></i> Profile
                    </a>

                    <form method="POST" action="{{ route('logout') }}" class="m-0">
                        @csrf
                        <a href="{{ route('logout') }}"
                            class="block px-4 py-2 text-sm text-red-600 hover:bg-red-50 flex items-center transition"
                            onclick="confirmLogout(event)">
                            <i class="fas fa-sign-out-alt w-5 text-center mr-3"></i> Logout
                        </a>
                    </form>
                </div>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <div class="flex-1 flex flex-col min-w-0 bg-[#FAFAF8] overflow-hidden">
        @if(request()->routeIs('dashboard'))
            <!-- Header -->
            <header class="h-16 flex items-center justify-between px-6 lg:px-10 border-b border-[#E8E4DC] bg-white">
                <div class="flex items-center">
                    <button @click="sidebarOpen = true" class="lg:hidden text-[#6b6860] mr-4 focus:outline-none">
                        <i class="fas fa-bars text-xl"></i>
                    </button>
                    @if (isset($header))
                        <h5 class="m-0 font-bold hidden lg:block">{{ $header }}</h5>
                    @endif
                </div>

                <div class="flex items-center gap-6">
                    <!-- Global Search -->
                    <div class="relative hidden lg:block z-50">
                        <div
                            class="flex items-center bg-[#FAFAF8] border border-[#E8E4DC] rounded-sm px-3 py-1.5 w-[300px]">
                            <i class="fas fa-search text-[#9a957e] mr-2"></i>
                            <input type="text" id="globalSearch" placeholder="Search tasks, projects..."
                                class="bg-[#FAFAF8] border-0 focus:ring-0 outline-none w-full text-sm placeholder-[#9a957e]">
                            <div class="text-[10px] text-[#9a957e] border border-[#E8E4DC] px-1 rounded ml-2">⌘K</div>
                        </div>

                        <div id="searchResults"
                            class="absolute right-0 mt-2 w-[400px] bg-white border border-[#E8E4DC] rounded shadow-lg hidden">
                            <div class="p-3 border-b border-[#E8E4DC]">
                                <h6 class="m-0 font-bold text-[#6b6860] text-xs uppercase tracking-widest">Search Results
                                </h6>
                            </div>
                            <div id="searchResultsContent" class="max-h-[70vh] overflow-y-auto">
                                <!-- Results here -->
                            </div>
                        </div>
                    </div>

                    <div class="text-[#6b6860] cursor-pointer hover:text-[#1a1a18] relative">
                        <x-notification-bell />
                    </div>

                    <!-- <i class="fas fa-question-circle text-[#6b6860] hover:text-[#1a1a18] cursor-pointer"></i> -->
                </div>
            </header>
        @else
            <!-- Mobile hamburger float button if header is removed on non-dashboard -> uncomment below if needed -->
            <div class="lg:hidden p-4 absolute top-0 left-0 z-40 bg-transparent">
                <button @click="sidebarOpen = true"
                    class="text-[#6b6860] focus:outline-none bg-white p-2 rounded shadow-sm border border-[#E8E4DC]">
                    <i class="fas fa-bars"></i> Menu
                </button>
            </div>
        @endif

        <!-- Dynamic Content -->
        <main class="flex-1 overflow-y-auto w-full">
            <div class="max-w-7xl mx-auto py-8 px-6 lg:px-10">
                {{ $slot ?? '' }}
                @yield('content')
            </div>
        </main>
    </div>

    <!-- Scripts -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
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
                confirmButtonColor: '#1a1a18',
                cancelButtonColor: '#E8E4DC',
                confirmButtonText: 'Ya, Logout!',
                cancelButtonText: '<span style="color:#1a1a18">Batal</span>'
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
                confirmButtonColor: '#e11d48',
                cancelButtonColor: '#6b6860',
                confirmButtonText: 'Ya, Lanjutkan!',
                cancelButtonText: 'Batal'
            });
        }
    </script>

    <script>
        @if(request()->routeIs('dashboard'))
            // Global Search Logic
            const searchInput = document.getElementById('globalSearch');
            const searchResults = document.getElementById('searchResults');
            const searchResultsContent = document.getElementById('searchResultsContent');
            const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
            let debounceTimer;

            if (searchInput) {
                searchInput.addEventListener('input', function () {
                    clearTimeout(debounceTimer);
                    const query = this.value.trim();

                    if (query.length < 2) {
                        searchResults.classList.add('hidden');
                        return;
                    }

                    searchResultsContent.innerHTML = '<div class="p-4 text-center text-[#6b6860]"><i class="fas fa-spinner fa-spin mr-2"></i>Searching...</div>';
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
                                if (!response.ok) throw new Error(`Search failed (${response.status})`);
                                return response.json();
                            })
                            .then(data => {
                                renderResults(data);
                                searchResults.classList.remove('hidden');
                            })
                            .catch(err => {
                                console.error('Search error:', err);
                                searchResultsContent.innerHTML = '<div class="p-4 text-center text-red-500"><i class="fas fa-exclamation-triangle mr-2"></i>Search error.</div>';
                                searchResults.classList.remove('hidden');
                            });
                    }, 300);
                });

                searchInput.addEventListener('keydown', function (e) {
                    if (e.key === 'Escape') {
                        searchResults.classList.add('hidden');
                        searchInput.blur();
                    }
                });

                function renderResults(data) {
                    let html = '';

                    if (data.tasks && data.tasks.length > 0) {
                        html += `<div class="bg-[#FAFAF8] border-b border-[#E8E4DC] p-2 text-[10px] uppercase tracking-widest text-[#9a957e] font-bold">📋 Tasks (${data.tasks.length})</div>`;
                        data.tasks.forEach(task => {
                            const projectName = task.project ? task.project.nama : 'Unknown Project';
                            html += `
                                    <a href="/tasks/${task.id}" class="block p-3 border-b border-[#E8E4DC] hover:bg-[#FAFAF8] transition text-sm">
                                        <div class="font-medium text-[#1a1a18] mb-1">${escapeHtml(task.judul)}</div>
                                        <div class="text-[#6b6860] text-xs">${escapeHtml(projectName)} &middot; ${escapeHtml(task.status || '')}</div>
                                    </a>
                                `;
                        });
                    }

                    if (data.projects && data.projects.length > 0) {
                        html += `<div class="bg-[#FAFAF8] border-b border-[#E8E4DC] p-2 text-[10px] uppercase tracking-widest text-[#9a957e] font-bold">📁 Projects (${data.projects.length})</div>`;
                        data.projects.forEach(project => {
                            html += `
                                    <a href="/projects/${project.id}" class="block p-3 border-b border-[#E8E4DC] hover:bg-[#FAFAF8] transition text-sm">
                                        <div class="font-medium text-[#1a1a18] mb-1">${escapeHtml(project.nama)}</div>
                                        <div class="text-[#6b6860] text-xs">${escapeHtml(project.deskripsi?.substring(0, 60) || 'No description')}</div>
                                    </a>
                                `;
                        });
                    }

                    const totalResults = (data.tasks?.length || 0) + (data.projects?.length || 0) + (data.members?.length || 0);
                    if (totalResults === 0) {
                        html = `<div class="p-4 text-center text-[#6b6860] text-sm">
                                    <i class="fas fa-search mr-2"></i>No results found for "<strong>${escapeHtml(data.query)}</strong>"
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

                document.addEventListener('click', function (e) {
                    if (!searchInput.contains(e.target) && !searchResults.contains(e.target)) {
                        searchResults.classList.add('hidden');
                    }
                });
            }
        @endif
    </script>

    @push('scripts')
        <script>
            if ('Notification' in window) {
                if (Notification.permission !== 'granted' && Notification.permission !== 'denied') {
                    Notification.requestPermission();
                }
            }

            function checkDeadlines() {
                fetch('/api/deadline-reminders')
                    .then(response => response.json())
                    .then(data => {
                        if (data.notifications && data.notifications.length > 0) {
                            data.notifications.forEach(notif => {
                                showNotification(notif.title, notif.body, notif.url);
                                fetch('/api/deadline-reminders/mark-notified', {
                                    method: 'POST',
                                    headers: {
                                        'Content-Type': 'application/json',
                                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                                        'Accept': 'application/json'
                                    },
                                    body: JSON.stringify({ task_id: notif.task_id, type: notif.type })
                                }).catch(err => console.error(err));
                            });
                        }
                    })
                    .catch(error => console.error(error));
            }

            function showNotification(title, body, url) {
                if (Notification.permission === 'granted') {
                    const notification = new Notification(title, {
                        body: body,
                        icon: '/favicon.ico',
                        badge: '/favicon.ico'
                    });

                    notification.onclick = function () {
                        window.focus();
                        window.location.href = url;
                        notification.close();
                    };

                    setTimeout(() => notification.close(), 10000);
                }
            }

            document.addEventListener('DOMContentLoaded', checkDeadlines);
        </script>
    @endpush

    @stack('scripts')
</body>

</html>