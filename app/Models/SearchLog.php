<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SearchLog extends Model
{
    protected $fillable = [
        'query',
        'category_id',
        'results_count',
    ];

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }
}
