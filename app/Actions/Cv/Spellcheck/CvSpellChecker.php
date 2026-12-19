<?php

declare(strict_types=1);

namespace App\Actions\Cv\Spellcheck;

interface CvSpellChecker
{
    public function isAvailable(): bool;

    /**
     * @param  array<int, string>  $words
     * @return array<string, string>
     */
    public function suggest(array $words): array;
}
