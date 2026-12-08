<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Category extends Model
{
    protected $fillable = [
        'name',
        'slug',
        'icon_name',
        'description',
        'sort_order',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }

    public function solutions(): HasMany
    {
        return $this->hasMany(Solution::class);
    }

    public function tickets(): HasMany
    {
        return $this->hasMany(VolunteerTicket::class);
    }
}
