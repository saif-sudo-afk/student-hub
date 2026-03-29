<?php

namespace App\Services;

use GuzzleHttp\Client;
use GuzzleHttp\Exception\GuzzleException;
use Illuminate\Support\Facades\Log;
use RuntimeException;

class GroqChatService
{
    public function generate(array $messages, array $options = []): string
    {
        $apiKey = config('services.groq.key');
        $baseUrl = rtrim(config('services.groq.base_url'), '/');
        $model = config('services.groq.model');

        if (! $apiKey) {
            throw new RuntimeException('GROQ_API_KEY is not configured.');
        }

        $payload = array_merge([
            'model' => $model,
            'messages' => $messages,
            'temperature' => 0.3,
            'max_tokens' => 600,
        ], $options);

        $client = new Client([
            'base_uri' => $baseUrl,
            'timeout' => 20,
        ]);

        try {
            $response = $client->post('/chat/completions', [
                'headers' => [
                    'Authorization' => 'Bearer '.$apiKey,
                    'Content-Type' => 'application/json',
                ],
                'json' => $payload,
            ]);
        } catch (GuzzleException $exception) {
            Log::error('Groq API error', ['message' => $exception->getMessage()]);
            throw new RuntimeException('Groq API request failed.');
        }

        $data = json_decode((string) $response->getBody(), true);
        $content = $data['choices'][0]['message']['content'] ?? '';

        return trim((string) $content);
    }
}
