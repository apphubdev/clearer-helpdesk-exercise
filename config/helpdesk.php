<?php

return [

    /*
    | How topic classification talks to the model.
    |   recorded - replays responses captured from OpenAI (no key needed, default)
    |   openai   - calls the OpenAI API live (needs OPENAI_API_KEY)
    */
    'llm_mode' => env('LLM_MODE', 'recorded'),

    'openai' => [
        'key' => env('OPENAI_API_KEY'),
        'model' => env('OPENAI_MODEL', 'gpt-4o-mini'),
        'base_url' => env('OPENAI_BASE_URL', 'https://api.openai.com/v1'),
    ],

    'recorded_responses' => database_path('fixtures/llm_responses.json'),

    // Key used by AI assistants connecting to the MCP server.
    'mcp_api_key' => env('MCP_API_KEY', 'helpdesk-dev-key'),

    'dashboard_days' => 30,
];
