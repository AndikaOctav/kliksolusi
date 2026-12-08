<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SolutionStep extends Model
{
    protected $fillable = [
        'solution_id',
        'step_number',
        'step_title',
        'instruction',
        'tip_text',
        'illustration_caption',
        'icon_key',
    ];

    public function solution(): BelongsTo
    {
        return $this->belongsTo(Solution::class);
    }
}
