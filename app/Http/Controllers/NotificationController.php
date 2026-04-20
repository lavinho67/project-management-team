<?php

namespace App\Http\Controllers;

use App\Models\Notification;
use App\Models\Project;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class NotificationController extends Controller
{
    public function index()
    {
        $notifications = Notification::with(['fromUser', 'project'])
            ->where('user_id', Auth::id())
            ->orderBy('created_at', 'desc')
            ->paginate(20);
        
        return view('notifications.index', compact('notifications'));
    }

    public function markAsRead($id)
    {
        $notification = Notification::where('user_id', Auth::id())
            ->findOrFail($id);

        $notification->update(['is_read' => true]);

        return response()->json(['success' => true]);
    }

    public function markAllAsRead()
    {
        Notification::where('user_id', Auth::id())
            ->unread()
            ->update(['is_read' => true]);

        return response()->json(['success' => true]);
    }

    public function getUnreadCount()
    {
        $count = Notification::where('user_id', Auth::id())
            ->unread()
            ->count();

        return response()->json(['count' => $count]);
    }

    public function getRecent()
    {
        $notifications = Notification::where('user_id', Auth::id())
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();

        return response()->json(['notifications' => $notifications]);
    }

    /**
     * Terima undangan dari notifikasi
     */
    public function acceptInvitation($notificationId)
    {
        $notification = Notification::where('user_id', Auth::id())
            ->where('type', 'invitation')
            ->findOrFail($notificationId);

        // Cek apakah undangan sudah direspon
        $status = $notification->data['status'] ?? 'pending';
        if ($status !== 'pending') {
            return redirect()->route('notifications.index')
                ->with('error', 'Undangan ini sudah direspon sebelumnya.');
        }

        $project = Project::findOrFail($notification->project_id);
        $role = $notification->data['role'] ?? 'member';

        // Tambahkan user ke project
        $project->members()->syncWithoutDetaching([
            Auth::id() => ['role' => $role]
        ]);

        // Tandai notifikasi sebagai dibaca dan update status
        $data = $notification->data;
        $data['status'] = 'accepted';
        $notification->update([
            'is_read' => true,
            'title' => 'Undangan Diterima',
            'message' => 'Anda telah bergabung ke project "' . $project->nama . '" sebagai ' . $role,
            'data' => $data
        ]);

        return redirect()->route('projects.show', $project)
            ->with('success', 'Selamat! Anda berhasil bergabung ke project "' . $project->nama . '"');
    }

    /**
     * Tolak undangan dari notifikasi
     */
    public function declineInvitation($notificationId)
    {
        $notification = Notification::where('user_id', Auth::id())
            ->where('type', 'invitation')
            ->findOrFail($notificationId);

        // Cek apakah undangan sudah direspon
        $status = $notification->data['status'] ?? 'pending';
        if ($status !== 'pending') {
            return redirect()->route('notifications.index')
                ->with('error', 'Undangan ini sudah direspon sebelumnya.');
        }

        $project = Project::findOrFail($notification->project_id);

        // Tandai notifikasi sebagai dibaca dan update status
        $data = $notification->data;
        $data['status'] = 'declined';
        $notification->update([
            'is_read' => true,
            'title' => 'Undangan Ditolak',
            'message' => 'Anda menolak undangan bergabung ke project "' . $project->nama . '"',
            'data' => $data
        ]);

        return redirect()->route('notifications.index')
            ->with('info', 'Anda menolak undangan bergabung ke project "' . $project->nama . '"');
    }
    public function destroy($id)
    {
        $notification = Notification::where('user_id', Auth::id())
            ->findOrFail($id);

        $notification->delete();

        return response()->json(['success' => true]);
    }

    public function clearAll()
    {
        $count = Notification::where('user_id', Auth::id())
            ->where('is_read', true)
            ->count();

        if ($count === 0) {
            return redirect()->route('notifications.index')
                ->with('info', 'Tidak ada notifikasi yang bisa dihapus.');
        }

        Notification::where('user_id', Auth::id())
            ->where('is_read', true)
            ->delete();

        return redirect()->route('notifications.index')
            ->with('success', 'Semua notifikasi yang sudah dibaca telah dihapus.');
    }

    /**
     * Get deadline notifications untuk notification page
     * Prioritaskan: H-0 (unread) > H-1 (unread) > H-0 (read) > H-1 (read)
     */
    public function getDeadlineNotifications()
    {
        $unreadCount = Notification::where('user_id', Auth::id())
            ->whereIn('type', ['task_deadline_h0', 'task_deadline_h1'])
            ->where('is_read', false)
            ->count();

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

        return view('notifications.deadline', compact('notifications', 'unreadCount'));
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

        return redirect()->route('notifications.deadline')
            ->with('success', 'Semua notifikasi deadline sudah ditandai dibaca.');
    }

    /**
     * Toggle read/unread status for a specific notification
     */
    public function toggleRead($id)
    {
        $notification = Notification::where('user_id', Auth::id())
            ->findOrFail($id);

        $notification->update(['is_read' => !$notification->is_read]);

        if (request()->expectsJson()) {
            return response()->json(['success' => true, 'is_read' => $notification->is_read]);
        }

        return redirect()->back()->with('success', 'Notifikasi status diperbarui.');
    }
}
