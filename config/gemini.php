<?php

return [
    'provider' => env('LLM_PROVIDER', 'gemini'),
    'api_key' => env('GEMINI_API_KEY'),
    'base_url' => env('GEMINI_BASE_URL', 'https://generativelanguage.googleapis.com'),
    'fast_model' => env('GEMINI_FAST_MODEL', 'gemini-2.5-flash'),
    'quality_model' => env('GEMINI_QUALITY_MODEL', env('GEMINI_MODEL', 'gemini-2.5-flash')),
    'model' => env('GEMINI_QUALITY_MODEL', env('GEMINI_MODEL', 'gemini-2.5-flash')),
];
