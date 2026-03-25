<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Task extends Model
{
    use HasFactory;

    protected $fillable = [
        'project_id', 'judul', 'deskripsi', 'assigned_to',
        'created_by', 'deadline', 'priority', 'status', 'order_column'
    ];

    protected $casts = [
        'deadline' => 'date'
    ];

    public function project()
    {
        return $this->belongsTo(Project::class);
    }

    public function assignees()
    {
        return $this->belongsToMany(User::class, 'task_user')
                    ->withTimestamps();
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function comments()
    {
        return $this->hasMany(TaskComment::class);
    }

    public function attachments()
    {
        return $this->hasMany(TaskAttachment::class);
    }

    public function subtasks()
    {
        return $this->hasMany(Subtask::class);
    }

    public function statusUpdates()
    {
        return $this->hasMany(TaskStatusUpdate::class);
    }

    public function isAssignedTo(User $user)
    {
        return $this->assignees->contains($user->id);
    }

    public function getAssigneeNamesAttribute()
    {
        return $this->assignees->pluck('name')->implode(', ');
    }

    public function getAssigneeCountAttribute()
    {
        return $this->assignees->count();
    }
}