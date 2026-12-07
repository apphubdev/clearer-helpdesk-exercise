<?php

namespace App\Services\Llm;

use Illuminate\Support\Facades\Log;
use RuntimeException;

/**
 * Replays OpenAI responses we captured for the seeded tickets, so the app runs
 * without an API key. For a message we have never seen, it replays the
 * response recorded for the most similar seeded message.
 */
class RecordedClient implements LlmClient
{
    private ?array $recordings = null;

    public function complete(string $prompt): string
    {
        Log::channel('llm')->info('openai.request', ['model' => 'recorded', 'prompt' => $prompt]);

        $message = $this->extractMessage($prompt);
        $recordings = $this->recordings();

        $text = $recordings[md5($message)]['response'] ?? $this->closest($message, $recordings);

        Log::channel('llm')->info('openai.response', ['status' => 200, 'text' => $text]);

        return $text;
    }

    private function extractMessage(string $prompt): string
    {
        if (preg_match('/Message:\n(.*)\n\nRespond/s', $prompt, $m)) {
            return trim($m[1]);
        }

        return $prompt;
    }

    private function closest(string $message, array $recordings): string
    {
        $words = $this->words($message);
        $best = null;
        $bestScore = -1;

        foreach ($recordings as $recording) {
            $other = $this->words($recording['message']);
            $union = count(array_unique(array_merge($words, $other)));
            $score = $union ? count(array_intersect($words, $other)) / $union : 0;

            if ($score > $bestScore) {
                $bestScore = $score;
                $best = $recording['response'];
            }
        }

        return $best ?? '{"topic": "general"}';
    }

    private function words(string $text): array
    {
        preg_match_all('/[a-z]{4,}/', strtolower($text), $m);

        return array_values(array_unique($m[0]));
    }

    private function recordings(): array
    {
        if ($this->recordings === null) {
            $path = config('helpdesk.recorded_responses');

            if (! is_file($path)) {
                throw new RuntimeException("Recorded responses not found at {$path}");
            }

            $this->recordings = json_decode(file_get_contents($path), true);
        }

        return $this->recordings;
    }
}
