<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Task extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'project_id', 'title', 'description', 'status', 'priority',
        'assigned_to', 'created_by', 'due_date', 'estimated_hours', 'progress', 'order'
    ];

    protected $casts = [
        'due_date' => 'date',
    ];

    public function project(): BelongsTo
    {
        return $this->belongsTo(Project::class);
    }

    public function assignee(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function subtasks(): HasMany
    {
        return $this->hasMany(Subtask::class)->orderBy('order');
    }

    public function timeEntries(): HasMany
    {
        return $this->hasMany(TimeEntry::class);
    }

    public function getStatusBadgeAttribute(): string
    {
        return match($this->status) {
            'todo' => 'badge-secondary',
            'in_progress' => 'badge-primary',
            'review' => 'badge-warning',
            'done' => 'badge-success',
            default => 'badge-secondary'
        };
    }

    public function getCompletedSubtasksCountAttribute(): int
    {
        return $this->subtasks->where('is_completed', true)->count();
    }

    public function getTotalTimeMinutesAttribute(): int
    {
        return $this->timeEntries->sum('duration_minutes');
    }
}
