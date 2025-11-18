<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Event extends Model
{
    protected $fillable = [
        'title',
        'description',
        'region_type',
        'region_id',
        'country_id',
        'city_id',
        'district_id',
        'is_ai_generated',
        'event_date',
    ];

    protected function casts(): array
    {
        return [
            'is_ai_generated' => 'boolean',
            'event_date' => 'datetime',
        ];
    }

    public function country(): BelongsTo
    {
        return $this->belongsTo(Country::class);
    }

    public function city(): BelongsTo
    {
        return $this->belongsTo(City::class);
    }

    public function district(): BelongsTo
    {
        return $this->belongsTo(District::class);
    }
}
