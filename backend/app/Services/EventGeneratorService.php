<?php

namespace App\Services;

use App\Models\Event;
use App\Models\RegionState;
use App\Models\WorldState;
use Illuminate\Support\Facades\Log;

class EventGeneratorService
{
    private AiServiceInterface $aiService;

    public function __construct(AiServiceInterface $aiService)
    {
        $this->aiService = $aiService;
    }

    public function generateForRegion(string $regionType, int $regionId = null): ?Event
    {
        try {
            if ($regionType === 'world') {
                $state = WorldState::latest()->first();
                $context = [
                    'region' => 'the world',
                    'state' => $state?->data ?? [],
                ];
            } else {
                $regionState = RegionState::where('region_type', $regionType)
                    ->where('region_id', $regionId)
                    ->latest()
                    ->first();

                $context = [
                    'region' => $this->getRegionName($regionType, $regionId),
                    'state' => $regionState?->data ?? [],
                ];
            }

            $eventData = $this->aiService->generateEvent($context);

            if (empty($eventData)) {
                return null;
            }

            $event = Event::create([
                'title' => $eventData['title'] ?? 'New Event',
                'description' => $eventData['description'] ?? 'An event has occurred.',
                'region_type' => $regionType,
                'region_id' => $regionId,
                'is_ai_generated' => true,
                'event_date' => now(),
            ]);

            return $event;
        } catch (\Exception $e) {
            Log::error('Event generation failed', [
                'region_type' => $regionType,
                'region_id' => $regionId,
                'error' => $e->getMessage()
            ]);
            return null;
        }
    }

    private function getRegionName(string $regionType, ?int $regionId): string
    {
        if ($regionId === null) {
            return 'the world';
        }

        return match($regionType) {
            'country' => \App\Models\Country::find($regionId)?->name ?? "Country {$regionId}",
            'city' => \App\Models\City::find($regionId)?->name ?? "City {$regionId}",
            'district' => \App\Models\District::find($regionId)?->name ?? "District {$regionId}",
            default => 'the world',
        };
    }
}


