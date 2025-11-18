<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RegionSentiment extends Model
{
    protected $fillable = [
        'region_type',
        'region_id',
        'data',
        'last_analyzed_at',
    ];

    protected function casts(): array
    {
        return [
            'data' => 'array',
            'last_analyzed_at' => 'datetime',
        ];
    }
}
