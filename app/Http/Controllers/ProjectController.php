<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Project;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class ProjectController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        $projects = $user->projects()->with('tasks')->get();

        $activeProjects = $projects->where('status', 'active');
        $completedProjects = $projects->where('status', 'completed');
        $archivedProjects = $projects->where('status', 'archived');
        
        $ownedProjects = Project::where('created_by', $user->id)
            ->with('tasks')
            ->get();

        return view('projects.index', compact(
            'activeProjects', 
            'completedProjects', 
            'archivedProjects', 
            'ownedProjects'
        ));
    }

    public function create()
    {
        return view('projects.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
            'deadline' => 'nullable|date|after:today'
        ]);

        $project = Project::create([
            'nama' => $request->nama,
            'deskripsi' => $request->deskripsi,
            'created_by' => Auth::id(),
            'deadline' => $request->deadline,
            'status' => 'active'
        ]);

        $project->members()->attach(Auth::id(), ['role' => 'manager']);

        return redirect()->route('projects.show', $project)
            ->with('success', 'Project berhasil dibuat!');
    }
    
    public function show(Project $project)
    {
        $this->authorize('view', $project);

        $project->load(['tasks' => function($query){
            $query->orderBy('order_column');
        }, 'tasks.assignees', 'members']);

        $members = User::whereNotIn('id', $project->members->pluck('id'))
            ->get();

        $isManager = $project->isManager(Auth::user());

        return view('projects.show', compact('project', 'members', 'isManager'));
    }

    public function edit(Project $project)
    {
        $this->authorize('update', $project);

        return view('projects.edit', compact('project'));
    }

    public function update(Request $request, Project $project)
    {
        $this->authorize('update', $project);

        $request->validate([
            'nama' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
            'deadline' => 'nullable|date',
            'status' => 'required|in:active,completed,archived'
        ]);

        $project->update($request->only(['nama', 'deskripsi', 'deadline', 'status']));

        return redirect()->route('projects.show', $project)
            ->with('success', 'Project berhasil diupdate!');
    }

    public function destroy(Project $project)
    {
        $this->authorize('delete', $project);

        $project->delete();

        return redirect()->route('projects.index')
            ->with('success', 'Project berhasil dihapus!');
    }

    public function addMember(Request $request, Project $project)
    {
        $this->authorize('update', $project);

        $request->validate([
            'user_id' => 'required|exists:users,id',
            'role' => 'required|in:manager,member'
        ]);

        if ($project->members->contains($request->user_id)){
            return back()->with('error', 'User sudah menjadi member!');
        }

        $project->members()->attach($request->user_id, [
            'role' => $request->role
        ]);

        return back()->with('success', 'Member berhasil ditambahkan!');
    }

    public function removeMember(Project $project, User $user)
    {
        $this->authorize('update', $project);

        if ($project->created_by == $user->id){
            return back()->with('error', 'Tidak bisa menghapus creator project!');
        }

        $project->members()->detach($user->id);

        return back()->with('success', 'Member berhasil dihapus!');
    }
}