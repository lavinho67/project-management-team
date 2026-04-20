<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Project;
use App\Models\Task;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Carbon\Carbon;
use App\Services\TaskDeadlineService;

class MonitoringController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index(Request $request)
    {
        $user = Auth::user();
        
        // Cek apakah user adalah manager atau admin
        $isManager = $user->hasRole('admin') || $user->isManagerOfAnyProject();
        
        if (!$isManager) {
            abort(403, 'Only managers and admins can access monitoring.');
        }
        
        $today = Carbon::today();
        $tomorrow = Carbon::tomorrow();
        
        // 1. Ambil semua project yang dikelola user untuk pilihan dropdown
        if ($user->hasRole('admin')) {
            $allManagedProjects = Project::all();
        } else {
            $allManagedProjects = $user->projects()->wherePivot('role', 'manager')->get();
        }
        
        $isSingleProjectUser = $allManagedProjects->count() === 1;
        
        $rawSelectedProject = $request->get('project_id');
        if ($isSingleProjectUser) {
            $selectedProjectId = $allManagedProjects->first()->id;
        } else {
            $selectedProjectId = $rawSelectedProject && $rawSelectedProject != 'all' ? $rawSelectedProject : 'all';
        }
        
        $isAllProjects = ($selectedProjectId === 'all');
        
        // 2. Filter data berdasarkan pilihan
        if (!$isAllProjects) {
            $projectIdsForQuery = [$selectedProjectId];
            $displayProjects = Project::where('id', $selectedProjectId)->with('tasks', 'members')->get();
            $activeProjectName = $displayProjects->first()->nama;
        } else {
            $projectIdsForQuery = $allManagedProjects->pluck('id');
            $displayProjects = $allManagedProjects->load('tasks', 'members');
            $activeProjectName = 'All Projects';
        }
        
        // 3. Ambil semua member (dari project yang difilter) - Optimasi Eager Loading
        $members = User::whereHas('projects', function($q) use ($projectIdsForQuery) {
            $q->whereIn('projects.id', $projectIdsForQuery);
        })->get();
        
        // Caching monitoring data (10 menit) bedasarkan user dan filter
        $cacheKey = "monitoring_data_user_{$user->id}_project_{$selectedProjectId}";
        
        $dashboardData = Cache::remember($cacheKey, now()->addMinutes(10), function() use ($projectIdsForQuery, $members, $displayProjects, $isAllProjects) {
            $deadlineService = app(TaskDeadlineService::class);
            // Ambil semua tasks dari project yang difilter (Single Query Optimization)
            $allTasks = Task::with('assignees')->whereIn('project_id', $projectIdsForQuery)->get();
            
            // 4. Member Workload (In-memory filtering with Service)
            $memberWorkload = [];
            
            if ($isAllProjects) {
                foreach ($displayProjects as $project) {
                    $projectTasks = $allTasks->where('project_id', $project->id);
                    foreach ($project->members as $member) {
                        $tasks = $projectTasks->filter(function($task) use ($member) {
                            return $task->assignees->contains('id', $member->id);
                        });
                        $workload = $deadlineService->calculateMemberWorkload($member, $tasks);
                        $workload['project_name'] = $project->nama;
                        $memberWorkload[] = $workload;
                    }
                }
            } else {
                foreach ($members as $member) {
                    $tasks = $allTasks->filter(function($task) use ($member) {
                        return $task->assignees->contains('id', $member->id);
                    });
                    $workload = $deadlineService->calculateMemberWorkload($member, $tasks);
                    $memberWorkload[] = $workload;
                }
            }
            
            // 5. Project Health (In-memory filtering with Service)
            $projectHealth = [];
            foreach ($displayProjects as $project) {
                $tasks = $allTasks->where('project_id', $project->id);
                $projectHealth[] = $deadlineService->calculateProjectHealth($project, $tasks);
            }
            
            return [
                'memberWorkload' => $memberWorkload,
                'projectHealth' => $projectHealth
            ];
        });

        $memberWorkload = $dashboardData['memberWorkload'];
        $projectHealth = $dashboardData['projectHealth'];
        
        // 6. Quick Stats
        $totalMembers = $members->count();
        $totalProjects = $displayProjects->count();
        $totalActiveTasks = Task::whereIn('project_id', $projectIdsForQuery)->where('status', '!=', 'completed')->count();
        $totalOverdue = collect($memberWorkload)->sum('overdue');
        $totalCompletedLate = collect($memberWorkload)->sum('completed_late');
        
        $avgCompletionRate = count($projectHealth) > 0 
            ? round(collect($projectHealth)->avg('progress')) : 0;
            
        $avgOnTimeRate = count($projectHealth) > 0 
            ? round(collect($projectHealth)->avg('on_time_rate')) : 0;
        
        return view('monitoring.index', compact(
            'memberWorkload',
            'projectHealth',
            'totalMembers',
            'totalProjects',
            'totalActiveTasks',
            'totalOverdue',
            'totalCompletedLate',
            'avgCompletionRate',
            'avgOnTimeRate',
            'allManagedProjects', // Kirim untuk dropdown
            'selectedProjectId',
            'isSingleProjectUser',
            'isAllProjects',
            'activeProjectName'
        ));
    }
}