<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TaskStatusUpdate extends Model
{
    use HasFactory;
    protected $fillable = [
        'task_id', 'user_id', 'dari_status', 'ke_status', 'keterangan'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
