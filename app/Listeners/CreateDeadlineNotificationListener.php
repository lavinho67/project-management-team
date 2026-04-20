<?php

namespace App\Listeners;

use App\Events\TaskUpdated;
use App\Models\Notification;
use App\Models\Task;
use Carbon\Carbon;

class CreateDeadlineNotificationListener
{
    /**
     * Create the event listener.
     *
     * @return void
     */
    public function __construct()
    {
        //
    }

    /**
     * Handle the event.
     *
     * @param  TaskUpdated  $event
     * @return void
     */
    public function handle(TaskUpdated $event)
    {
        $task = $event->task;

        // Only process jika task memiliki deadline
        if (!$task->deadline) {
            return;
        }

        $deadline = $task->deadline;

        // Jika deadline sudah dilewati atau bukan H-0/H-1, skip
        if ($deadline->isPast() || (!$deadline->isToday() && !$deadline->isTomorrow())) {
            return;
        }

        // Jika tidak ada assignees, skip
        if ($task->assignees->isEmpty()) {
            return;
        }

        // Tentukan apakah H-0 atau H-1
        $isH0 = $deadline->isToday();
        $isH1 = $deadline->isTomorrow();

        if ($isH0) {
            $type = 'task_deadline_h0';
            $title = '⚠️ Task Deadline Hari Ini!';
            $message = "Task \"{$task->judul}\" harus diselesaikan HARI INI!";
            $statusBadge = '🔴 HARI INI';
        } else {
            $type = 'task_deadline_h1';
            $title = '📅 Task Deadline Besok';
            $message = "Task \"{$task->judul}\" akan deadline BESOK. Jangan lupa dikerjakan!";
            $statusBadge = '🟠 BESOK';
        }

        // Create notification untuk setiap assignee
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
                    'status_badge' => $statusBadge,
                    'color' => 'red',
                ],
            ]);
        }

        // Log untuk debugging
        \Log::info("Deadline notifications created for task: {$task->judul} (Type: {$type})");
    }
}
