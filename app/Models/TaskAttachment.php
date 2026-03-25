<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TaskAttachment extends Model
{ 
    use HasFactory;
    protected $fillable = [
        'task_id', 'user_id', 'file_name', 'file_path', 'file_type', 'file_size'
    ];
}
