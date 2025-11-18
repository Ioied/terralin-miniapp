<?php

namespace App\Services;

interface AiServiceInterface
{
    public function generateNews(array $context): string;
    public function generateEvent(array $context): array;
    public function analyzeSentiment(array $data): array;
}


