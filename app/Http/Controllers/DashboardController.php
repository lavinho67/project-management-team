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
            ->orderBy('deadline')
            ->get();

        $createdTasks = Task::with(['project', 'assignees'])
            ->where('created_by', $user->id)
            ->orderBy('created_at', 'desc')
            ->take(5)
            ->get();

        $totalProjects = $myProjects->count();
        $pendingTasks = $myTasks->where('status', 'pending')->count();
        $progressTasks = $myTasks->where('status', 'progress')->count();
        $completedTasks = $myTasks->where('status', 'completed')->count();

        return view('dashboard', compact(
            'myProjects',
            'myTasks',
            'createdTasks',
            'totalProjects',
            'pendingTasks',
            'progressTasks',
            'completedTasks'
        ));
    }
}