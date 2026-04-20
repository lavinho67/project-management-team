# 📋 IMPLEMENTASI FITUR NOTIFIKASI DEADLINE TASK

## 🎯 Ringkasan Requirement

1. ✅ Sistem cek deadline setiap task secara otomatis
2. ✅ H-1 (besok): Notifikasi dengan indikator merah + pesan "Task [nama] akan deadline besok"
3. ✅ H-0 (hari ini): Notifikasi tambahan + pesan "Task [nama] deadline hari ini"
4. ✅ Multiple task: Setiap task punya notifikasi terpisah (bukan digabung)
5. ✅ Data dinamis dari database
6. ✅ Best practice Laravel dengan Eloquent, Controller, Blade
7. ✅ Efisien & scalable

---

## 🔄 FLOW LOGIKA

```
┌─────────────────────────────────────────────────────────────┐
│ Daily Artisan Command: send:deadline-reminders (0:00 AM)    │
└────────────────┬────────────────────────────────────────────┘
                 │
                 ▼
┌─────────────────────────────────────────────────────────────┐
│ 1. Query Tasks:                                             │
│    - deadline = TOMORROW (H-1)  ❌ notified_h1              │
│    - deadline = TODAY (H-0)     ❌ notified_h0              │
│    - status != 'completed'                                  │
│    - Load all assignees for each task                       │
└────────────────┬────────────────────────────────────────────┘
                 │
                 ▼
┌─────────────────────────────────────────────────────────────┐
│ 2. For Each Task:                                           │
│    - Get ALL assignees (users assigned to task)             │
│    - For EACH user, create separate notification            │
│      • Type: 'task_deadline_h1' or 'task_deadline_h0'       │
│      • Message: "Task [nama] akan deadline besok"           │
│      • Color Tag: 'red' for styling                         │
│      • Store: user_id, task_id, deadline, type              │
└────────────────┬────────────────────────────────────────────┘
                 │
                 ▼
┌─────────────────────────────────────────────────────────────┐
│ 3. Update Task Flags:                                       │
│    - notified_h1 = true (if deadline = tomorrow)            │
│    - notified_h0 = true (if deadline = today)               │
│    - Prevent duplicate notifications                        │
└────────────────┬────────────────────────────────────────────┘
                 │
                 ▼
┌─────────────────────────────────────────────────────────────┐
│ 4. On Notification Page:                                    │
│    - Fetch user's notifications (unread first)              │
│    - Filter by type: 'task_deadline_h0' or 'task_deadline_h1'
│    - Apply red styling based on is_read & color tag        │
│    - Show: [RED_BADGE] Task XYZ deadline hari ini/besok    │
│    - Link to task detail page                               │
└────────────────┬────────────────────────────────────────────┘
                 │
                 ▼
┌─────────────────────────────────────────────────────────────┐
│ 5. User Interactions:                                       │
│    - Mark as read → is_read = true                          │
│    - Delete notification → delete record                    │
│    - Click link → Go to task page                           │
└─────────────────────────────────────────────────────────────┘
```

---

## 📊 DATABASE SCHEMA

Tabel yang sudah ada ✅:
- `tasks`: id, judul, deadline, status, notified_h0, notified_h1, created_at
- `notifications`: user_id, type, title, message, is_read, data, created_at
- `task_user`: task_id, user_id (pivot table untuk assignees)

Tabel `notifications` field yang relevan:
```sql
- id (bigint, PK)
- user_id (bigint, FK) → Penerima notifikasi
- project_id (bigint, nullable)
- type (string) → 'task_deadline_h0', 'task_deadline_h1'
- title (string) → '⚠️ Task Deadline Today!' atau '📅 Task Deadline Tomorrow'
- message (string) → Deskripsi lengkap
- action_url (string, nullable) → Link ke task
- is_read (boolean, default: false)
- data (json, nullable) → { task_id, deadline, priority, assignees_count }
- created_at, updated_at
```

---

## 📝 ELOQUENT QUERIES

### Query 1: Tasks dengan deadline BESOK (H-1) yang belum dinotifikasi
```php
$tasksH1 = Task::with(['assignees', 'project'])
    ->whereDate('deadline', Carbon::tomorrow())
    ->where('notified_h1', false)
    ->where('status', '!=', 'completed')
    ->get();
```

### Query 2: Tasks dengan deadline HARI INI (H-0) yang belum dinotifikasi
```php
$tasksH0 = Task::with(['assignees', 'project'])
    ->whereDate('deadline', Carbon::today())
    ->where('notified_h0', false)
    ->where('status', '!=', 'completed')
    ->get();
```

### Query 3: Combine kedua query (untuk scheduler)
```php
$upcomingTasks = Task::with(['assignees', 'project'])
    ->where(function ($query) {
        $query->where(function ($q) {
            // H-1: deadline besok, belum notified_h1
            $q->whereDate('deadline', Carbon::tomorrow())
              ->where('notified_h1', false);
        })->orWhere(function ($q) {
            // H-0: deadline hari ini, belum notified_h0
            $q->whereDate('deadline', Carbon::today())
              ->where('notified_h0', false);
        });
    })
    ->where('status', '!=', 'completed')
    ->get();
```

### Query 4: Get notifications untuk user (di Notification page)
```php
$notifications = Notification::where('user_id', Auth::id())
    ->whereIn('type', ['task_deadline_h0', 'task_deadline_h1'])
    ->orderBy('created_at', 'desc')
    ->paginate(15);
```

### Query 5: Count unread deadline notifications
```php
$unreadDeadlineCount = Notification::where('user_id', Auth::id())
    ->whereIn('type', ['task_deadline_h0', 'task_deadline_h1'])
    ->where('is_read', false)
    ->count();
```

---

## 🎮 CONTROLLER IMPLEMENTATION

### Tambahan di `NotificationController`

```php
<?php

namespace App\Http\Controllers;

use App\Models\Notification;
use Illuminate\Support\Facades\Auth;

class NotificationController extends Controller
{
    /**
     * Get deadline notifications untuk notification page
     * Prioritaskan: H-0 (unread) > H-1 (unread) > H-0 (read) > H-1 (read)
     */
    public function getDeadlineNotifications()
    {
        $notifications = Notification::where('user_id', Auth::id())
            ->whereIn('type', ['task_deadline_h0', 'task_deadline_h1'])
            ->orderByRaw("CASE 
                WHEN type = 'task_deadline_h0' AND is_read = 0 THEN 0
                WHEN type = 'task_deadline_h1' AND is_read = 0 THEN 1
                WHEN type = 'task_deadline_h0' AND is_read = 1 THEN 2
                WHEN type = 'task_deadline_h1' AND is_read = 1 THEN 3
                END")
            ->orderBy('created_at', 'desc')
            ->paginate(15);

        return view('notifications.deadline', compact('notifications'));
    }

    /**
     * Get count unread deadline notifications (untuk badge)
     */
    public function getUnreadDeadlineCount()
    {
        $count = Notification::where('user_id', Auth::id())
            ->whereIn('type', ['task_deadline_h0', 'task_deadline_h1'])
            ->where('is_read', false)
            ->count();

        return response()->json(['unread_count' => $count]);
    }

    /**
     * Mark all deadline notifications as read
     */
    public function markAllDeadlineAsRead()
    {
        Notification::where('user_id', Auth::id())
            ->whereIn('type', ['task_deadline_h0', 'task_deadline_h1'])
            ->where('is_read', false)
            ->update(['is_read' => true]);

        return response()->json(['message' => 'All deadline notifications marked as read']);
    }
}
```

---

## ⚙️ ARTISAN COMMAND (Scheduler)

### File: `app/Console/Commands/SendDeadlineReminders.php`

```php
<?php

namespace App\Console\Commands;

use App\Models\Task;
use App\Models\Notification;
use Illuminate\Console\Command;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class SendDeadlineReminders extends Command
{
    protected $signature = 'send:deadline-reminders';
    protected $description = 'Send notifications untuk task dengan deadline H-1 dan H-0';

    public function handle()
    {
        $this->info('🔔 Starting deadline reminder notifications...');

        // Query tasks dengan deadline H-1 atau H-0
        $upcomingTasks = Task::with(['assignees', 'project'])
            ->where(function ($query) {
                $query->where(function ($q) {
                    $q->whereDate('deadline', Carbon::tomorrow())
                      ->where('notified_h1', false);
                })->orWhere(function ($q) {
                    $q->whereDate('deadline', Carbon::today())
                      ->where('notified_h0', false);
                });
            })
            ->where('status', '!=', 'completed')
            ->get();

        $totalNotifications = 0;

        foreach ($upcomingTasks as $task) {
            $deadline = $task->deadline;
            $isH0 = $deadline->isToday();
            $isH1 = $deadline->isTomorrow();

            // Tentukan type, title, message
            if ($isH0) {
                $type = 'task_deadline_h0';
                $title = '⚠️ Task Deadline Hari Ini!';
                $message = "Task \"{$task->judul}\" harus diselesaikan HARI INI!";
                $priority = 'urgent';
            } else {
                $type = 'task_deadline_h1';
                $title = '📅 Task Deadline Besok';
                $message = "Task \"{$task->judul}\" akan deadline BESOK. Jangan lupa dikerjakan!";
                $priority = 'high';
            }

            // Create notification untuk SETIAP assignee
            if ($task->assignees->isNotEmpty()) {
                foreach ($task->assignees as $user) {
                    Notification::create([
                        'user_id' => $user->id,
                        'project_id' => $task->project_id,
                        'type' => $type,
                        'title' => $title,
                        'message' => $message,
                        'action_url' => route('tasks.show', $task->id),
                        'is_read' => false,
                        'data' => [
                            'task_id' => $task->id,
                            'task_title' => $task->judul,
                            'deadline' => $deadline->format('Y-m-d'),
                            'priority' => $task->priority,
                            'project_name' => $task->project->name ?? 'N/A',
                            'notification_type' => $type,
                            'color' => 'red',
                        ],
                    ]);

                    $totalNotifications++;
                    $this->info("✅ Notification created for user: {$user->name}, Task: {$task->judul}");
                }
            }

            // Update notification flags untuk task
            if ($isH0) {
                $task->update(['notified_h0' => true]);
            } elseif ($isH1) {
                $task->update(['notified_h1' => true]);
            }
        }

        $this->info("✅ Total notifications created: {$totalNotifications}");
        $this->info('✅ Deadline reminder notifications completed!');
    }
}
```

### Register Command di Scheduler

File: `app/Console/Kernel.php`

```php
protected function schedule(Schedule $schedule)
{
    // Jalankan setiap hari pada jam 00:00 (tengah malam)
    $schedule->command('send:deadline-reminders')
        ->dailyAt('00:00')
        ->name('send_deadline_reminders')
        ->onSuccess(function () {
            \Log::info('Deadline reminders sent successfully');
        })
        ->onFailure(function () {
            \Log::error('Deadline reminders failed');
        });
}
```

---

## 🎨 BLADE TEMPLATE

### File: `resources/views/notifications/deadline.blade.php`

```blade
@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="flex justify-between items-center mb-8">
        <h1 class="text-3xl font-bold text-gray-900">📋 Notifikasi Deadline</h1>
        
        @if($notifications->total() > 0 && $unreadCount > 0)
            <form action="{{ route('notifications.mark-all-deadline-read') }}" method="POST" class="inline">
                @csrf
                <button class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded-lg transition">
                    ✓ Tandai Semua Dibaca
                </button>
            </form>
        @endif
    </div>

    @if($notifications->isEmpty())
        <div class="bg-gray-100 border border-gray-300 rounded-lg p-12 text-center">
            <svg class="w-16 h-16 mx-auto text-gray-400 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"></path>
            </svg>
            <p class="text-gray-600 text-lg">Tidak ada notifikasi deadline</p>
        </div>
    @else
        <div class="space-y-4">
            @forelse($notifications as $notification)
                @php
                    $data = $notification->data;
                    $isH0 = $notification->type === 'task_deadline_h0';
                    $isRead = $notification->is_read;
                    $bgClass = $isRead ? 'bg-gray-50 border-gray-200' : 'bg-white border-red-300';
                    $badgeClass = $isH0 ? 'bg-red-100 text-red-800 border-red-300' : 'bg-orange-100 text-orange-800 border-orange-300';
                @endphp
                
                <div class="border-l-4 {{ $isH0 ? 'border-l-red-500' : 'border-l-orange-500' }} rounded-lg shadow-sm hover:shadow-md transition {{ $bgClass }} p-5">
                    <div class="flex items-start justify-between">
                        <div class="flex-1">
                            <!-- Badge H-0 atau H-1 -->
                            <div class="flex items-center gap-3 mb-2">
                                <span class="inline-block px-3 py-1 text-xs font-semibold border rounded-full {{ $badgeClass }}">
                                    {{ $isH0 ? '🔴 HARI INI' : '🟠 BESOK' }}
                                </span>
                                
                                @if(!$isRead)
                                    <span class="inline-block w-3 h-3 bg-red-500 rounded-full animate-pulse"></span>
                                @endif
                            </div>

                            <!-- Task Title -->
                            <h3 class="text-lg font-semibold text-gray-900 mb-1">
                                {{ $data['task_title'] ?? $notification->title }}
                            </h3>

                            <!-- Notification Message -->
                            <p class="text-gray-700 mb-3">
                                {{ $notification->message }}
                            </p>

                            <!-- Additional Info -->
                            <div class="flex flex-wrap gap-4 text-sm text-gray-600 mb-4">
                                <div class="flex items-center gap-1">
                                    📅 <strong>Deadline:</strong> 
                                    {{ \Carbon\Carbon::parse($data['deadline'])->format('d/m/Y') }}
                                </div>
                                <div class="flex items-center gap-1">
                                    📌 <strong>Project:</strong> 
                                    {{ $data['project_name'] ?? 'N/A' }}
                                </div>
                                <div class="flex items-center gap-1">
                                    ⭐ <strong>Priority:</strong>
                                    <span class="px-2 py-1 rounded text-xs font-semibold
                                        {{ $data['priority'] === 'high' ? 'bg-red-100 text-red-800' : ($data['priority'] === 'medium' ? 'bg-yellow-100 text-yellow-800' : 'bg-blue-100 text-blue-800') }}">
                                        {{ ucfirst($data['priority'] ?? 'N/A') }}
                                    </span>
                                </div>
                            </div>
                        </div>

                        <!-- Actions -->
                        <div class="flex gap-2 ml-4">
                            <!-- View Task Button -->
                            <a href="{{ $notification->action_url }}" 
                               class="inline-flex items-center justify-center w-10 h-10 rounded-lg bg-blue-500 hover:bg-blue-600 text-white transition" 
                               title="Lihat Task">
                                👁️
                            </a>

                            <!-- Mark as Read/Unread Button -->
                            <form action="{{ route('notifications.toggle-read', $notification->id) }}" method="POST" class="inline">
                                @csrf
                                <button class="inline-flex items-center justify-center w-10 h-10 rounded-lg {{ $isRead ? 'bg-gray-300 hover:bg-gray-400' : 'bg-green-500 hover:bg-green-600' }} text-white transition" 
                                        title="{{ $isRead ? 'Tandai Belum Dibaca' : 'Tandai Dibaca' }}">
                                    {{ $isRead ? '✗' : '✓' }}
                                </button>
                            </form>

                            <!-- Delete Button -->
                            <form action="{{ route('notifications.destroy', $notification->id) }}" method="POST" class="inline" onsubmit="return confirm('Hapus notifikasi ini?');">
                                @csrf
                                @method('DELETE')
                                <button class="inline-flex items-center justify-center w-10 h-10 rounded-lg bg-red-500 hover:bg-red-600 text-white transition" 
                                        title="Hapus">
                                    🗑️
                                </button>
                            </form>
                        </div>
                    </div>

                    <!-- Divider jika belum dibaca -->
                    @if(!$isRead)
                        <div class="mt-4 pt-3 border-t border-red-200">
                            <p class="text-xs text-red-600 font-semibold">Belum Dibaca</p>
                        </div>
                    @endif
                </div>
            @empty
                <p class="text-gray-500">Tidak ada notifikasi</p>
            @endforelse
        </div>

        <!-- Pagination -->
        <div class="mt-8">
            {{ $notifications->links() }}
        </div>
    @endif
</div>

<style>
    /* Optional: Custom styling untuk notifikasi merah */
    .notification-urgent {
        background: linear-gradient(135deg, #fee 0%, #fdd 100%);
        border-left: 4px solid #dc2626;
    }

    .notification-high {
        background: linear-gradient(135deg, #fef3 0%, #feed 100%);
        border-left: 4px solid #f97316;
    }

    /* Animate pulse untuk badge */
    @keyframes pulse {
        0%, 100% {
            opacity: 1;
        }
        50% {
            opacity: .5;
        }
    }

    .animate-pulse {
        animation: pulse 2s cubic-bezier(0.4, 0, 0.6, 1) infinite;
    }
</style>

@endsection
```

---

## 🔌 ROUTES

Tambahkan ke `routes/web.php`:

```php
Route::middleware('auth')->prefix('notifications')->name('notifications.')->group(function () {
    // Existing routes...
    
    // New deadline notification routes
    Route::get('/deadline', 'NotificationController@getDeadlineNotifications')
        ->name('deadline');
    Route::get('/deadline/unread-count', 'NotificationController@getUnreadDeadlineCount')
        ->name('deadline.unread-count');
    Route::post('/deadline/mark-all-read', 'NotificationController@markAllDeadlineAsRead')
        ->name('mark-all-deadline-read');
    Route::post('/{id}/toggle-read', 'NotificationController@toggleRead')
        ->name('toggle-read');
});
```

---

## 🎯 SETUP CHECKLIST

### 1. Pastikan Database sudah ada field yang diperlukan:
```bash
php artisan migrate
```

Atau buat migration baru jika belum:
```bash
php artisan make:migration add_notification_flags_to_tasks_table
```

### 2. Buat Artisan Command:
```bash
php artisan make:command SendDeadlineReminders
```

Kemudian copy code dari section "ARTISAN COMMAND" di atas.

### 3. Register di Scheduler:
Edit `app/Console/Kernel.php` dan tambahkan code dari section "Register Command di Scheduler".

### 4. Update NotificationController:
Tambahkan method-method baru sesuai section "CONTROLLER IMPLEMENTATION".

### 5. Buat Blade View:
Buat file `resources/views/notifications/deadline.blade.php` dengan code dari section "BLADE TEMPLATE".

### 6. Update Routes:
Tambahkan routes ke `routes/web.php` sesuai section "ROUTES".

### 7. Test Scheduler Secara Manual:
```bash
php artisan send:deadline-reminders
```

### 8. Setup Cron Job (Production):
```bash
* * * * * php /path/to/laravel/artisan schedule:run >> /dev/null 2>&1
```

---

## 🚀 TESTING FLOW

### Test 1: Manual Trigger
```bash
# Test command secara manual
php artisan send:deadline-reminders

# Check notifications di database
SELECT * FROM notifications WHERE type IN ('task_deadline_h0', 'task_deadline_h1');
```

### Test 2: Create Test Task dengan deadline besok
```php
// Di tinker atau test
$user = User::first();
$task = Task::create([
    'project_id' => 1,
    'judul' => 'Test Task Besok',
    'deadline' => now()->addDay(),
    'created_by' => $user->id,
    'status' => 'pending',
    'priority' => 'high'
]);

$task->assignees()->attach($user->id);

// Jalankan command
\Artisan::call('send:deadline-reminders');

// Check notification created
$notif = Notification::where('type', 'task_deadline_h1')->latest()->first();
dd($notif);
```

### Test 3: Check Notification Page
Buka URL: `/notifications/deadline`

---

## 📊 ADVANCED TIPS

### Tip 1: Query Optimization
Gunakan eager loading untuk menghindari N+1 problem:
```php
$tasks = Task::with(['assignees', 'project'])
    ->where(...)
    ->get();
```

### Tip 2: Cache untuk Performance
Jika ada banyak task:
```php
$notifications = Cache::remember(
    'user_deadline_notifications_' . Auth::id(),
    now()->addHours(1),
    function () {
        return Notification::where('user_id', Auth::id())
            ->whereIn('type', ['task_deadline_h0', 'task_deadline_h1'])
            ->paginate(15);
    }
);
```

### Tip 3: Event-Driven Notifications
Untuk notifikasi real-time, listen ke event TaskUpdated:
```php
// Di EventServiceProvider
\App\Events\TaskUpdated::class => [
    \App\Listeners\CreateDeadlineNotification::class,
],
```

### Tip 4: Email Notifications (Optional)
Jika ingin kirim email juga:
```php
Mail::to($user->email)->send(new DeadlineReminderMail($task));
```

---

## 🐛 TROUBLESHOOTING

| Masalah | Solusi |
|---------|--------|
| Notifikasi tidak muncul | Pastikan flag `notified_h0` dan `notified_h1` di reset ke false ketika task deadline diubah |
| Duplikat notifikasi | Pastikan command hanya dijalankan sekali per hari dan flags terupdate |
| Assignee task tidak dapat notifikasi | Pastikan relasi assignees() bekerja dan task_user pivot table terisi |
| Scheduler tidak berjalan | Cek cron job sudah running: `ps aux \| grep schedule:run` |

---

## 📚 REFERENCES

- [Laravel Task Scheduling](https://laravel.com/docs/10.x/scheduling)
- [Eloquent Queries](https://laravel.com/docs/10.x/eloquent)
- [Notification System](https://laravel.com/docs/10.x/notifications)
- [Blade Templates](https://laravel.com/docs/10.x/blade)
- [Carbon Date Library](https://carbon.nesbot.com/)
