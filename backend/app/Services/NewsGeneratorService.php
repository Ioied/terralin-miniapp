<?php

namespace App\Services;

use App\Models\News;
use App\Models\RegionSentiment;
use App\Models\RegionState;
use Illuminate\Support\Facades\Log;

class NewsGeneratorService
{
    private AiServiceInterface $aiService;

    public function __construct(AiServiceInterface $aiService)
    {
        $this->aiService = $aiService;
    }

    public function generateForRegion(string $regionType, int $regionId): ?News
    {
        try {
            $regionState = RegionState::where('region_type', $regionType)
                ->where('region_id', $regionId)
                ->latest()
                ->first();

            $sentiment = RegionSentiment::where('region_type', $regionType)
                ->where('region_id', $regionId)
                ->latest()
                ->first();

            $context = [
                'region' => $this->getRegionName($regionType, $regionId),
                'state' => $regionState?->data ?? [],
                'sentiment' => $sentiment?->data ?? [],
            ];

            $content = $this->aiService->generateNews($context);

            if (empty($content)) {
                return null;
            }

            // Extract title (first line) and content
            $lines = explode("\n", trim($content));
            $title = $lines[0] ?? 'News Update';
            $newsContent = implode("\n", array_slice($lines, 1));

            $news = News::create([
                'title' => $title,
                'content' => $newsContent ?: $content,
                'region_type' => $regionType,
                'region_id' => $regionId,
                'is_ai_generated' => true,
            ]);

            return $news;
        } catch (\Exception $e) {
            Log::error('News generation failed', [
                'region_type' => $regionType,
                'region_id' => $regionId,
                'error' => $e->getMessage()
            ]);
            return null;
        }
    }

    private function getRegionName(string $regionType, int $regionId): string
    {
        return match($regionType) {
            'country' => \App\Models\Country::find($regionId)?->name ?? "Country {$regionId}",
            'city' => \App\Models\City::find($regionId)?->name ?? "City {$regionId}",
            'district' => \App\Models\District::find($regionId)?->name ?? "District {$regionId}",
            default => 'the world',
        };
    }
}


