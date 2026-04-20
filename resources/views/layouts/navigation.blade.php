<nav x-data="{ open: false }" class="bg-white border-b border-gray-100">
    <!-- Primary Navigation Menu -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
            <div class="flex">
                <!-- Logo -->
                <div class="shrink-0 flex items-center">
                    <a href="{{ route('dashboard') }}">
                        <x-application-logo class="block h-9 w-auto fill-current text-gray-800" />
                    </a>
                </div>

                <!-- Navigation Links -->
                <div class="hidden space-x-8 sm:-my-px sm:ml-10 sm:flex">
                    <x-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')">
                        {{ __('Dashboard') }}
                    </x-nav-link>

                    <x-nav-link :href="route('projects.index')" :active="request()->routeIs('projects.*')"> {{ __('Projects') }}
                    </x-nav-link>

                    <x-nav-link :href="route('chart.index')" :active="request()->routeIs('chart.index')">
                    {{ __('Analytics') }}
                    </x-nav-link>

                    <x-nav-link :href="route('calendar.index')" :active="request()->routeIs('calendar.index')">
                    {{ __('Calendar') }}
                    </x-nav-link>

                    @if(auth()->user()->hasRole('admin') || auth()->user()->projects()->wherePivot('role', 'manager')->exists())
                    <x-nav-link :href="route('monitoring.index')" :active="request()->routeIs('monitoring.index')">
                        {{ __('Monitoring') }}
                    </x-nav-link>
                    @endif
                </div>
            </div>

            @auth 
                <x-notification-bell />
            @endauth

            <!-- Settings Dropdown -->
            <div class="hidden sm:flex sm:items-center sm:ml-6">
                <!-- Global Search -->
                @if(request()->routeIs('dashboard'))
                <div class="relative mr-4">
                    <input type="text" 
                        id="globalSearch" 
                        placeholder="Search tasks, projects or members..." 
                        class="rounded-lg py-1.5 px-4 w-64 text-sm border border-gray-300 focus:outline-none focus:ring-2 focus:ring-blue-500">
                    
                    <div id="searchResults" class="absolute right-0 mt-2 w-96 bg-white rounded-lg shadow-xl z-50 hidden">
                        <div class="p-3 border-b">
                            <h6 class="font-semibold text-gray-700">Search Results</h6>
                        </div>
                        <div id="searchResultsContent" class="max-h-96 overflow-y-auto">
                            <!-- Results will appear here -->
                        </div>
                    </div>
                </div>
                @endif
                <x-dropdown align="right" width="48">
                    <x-slot name="trigger">
                        <button class="inline-flex items-center px-3 py-2 border border-transparent text-sm leading-4 font-medium rounded-md text-gray-500 bg-white hover:text-gray-700 focus:outline-none transition ease-in-out duration-150">
                            <div>{{ Auth::user()->name }}</div>

                            <div class="ml-1">
                                <svg class="fill-current h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                                </svg>
                            </div>
                        </button>
                    </x-slot>

                    <x-slot name="content">
                        <x-dropdown-link :href="route('profile.edit')">
                            {{ __('Profile') }}
                        </x-dropdown-link>

                        <!-- Authentication -->
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf

                            <x-dropdown-link :href="route('logout')"
                                    onclick="confirmLogout(event)">
                                {{ __('Log Out') }}
                            </x-dropdown-link>
                        </form>
                    </x-slot>
                </x-dropdown>
            </div>

            <!-- Hamburger -->
            <div class="-mr-2 flex items-center sm:hidden">
                <button @click="open = ! open" class="inline-flex items-center justify-center p-2 rounded-md text-gray-400 hover:text-gray-500 hover:bg-gray-100 focus:outline-none focus:bg-gray-100 focus:text-gray-500 transition duration-150 ease-in-out">
                    <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path :class="{'hidden': open, 'inline-flex': ! open }" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        <path :class="{'hidden': ! open, 'inline-flex': open }" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <!-- Responsive Navigation Menu -->
    <div :class="{'block': open, 'hidden': ! open}" class="hidden sm:hidden">
        <div class="pt-2 pb-3 space-y-1">
            <x-responsive-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')">
                {{ __('Dashboard') }}
            </x-responsive-nav-link>

            <x-responsive-nav-link :href="route('projects.index')" :active="request()->routeIs('projects.*')">
                {{ __('Projects') }}
            </x-responsive-nav-link>

            <x-responsive-nav-link :href="route('chart.index')" :active="request()->routeIs('chart.index')">
                {{ __('Analytics') }}
            </x-responsive-nav-link>
        </div>

        <!-- Responsive Settings Options -->
        <div class="pt-4 pb-1 border-t border-gray-200">
            <div class="px-4">
                <div class="font-medium text-base text-gray-800">{{ Auth::user()->name }}</div>
                <div class="font-medium text-sm text-gray-500">{{ Auth::user()->email }}</div>
            </div>

            <div class="mt-3 space-y-1">
                <x-responsive-nav-link :href="route('profile.edit')">
                    {{ __('Profile') }}
                </x-responsive-nav-link>

                <!-- Authentication -->
                <form method="POST" action="{{ route('logout') }}">
                    @csrf

                    <x-responsive-nav-link :href="route('logout')"
                            onclick="confirmLogout(event)">
                        {{ __('Log Out') }}
                    </x-responsive-nav-link>
                </form>
            </div>
        </div>
    </div>
</nav>

@if(request()->routeIs('dashboard'))
@push('scripts')
<script>
    const searchInput = document.getElementById('globalSearch');
    const searchResults = document.getElementById('searchResults');
    const searchResultsContent = document.getElementById('searchResultsContent');
    let debounceTimer;
    
    searchInput.addEventListener('input', function() {
        clearTimeout(debounceTimer);
        const query = this.value.trim();
        
        if (query.length < 2) {
            searchResults.classList.add('hidden');
            return;
        }
        
        debounceTimer = setTimeout(() => {
            fetch(`/api/search?q=${encodeURIComponent(query)}`)
                .then(response => response.json())
                .then(data => {
                    renderResults(data);
                    searchResults.classList.remove('hidden');
                });
        }, 300);
    });
    
    function renderResults(data) {
        let html = '';
        
        // Tasks section
        if (data.tasks.length > 0) {
            html += `<div class="p-2 bg-gray-50">
                        <span class="text-xs font-semibold text-gray-500">TASKS (${data.tasks.length})</span>
                    </div>`;
            data.tasks.forEach(task => {
                html += `
                    <a href="/tasks/${task.id}" class="block p-3 hover:bg-gray-100 border-b">
                        <div class="font-medium text-sm">📋 ${escapeHtml(task.judul)}</div>
                        <div class="text-xs text-gray-500">Project: ${task.project_id}</div>
                    </a>
                `;
            });
        }
        
        // Projects section
        if (data.projects.length > 0) {
            html += `<div class="p-2 bg-gray-50">
                        <span class="text-xs font-semibold text-gray-500">PROJECTS (${data.projects.length})</span>
                    </div>`;
            data.projects.forEach(project => {
                html += `
                    <a href="/projects/${project.id}" class="block p-3 hover:bg-gray-100 border-b">
                        <div class="font-medium text-sm">📁 ${escapeHtml(project.nama)}</div>
                        <div class="text-xs text-gray-500">${escapeHtml(project.deskripsi?.substring(0, 50) || 'No description')}</div>
                    </a>
                `;
            });
        }
        
        // Members section
        if (data.members.length > 0) {
            html += `<div class="p-2 bg-gray-50">
                        <span class="text-xs font-semibold text-gray-500">MEMBERS (${data.members.length})</span>
                    </div>`;
            data.members.forEach(member => {
                html += `
                    <a href="/profile/${member.id}" class="block p-3 hover:bg-gray-100 border-b">
                        <div class="font-medium text-sm">👤 ${escapeHtml(member.name)}</div>
                        <div class="text-xs text-gray-500">${escapeHtml(member.email)}</div>
                    </a>
                `;
            });
        }
        
        if (data.tasks.length === 0 && data.projects.length === 0 && data.members.length === 0) {
            html = `<div class="p-4 text-center text-gray-500">No results found for "${escapeHtml(data.query)}"</div>`;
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
</script>
@endpush
@endif