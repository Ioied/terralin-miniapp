<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WorldState extends Model
{
    protected $fillable = [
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
