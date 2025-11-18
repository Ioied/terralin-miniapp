<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SentimentSnapshot extends Model
{
    protected $fillable = [
        'region_type',
        'region_id',
        'data',
        'snapshot_date',
    ];

    protected function casts(): array
    {
        return [
            'data' => 'array',
            'snapshot_date' => 'date',
        ];
    }
}
