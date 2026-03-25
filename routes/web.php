<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\TaskController;
use App\Http\Controllers\DashboardController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('login');
});

Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth'])->name('dashboard');

// Routes yang butuh login
Route::middleware('auth')->group(function () {
    // Profile
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    
    // Projects
    Route::resource('projects', ProjectController::class);
    Route::post('/projects/{project}/members', [ProjectController::class, 'addMember'])
        ->name('projects.add-member');
    Route::delete('/projects/{project}/members/{user}', [ProjectController::class, 'removeMember'])
        ->name('projects.remove-member');
    
    // Tasks
    Route::resource('tasks', TaskController::class);
    Route::post('/tasks/{task}/comments', [TaskController::class, 'addComment'])
        ->name('tasks.add-comment');
    Route::post('/tasks/{task}/attachments', [TaskController::class, 'addAttachment'])
        ->name('tasks.add-attachment');
    Route::patch('/tasks/{task}/status', [TaskController::class, 'updateStatus'])
        ->name('tasks.update-status');
    Route::post('/tasks/reorder', [TaskController::class, 'reorder'])
        ->name('tasks.reorder');
        
    // Subtasks
    Route::post('/tasks/{task}/subtasks', [TaskController::class, 'addSubtask'])->name('tasks.add-subtask');
    Route::patch('/subtasks/{subtask}/toggle', [TaskController::class, 'toggleSubtask'])->name('subtasks.toggle');
    Route::delete('/subtasks/{subtask}', [TaskController::class, 'deleteSubtask'])->name('subtasks.destroy');
    
    //Undangan Project (via Notifikasi)
    Route::post('/projects/{project}/invite', [App\Http\Controllers\InvitationController::class, 'send'])->name('projects.invite');

    //Notifikasi
    Route::get('/notifications', [App\Http\Controllers\NotificationController::class, 'index'])->name('notifications.index');
    Route::post('/notifications/{id}/read', [App\Http\Controllers\NotificationController::class, 'markAsRead'])->name('notifications.read');
    Route::post('/notifications/read-all', [App\Http\Controllers\NotificationController::class, 'markAllAsRead'])->name('notifications.read-all');
    Route::delete('/notifications/clear-all', [App\Http\Controllers\NotificationController::class, 'clearAll'])->name('notifications.clear-all');
    Route::delete('/notifications/{id}', [App\Http\Controllers\NotificationController::class, 'destroy'])->name('notifications.destroy');
    Route::get('/notifications/unread', [App\Http\Controllers\NotificationController::class, 'getUnreadCount']);
    Route::get('/notifications/recent', [App\Http\Controllers\NotificationController::class, 'getRecent']);

    // Terima / Tolak Undangan via Notifikasi
    Route::get('/notifications/{notification}/accept', [App\Http\Controllers\NotificationController::class, 'acceptInvitation'])->name('notifications.accept');
    Route::get('/notifications/{notification}/decline', [App\Http\Controllers\NotificationController::class, 'declineInvitation'])->name('notifications.decline');
});

require __DIR__.'/auth.php';