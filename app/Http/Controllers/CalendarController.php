<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Task;
use App\Models\Project;
use Illuminate\Support\Facades\Auth;

class CalendarController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        
        // Ambil project yang relevan untuk user
        if ($user->projects()->wherePivot('role', 'manager')->exists()) {
            $projects = $user->projects()->get();
        } else {
            $projectIds = $user->assignedTasks()->distinct()->pluck('project_id');
            $projects = Project::whereIn('id', $projectIds)->get();
        }
        
        return view('calendar.index', compact('projects'));
    }

    // TAMBAHKAN METHOD INI UNTUK AMBIL DATA EVENT
    public function getEvents(Request $request)
    {
        $user = Auth::user();
        $projectId = $request->get('project_id');
        
        $query = Task::with(['project', 'assignees'])->whereNotNull('deadline');
        
        if ($projectId && $projectId != 'all') {
            $query->where('project_id', $projectId);
        }
        
        // Cek permission
        $isManager = $user->projects()->wherePivot('role', 'manager')->exists();
        
        if (!$isManager) {
            $query->whereHas('assignees', function($q) use ($user) {
                $q->where('user_id', $user->id);
            });
        }
        
        $tasks = $query->get();
        
        $today = \Carbon\Carbon::today();
        $tomorrow = \Carbon\Carbon::tomorrow();
        
        $events = [];
        foreach ($tasks as $task) {
            $isOverdue = $task->isOverdue();
            $taskDeadline = \Carbon\Carbon::parse($task->deadline);
            $isDueToday = $taskDeadline->isSameDay($today) && $task->status !== 'completed';
            $isDueTomorrow = $taskDeadline->isSameDay($tomorrow) && $task->status !== 'completed';
            
            // Urutan prioritas tampilan: Overdue (1), Due Today (2), Due Tomorrow (3), Others (4)
            $sortOrder = 4;
            if ($isOverdue) $sortOrder = 1;
            elseif ($isDueToday) $sortOrder = 2;
            elseif ($isDueTomorrow) $sortOrder = 3;

            $isCompleted = $task->status === 'completed';

            // Semua background netral kecuali jika overdue (merah) atau completed (hijau soft)
            $bgColor = '#64748b'; // Slate-500 (Netral)
            if ($isOverdue) {
                $bgColor = '#ef4444'; // Merah
            } elseif ($isCompleted) {
                $bgColor = '#10b981'; // Hijau (Emerald-500)
            }
            
            $events[] = [
                'id' => $task->id,
                'title' => $task->judul,
                'start' => $taskDeadline->format('Y-m-d'),
                'allDay' => true,
                'url' => route('tasks.show', $task),
                'backgroundColor' => $bgColor,
                'borderColor' => $bgColor,
                'extendedProps' => [
                    'sortOrder' => $sortOrder,
                    'project' => $task->project->nama ?? 'No Project',
                    'status' => \App\Models\Task::getStatusLabel($task->status, $isManager),
                    'priority' => ucfirst($task->priority),
                    'description' => $task->deskripsi ?? '',
                    'assigned_to' => $task->assignees->pluck('name')->implode(', '),
                    'is_manager' => $isManager,
                    'is_overdue' => $isOverdue,
                    'is_due_today' => $isDueToday,
                    'is_due_tomorrow' => $isDueTomorrow
                ]
            ];
        }
        
        return response()->json($events);
    }
}