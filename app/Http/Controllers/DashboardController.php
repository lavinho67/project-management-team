<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Project;
use App\Models\Task;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index ()
    {
        $user = Auth::user();

        $myProjects = $user->projects()->with('tasks')->get();

        $myTasks = Task::with(['project', 'assignees'])
            ->whereHas('assignees', function($query) use ($user) {
                $query->where('user_id', $user->id);
            })
            ->whereHas('project.members', function($query) use ($user) {
                $query->where('users.id', $user->id);
            })
            ->orderBy('deadline')
            ->get();

        $totalProjects = $myProjects->count();
        $pendingTasks = $myTasks->where('status', 'pending')->count();
        $progressTasks = $myTasks->where('status', 'progress')->count();
        $completedTasks = $myTasks->where('status', 'completed')->count();
        $overdueTasks = $myTasks->filter(function($task) { return $task->isOverdue(); })->count();

        // Filter only active tasks for the display list
        $activeTasks = $myTasks->where('status', '!=', 'completed');

        // Tasks Awaiting Approval — for managers only
        $isManager = $user->isManagerOfAnyProject();
        $awaitingApprovalTasks = collect();

        if ($isManager) {
            $managedProjectIds = $user->projects()
                ->wherePivot('role', 'manager')
                ->pluck('projects.id');

            $awaitingApprovalTasks = Task::with(['project', 'assignees'])
                ->whereIn('project_id', $managedProjectIds)
                ->where('status', 'review')
                ->orderBy('deadline')
                ->get();
        }

        return view('dashboard', compact(
            'myProjects',
            'activeTasks',
            'myTasks',
            'totalProjects',
            'pendingTasks',
            'progressTasks',
            'completedTasks',
            'overdueTasks',
            'isManager',
            'awaitingApprovalTasks'
        ));
    }
}