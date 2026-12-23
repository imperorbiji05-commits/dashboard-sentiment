<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

class SentimentAnalyzer
{
    public function classifyCategory(string $text): string
    {
        $text = trim($text);
        if ($text === '') {
            return 'Water Supply';
        }

        $apiKey = (string) config('services.sentiment.api_key');
        $apiUrl = (string) config('services.sentiment.api_url');

        if ($apiKey !== '' && $apiUrl !== '') {
            try {
                $response = Http::timeout((int) config('services.sentiment.timeout', 15))
                    ->acceptJson()
                    ->withToken($apiKey)
                    ->post($apiUrl, [
                        'model' => (string) config('services.sentiment.model', 'gpt-4o-mini'),
                        'messages' => [
                            [
                                'role' => 'system',
                                'content' => 'Classify the comment into exactly one category: Flood Response, Water Supply, Waste Management, or Digital Availability & Response Time. Use Flood Response for flood/cleaning/emergency response, Water Supply for water supply/pipes/leaks, Waste Management for rubbish/garbage/drainage waste, and Digital Availability & Response Time for website/app/portal/service response and waiting time.',
                            ],
                            ['role' => 'user', 'content' => $text],
                        ],
                        'temperature' => 0,
                    ]);

                if ($response->successful()) {
                    $result = trim((string) data_get($response->json(), 'choices.0.message.content', ''));
                    $categories = [
                        'Flood Response',
                        'Water Supply',
                        'Waste Management',
                        'Digital Availability & Response Time',
                    ];

                    foreach ($categories as $category) {
                        if (strcasecmp($result, $category) === 0) {
                            return $category;
                        }
                    }
                }
            } catch (\Throwable) {
                // Fall back to the built-in category classifier.
            }
        }

        $normalized = mb_strtolower(preg_replace('/[^a-zA-Z0-9\p{L}\s]/u', ' ', $text) ?? '');

        $rules = [
            'Flood Response' => ['flood', 'banjir', 'rescue', 'bantu banjir', 'cleanup', 'bersih'],
            'Waste Management' => ['rubbish', 'garbage', 'sampah', 'waste', 'lorong sampah', 'drain'],
            'Digital Availability & Response Time' => ['website', 'portal', 'app', 'application', 'system', 'online', 'response time', 'waiting', 'lamat reply', 'lembab'],
        ];

        foreach ($rules as $category => $keywords) {
            foreach ($keywords as $keyword) {
                if (str_contains($normalized, $keyword)) {
                    return $category;
                }
            }
        }

        if (str_contains($normalized, 'water') || str_contains($normalized, 'air')) {
            return 'Water Supply';
        }

        return 'Water Supply';
    }

    public function classify(string $text): string
    {
        $text = trim($text);
        if ($text === '') {
            return 'neutral';
        }

        $apiKey = (string) config('services.sentiment.api_key');
        $apiUrl = (string) config('services.sentiment.api_url');

        if ($apiKey !== '' && $apiUrl !== '') {
            try {
                $response = Http::timeout((int) config('services.sentiment.timeout', 15))
                    ->acceptJson()
                    ->withToken($apiKey)
                    ->post($apiUrl, [
                        'model' => (string) config('services.sentiment.model', 'gpt-4o-mini'),
                        'messages' => [
                            [
                                'role' => 'system',
                                'content' => 'Classify the sentiment of the text as exactly one word: positive, neutral, or negative. Use positive for praise or satisfaction, negative for complaints or dissatisfaction, and neutral for factual, uncertain, or mixed text.',
                            ],
                            ['role' => 'user', 'content' => $text],
                        ],
                        'temperature' => 0,
                    ]);

                if ($response->successful()) {
                    $result = strtolower(trim((string) data_get($response->json(), 'choices.0.message.content', '')));
                    $result = preg_replace('/[^a-z]/', '', $result) ?? '';

                    if (in_array($result, ['positive', 'neutral', 'negative'], true)) {
                        return $result;
                    }
                }
            } catch (\Throwable) {
                // Fall back to the built-in classifier so imports remain available.
            }
        }

        return $this->classifyLocally($text);
    }

    private function classifyLocally(string $text): string
    {
        $normalized = mb_strtolower(preg_replace('/[^a-zA-Z0-9\p{L}\s]/u', ' ', $text) ?? '');
        $neutralPatterns = [
            'tidak pasti', 'tak pasti', 'not sure', 'unsure', 'neutral',
            'boleh tahu', 'nak tanya', 'bertanya', 'what is', 'whether',
        ];

        foreach ($neutralPatterns as $pattern) {
            if (str_contains($normalized, $pattern)) {
                return 'neutral';
            }
        }

        $positiveWords = [
            'good', 'great', 'excellent', 'thanks', 'thank', 'helpful', 'fast',
            'happy', 'satisfied', 'satisfaction', 'love', 'nice', 'best', 'success',
            'berjaya', 'bagus', 'baik', 'cepat', 'bantu', 'berkesan', 'puas',
            'syukur', 'terima kasih', 'cemerlang', 'hebat', 'memuaskan',
        ];

        $negativeWords = [
            'bad', 'terrible', 'awful', 'angry', 'hate', 'poor', 'slow', 'delay',
            'failed', 'failure', 'complaint', 'damaged', 'frustrated', 'disappointed',
            'no update', 'not working', 'issue', 'problem', 'worst',
            'teruk', 'buruk', 'lambat', 'kecuaian', 'kecewa', 'rosak', 'keliru',
            'tidak berfungsi', 'tak berfungsi', 'aduan', 'masalah', 'marah',
        ];

        $positiveScore = $this->scoreWords($normalized, $positiveWords);
        $negativeScore = $this->scoreWords($normalized, $negativeWords);

        if ($positiveScore === $negativeScore) {
            return 'neutral';
        }

        return $positiveScore > $negativeScore ? 'positive' : 'negative';
    }

    private function scoreWords(string $text, array $words): int
    {
        $score = 0;

        foreach ($words as $word) {
            if (str_contains($text, $word)) {
                $score++;
            }
        }

        return $score;
    }
}
