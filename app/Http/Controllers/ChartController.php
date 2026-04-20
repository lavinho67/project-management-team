<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Task;
use App\Models\Project;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class ChartController extends Controller
{
    // UPDATE METHOD INI: taskStatus() - UBAH KE BAR CHART

public function index()
{
    $user = Auth::user();

    if ($user->projects()->wherePivot('role', 'manager')->exists()) {
        $projects = $user->projects()->get();
    } else {
        $projectIds = $user->assignedTasks()->distinct()->pluck('project_id');
        $projects = Project::whereIn('id', $projectIds)->get();
    }

    return view('chart.index', compact('projects'));
}
public function taskStatus(Request $request)
{
    $user = Auth::user();
    $projectId = $request->get('project_id');
    
    $tasksQuery = $this->getTasksQuery($user, $projectId);
    $isManager = $this->isUserProjectManager($user, $projectId);
    
    $tasks = $tasksQuery->with('assignees')->select('tasks.id', 'tasks.judul', 'tasks.status')->get();
    $groupedStatuses = $tasks->groupBy('status');
    
    $labels = [];
    $data = [];
    $colors = [];
    $taskDetails = [];
    
    $orderedStatuses = ['pending', 'progress', 'review', 'completed'];
    
    $colorMap = [
        'pending' => '#f59e0b',
        'progress' => '#3b82f6',
        'review' => '#8b5cf6',
        'completed' => '#10b981'
    ];
    
    foreach ($orderedStatuses as $status) {
        $tasksInStatus = $groupedStatuses->get($status, collect());
        
        $labels[] = Task::getStatusLabel($status, $isManager);
        $data[] = $tasksInStatus->count();
        $colors[] = $colorMap[$status];
        $taskDetails[] = $this->formatTaskNames($tasksInStatus, $isManager);
    }
    
    return response()->json([
        'type' => 'status',
        'labels' => $labels,
        'data' => $data,
        'colors' => $colors,
        'taskDetails' => $taskDetails,
        'isManager' => $isManager
    ]);
}

    // UPDATE METHOD INI: completionTrend() - UBAH KE BAR CHART
public function completionTrend(Request $request)
{
    $user = Auth::user();
    $projectId = $request->get('project_id');
    
    $startDate = now()->subDays(14);
    
    $tasksQuery = $this->getTasksQuery($user, $projectId);
    $isManager = $this->isUserProjectManager($user, $projectId);
    
    $completedTasks = $tasksQuery->where('status', 'completed')
        ->where('tasks.updated_at', '>=', $startDate)
        ->with('assignees')
        ->select('tasks.id', 'tasks.judul', DB::raw('DATE(tasks.updated_at) as date'))
        ->orderBy('tasks.updated_at')
        ->get();
    
    $groupedByDate = $completedTasks->groupBy('date');
    
    $dates = [];
    $counts = [];
    $taskDetails = [];
    
    for ($i = 13; $i >= 0; $i--) {
        $date = now()->subDays($i)->format('Y-m-d');
        $dates[] = now()->subDays($i)->format('d M');
        
        $tasksOnDate = $groupedByDate->get($date, collect());
        $counts[] = $tasksOnDate->count();
        $taskDetails[] = $this->formatTaskNames($tasksOnDate, $isManager);
    }
    
    return response()->json([
        'type' => 'trend',
        'labels' => $dates,
        'data' => $counts,
        'taskDetails' => $taskDetails,
        'isManager' => $isManager
    ]);
}

    public function taskPriority(Request $request)
    {
        $user = Auth::user();
        $projectId = $request->get('project_id');
        $groupBy = $request->get('group_by', 'project');

        $tasksQuery = $this->getTasksQuery($user, $projectId);
        $isManager = $this->isUserProjectManager($user, $projectId);
        $tasks = $tasksQuery->where('status', '!=', 'completed')
                            ->with('assignees')
                            ->get();

        $labels = [];
        $highData = []; $mediumData = []; $lowData = [];
        $highDetails = []; $mediumDetails = []; $lowDetails = [];

        if ($groupBy == 'project') {
            $projects = Project::whereIn('id', $tasks->pluck('project_id')->unique())->get();

            foreach ($projects as $project) {
                $projectTasks = $tasks->where('project_id', $project->id);
                $labels[] = $project->nama;
                
                $highTasks = $projectTasks->where('priority', 'high');
                $mediumTasks = $projectTasks->where('priority', 'medium');
                $lowTasks = $projectTasks->where('priority', 'low');

                $highData[] = $highTasks->count();
                $mediumData[] = $mediumTasks->count();
                $lowData[] = $lowTasks->count();

                $highDetails[] = $this->formatTaskNames($highTasks, $isManager);
                $mediumDetails[] = $this->formatTaskNames($mediumTasks, $isManager);
                $lowDetails[] = $this->formatTaskNames($lowTasks, $isManager);
            }

            return response()->json([
                'type' => 'project',
                'labels' => $labels,
                'high' => $highData,
                'medium' => $mediumData,
                'low' => $lowData,
                'highDetails' => $highDetails,
                'mediumDetails' => $mediumDetails,
                'lowDetails' => $lowDetails,
                'isManager' => $isManager
            ]);

        } else {
            $memberIds = [];
            foreach ($tasks as $task) {
                foreach ($task->assignees as $assignee) {
                    $memberIds[] = $assignee->id;
                }
            }
            $members = User::whereIn('id', array_unique($memberIds))->get();

            foreach ($members as $member) {
                $memberTasks = $tasks->filter(function($task) use ($member) {
                    return $task->assignees->contains('id', $member->id);
                });
                $labels[] = $member->name;

                $highTasks = $memberTasks->where('priority', 'high');
                $mediumTasks = $memberTasks->where('priority', 'medium');
                $lowTasks = $memberTasks->where('priority', 'low');

                $highData[] = $highTasks->count();
                $mediumData[] = $mediumTasks->count();
                $lowData[] = $lowTasks->count();

                $highDetails[] = $this->formatTaskNames($highTasks, $isManager);
                $mediumDetails[] = $this->formatTaskNames($mediumTasks, $isManager);
                $lowDetails[] = $this->formatTaskNames($lowTasks, $isManager);
            }

            return response()->json([
                'type' => 'member',
                'labels' => $labels,
                'high' => $highData,
                'medium' => $mediumData,
                'low' => $lowData,
                'highDetails' => $highDetails,
                'mediumDetails' => $mediumDetails,
                'lowDetails' => $lowDetails,
                'isManager' => $isManager
            ]);
        }
    }

    public function getUserProjects()
    {
        $user = Auth::user();
        return response()->json($user->projects()->select('projects.id', 'projects.nama')->get());
    }

    private function formatTaskNames($tasksCollection, $isManager = false)
    {
        if ($tasksCollection->isEmpty()) {
            return [];
        }
        
        $list = $tasksCollection->take(5)->map(function ($task) use ($isManager) {
            $text = "- " . $task->judul;
            if ($isManager) {
                if ($task->assignees && $task->assignees->isNotEmpty()) {
                    $assigneeNames = $task->assignees->pluck('name')->implode(', ');
                    $text .= " (Assigned: " . $assigneeNames . ")";
                } else {
                    $text .= " (Unassigned)";
                }
            }
            return $text;
        })->values()->toArray();
        
        if ($tasksCollection->count() > 5) {
            $list[] = "... dan " . ($tasksCollection->count() - 5) . " lainnya";
        }
        
        return $list;
    }

    private function isUserProjectManager($user, $projectId)
    {
        if (!$projectId || $projectId === 'all') {
            $firstProject = $user->projects()->first();
            if (!$firstProject) return false;
            $projectId = $firstProject->id;
        }

        return $user->projects()
            ->wherePivot('role', 'manager')
            ->where('projects.id', $projectId)
            ->exists();
    }

    private function getTasksQuery($user, $projectId = null)
    {
        // Jika tidak ada project (atau masih 'all' sisa cache dropdown), ambil project pertama.
        if (!$projectId || $projectId === 'all') {
            $firstProject = $user->projects()->first();
            if (!$firstProject) {
                // Jika user tidak memiliki project sama sekali, kembalikan query kosong
                return Task::where('id', -1);
            }
            $projectId = $firstProject->id;
        }

        // Filter SELALU dibatasi ke satu project yang spesifik
        $query = Task::where('project_id', $projectId);

        // Periksa apakah di project INI user menjabat sebagai manager
        $isManager = $user->projects()
            ->wherePivot('role', 'manager')
            ->where('projects.id', $projectId)
            ->exists();

        // Jika dia member (bukan manager di project INI), batasi hanya pada task miliknya agar adil.
        if (!$isManager) {
            $query->whereHas('assignees', function ($q) use ($user) {
                $q->where('user_id', $user->id);
            });
        }

        return $query;
    }
}
