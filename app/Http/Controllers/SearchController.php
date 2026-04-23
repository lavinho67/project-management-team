<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Task;
use App\Models\Project;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class SearchController extends Controller
{
    public function search(Request $request)
    {
        $query = $request->get('q', '');
        
        if (!$query || strlen($query) < 2) {
            return response()->json([
                'tasks' => [],
                'projects' => [],
                'members' => [],
                'query' => $query
            ]);
        }
        
        try {
            $user = Auth::user();
            $isManager = $user->projects()->wherePivot('role', 'manager')->exists();
            
            // 1. Search TASKS
            $taskQuery = Task::where(function($q) use ($query) {
                $q->where('judul', 'like', "%{$query}%")
                ->orWhere('deskripsi', 'like', "%{$query}%");
            });
            
            if (!$isManager) {
                // Member biasa: hanya task yang assigned ke dia
                $taskQuery->whereHas('assignees', function($q) use ($user) {
                    $q->where('task_user.user_id', $user->id);
                });
            } else {
                // Manager: task dari project yang dia manage
                $projectIds = $user->projects()->pluck('projects.id');
                $taskQuery->whereIn('project_id', $projectIds);
            }
            
            $tasks = $taskQuery->with('project:id,nama')->limit(5)->get();
            
            // 2. Search PROJECTS
            $projects = Project::where(function($q) use ($query) {
                $q->where('nama', 'like', "%{$query}%")
                ->orWhere('deskripsi', 'like', "%{$query}%");
            })->whereHas('members', function($q) use ($user) {
                $q->where('project_members.user_id', $user->id);
            })->limit(5)->get();
            
            // 3. Search MEMBERS (hanya dari project user)
            $memberIds = $user->projects()->with('members')->get()
                ->pluck('members')->flatten()->pluck('id')->unique();
            
            $members = User::whereIn('id', $memberIds)
                ->where(function($q) use ($query) {
                    $q->where('name', 'like', "%{$query}%")
                    ->orWhere('email', 'like', "%{$query}%");
                })
                ->limit(5)
                ->get();
            
            return response()->json([
                'tasks' => $tasks,
                'projects' => $projects,
                'members' => $members,
                'query' => $query
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'tasks' => [],
                'projects' => [],
                'members' => [],
                'query' => $query,
                'error' => config('app.debug') ? $e->getMessage() : 'Search failed'
            ], 500);
        }
    }
}