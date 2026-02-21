<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Activity extends Model
{
    protected $fillable = [
        'title',
        'file_name',
        'file_path',
        'status',
        'current_step',
        'total_transactions',
        'total_rules',
        'error_message',
    ];

    protected $casts = [
        'total_transactions' => 'integer',
        'total_rules' => 'integer',
    ];

    /**
     * Get all association rules for this activity.
     */
    public function rules(): HasMany
    {
        return $this->hasMany(Rule::class);
    }

    /**
     * Get the report for this activity.
     */
    public function report(): HasOne
    {
        return $this->hasOne(Report::class);
    }

    /**
     * Get all pipeline logs for this activity.
     */
    public function pipelineLogs(): HasMany
    {
        return $this->hasMany(PipelineLog::class)->orderBy('logged_at', 'asc');
    }

    /**
     * Check if activity is completed.
     */
    public function isCompleted(): bool
    {
        return $this->status === 'completed';
    }

    /**
     * Check if activity is processing.
     */
    public function isProcessing(): bool
    {
        return $this->status === 'processing';
    }

    /**
     * Get status label in Bahasa Indonesia.
     */
    public function getStatusLabelAttribute(): string
    {
        return match ($this->status) {
            'pending' => 'Menunggu',
            'processing' => 'Sedang Diproses',
            'completed' => 'Selesai',
            'failed' => 'Gagal',
            default => 'Tidak Diketahui',
        };
    }

    /**
     * Get status badge class for Bootstrap.
     */
    public function getStatusBadgeAttribute(): string
    {
        return match ($this->status) {
            'pending' => 'bg-warning',
            'processing' => 'bg-info',
            'completed' => 'bg-success',
            'failed' => 'bg-danger',
            default => 'bg-secondary',
        };
    }
}
