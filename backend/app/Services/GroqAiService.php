<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class GroqAiService implements AiServiceInterface
{
    private string $apiKey;
    private string $baseUrl = 'https://api.groq.com/openai/v1';

    public function __construct()
    {
        $this->apiKey = config('services.groq.api_key', '');
    }

    public function generateNews(array $context): string
    {
        $prompt = $this->buildNewsPrompt($context);
        
        try {
            $response = Http::withHeaders([
                'Authorization' => 'Bearer ' . $this->apiKey,
                'Content-Type' => 'application/json',
            ])->post($this->baseUrl . '/chat/completions', [
                'model' => 'llama-3.1-70b-versatile',
                'messages' => [
                    [
                        'role' => 'system',
                        'content' => 'You are a news writer for a virtual world. Generate engaging news articles based on the context provided.'
                    ],
                    [
                        'role' => 'user',
                        'content' => $prompt
                    ]
                ],
                'temperature' => 0.7,
                'max_tokens' => 1000,
            ]);

            if ($response->successful()) {
                return $response->json()['choices'][0]['message']['content'] ?? '';
            }

            Log::error('Groq API error', ['response' => $response->body()]);
            return '';
        } catch (\Exception $e) {
            Log::error('Groq API exception', ['error' => $e->getMessage()]);
            return '';
        }
    }

    public function generateEvent(array $context): array
    {
        $prompt = $this->buildEventPrompt($context);
        
        try {
            $response = Http::withHeaders([
                'Authorization' => 'Bearer ' . $this->apiKey,
                'Content-Type' => 'application/json',
            ])->post($this->baseUrl . '/chat/completions', [
                'model' => 'llama-3.1-70b-versatile',
                'messages' => [
                    [
                        'role' => 'system',
                        'content' => 'You are an event generator for a virtual world. Generate events as JSON with title and description fields.'
                    ],
                    [
                        'role' => 'user',
                        'content' => $prompt
                    ]
                ],
                'temperature' => 0.8,
                'max_tokens' => 500,
            ]);

            if ($response->successful()) {
                $content = $response->json()['choices'][0]['message']['content'] ?? '';
                $event = json_decode($content, true);
                
                if (json_last_error() === JSON_ERROR_NONE) {
                    return $event;
                }
                
                // Fallback: parse as text
                return [
                    'title' => 'New Event',
                    'description' => $content
                ];
            }

            Log::error('Groq API error', ['response' => $response->body()]);
            return ['title' => 'Event', 'description' => 'An event has occurred.'];
        } catch (\Exception $e) {
            Log::error('Groq API exception', ['error' => $e->getMessage()]);
            return ['title' => 'Event', 'description' => 'An event has occurred.'];
        }
    }

    public function analyzeSentiment(array $data): array
    {
        $prompt = $this->buildSentimentPrompt($data);
        
        try {
            $response = Http::withHeaders([
                'Authorization' => 'Bearer ' . $this->apiKey,
                'Content-Type' => 'application/json',
            ])->post($this->baseUrl . '/chat/completions', [
                'model' => 'llama-3.1-70b-versatile',
                'messages' => [
                    [
                        'role' => 'system',
                        'content' => 'You are a sentiment analyzer. Analyze discussions and return JSON with sentiment scores and topics.'
                    ],
                    [
                        'role' => 'user',
                        'content' => $prompt
                    ]
                ],
                'temperature' => 0.3,
                'max_tokens' => 500,
            ]);

            if ($response->successful()) {
                $content = $response->json()['choices'][0]['message']['content'] ?? '';
                $sentiment = json_decode($content, true);
                
                return json_last_error() === JSON_ERROR_NONE ? $sentiment : [];
            }

            return [];
        } catch (\Exception $e) {
            Log::error('Groq API exception', ['error' => $e->getMessage()]);
            return [];
        }
    }

    private function buildNewsPrompt(array $context): string
    {
        $region = $context['region'] ?? 'the world';
        $state = $context['state'] ?? [];
        $sentiment = $context['sentiment'] ?? [];
        
        return "Generate a news article for {$region}. " .
               "Current state: " . json_encode($state) . ". " .
               "Recent sentiment: " . json_encode($sentiment) . ". " .
               "Write an engaging news article (200-300 words).";
    }

    private function buildEventPrompt(array $context): string
    {
        $region = $context['region'] ?? 'the world';
        $state = $context['state'] ?? [];
        
        return "Generate an event for {$region} based on current state: " . json_encode($state) . ". " .
               "Return JSON: {\"title\": \"Event Title\", \"description\": \"Event description\"}";
    }

    private function buildSentimentPrompt(array $data): string
    {
        $discussions = $data['discussions'] ?? [];
        $posts = $data['posts'] ?? [];
        
        return "Analyze sentiment from discussions and posts. " .
               "Discussions: " . json_encode($discussions) . ". " .
               "Posts: " . json_encode($posts) . ". " .
               "Return JSON with sentiment scores and topics.";
    }
}


