<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Task;
use App\Models\Project;
use App\Models\TaskComment;
use App\Models\TaskAttachment;
use App\Models\Subtask;
use App\Events\TaskUpdated;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class TaskController extends Controller
{
    public function create(Request $request)
    {
        $project = Project::findOrFail($request->project_id);
        $this->authorize('update', $project);

        $members = $project->members;

        return view('tasks.create', compact('project', 'members'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'project_id' => 'required|exists:projects,id',
            'judul' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
            'assignee_ids' => 'nullable|array',
            'assignee_ids.*' => 'exists:users,id',
            'deadline' => 'nullable|date',
            'priority' => 'required|in:high,medium,low'
        ]);

        $project = Project::findOrFail($request->project_id);
        $this->authorize('update', $project);

        $lastOrder = Task::where('project_id', $request->project_id)
            ->max('order_column') ?? 0;

        $task = Task::create([
            'project_id' => $request->project_id,
            'judul' => $request->judul,
            'deskripsi' => $request->deskripsi,
            'created_by' => Auth::id(),
            'deadline' => $request->deadline,
            'priority' => $request->priority,
            'status' => 'pending',
            'order_column' => $lastOrder + 1
        ]);

        if ($request->has('assignee_ids')) {
            $task->assignees()->sync($request->assignee_ids);
        }

        return redirect()->route('projects.show', $request->project_id)
            ->with('success', 'Task berhasil ditambahkan!');
    }

    public function show(Task $task)
    {
        $this->authorize('view', $task);

        $task->load([
            'project.members',
            'assignees', 
            'creator', 
            'comments.user', 
            'attachments',
            'subtasks',
            'statusUpdates' => function($query) {
                $query->latest()->with('user');
            }
        ]);

        $isManager = $task->project->isManager(Auth::user());
        $canEdit = $isManager || $task->isAssignedTo(Auth::user());

        return view('tasks.show', compact('task', 'isManager', 'canEdit'));
    }

    public function edit(Task $task)
    {
        $this->authorize('update', $task);

        $project = $task->project;
        $members = $project->members;
        $isManager = $project->isManager(Auth::user());

        return view('tasks.edit', compact('task', 'project', 'members', 'isManager'));
    }

    public function update(Request $request, Task $task)
    {
        $this->authorize('update', $task);

        $request->validate([
            'judul' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
            'assignee_ids' => 'nullable|array',
            'assignee_ids.*' => 'exists:users,id',
            'deadline' => 'nullable|date',
            'priority' => 'required|in:high,medium,low',
            'status' => 'required|in:pending,progress,review,completed'
        ]);

        // Validate status transition if status is changing
        $oldStatus = $task->status;
        if ($oldStatus !== $request->status) {
            $statusError = $this->validateStatusTransition($request, $task, $request->status);
            if ($statusError) return $statusError;
        }

        $oldDeadline = $task->deadline ? $task->deadline->format('Y-m-d') : null;
        $newDeadline = $request->deadline;

        app(\App\Services\TaskDeadlineService::class)->handleTaskStatusUpdate($task, $request->status);

        $updateData = [
            'judul' => $request->judul,
            'deskripsi' => $request->deskripsi,
            'deadline' => $request->deadline,
            'priority' => $request->priority,
            'status' => $request->status,
            'completed_at' => $task->completed_at
        ];

        if ($oldDeadline !== $newDeadline) {
            $updateData['notified_h0'] = false;
            $updateData['notified_h1'] = false;
            $updateData['notified_overdue'] = false;
        }

        $task->update($updateData);

        if ($request->has('assignee_ids')) {
            $task->assignees()->sync($request->assignee_ids);
        } else {
            $task->assignees()->sync([]);
        }

        if ($oldStatus != $request->status){
            $task->statusUpdates()->create([
                'user_id' => Auth::id(),
                'dari_status' => $oldStatus,
                'ke_status' => $request->status
            ]);
        }
        
        $this->clearMonitoringCache($task);

        return redirect()->route('tasks.show', $task)
            ->with('success', 'Task berhasil di update!');
    }

    public function destroy(Task $task)
    {
        $this->authorize('delete', $task);

        $projectId = $task->project_id;

        // Attachment files are cleaned up by Task model's deleting event
        $task->delete();

        return redirect()->route('projects.show', $projectId)
            ->with('success', 'Task berhasil dihapus!');
    }

    public function updateStatus(Request $request, Task $task)
    {
        $request->validate([
            'status' => 'required|in:pending,progress,review,completed'
        ]);

        // Validate status transition via Policy
        $statusError = $this->validateStatusTransition($request, $task, $request->status);
        if ($statusError) return $statusError;

        $oldStatus = $task->status;

        // Skip if status is the same
        if ($oldStatus === $request->status) {
            if ($request->ajax()) {
                return response()->json(['success' => true, 'project_progress' => $task->project->progress]);
            }
            return back();
        }

        app(\App\Services\TaskDeadlineService::class)->handleTaskStatusUpdate($task, $request->status);

        $task->update([
            'status' => $request->status,
            'completed_at' => $task->completed_at
        ]);

        $task->statusUpdates()->create([
            'user_id' => Auth::id(),
            'dari_status' => $oldStatus,
            'ke_status' => $request->status,
            'keterangan' => $request->keterangan
        ]);

        $this->clearMonitoringCache($task);

        foreach ($task->assignees as $assignee) {
            event(new TaskUpdated($task, $assignee->id, 'Task status updated'));
        }
        broadcast(new \App\Events\TaskStatusUpdated($task))->toOthers();

        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'project_progress' => $task->project->progress
            ]);
        }

        return back()->with('success', 'Status task berhasil diperbarui!');
    }

    public function addComment(Request $request, Task $task)
    {
        $this->authorize('view', $task);

        $request->validate([
            'komentar' => 'required|string'
        ]);

        $comment = $task->comments()->create([
            'user_id' => Auth::id(),
            'komentar' => $request->komentar
        ]);

        if($request->ajax()){
            return response()->json([
                'success' => true,
                'comment' => $comment->load('user')
            ]);
        }

        return back()->with('success', 'Komentar ditambahkan!');
    }

    public function addAttachment(Request $request, Task $task)
    {
        $this->authorize('update', $task);

        $request->validate([
            'file' => 'required|file|max:10240|mimes:jpg,jpeg,png,gif,webp,pdf,doc,docx,xls,xlsx,ppt,pptx,txt,zip,rar'
        ]);

        $file = $request->file('file');
        $path = $file->store('task-attachments', 'public');

        $attachment = $task->attachments()->create([
            'user_id' => Auth::id(),
            'file_name' => $file->getClientOriginalName(),
            'file_path' => $path,
            'file_type' => $file->getClientMimeType(),
            'file_size' => $file->getSize()
        ]);

        return back()->with('success', 'File berhasil diupload!');
    }

    public function reorder(Request $request)
    {
        $request->validate([
            'tasks' => 'required|array',
            'tasks.*.id' => 'required|exists:tasks,id',
            'tasks.*.order_column' => 'required|integer'
        ]);

        $projectId = null;

        foreach ($request->tasks as $item){
            $task = Task::find($item['id']);
            if($task) {
                if(!$projectId) $projectId = $task->project_id;
                $task->update([
                    'order_column' => $item['order_column']
                ]);
            }
        }

        if ($projectId) {
            broadcast(new \App\Events\TaskReordered($request->tasks, $projectId))->toOthers();
        }

        return response()->json(['success' => true]);
    }

    public function addSubtask(Request $request, Task $task)
    {
        $request->validate([
            'title' => 'required|string|max:255'
        ]);

        $subtask = $task->subtasks()->create([
            'title' => $request->title,
            'is_completed' => false
        ]);

        if ($request->ajax()) {
            return response()->json(['success' => true, 'subtask' => $subtask]);
        }

        return back()->with('success', 'Subtask ditambahkan!');
    }

    public function toggleSubtask(Request $request, Subtask $subtask)
    {
        $subtask->update([
            'is_completed' => $request->is_completed
        ]);

        return response()->json(['success' => true, 'is_completed' => $subtask->is_completed]);
    }

    public function deleteSubtask(Subtask $subtask)
    {
        $subtask->delete();

        if (request()->ajax()) {
            return response()->json(['success' => true]);
        }

        return back()->with('success', 'Subtask dihapus!');
    }

    /**
     * Validate status transition using Policy. Returns error response or null if allowed.
     */
    private function validateStatusTransition(Request $request, Task $task, string $newStatus)
    {
        $response = app(\App\Policies\TaskPolicy::class)->changeStatus(Auth::user(), $task, $newStatus);

        if ($response->denied()) {
            $message = $response->message() ?: 'Perubahan status tidak diizinkan.';
            if ($request->ajax()) {
                return response()->json(['success' => false, 'message' => $message], 403);
            }
            return back()->with('error', $message);
        }

        return null; // Allowed
    }

    private function clearMonitoringCache(Task $task)
    {
        $project = $task->project;
        $managers = $project->members()->wherePivot('role', 'manager')->get();
        $admins = \App\Models\User::where('role', 'admin')->get();

        $usersToClear = $managers->merge($admins);
        foreach ($usersToClear as $user) {
            \Illuminate\Support\Facades\Cache::forget("monitoring_data_user_{$user->id}_project_{$project->id}");
            \Illuminate\Support\Facades\Cache::forget("monitoring_data_user_{$user->id}_project_all");
        }
    }
}
