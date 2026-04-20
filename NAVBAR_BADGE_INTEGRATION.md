# 📌 INTEGRASI BADGE NOTIFIKASI KE NAVBAR/HEADER

## Contoh 1: Tambah Badge di Navbar (Blade Component)

### File: `resources/views/components/notification-badge.blade.php`

```blade
@php
    $unreadDeadlineCount = \App\Models\Notification::where('user_id', Auth::id())
        ->whereIn('type', ['task_deadline_h0', 'task_deadline_h1'])
        ->where('is_read', false)
        ->count();
@endphp

<a href="{{ route('notifications.deadline') }}" 
   class="relative inline-block text-gray-700 hover:text-gray-900 transition"
   title="Notifikasi Deadline Task">
   
   📬 Deadline
   
   @if($unreadDeadlineCount > 0)
       <span class="absolute -top-2 -right-2 inline-flex items-center justify-center px-2 py-1 text-xs font-bold leading-none text-white transform translate-x-1/2 -translate-y-1/2 bg-red-600 rounded-full animate-pulse">
           {{ $unreadDeadlineCount }}
       </span>
   @endif
</a>
```

### Gunakan di `resources/views/layouts/app.blade.php`

```blade
<!-- Di navbar/header -->
<nav class="bg-white shadow">
    <div class="container mx-auto px-4 py-3 flex items-center justify-between">
        <!-- Logo -->
        <a href="/" class="font-bold text-xl">Task Manager</a>
        
        <!-- Navigation -->
        <div class="flex items-center gap-6">
            {{-- Notifikasi Deadline Badge --}}
            <x-notification-badge />
            
            {{-- Other navigation items --}}
            <a href="{{ route('projects.index') }}">Projects</a>
            <a href="{{ route('tasks.index') }}">Tasks</a>
            
            <!-- User Dropdown -->
            <div class="dropdown">
                <button>{{ Auth::user()->name }}</button>
            </div>
        </div>
    </div>
</nav>
```

---

## Contoh 2: Display Count dengan AJAX (Real-time Update)

### File: `resources/views/components/deadline-badge-ajax.blade.php`

```blade
<a href="{{ route('notifications.deadline') }}" 
   class="relative inline-block text-gray-700 hover:text-gray-900 transition"
   title="Notifikasi Deadline Task"
   id="deadline-badge">
   
   📬 Deadline
   
   <span id="deadline-count" 
         class="absolute -top-2 -right-2 inline-flex items-center justify-center px-2 py-1 text-xs font-bold leading-none text-white transform translate-x-1/2 -translate-y-1/2 bg-red-600 rounded-full animate-pulse"
         style="display: none;">
       <span id="deadline-number">0</span>
   </span>
</a>

<script>
    // Update badge count setiap 5 menit
    function updateDeadlineCount() {
        fetch('/notifications/deadline/unread-count', {
            headers: {
                'Accept': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            }
        })
        .then(response => response.json())
        .then(data => {
            const countElement = document.getElementById('deadline-count');
            const numberElement = document.getElementById('deadline-number');
            
            if (data.unread_count > 0) {
                numberElement.textContent = data.unread_count;
                countElement.style.display = 'flex';
            } else {
                countElement.style.display = 'none';
            }
        })
        .catch(error => console.error('Error:', error));
    }

    // Initial load
    updateDeadlineCount();

    // Update setiap 5 menit (300000 milliseconds)
    setInterval(updateDeadlineCount, 300000);

    // Optionally: Update saat page dimuat ulang
    window.addEventListener('focus', updateDeadlineCount);
</script>
```

---

## Contoh 3: Dropdown Menu dengan Preview Notifikasi

### File: `resources/views/components/notification-dropdown.blade.php`

```blade
<div class="relative" id="notification-dropdown">
    <button id="notification-toggle"
            class="relative inline-block text-gray-700 hover:text-gray-900 transition px-3 py-2"
            title="Notifikasi Deadline Task">
        📬
        <span id="deadline-badge-count" 
              class="absolute -top-1 -right-1 inline-flex items-center justify-center w-5 h-5 text-xs font-bold text-white bg-red-600 rounded-full"
              style="display: none;">
        </span>
    </button>

    <!-- Dropdown Menu (Hidden by default) -->
    <div id="notification-menu" 
         class="hidden absolute right-0 mt-2 w-80 bg-white rounded-lg shadow-xl z-50 max-h-96 overflow-y-auto">
        
        <!-- Loading state -->
        <div id="loading-state" class="p-4 text-center text-gray-500">
            ⏳ Loading notifications...
        </div>
        
        <!-- Notifications list -->
        <div id="notifications-list" style="display: none;"></div>
        
        <!-- Empty state -->
        <div id="empty-state" style="display: none;" class="p-4 text-center text-gray-500">
            ✅ Tidak ada notifikasi deadline
        </div>
        
        <!-- View all button -->
        <a href="{{ route('notifications.deadline') }}" 
           class="block w-full text-center px-4 py-2 border-t bg-blue-50 hover:bg-blue-100 text-blue-600 font-semibold transition">
            👁️ Lihat Semua Notifikasi
        </a>
    </div>
</div>

<script>
    const toggleButton = document.getElementById('notification-toggle');
    const menu = document.getElementById('notification-menu');
    const notificationsList = document.getElementById('notifications-list');
    const loadingState = document.getElementById('loading-state');
    const emptyState = document.getElementById('empty-state');
    const badgeCount = document.getElementById('deadline-badge-count');

    // Toggle dropdown visibility
    toggleButton.addEventListener('click', function(e) {
        e.stopPropagation();
        menu.classList.toggle('hidden');
        
        if (!menu.classList.contains('hidden')) {
            loadNotifications();
        }
    });

    // Close dropdown when clicking outside
    document.addEventListener('click', function(e) {
        if (!e.target.closest('#notification-dropdown')) {
            menu.classList.add('hidden');
        }
    });

    // Load notifications
    function loadNotifications() {
        loadingState.style.display = 'block';
        notificationsList.style.display = 'none';
        emptyState.style.display = 'none';

        // Assuming API endpoint exists
        fetch('/api/deadline-notifications/recent?limit=5', {
            headers: {
                'Accept': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            }
        })
        .then(response => response.json())
        .then(data => {
            loadingState.style.display = 'none';

            if (data.notifications && data.notifications.length > 0) {
                notificationsList.innerHTML = data.notifications.map(notif => `
                    <a href="${notif.action_url}" 
                       class="block px-4 py-3 border-b hover:bg-gray-50 transition">
                        <div class="flex items-start justify-between">
                            <div class="flex-1">
                                <p class="font-semibold text-sm text-gray-900">${notif.title}</p>
                                <p class="text-xs text-gray-600 mt-1">${notif.message}</p>
                                <p class="text-xs text-gray-400 mt-2">📅 ${new Date(notif.created_at).toLocaleDateString()}</p>
                            </div>
                            ${!notif.is_read ? '<span class="w-2 h-2 bg-red-600 rounded-full flex-shrink-0 mt-1.5 ml-2"></span>' : ''}
                        </div>
                    </a>
                `).join('');
                notificationsList.style.display = 'block';
            } else {
                emptyState.style.display = 'block';
            }

            // Update badge count
            updateBadgeCount();
        })
        .catch(error => {
            console.error('Error:', error);
            loadingState.innerHTML = '❌ Error loading notifications';
        });
    }

    // Update badge count
    function updateBadgeCount() {
        fetch('/notifications/deadline/unread-count', {
            headers: {
                'Accept': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.unread_count > 0) {
                badgeCount.textContent = data.unread_count;
                badgeCount.style.display = 'flex';
            } else {
                badgeCount.style.display = 'none';
            }
        });
    }

    // Initial badge update
    updateBadgeCount();

    // Update badge every 1 minute
    setInterval(updateBadgeCount, 60000);
</script>

<style>
    #notification-menu {
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
    }

    .animate-pulse {
        animation: pulse 2s cubic-bezier(0.4, 0, 0.6, 1) infinite;
    }

    @keyframes pulse {
        0%, 100% {
            opacity: 1;
        }
        50% {
            opacity: .5;
        }
    }
</style>
```

---

## Contoh 4: Add API Endpoint untuk Recent Notifications (Optional)

### File: `routes/api.php`

```php
Route::middleware('auth:sanctum')->group(function () {
    // Get recent deadline notifications
    Route::get('/deadline-notifications/recent', function (Request $request) {
        $limit = $request->query('limit', 5);
        
        $notifications = \App\Models\Notification::where('user_id', Auth::id())
            ->whereIn('type', ['task_deadline_h0', 'task_deadline_h1'])
            ->orderBy('created_at', 'desc')
            ->limit($limit)
            ->get();

        return response()->json(['notifications' => $notifications]);
    });
});
```

---

## Contoh 5: Update Task Deadline dari Admin Panel

Ketika admin/user mengupdate deadline task, automatic listeners akan membuat notifikasi.

### File: `resources/views/tasks/edit.blade.php`

```blade
@extends('layouts.app')

@section('content')
<form action="{{ route('tasks.update', $task) }}" method="POST">
    @csrf
    @method('PUT')

    <!-- Form fields -->
    <div class="form-group">
        <label for="deadline">Deadline</label>
        <input type="date" 
               name="deadline" 
               id="deadline"
               value="{{ $task->deadline?->format('Y-m-d') }}"
               class="form-control">
        <small class="form-text text-muted">
            ℹ️ Mengubah deadline akan membuat notifikasi otomatis untuk assignees
        </small>
    </div>

    <button type="submit" class="btn btn-primary">Update Task</button>
</form>
@endsection
```

Ketika form di-submit, Event `TaskUpdated` akan di-trigger dan Listener akan membuat notifikasi otomatis.

---

## Setup Instructions

### 1. Tambah Resource Route untuk Components
Jika menggunakan Blade Components (Laravel 8+):

```php
// Di AppServiceProvider atau component discovery automatic
// Components akan otomatis di-register dari resources/views/components
```

### 2. Gunakan di Navbar
Di file `resources/views/layouts/app.blade.php`:

```blade
<!-- Option 1: Simple Badge -->
<x-notification-badge />

<!-- Option 2: AJAX Real-time Badge -->
<x-deadline-badge-ajax />

<!-- Option 3: Dropdown with Preview -->
<x-notification-dropdown />
```

### 3. Pastikan CSRF Token tersedia
Di master layout `resources/views/layouts/app.blade.php`:

```blade
<head>
    ...
    <meta name="csrf-token" content="{{ csrf_token() }}">
</head>
```

---

## Testing Badge Integration

```bash
# 1. Login ke aplikasi
# 2. Buat task dengan deadline besok
# 3. Jalankan command
php artisan send:deadline-reminders

# 4. Refresh page
# 5. Badge harus menampilkan jumlah notifikasi yang belum dibaca

# 6. Klik badge untuk buka notification page atau dropdown
# 7. Verifikasi notifikasi ditampilkan dengan benar
```

---

## Customization Options

### Ubah Icon Badge
```blade
<!-- Ganti icon -->
📬  <!-- Dari: -->
🔔  <!-- Ke: Mail Bell -->
⚠️   <!-- Atau: Warning -->
```

### Ubah Warna Badge
```blade
<!-- Default: bg-red-600 -->
<span class="... bg-red-600 ...">

<!-- Ubah ke: -->
<span class="... bg-orange-600 ...">  <!-- Orange -->
<span class="... bg-yellow-600 ..."> <!-- Yellow -->
<span class="... bg-blue-600 ...">   <!-- Blue -->
```

### Ubah Position Badge
```blade
<!-- Default: top-right -->
class="absolute -top-2 -right-2"

<!-- Top-left -->
class="absolute -top-2 -left-2"

<!-- Bottom-right -->
class="absolute -bottom-2 -right-2"
```

---

## Performance Tips

1. **Cache Unread Count**: Gunakan Redis untuk cache unread count
2. **Lazy Load Dropdown**: Load notifikasi hanya saat dropdown dibuka
3. **Pagination**: Tampilkan hanya 5-10 notifikasi terbaru di dropdown
4. **Update Interval**: Jangan update badge terlalu sering, cukup 5 menit sekali

---

Sekarang navbar akan menampilkan badge notifikasi deadline yang dinamis! 🎉
