<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RegionState extends Model
{
    protected $fillable = [
        'region_type',
        'region_id',
        'parent_id',
        'data',
        'version',
    ];

    protected function casts(): array
    {
        return [
            'data' => 'array',
            'version' => 'integer',
        ];
    }
}
