<?php

namespace App\Services\Llm;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class OpenAiClient implements LlmClient
{
    public function complete(string $prompt): string
    {
        $config = config('helpdesk.openai');

        Log::channel('llm')->info('openai.request', ['model' => $config['model'], 'prompt' => $prompt]);

        $response = Http::withToken($config['key'])
            ->timeout(30)
            ->post($config['base_url'].'/chat/completions', [
                'model' => $config['model'],
                'messages' => [
                    ['role' => 'user', 'content' => $prompt],
                ],
            ]);

        $text = (string) $response->json('choices.0.message.content', '');

        Log::channel('llm')->info('openai.response', [
            'status' => $response->status(),
            'usage' => $response->json('usage'),
            'text' => $text,
        ]);

        return $text;
    }
}
