<?php

declare(strict_types=1);

return [
    'enabled' => (bool) env('AI_REFINE_ENABLED', true),
    'provider' => (string) env('AI_REFINE_PROVIDER', 'cloudflare'),
    'model' => (string) env('CLOUDFLARE_REFINE_MODEL', '@cf/zai-org/glm-4.7-flash'),

    'limits' => [
        'per_ip_daily_chars' => (int) env('AI_REFINE_DAILY_CHARS_PER_IP', 6000),
        'per_ip_daily_fields' => (int) env('AI_REFINE_DAILY_FIELDS_PER_IP', 30),
        'per_ip_daily_requests' => (int) env('AI_REFINE_DAILY_REQUESTS_PER_IP', 6),
        'per_ip_minute_requests' => (int) env('AI_REFINE_MINUTE_REQUESTS_PER_IP', 3),
        'global_daily_chars' => (int) env('AI_REFINE_GLOBAL_DAILY_CHARS', 400000),
        'max_field_chars' => (int) env('AI_REFINE_MAX_FIELD_CHARS', 1000),
        'max_fields_per_operation' => (int) env('AI_REFINE_MAX_FIELDS_PER_OPERATION', 30),
        'max_chars_per_operation' => (int) env('AI_REFINE_MAX_CHARS_PER_OPERATION', 6000),
        'provider_batch_fields' => (int) env('AI_REFINE_PROVIDER_BATCH_FIELDS', 8),
        'provider_batch_chars' => (int) env('AI_REFINE_PROVIDER_BATCH_CHARS', 2000),
        'max_concurrency' => (int) env('AI_REFINE_MAX_CONCURRENCY', 3),
        'timeout_seconds' => (int) env('AI_REFINE_TIMEOUT_SECONDS', 30),
        'connect_timeout_seconds' => (int) env('AI_REFINE_CONNECT_TIMEOUT_SECONDS', 5),
        'slot_ttl_seconds' => (int) env('AI_REFINE_SLOT_TTL_SECONDS', 180),
        'max_proposal_growth_ratio' => (float) env('AI_REFINE_MAX_PROPOSAL_GROWTH_RATIO', 1.15),
        'max_proposal_extra_chars' => (int) env('AI_REFINE_MAX_PROPOSAL_EXTRA_CHARS', 20),
    ],

    'translate' => [
        'minute_requests' => (int) env('CV_TRANSLATE_MINUTE_REQUESTS', 5),
        'daily_requests' => (int) env('CV_TRANSLATE_DAILY_REQUESTS', 25),
    ],
];
