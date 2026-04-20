<?php

namespace App\Console\Commands;

use App\Models\Task;
use App\Models\Notification;
use Illuminate\Console\Command;
use Carbon\Carbon;

class SendDeadlineReminders extends Command
{
    protected $signature = 'send:deadline-reminders';
    protected $description = 'Send notifications untuk task dengan deadline H-1 dan H-0';

    public function handle()
    {
        $this->info('🔔 Starting deadline reminder notifications...');
        $this->newLine();

        // Query tasks dengan deadline H-1, H-0, atau overdue
        $upcomingTasks = Task::with(['assignees', 'project'])
            ->where(function ($query) {
                // H-1: deadline besok, belum notified_h1
                $query->where(function ($q) {
                    $q->whereDate('deadline', Carbon::tomorrow())
                      ->where('notified_h1', false);
                })
                // H-0: deadline hari ini, belum notified_h0
                ->orWhere(function ($q) {
                    $q->whereDate('deadline', Carbon::today())
                      ->where('notified_h0', false);
                })
                // Overdue: deadline sudah lewat, belum notified_overdue
                ->orWhere(function ($q) {
                    $q->whereDate('deadline', '<', Carbon::today())
                      ->where('notified_overdue', false);
                });
            })
            ->where('status', '!=', 'completed')
            ->get();

        if ($upcomingTasks->isEmpty()) {
            $this->info('ℹ️ No tasks with upcoming deadlines found.');
            return;
        }

        $totalNotifications = 0;
        $totalTasks = $upcomingTasks->count();

        $this->info("Found {$totalTasks} tasks with upcoming deadlines");
        $this->newLine();

        foreach ($upcomingTasks as $task) {
            $deadline = $task->deadline;
            $isH0 = $deadline->isToday();
            $isH1 = $deadline->isTomorrow();
            $isOverdue = $deadline->lt(Carbon::today());

            // Tentukan type, title, message berdasarkan H-0, H-1, atau overdue
            if ($isOverdue) {
                $type = 'task_deadline_overdue';
                $title = '🚨 Task Overdue!';
                $message = "Task \"{$task->judul}\" sudah MELEWATI deadline! Segera selesaikan.";
                $statusBadge = '🔴 OVERDUE';
            } elseif ($isH0) {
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

            // Create notification untuk SETIAP assignee (tidak digabung)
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
                            'status_badge' => $statusBadge,
                            'color' => 'red', // Untuk styling merah
                        ],
                    ]);

                    $totalNotifications++;
                    $this->line("  ✅ Notification created for {$user->name} | Task: {$task->judul} ({$statusBadge})");
                }
            } else {
                $this->warn("  ⚠️ Task '{$task->judul}' has no assignees - skipping notification");
                continue;
            }

            // Update notification flags untuk task (mencegah duplikat)
            if ($isOverdue) {
                $task->update(['notified_overdue' => true]);
                $this->line("  📝 Updated notified_overdue flag for task: {$task->judul}");
            } elseif ($isH0) {
                $task->update(['notified_h0' => true]);
                $this->line("  📝 Updated notified_h0 flag for task: {$task->judul}");
            } elseif ($isH1) {
                $task->update(['notified_h1' => true]);
                $this->line("  📝 Updated notified_h1 flag for task: {$task->judul}");
            }
        }

        $this->newLine();
        $this->info("═══════════════════════════════════════════════");
        $this->info("✅ Deadline reminder notifications completed!");
        $this->info("   Total tasks processed: {$totalTasks}");
        $this->info("   Total notifications created: {$totalNotifications}");
        $this->info("═══════════════════════════════════════════════");
    }
}
