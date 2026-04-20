<?php

namespace App\Policies;

use App\Models\Task;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class TaskPolicy
{
    use HandlesAuthorization;

    public function viewAny(User $user)
    {
        //
    }

    public function view(User $user, Task $task): bool
    {
        return $task->project->members->contains($user->id);
    }

    public function create(User $user)
    {
        //
    }

    public function update(User $user, Task $task): bool
    {
        $member = $task->project->members()->where('user_id', $user->id)->first();
        return ($member && $member->pivot->role === 'manager') ||
                $task->isAssignedTo($user);
    }

    public function delete(User $user, Task $task): bool
    {
        $member = $task->project->members()->where('user_id', $user->id)->first();
        return $member && $member->pivot->role === 'manager';
    }

    /**
     * Determine if the user can change the task status to a given new status.
     *
     * Rules:
     * 1. User must be project manager OR task assignee
     * 2. Same status = always allowed (no-op)
     * 3. Forward: only 1 step at a time; 'completed' only by manager
     * 4. Backward: only manager (review→progress for rejection, etc.)
     */
    public function changeStatus(User $user, Task $task, string $newStatus): \Illuminate\Auth\Access\Response
    {
        $project = $task->project;
        $isManager = $project->isManager($user);
        $isAssignee = $task->isAssignedTo($user);

        // Must be manager or assignee
        if (!$isManager && !$isAssignee) {
            return \Illuminate\Auth\Access\Response::deny('Anda tidak memiliki akses untuk mengubah status task ini.');
        }

        $oldStatus = $task->status;

        // Same status = no-op, allow
        if ($oldStatus === $newStatus) {
            return \Illuminate\Auth\Access\Response::allow();
        }

        // Forward transition
        if (Task::getStatusIndex($newStatus) > Task::getStatusIndex($oldStatus)) {
            // Must be exactly 1 step forward
            if (!Task::isOneStepForward($oldStatus, $newStatus)) {
                $nextStatus = Task::getNextStatus($oldStatus);
                $nextLabel = $nextStatus ? Task::getStatusLabel($nextStatus) : '-';
                return \Illuminate\Auth\Access\Response::deny(
                    "Status hanya dapat diubah secara bertahap. Dari '" . Task::getStatusLabel($oldStatus) . "' hanya bisa ke '{$nextLabel}'."
                );
            }

            // Only manager can approve to completed
            if ($newStatus === 'completed' && !$isManager) {
                return \Illuminate\Auth\Access\Response::deny(
                    "Hanya manager yang dapat menyelesaikan task. Ubah ke 'Awaiting Approval' agar manager dapat mereview."
                );
            }

            return \Illuminate\Auth\Access\Response::allow();
        }

        // Backward transition — only manager
        if (Task::isBackwardTransition($oldStatus, $newStatus)) {
            if (!$isManager) {
                return \Illuminate\Auth\Access\Response::deny('Hanya manager yang dapat mengembalikan status task.');
            }
            return \Illuminate\Auth\Access\Response::allow();
        }

        return \Illuminate\Auth\Access\Response::deny('Transisi status tidak valid.');
    }

    public function restore(User $user, Task $task)
    {
        //
    }

    public function forceDelete(User $user, Task $task)
    {
        //
    }
}
