<?php

namespace App\Services\Llm;

interface LlmClient
{
    /**
     * Send a prompt and return the model's raw text reply.
     */
    public function complete(string $prompt): string;
}
