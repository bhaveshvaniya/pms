<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Document extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'project_id', 'title', 'description', 'file_path', 'file_name',
        'file_type', 'file_size', 'category', 'uploaded_by', 'version'
    ];

    public function project(): BelongsTo
    {
        return $this->belongsTo(Project::class);
    }

    public function uploader(): BelongsTo
    {
        return $this->belongsTo(User::class, 'uploaded_by');
    }

    public function getFileSizeFormattedAttribute(): string
    {
        $bytes = $this->file_size;
        if ($bytes >= 1073741824) return number_format($bytes / 1073741824, 2) . ' GB';
        if ($bytes >= 1048576) return number_format($bytes / 1048576, 2) . ' MB';
        if ($bytes >= 1024) return number_format($bytes / 1024, 2) . ' KB';
        return $bytes . ' bytes';
    }

    public function getFileIconAttribute(): string
    {
        return match(true) {
            str_contains($this->file_type, 'pdf') => '📄',
            str_contains($this->file_type, 'image') => '🖼️',
            str_contains($this->file_type, 'word') || str_contains($this->file_name, '.doc') => '📝',
            str_contains($this->file_type, 'excel') || str_contains($this->file_name, '.xls') => '📊',
            str_contains($this->file_type, 'zip') || str_contains($this->file_type, 'rar') => '🗜️',
            default => '📎'
        };
    }
}
