<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BudgetItem extends Model
{
    protected $fillable = [
        'project_id', 'name', 'description', 'category', 'type',
        'estimated_amount', 'actual_amount', 'date', 'status',
        'created_by', 'invoice_number', 'vendor'
    ];

    protected $casts = [
        'date' => 'date',
        'estimated_amount' => 'decimal:2',
        'actual_amount' => 'decimal:2',
    ];

    public function project(): BelongsTo
    {
        return $this->belongsTo(Project::class);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function getVarianceAttribute(): float
    {
        return $this->actual_amount - $this->estimated_amount;
    }

    public function getStatusBadgeAttribute(): string
    {
        return match($this->status) {
            'approved' => 'badge-success',
            'paid' => 'badge-info',
            'pending' => 'badge-warning',
            'rejected' => 'badge-danger',
            default => 'badge-secondary'
        };
    }
}
