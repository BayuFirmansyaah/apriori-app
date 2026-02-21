<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Report extends Model
{
    protected $fillable = [
        'activity_id',
        'report_text',
        'insights',
    ];

    protected $casts = [
        'insights' => 'array', // JSON column
    ];

    /**
     * Get the activity that owns this report.
     */
    public function activity(): BelongsTo
    {
        return $this->belongsTo(Activity::class);
    }
}
