<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Project extends Model
{
    use HasFactory;

    protected $fillable = [
        'nama', 'deskripsi', 'created_by', 'deadline', 'status'
    ];

    protected $casts = [
        'deadline' => 'date'
    ];

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function members()
    {
        return $this->belongsToMany(User::class, 'project_members')
                    ->withPivot('role')
                    ->withTimestamps();
    }

    public function tasks()
    {
        return $this->hasMany(Task::class);
    }

    public function getProgressAttribute()
    {
        // Use loaded relation to avoid N+1 queries
        if ($this->relationLoaded('tasks')) {
            $total = $this->tasks->count();
            if ($total == 0) return 0;
            $completed = $this->tasks->where('status', 'completed')->count();
            return round(($completed / $total) * 100);
        }

        $total = $this->tasks()->count();
        if ($total == 0) return 0;
        $completed = $this->tasks()->where('status', 'completed')->count();
        return round(($completed / $total) * 100);
    }

    /**
     * Check if a user has the 'manager' role in this project.
     */
    public function isManager(User $user): bool
    {
        if ($this->relationLoaded('members')) {
            $member = $this->members->firstWhere('id', $user->id);
            return $member && $member->pivot->role === 'manager';
        }
        $member = $this->members()->where('user_id', $user->id)->first();
        return $member && $member->pivot->role === 'manager';
    }

    /**
     * Check if a user is a member of this project (any role).
     */
    public function isMember(User $user): bool
    {
        if ($this->relationLoaded('members')) {
            return $this->members->contains('id', $user->id);
        }
        return $this->members()->where('user_id', $user->id)->exists();
    }

    public function invitations()
    {
        return $this->hasMany(Invitation::class);
    }
}