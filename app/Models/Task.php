<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;
use Carbon\Carbon;

class Task extends Model
{
    use HasFactory;

    // ==================== STATUS FLOW CONSTANTS ====================

    const STATUS_FLOW = ['pending', 'progress', 'review', 'completed'];

    const STATUS_LABELS = [
        'pending'        => 'Pending',
        'progress'       => 'In Progress',
        'review'         => 'Awaiting Approval',
        'completed'      => 'Completed',
        'overdue'        => 'Overdue',
        'completed_late' => 'Completed (Late)',
    ];

    const STATUS_BADGES = [
        'pending'        => 'secondary',
        'progress'       => 'info',
        'review'         => 'purple',
        'completed'      => 'success',
        'overdue'        => 'danger text-glow-danger',
        'completed_late' => 'dark border border-secondary',
    ];

    // ==================== STATUS FLOW HELPERS ====================

    /**
     * Get the numeric index of a status in the flow
     */
    public static function getStatusIndex(string $status): int
    {
        $index = array_search($status, self::STATUS_FLOW);
        return $index !== false ? $index : -1;
    }

    /**
     * Check if transition is exactly 1 step forward
     */
    public static function isOneStepForward(string $from, string $to): bool
    {
        $fromIdx = self::getStatusIndex($from);
        $toIdx = self::getStatusIndex($to);
        return $fromIdx >= 0 && $toIdx >= 0 && ($toIdx - $fromIdx) === 1;
    }

    /**
     * Check if transition is backward (downgrade)
     */
    public static function isBackwardTransition(string $from, string $to): bool
    {
        $fromIdx = self::getStatusIndex($from);
        $toIdx = self::getStatusIndex($to);
        return $fromIdx >= 0 && $toIdx >= 0 && $toIdx < $fromIdx;
    }

    /**
     * Get the human-readable label for a status value
     */
    public static function getStatusLabel(string $status, ?bool $isManager = null): string
    {
        if ($status === 'review' && $isManager !== null) {
            return $isManager ? 'Awaiting Approval' : 'In Review';
        }
        return self::STATUS_LABELS[$status] ?? ucfirst($status);
    }

    /**
     * Get the badge CSS class for a status value
     */
    public static function getStatusBadge(string $status): string
    {
        return self::STATUS_BADGES[$status] ?? 'secondary';
    }

    /**
     * Get next allowed forward status (or null if at end)
     */
    public static function getNextStatus(string $currentStatus): ?string
    {
        $idx = self::getStatusIndex($currentStatus);
        if ($idx >= 0 && $idx < count(self::STATUS_FLOW) - 1) {
            return self::STATUS_FLOW[$idx + 1];
        }
        return null;
    }

    protected $fillable = [
        'project_id', 'judul', 'deskripsi',
        'created_by', 'deadline', 'priority', 'status', 'order_column', 'notified_h0', 'notified_h1', 'notified_overdue', 'completed_at'
    ];

    protected static function boot()
    {
        parent::boot();

        // Delete physical attachment files from disk when a task is deleted
        static::deleting(function ($task) {
            foreach ($task->attachments as $attachment) {
                Storage::disk('public')->delete($attachment->file_path);
            }
        });
    }

    protected $casts = [
        'deadline' => 'date',
        'notified_h0' => 'boolean',
        'notified_h1' => 'boolean',
        'notified_overdue' => 'boolean',
        'completed_at' => 'datetime'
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

    // ==================== QUERY SCOPES ====================

    /**
     * Scope untuk mendapatkan tasks yang belum dinotifikasi H-1 (deadline besok)
     */
    public function scopeDeadlineTomorrow($query)
    {
        return $query->whereDate('deadline', Carbon::tomorrow())
                     ->where('notified_h1', false)
                     ->where('status', '!=', 'completed');
    }

    /**
     * Scope untuk mendapatkan tasks yang belum dinotifikasi H-0 (deadline hari ini)
     */
    public function scopeDeadlineToday($query)
    {
        return $query->whereDate('deadline', Carbon::today())
                     ->where('notified_h0', false)
                     ->where('status', '!=', 'completed');
    }

    /**
     * Scope untuk mendapatkan tasks dengan deadline yang akan datang (H-1 dan H-0)
     */
    public function scopeUpcomingDeadlines($query)
    {
        return $query->where(function ($subQuery) {
            $subQuery->where(function ($q) {
                $q->whereDate('deadline', Carbon::tomorrow())
                  ->where('notified_h1', false);
            })->orWhere(function ($q) {
                $q->whereDate('deadline', Carbon::today())
                  ->where('notified_h0', false);
            });
        })->where('status', '!=', 'completed');
    }

    /**
     * Scope untuk mendapatkan tasks yang sudah lewat deadline
     */
    public function scopeOverdue($query)
    {
        return $query->whereDate('deadline', '<', Carbon::today())
                     ->where('status', '!=', 'completed');
    }

    /**
     * Scope untuk mendapatkan tasks yang selesai tapi terlambat
     */
    public function scopeCompletedLate($query)
    {
        return $query->where('status', 'completed')
                     ->whereNotNull('completed_at')
                     ->whereNotNull('deadline')
                     ->whereRaw('DATE(completed_at) > deadline');
    }

    /**
     * Scope untuk mendapatkan tasks dengan deadline dalam beberapa hari ke depan
     */
    public function scopeDeadlineWithinDays($query, $days = 7)
    {
        return $query->whereDate('deadline', '>=', Carbon::today())
                     ->whereDate('deadline', '<=', Carbon::today()->addDays($days))
                     ->where('status', '!=', 'completed');
    }

    // ==================== HELPER METHODS ====================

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

    /**
     * Cek apakah deadline task adalah hari ini
     */
    public function isDeadlineToday()
    {
        return $this->deadline && $this->deadline->isToday();
    }

    /**
     * Cek apakah deadline task adalah besok
     */
    public function isDeadlineTomorrow()
    {
        return $this->deadline && $this->deadline->isTomorrow();
    }

    /**
     * Cek apakah task sudah lewat deadline
     */
    public function isOverdue()
    {
        return $this->deadline && $this->deadline->lt(Carbon::today()) && $this->status !== 'completed';
    }

    /**
     * Get days remaining until deadline
     */
    public function daysUntilDeadline()
    {
        if (!$this->deadline) {
            return null;
        }

        return Carbon::today()->diffInDays($this->deadline, false);
    }

    // ==================== SOFT DEADLINE HELPERS ====================

    /**
     * Mengecek apakah task selesai melewati deadline
     */
    public function isCompletedLate()
    {
        if ($this->status !== 'completed' || !$this->deadline || !$this->completed_at) {
            return false;
        }

        return $this->completed_at->copy()->startOfDay()->gt($this->deadline);
    }

    /**
     * Menghitung jumlah hari keterlambatan penyelesaian task
     */
    public function getLateDaysAttribute()
    {
        if (!$this->isCompletedLate()) {
            return 0;
        }

        return $this->deadline->diffInDays($this->completed_at->copy()->startOfDay());
    }

    /**
     * Mendapatkan status untuk tampilan (computed status)
     * Menggabungkan status database dengan logika deadline
     */
    public function getDisplayStatusAttribute()
    {
        if ($this->isCompletedLate()) {
            return 'completed_late';
        }

        if ($this->isOverdue()) {
            return 'overdue';
        }

        return $this->status;
    }
}