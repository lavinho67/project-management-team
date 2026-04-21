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
        
        // --- 1. MAPPING ROLE PER PROJECT ---
        $allTasksProjectIds = [];      // Array ID Project dimana user sbg Creator / Manager
        $assignedTasksProjectIds = []; // Array ID Project dimana user sbg Member biasa

        // Cek project buatan user (Creator)
        foreach ($user->createdProjects as $project) {
            $allTasksProjectIds[] = $project->id; // Creator melihat SEMUA task
        }

        // Cek project dimana user bergabung (Manager / Member)
        foreach ($user->projects()->withPivot('role')->get() as $project) {
            if ($project->pivot->role === 'manager') {
                if (!in_array($project->id, $allTasksProjectIds)) {
                    $allTasksProjectIds[] = $project->id; // Manager melihat SEMUA task
                }
            } else {
                // Sebagai Member biasa, HANYA melihat list projectnya (nanti di filter task miliknya)
                if (!in_array($project->id, $allTasksProjectIds) && !in_array($project->id, $assignedTasksProjectIds)) {
                    $assignedTasksProjectIds[] = $project->id;
                }
            }
        }

        // --- 2. PENYUSUNAN QUERY BUKAN GLOBAL, TAPI PER-PROJECT ---
        $query = Task::with(['project', 'assignees'])->whereNotNull('deadline');
        
        if ($projectId && $projectId != 'all') {
            $query->where('project_id', $projectId);
        }
        
        $query->where(function ($q) use ($user, $allTasksProjectIds, $assignedTasksProjectIds) {
            // Jika user punya project sbg Manager/Creator
            if (count($allTasksProjectIds) > 0) {
                $q->whereIn('project_id', $allTasksProjectIds);
            }

            // Jika user punya project sbg Member
            if (count($assignedTasksProjectIds) > 0) {
                if (count($allTasksProjectIds) > 0) {
                    $q->orWhere(function ($subQ) use ($user, $assignedTasksProjectIds) {
                        $subQ->whereIn('project_id', $assignedTasksProjectIds)
                            ->whereHas('assignees', function ($a) use ($user) {
                                 $a->where('users.id', $user->id); // Hanya task miliknya
                            });
                    });
                } else {
                    $q->whereIn('project_id', $assignedTasksProjectIds)
                    ->whereHas('assignees', function ($a) use ($user) {
                        $a->where('users.id', $user->id);
                    });
                }
            }

            // Tembok keamanan ekstrim: Jika tak punya project, pastikan kosong.
            if (empty($allTasksProjectIds) && empty($assignedTasksProjectIds)) {
                $q->whereNull('id'); 
            }
        });
        
        $tasks = $query->get();
        
        $today = \Carbon\Carbon::today();
        $tomorrow = \Carbon\Carbon::tomorrow();
        
        $events = [];
        foreach ($tasks as $task) {
            $isOverdue = $task->isOverdue();
            $taskDeadline = \Carbon\Carbon::parse($task->deadline);
            $isDueToday = $taskDeadline->isSameDay($today) && $task->status !== 'completed';
            $isDueTomorrow = $taskDeadline->isSameDay($tomorrow) && $task->status !== 'completed';
            
            // Evaluasi khusus PER-TASK untuk badge "is_manager"
            // Apakah di project INI dia Manager/Creator?
            $isManagerForThisTask = in_array($task->project_id, $allTasksProjectIds);

            // Urutan prioritas tampilan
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
                    'status' => \App\Models\Task::getStatusLabel($task->status, $isManagerForThisTask),
                    'priority' => ucfirst($task->priority),
                    'description' => $task->deskripsi ?? '',
                    'assigned_to' => $task->assignees->pluck('name')->implode(', '),
                    'is_manager' => $isManagerForThisTask, // Murni boolean untuk project saat ini
                    'is_overdue' => $isOverdue,
                    'is_due_today' => $isDueToday,
                    'is_due_tomorrow' => $isDueTomorrow
                ]
            ];
        }
        
        return response()->json($events);
    }
}