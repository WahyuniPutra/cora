<?php

return [
    'api_key' => env('OPENROUTER_API_KEY'),
    'base_url' => env('OPENROUTER_BASE_URL', 'https://openrouter.ai/api/v1/chat/completions'),
    'model' => env('OPENROUTER_MODEL', 'google/gemini-2.0-flash-exp:free'),
];
