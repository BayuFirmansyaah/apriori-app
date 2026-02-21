<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Rule extends Model
{
    protected $fillable = [
        'activity_id',
        'antecedents',
        'consequents',
        'support',
        'confidence',
        'lift',
    ];

    protected $casts = [
        'support' => 'decimal:6',
        'confidence' => 'decimal:6',
        'lift' => 'decimal:6',
    ];

    /**
     * Get the activity that owns this rule.
     */
    public function activity(): BelongsTo
    {
        return $this->belongsTo(Activity::class);
    }
}
