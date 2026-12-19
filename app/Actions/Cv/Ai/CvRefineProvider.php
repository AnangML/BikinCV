<?php

declare(strict_types=1);

namespace App\Actions\Cv\Ai;

interface CvRefineProvider
{
    public function isConfigured(): bool;

    /**
     * @param  array<int, array{id: string, text: string, section?: string}>  $units
     * @return array<string, string>
     */
    public function refine(array $units, string $language): array;
}
