<?php

namespace App\Providers;

use App\Services\Llm\LlmClient;
use App\Services\Llm\OpenAiClient;
use App\Services\Llm\RecordedClient;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->singleton(LlmClient::class, function () {
            return config('helpdesk.llm_mode') === 'openai'
                ? new OpenAiClient
                : new RecordedClient;
        });
    }

    public function boot(): void
    {
        //
    }
}
