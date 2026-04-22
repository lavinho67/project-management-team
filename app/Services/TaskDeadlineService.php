<?php

namespace App\Services;

use App\Models\User;
use App\Models\Task;
use App\Models\Project;
use Carbon\Carbon;
use Illuminate\Support\Collection;

class TaskDeadlineService
{
    /**
     * Set waktu penyelesaian jika task di-mark completed, 
     * atau reset jika diubah kembali ke status lain.
     */
    public function handleTaskStatusUpdate(Task $task, $newStatus)
    {
        if ($newStatus === 'completed' && $task->status !== 'completed') {
            $task->completed_at = now();
        } elseif ($newStatus !== 'completed' && $task->status === 'completed') {
            $task->completed_at = null;
        }
    }

    /**
     * Menghitung statistik beban kerja member berdasarkan daftar task
     */
    public function calculateMemberWorkload(User $member, Collection $memberTasks): array
    {
        $today = Carbon::today();
        
        $total = $memberTasks->count();
        $completedTasks = $memberTasks->where('status', 'completed');
        $completedCount = $completedTasks->count();
        
        // Evaluasi completion: on time vs late
        $completedLate = $completedTasks->filter(function($task) {
            return $task->isCompletedLate();
        })->count();
        $completedOnTime = $completedCount - $completedLate;

        $inProgress = $memberTasks->where('status', 'progress')->count();
        $review = $memberTasks->where('status', 'review')->count();
        $pending = $memberTasks->where('status', 'pending')->count();
        
        $activeTasks = $total - $completedCount;
        
        $overdue = $memberTasks->filter(function($task) {
            return $task->isOverdue();
        })->count();

        // Metrics
        $completionRate = $total > 0 ? round(($completedCount / $total) * 100) : 0;
        $onTimeRate = $total > 0 ? round((($total - $overdue - $completedLate) / $total) * 100) : 0;
        $lateRate = $completedCount > 0 ? round(($completedLate / $completedCount) * 100) : 0;

        return [
            'member' => $member,
            'total' => $total,
            'active_tasks' => $activeTasks,
            'completed' => $completedCount,
            'completed_on_time' => $completedOnTime,
            'completed_late' => $completedLate,
            'in_progress' => $inProgress,
            'review' => $review,
            'pending' => $pending,
            'overdue' => $overdue,
            'completion_rate' => $completionRate,
            'on_time_rate' => $onTimeRate,
            'late_rate' => $lateRate
        ];
    }

    public function calculateProjectHealth(Project $project, Collection $projectTasks): array
    {
        $today = Carbon::today();
        $tomorrow = Carbon::tomorrow();

        $total = $projectTasks->count();
        
        $completedTasks = $projectTasks->where('status', 'completed');
        $completedCount = $completedTasks->count();
        
        $completedLate = $completedTasks->filter(function($task) {
            return $task->isCompletedLate();
        })->count();
        $completedOnTime = $completedCount - $completedLate;

        $overdue = $projectTasks->filter(function($task) {
            return $task->isOverdue();
        })->count();

        $dueToday = $projectTasks->filter(function($task) use ($today) {
            return $task->deadline 
                && $task->deadline->isSameDay($today)
                && $task->status !== 'completed';
        })->count();

        $dueTomorrow = $projectTasks->filter(function($task) use ($tomorrow) {
            return $task->deadline 
                && $task->deadline->isSameDay($tomorrow)
                && $task->status !== 'completed';
        })->count();

        $progress = $total > 0 ? round(($completedCount / $total) * 100) : 0;
        $onTimeRate = $total > 0 ? round((($total - $overdue - $completedLate) / $total) * 100) : 0;

        return [
            'project' => $project,
            'total' => $total,
            'active_tasks' => $total - $completedCount,
            'completed' => $completedCount,
            'completed_late' => $completedLate,
            'overdue' => $overdue,
            'due_today' => $dueToday,
            'due_tomorrow' => $dueTomorrow,
            'progress' => $progress,
            'on_time_rate' => $onTimeRate
        ];
    }

    /**
     * Menentukan tingkat keterlambatan severity
     */
    public function getLateSeverityClass($daysLate): string
    {
        if ($daysLate <= 2) return 'warning';  // Ringan: 1-2 hari
        if ($daysLate <= 7) return 'danger';   // Sedang: 3-7 hari
        return 'dark';                         // Berat: > 7 hari
    }
}
