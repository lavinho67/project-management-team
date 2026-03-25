<?php

namespace App\Events;

use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PresenceChannel;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcastNow;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class TaskReordered implements ShouldBroadcastNow
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public $tasks;
    public $project_id;

    public function __construct($tasks, $project_id)
    {
        $this->tasks = $tasks;
        $this->project_id = $project_id;
    }

    public function broadcastOn()
    {
        return new PrivateChannel('project.' . $this->project_id);
    }
}
