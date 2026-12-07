<?php

return [
    'api_key' => env('CORA_OPENAI_API_KEY', env('OPENAI_API_KEY')),
    'base_url' => env('OPENAI_BASE_URL', 'https://api.openai.com/v1'),
    'fast_model' => env('OPENAI_FAST_MODEL', env('OPENAI_MODEL', 'gpt-4o-mini')),
    'quality_model' => env('OPENAI_QUALITY_MODEL', env('OPENAI_MODEL', 'gpt-4o-mini')),
    'model' => env('OPENAI_MODEL', 'gpt-4o-mini'),
    'embedding_model' => env('OPENAI_EMBEDDING_MODEL', 'text-embedding-3-small'),
];
