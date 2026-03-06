<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Project extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'name', 'description', 'status', 'priority',
        'start_date', 'end_date', 'budget', 'budget_spent',
        'color', 'manager_id', 'created_by', 'progress'
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
        'budget' => 'decimal:2',
        'budget_spent' => 'decimal:2',
    ];

    public function manager(): BelongsTo
    {
        return $this->belongsTo(User::class, 'manager_id');
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function members(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'project_user')
            ->withPivot('role')
            ->withTimestamps();
    }

    public function tasks(): HasMany
    {
        return $this->hasMany(Task::class);
    }

    public function timeEntries(): HasMany
    {
        return $this->hasMany(TimeEntry::class);
    }

    public function meetings(): HasMany
    {
        return $this->hasMany(Meeting::class);
    }

    public function calls(): HasMany
    {
        return $this->hasMany(ProjectCall::class);
    }

    public function documents(): HasMany
    {
        return $this->hasMany(Document::class);
    }

    public function budgetItems(): HasMany
    {
        return $this->hasMany(BudgetItem::class);
    }

    public function getStatusBadgeAttribute(): string
    {
        return match($this->status) {
            'active' => 'badge-success',
            'on_hold' => 'badge-warning',
            'completed' => 'badge-info',
            'cancelled' => 'badge-danger',
            default => 'badge-secondary'
        };
    }

    public function getPriorityBadgeAttribute(): string
    {
        return match($this->priority) {
            'urgent' => 'badge-danger',
            'high' => 'badge-warning',
            'medium' => 'badge-info',
            'low' => 'badge-secondary',
            default => 'badge-secondary'
        };
    }

    public function getBudgetUsagePercentAttribute(): float
    {
        if ($this->budget <= 0) return 0;
        return min(100, round(($this->budget_spent / $this->budget) * 100, 1));
    }
}
