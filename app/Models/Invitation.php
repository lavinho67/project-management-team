<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Invitation extends Model
{
    use HasFactory;

    protected $fillable = [
        'project_id', 'sender_id', 'email', 'token', 'role', 'status', 'expires_at'
    ];

    protected $casts = [
        'expires_at' => 'datetime'
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($invitation){
            $invitation->token = $invitation->token ?? Str::random(60);
            $invitation->expires_at = $invitation->expires_at ?? now()->addDays(7);
        });
    }

    public function project()
    {
        return $this->belongsTo(Project::class);
    }

    public function sender()
    {
        return $this->belongsTo(User::class, 'sender_id');
    }

    public function isExpired()
    {
        return $this->expires_at && $this->expires_at->isPast();
    }

    public function accept()
    {
        if ($this->status !== 'pending' || $this->isExpired()){
            return false;
        }

        $user = User::where('email', $this->email)->first();

        if ($user) {
            $this->project->members()->syncWithoutDetaching([
                $user->id => ['role' => $this->role]
            ]);

            $this->update(['status' => 'accepted']);
            return true;
        }

        return false;
    }

    public function decline()
    {
        if ($this->status !== 'pending'){
            return false;
        }

        $this->update(['status' => 'declined']);
        return true;
    }
}
