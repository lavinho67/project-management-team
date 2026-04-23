<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Task;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class ReminderController extends Controller
{
    public function getDeadlineReminders()
    {
        $user = Auth::user();
        
        // Ambil task untuk H-1, H-0, dan overdue
        $tasks = Task::whereHas('assignees', function($q) use ($user) {
            $q->where('user_id', $user->id);
        })
            ->whereNotNull('deadline')
            ->where('status', '!=', 'completed')
            ->get();
        
        $notifications = [];
        
        foreach ($tasks as $task) {
            $deadline = Carbon::parse($task->deadline);
            
            // Dapatkan helper check dari model
            $isToday = $task->isDeadlineToday();
            $isTomorrow = $task->isDeadlineTomorrow();
            $isOverdue = $task->isOverdue();
            
            // Evaluasi tanpa menyebabkan data query duplikat
            if ($isOverdue && !$task->notified_overdue) {
                $title = '🚨 Task Overdue!';
                $body = "Task \"{$task->judul}\" sudah MELEWATI deadline! Segera selesaikan.";
                $type = 'overdue';
            } elseif ($isToday && !$task->notified_h0) {
                $title = '⚠️ Task Due Today!';
                $body = "Task \"{$task->judul}\" harus diselesaikan HARI INI!";
                $type = 'h0';
            } elseif ($isTomorrow && !$task->notified_h1) {
                $title = '📅 Task Due Tomorrow';
                $body = "Task \"{$task->judul}\" deadline BESOK. Jangan lupa dikerjakan!";
                $type = 'h1';
            } else {
                continue; // Skip jika sudah dinotifikasi atau bukan kriteria
            }
            
            $notifications[] = [
                'title' => $title,
                'body' => $body,
                'url' => route('tasks.show', $task),
                'task_id' => $task->id,
                'deadline' => $task->deadline,
                'type' => $type
            ];
        }
        
        return response()->json([
            'notifications' => $notifications,
            'total' => count($notifications)
        ]);
    }

    public function markNotified(Request $request)
    {
        $request->validate([
            'task_id' => 'required|exists:tasks,id',
            'type' => 'required|in:h0,h1,overdue'
        ]);
        
        $task = Task::find($request->task_id);
        
        // Pastikan task milik user yang login atau user punya akses
        if (!$task->assignees->contains('id', Auth::id())) {
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        if ($request->type === 'h0') {
            $task->notified_h0 = true;
        } elseif ($request->type === 'h1') {
            $task->notified_h1 = true;
        } elseif ($request->type === 'overdue') {
            $task->notified_overdue = true;
        }
        $task->save();

        return response()->json(['success' => true]);
    }
}