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

    public function restore(User $user, Task $task)
    {
        //
    }

    public function forceDelete(User $user, Task $task)
    {
        //
    }
}
