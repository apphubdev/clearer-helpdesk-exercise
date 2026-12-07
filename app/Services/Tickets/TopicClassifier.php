<?php

namespace App\Services\Tickets;

use App\Models\Ticket;
use App\Services\Llm\LlmClient;
use Illuminate\Support\Facades\Log;
use Throwable;

class TopicClassifier
{
    public function __construct(private LlmClient $llm) {}

    public function classify(Ticket $ticket): string
    {
        try {
            $raw = $this->llm->complete($this->buildPrompt($ticket));
        } catch (Throwable $e) {
            Log::warning('Topic classification failed: '.$e->getMessage());

            return 'general';
        }

        return $this->parseTopic($raw);
    }

    public function buildPrompt(Ticket $ticket): string
    {
        $customer = $ticket->customer;
        $order = $ticket->order;

        $orderInfo = $order ? json_encode($order->toArray(), JSON_PRETTY_PRINT) : 'No order provided';

        return <<<PROMPT
You are a helpful customer service AI for an online store. Read the customer's
message below and work out what the problem is about. Give it a short topic name
so our support team can sort tickets.

Customer: {$customer->name} <{$customer->email}>
Order:
{$orderInfo}

Message:
{$ticket->message}

Respond {"topic":"..."} ONLY. Do not add any other text!!! It must be valid JSON. Make no mistakes!
PROMPT;
    }

    /**
     * The model doesn't always return clean JSON, so try hard to get a topic out of it.
     */
    public function parseTopic(string $raw): string
    {
        $text = trim($raw);

        // Strip markdown code fences (```json ... ```)
        $text = preg_replace('/^```(?:json)?\s*|\s*```$/m', '', $text);

        // Grab the first {...} block if there's extra text around it
        if (preg_match('/\{.*?\}/s', $text, $m)) {
            $text = $m[0];
        }

        // Model sometimes uses single quotes
        $text = str_replace("'", '"', $text);

        // Trailing commas
        $text = preg_replace('/,\s*\}/', '}', $text);

        for ($i = 0; $i < 3; $i++) {
            $data = json_decode($text, true);

            if (is_array($data) && ! empty($data['topic'])) {
                return trim($data['topic']);
            }

            if (is_string($data)) {
                $text = $data; // double-encoded
                continue;
            }

            $text = stripslashes($text);
        }

        // Last resort: "Topic: shipping" / "The topic is shipping."
        if (preg_match('/topic\s*(?:is|:)\s*"?([A-Za-z &\/\-]+)"?/i', $raw, $m)) {
            return trim($m[1], " .\"");
        }

        return 'general';
    }
}
