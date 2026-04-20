<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Notification extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id', 'from_user_id', 'project_id', 'type', 'title', 'message', 'action_url', 'is_read', 'data'
    ];

    protected $casts = [
        'is_read' => 'boolean',
        'data' => 'array'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function fromUser()
    {
        return $this->belongsTo(User::class, 'from_user_id');
    }

    public function project()
    {
        return $this->belongsTo(Project::class);
    }

    public function scopeUnread($query)
    {
        return $query->where('is_read', false);
    }
}
