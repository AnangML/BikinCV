<?php

declare(strict_types=1);

namespace App\Actions\Cv;

use App\Actions\Cv\Ai\CvTextNormalizer;
use App\Actions\Cv\Spellcheck\CvSpellChecker;
use Illuminate\Support\Facades\Log;
use Throwable;

final class NormalizeCvTextAction
{
    public function __construct(
        private readonly CvTextNormalizer $normalizer,
        private readonly CvSpellChecker $spellChecker,
    ) {}

    /**
     * @param  array<int, array{key: string, text: string}>  $targets
     * @return array<int, array{key: string, segments: array<int, array<string, string>>}>
     */
    public function handle(array $targets): array
    {
        $candidateWords = [];
        foreach ($targets as $target) {
            foreach ($this->normalizer->spellcheckCandidates($target['text']) as $word) {
                $candidateWords[$word] = true;
            }
        }

        $spellSuggestions = [];
        if ($candidateWords !== []) {
            try {
                if ($this->spellChecker->isAvailable()) {
                    $spellSuggestions = $this->spellChecker->suggest(array_keys($candidateWords));
                }
            } catch (Throwable $exception) {
                Log::warning('CV Hunspell spellcheck failed.', [
                    'error_type' => $exception::class,
                ]);
            }
        }

        $responseTargets = [];
        $suggestionCounter = 0;

        foreach ($targets as $target) {
            $segments = [];
            foreach ($this->normalizer->segments($target['text'], $spellSuggestions) as $segment) {
                if ($segment['type'] === 'suggestion') {
                    $segments[] = [
                        'type' => 'suggestion',
                        'id' => 'loc_'.$suggestionCounter++,
                        'kind' => $segment['kind'],
                        'source' => $segment['source'] ?? 'local',
                        'original' => $segment['original'],
                        'proposed' => $segment['proposed'],
                    ];
                } else {
                    $segments[] = $segment;
                }
            }

            $responseTargets[] = [
                'key' => $target['key'],
                'segments' => $segments,
            ];
        }

        return $responseTargets;
    }
}
