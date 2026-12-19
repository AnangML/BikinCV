<?php

declare(strict_types=1);

namespace App\Actions\Cv\Spellcheck;

use RuntimeException;
use Symfony\Component\Process\Process;

final class HunspellSpellChecker implements CvSpellChecker
{
    public function __construct(
        private readonly string $binary,
        private readonly string $dictionary,
        private readonly int $timeoutSeconds,
        private readonly int $maxWords,
        private readonly bool $enabled,
        private readonly HunspellSuggestionParser $parser,
    ) {}

    public function isAvailable(): bool
    {
        return $this->enabled
            && trim($this->binary) !== ''
            && is_file($this->binary)
            && is_file($this->dictionary.'.aff')
            && is_file($this->dictionary.'.dic');
    }

    /**
     * @param  array<int, string>  $words
     * @return array<string, string>
     */
    public function suggest(array $words): array
    {
        if (! $this->isAvailable()) {
            return [];
        }

        $uniqueWords = [];
        foreach ($words as $word) {
            if (! is_string($word)) {
                continue;
            }

            $word = trim($word);
            if ($word === '' || preg_match('/\s/u', $word) === 1) {
                continue;
            }

            $uniqueWords[$word] = true;
            if (count($uniqueWords) >= max(1, $this->maxWords)) {
                break;
            }
        }

        if ($uniqueWords === []) {
            return [];
        }

        $process = new Process([
            $this->binary,
            '-i',
            'UTF-8',
            '-a',
            '-d',
            $this->dictionary,
        ]);
        $process->setInput(implode("\n", array_keys($uniqueWords))."\n");
        $process->setTimeout(max(1, $this->timeoutSeconds));
        $process->run();

        if (! $process->isSuccessful()) {
            throw new RuntimeException('Hunspell exited with code '.$process->getExitCode().'.');
        }

        $parsed = $this->parser->parse($process->getOutput());
        $suggestions = [];

        foreach ($parsed as $word => $candidates) {
            $best = $this->parser->best($word, $candidates);
            if ($best !== null) {
                $suggestions[$word] = $best;
            }
        }

        return $suggestions;
    }
}
