# 🚀 QUICK START GUIDE - Deadline Notifications

## ✅ CHECKLIST IMPLEMENTASI

### 1. Database & Migration ✓
```bash
# Pastikan fields ini sudah ada di tasks table:
- deadline (date, nullable)
- notified_h0 (boolean, default: false)
- notified_h1 (boolean, default: false)

# Jalankan migration jika belum
php artisan migrate
```

### 2. Artisan Command ✓
File: `app/Console/Commands/SendDeadlineReminders.php`
- ✅ Sudah dibuat
- Fungsi: Mendeteksi tasks dengan deadline H-1 dan H-0, membuat notifikasi

### 3. Scheduler Registration ✓
File: `app/Console/Kernel.php`
- ✅ Sudah dikonfigurasi untuk menjalankan command setiap hari jam 00:00

### 4. Database Entries untuk Notifications ✓
- Type: `task_deadline_h0`, `task_deadline_h1`
- Fields yang diperlukan: user_id, type, title, message, action_url, is_read, data (JSON)

### 5. Event Listener (Real-time) ✓
File: `app/Listeners/CreateDeadlineNotificationListener.php`
- ✅ Sudah dibuat untuk menangani TaskUpdated events
- Registered di: `app/Providers/EventServiceProvider.php`

### 6. Controller Methods ✓
File: `app/Http/Controllers/NotificationController.php`
- ✅ `getDeadlineNotifications()` - Tampil notifikasi deadline
- ✅ `getUnreadDeadlineCount()` - Hitung unread deadline notifications
- ✅ `markAllDeadlineAsRead()` - Tandai semua dibaca
- ✅ `toggleRead()` - Toggle read/unread status

### 7. Blade Template ✓
File: `resources/views/notifications/deadline.blade.php`
- ✅ Tampilan dengan styling merah untuk H-0 dan orange untuk H-1
- ✅ Action buttons: View, Toggle Read, Delete
- ✅ Additional info: deadline, project, priority, time remaining

### 8. Routes ✓
File: `routes/web.php`
- ✅ `/notifications/deadline/index` - View deadline notifications
- ✅ `/notifications/deadline/unread-count` - Get unread count (JSON)
- ✅ `/notifications/deadline/mark-all-read` - Mark all as read
- ✅ `/notifications/{id}/toggle-read` - Toggle notification read status

### 9. Task Model Improvements ✓
File: `app/Models/Task.php`
- ✅ Query Scopes: `deadlineToday()`, `deadlineTomorrow()`, `upcomingDeadlines()`, `overdue()`
- ✅ Helper Methods: `isDeadlineToday()`, `isDeadlineTomorrow()`, `isOverdue()`, `daysUntilDeadline()`

---

## 🧪 TESTING

### Test 1: Manual Command Trigger
```bash
# Jalankan command secara manual
php artisan send:deadline-reminders

# Output yang diharapkan:
# 🔔 Starting deadline reminder notifications...
# Found X tasks with upcoming deadlines
# ✅ Notification created for [username], Task: [task_name]
# ✅ Deadline reminder notifications completed!
```

### Test 2: Create Test Task di Tinker
```bash
php artisan tinker

# Create user dan project jika belum ada
$user = User::find(1); // atau User::first()
$project = Project::find(1); // atau Project::first()

# Create task dengan deadline besok
$task = Task::create([
    'project_id' => $project->id,
    'judul' => 'Test Task Deadline Besok',
    'deadline' => now()->addDay(),
    'created_by' => $user->id,
    'status' => 'pending',
    'priority' => 'high'
]);

# Assign user ke task
$task->assignees()->attach($user->id);

# Jalankan command
\Artisan::call('send:deadline-reminders');

# Check notification dibuat
$notif = Notification::where('type', 'task_deadline_h1')->latest()->first();
dd($notif);

# Keluar tinker
exit
```

### Test 3: Check Notification di Database
```bash
mysql> use todolist;

# Lihat semua deadline notifications
SELECT * FROM notifications 
WHERE type IN ('task_deadline_h0', 'task_deadline_h1') 
ORDER BY created_at DESC;

# Lihat notifications untuk user tertentu
SELECT * FROM notifications 
WHERE user_id = 1 
AND type IN ('task_deadline_h0', 'task_deadline_h1')
ORDER BY created_at DESC;

# Hitung unread deadline notifications
SELECT COUNT(*) as unread_count FROM notifications 
WHERE user_id = 1 
AND type IN ('task_deadline_h0', 'task_deadline_h1')
AND is_read = 0;
```

### Test 4: Check Notification Page
1. Login dengan user yang ditargetkan
2. Akses URL: `http://localhost/notifications/deadline/index`
3. Verifikasi:
   - ✅ Notifikasi ditampilkan dengan warna merah (H-0) atau orange (H-1)
   - ✅ Badge menunjukkan "🔴 HARI INI" atau "🟠 BESOK"
   - ✅ Pesan sesuai dengan format: "Task [nama] deadline hari ini/besok"
   - ✅ Detail info menampilkan: deadline, project, priority, sisa waktu
   - ✅ Action buttons (view, mark read, delete) berfungsi

### Test 5: Check API Response
```bash
# Get unread deadline count (JSON)
curl http://localhost/notifications/deadline/unread-count \
  -H "Accept: application/json"

# Expected response:
# {"unread_count": 2}
```

### Test 6: Test Scheduler (Cron Job)
```bash
# Di production, pastikan cron job sudah berjalan
# Cek log untuk verify
tail -f storage/logs/laravel.log | grep "deadline"

# Expected log entries:
# [timestamp] local.INFO: ✅ Deadline reminders sent successfully at [time]
# [timestamp] local.INFO: Deadline notifications created for task: [task_name] (Type: task_deadline_h1)
```

---

## 📝 CONTOH QUERY ELOQUENT

### Get tasks dengan deadline H-1 yang belum dinotifikasi
```php
$tasks = Task::deadlineTomorrow()->get();
// atau
$tasks = Task::with('assignees')
    ->whereDate('deadline', Carbon::tomorrow())
    ->where('notified_h1', false)
    ->where('status', '!=', 'completed')
    ->get();
```

### Get tasks dengan deadline H-0 yang belum dinotifikasi
```php
$tasks = Task::deadlineToday()->get();
// atau
$tasks = Task::with('assignees')
    ->whereDate('deadline', Carbon::today())
    ->where('notified_h0', false)
    ->where('status', '!=', 'completed')
    ->get();
```

### Get ALL tasks dengan deadline yang akan datang (H-1 dan H-0)
```php
$tasks = Task::upcomingDeadlines()->with('assignees', 'project')->get();
```

### Get tasks yang sudah lewat deadline
```php
$overdueTasks = Task::overdue()->get();
```

### Get notifications deadline untuk user tertentu
```php
$notifications = Notification::where('user_id', $userId)
    ->whereIn('type', ['task_deadline_h0', 'task_deadline_h1'])
    ->where('is_read', false)
    ->orderBy('created_at', 'desc')
    ->get();
```

### Check apakah task deadline hari ini/besok
```php
$task = Task::find(1);

if ($task->isDeadlineToday()) {
    // Do something
}

if ($task->isDeadlineTomorrow()) {
    // Do something
}

if ($task->isOverdue()) {
    // Task sudah lewat deadline
}

$daysRemaining = $task->daysUntilDeadline(); // -1 = kemarin, 0 = hari ini, 1 = besok, dll
```

---

## 🔧 CONFIGURATION & CUSTOMIZATION

### Ubah waktu scheduler
File: `app/Console/Kernel.php`
```php
// Default: 00:00 (tengah malam)
->dailyAt('00:00')

// Ubah ke jam 6 pagi
->dailyAt('06:00')

// Jalankan setiap jam
->hourly()

// Jalankan setiap 30 menit
->everyThirtyMinutes()

// Jalankan setiap jam pada menit ke-15
->hourlyAt(15)
```

### Customize notifikasi message
File: `app/Console/Commands/SendDeadlineReminders.php`
```php
// Ubah template message:
if ($isH0) {
    $message = "Task \"{$task->judul}\" harus diselesaikan HARI INI!";
}
```

### Tambah filter untuk priority tertentu
```php
$upcomingTasks = Task::upcomingDeadlines()
    ->where('priority', 'high') // Hanya high priority
    ->with('assignees', 'project')
    ->get();
```

### Exclude assigned users yang sudah menerima notifikasi hari ini
```php
foreach ($task->assignees as $user) {
    // Check jika user sudah punya notifikasi untuk task ini hari ini
    $alreadyNotified = Notification::where('user_id', $user->id)
        ->where('type', $type)
        ->whereDate('created_at', Carbon::today())
        ->exists();
    
    if (!$alreadyNotified) {
        // Create notification...
    }
}
```

---

## 🐛 TROUBLESHOOTING

| Masalah | Penyebab | Solusi |
|---------|---------|--------|
| Notifikasi tidak muncul | Scheduler tidak dijalankan | Cek cron job: `ps aux \| grep schedule:run` |
| Duplikat notifikasi | Flag belum diupdate | Pastikan `notified_h0` dan `notified_h1` terupdate di database |
| User tidak dapat notifikasi | Task tidak punya assignees | Pastikan task sudah di-assign ke user |
| Blade error: undefined variable | Variable $unreadCount tidak di-pass | Pastikan Controller pass variable: `compact('notifications', 'unreadCount')` |
| Route not found | Routes belum di-register | Jalankan: `php artisan route:cache` |
| Command error | Class tidak ditemukan | Jalankan: `php artisan dump-autoload` |

---

## 📊 PERFORMANCE OPTIMIZATION

### 1. Eager Loading (Avoid N+1)
```php
// ❌ BAD: N+1 query
$tasks = Task::all();
foreach ($tasks as $task) {
    echo $task->assignees; // Separate query for each task
}

// ✅ GOOD: Single query with eager loading
$tasks = Task::with('assignees', 'project')->get();
foreach ($tasks as $task) {
    echo $task->assignees; // Data sudah di-memory
}
```

### 2. Pagination
```php
$notifications = Notification::where('user_id', Auth::id())
    ->whereIn('type', ['task_deadline_h0', 'task_deadline_h1'])
    ->paginate(15); // Batasi per page

// Di blade:
{{ $notifications->links() }}
```

### 3. Caching
```php
use Illuminate\Support\Facades\Cache;

$notifications = Cache::remember(
    'user_deadline_notifications_' . Auth::id(),
    now()->addHours(1), // Cache selama 1 jam
    function () {
        return Notification::where('user_id', Auth::id())
            ->whereIn('type', ['task_deadline_h0', 'task_deadline_h1'])
            ->get();
    }
);

// Invalidate cache saat ada perubahan
Cache::forget('user_deadline_notifications_' . Auth::id());
```

### 4. Database Indexing
```php
// Tambahkan ke migration:
Schema::table('tasks', function (Blueprint $table) {
    $table->index('deadline');
    $table->index(['status', 'deadline']);
    $table->index(['notified_h0', 'notified_h1']);
});

Schema::table('notifications', function (Blueprint $table) {
    $table->index(['user_id', 'type']);
    $table->index(['user_id', 'is_read']);
});
```

---

## 📚 REFERENCES & RESOURCES

- [Laravel Scheduling Documentation](https://laravel.com/docs/10.x/scheduling)
- [Eloquent Query Builder](https://laravel.com/docs/10.x/queries)
- [Carbon Date Library](https://carbon.nesbot.com/)
- [Laravel Events](https://laravel.com/docs/10.x/events)
- [Blade Templating](https://laravel.com/docs/10.x/blade)
- [Cron Job Setup](https://laravel.com/docs/10.x/scheduling#running-the-scheduler)

---

## 🎯 NEXT STEPS (OPTIONAL ENHANCEMENTS)

1. **Email Notifications**: Kirim email notification juga
2. **SMS Notifications**: Integrasikan SMS service (Twilio, dll)
3. **Push Notifications**: Real-time browser notifications
4. **Notification Preferences**: User dapat customize kapan ingin dinotifikasi
5. **Notification History**: Archive untuk historical records
6. **Bulk Actions**: Mark semua completed tasks, dll
7. **Filter & Search**: Filter by project, priority, deadline range
8. **Export**: Export notifications ke CSV/PDF

---

Semua file implementasi sudah selesai! 🎉
