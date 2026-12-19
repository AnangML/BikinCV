<?php

declare(strict_types=1);

return [
    'enabled' => (bool) env('CV_SPELLCHECK_ENABLED', true),

    'binary' => env('HUNSPELL_BINARY') ?: storage_path(
        'app/hunspell/bin/'.(PHP_OS_FAMILY === 'Windows' ? 'hunspell.exe' : 'hunspell'),
    ),

    'dictionary' => env('HUNSPELL_DICTIONARY') ?: storage_path('app/hunspell/dict/id_ID'),

    'timeout_seconds' => (int) env('HUNSPELL_TIMEOUT_SECONDS', 5),

    'max_words' => (int) env('HUNSPELL_MAX_WORDS', 1000),
];
