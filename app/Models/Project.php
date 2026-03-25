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
        $total = $this->tasks()->count();
        if ($total == 0) return 0;

        $completed = $this->tasks()->where('status', 'completed')->count();
        return round(($completed / $total) * 100);
    }

    public function invitations()
    {
        return $this->hasMany(Invitation::class);
    }
}