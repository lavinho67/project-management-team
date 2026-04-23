<?php

namespace App\Events;

use App\Models\Task;
use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class TaskUpdated implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public $task;
    public $userId;
    public $message;

    public function __construct(Task $task, $userId = null, $message = 'Task updated')
    {
        $this->task = $task;
        $this->userId = $userId;
        $this->message = $message;
    }

    public function broadcastOn()
    {
        if ($this->userId) {
            return new PrivateChannel('user.' . $this->userId);
        }
        return new PrivateChannel('project.' . $this->task->project_id);
    }

    public function broadcastAs()
    {
        return 'task.updated';
    }
}
