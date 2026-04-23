<?php

namespace App\Http\Controllers;

use App\Models\Notification;
use App\Models\Project;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class InvitationController extends Controller
{
    /**
     * Kirim undangan ke user berdasarkan email.
     * Jika user ditemukan, buat notifikasi langsung.
     * Jika tidak ditemukan, tampilkan error.
     */
    public function send(Request $request, Project $project)
    {
        $request->validate([
            'email' => 'required|email',
            'role' => 'required|in:manager,member'
        ]);

        // 1. Cari user berdasarkan email
        $invitedUser = User::where('email', $request->email)->first();

        if (!$invitedUser) {
            return back()->with('error', 'Email tidak ditemukan! User dengan email tersebut belum terdaftar.');
        }

        // 2. Cek apakah user sudah menjadi member
        if ($project->members->contains($invitedUser->id)) {
            return back()->with('error', 'User sudah menjadi member project ini!');
        }

        // 3. Cek apakah sudah ada undangan pending (berdasarkan status di data JSON)
        $existingInvitation = Notification::where('user_id', $invitedUser->id)
            ->where('project_id', $project->id)
            ->where('type', 'invitation')
            ->whereJsonContains('data->status', 'pending')
            ->first();

        if ($existingInvitation) {
            return back()->with('error', 'Undangan sudah dikirim sebelumnya dan belum direspon!');
        }

        // 4. Buat notifikasi undangan langsung ke user
        Notification::create([
            'user_id' => $invitedUser->id,
            'from_user_id' => Auth::id(),
            'project_id' => $project->id,
            'type' => 'invitation',
            'title' => 'Undangan Bergabung ke Project',
            'message' => Auth::user()->name . ' mengundang Anda bergabung ke project "' . $project->nama . '" sebagai ' . $request->role,
            'action_url' => route('notifications.index'),
            'data' => [
                'role' => $request->role,
                'sender_name' => Auth::user()->name,
                'status' => 'pending'
            ],
            'is_read' => false
        ]);

        return back()->with('success', 'Undangan berhasil dikirim ke ' . $invitedUser->name . ' (' . $invitedUser->email . ')');
    }
}
