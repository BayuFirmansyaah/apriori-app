<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PipelineLog extends Model
{
    protected $fillable = [
        'activity_id',
        'level',
        'step',
        'message',
        'context',
        'duration_ms',
        'memory_mb',
        'logged_at',
    ];

    protected $casts = [
        'context' => 'array',
        'duration_ms' => 'float',
        'memory_mb' => 'float',
        'logged_at' => 'datetime',
    ];

    /**
     * Relasi ke Activity.
     */
    public function activity(): BelongsTo
    {
        return $this->belongsTo(Activity::class);
    }

    /**
     * Scope: filter by level.
     */
    public function scopeLevel($query, string $level)
    {
        return $query->where('level', $level);
    }

    /**
     * Scope: filter by step.
     */
    public function scopeStep($query, string $step)
    {
        return $query->where('step', $step);
    }

    /**
     * Scope: only errors and warnings.
     */
    public function scopeProblems($query)
    {
        return $query->whereIn('level', ['error', 'critical', 'warning']);
    }
}
