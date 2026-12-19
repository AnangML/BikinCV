<?php

declare(strict_types=1);

namespace App\Actions\Cv\Spellcheck;

final class HunspellSuggestionParser
{
    /**
     * @return array<string, array<int, string>>
     */
    public function parse(string $output): array
    {
        $map = [];

        foreach (preg_split('/\r\n|\n|\r/u', $output) ?: [] as $line) {
            if (preg_match('/^&\s+(\S+)\s+\d+\s+\d+:\s*(.*)$/u', $line, $matches) !== 1) {
                continue;
            }

            $word = $matches[1];
            $raw = trim($matches[2]);
            if ($word === '' || $raw === '') {
                continue;
            }

            $suggestions = [];
            foreach (preg_split('/,\s*/u', $raw) ?: [] as $suggestion) {
                $suggestion = trim($suggestion);
                if ($suggestion === '' || preg_match('/\s/u', $suggestion) === 1) {
                    continue;
                }

                $suggestions[] = $suggestion;
            }

            if ($suggestions !== []) {
                $map[$word] = array_values(array_unique($suggestions));
            }
        }

        return $map;
    }

    /**
     * @param  array<int, string>  $suggestions
     */
    public function best(string $word, array $suggestions): ?string
    {
        $suggestions = array_values(array_unique(array_filter(
            $suggestions,
            static fn (string $suggestion): bool => $suggestion !== ''
                && preg_match('/\s/u', $suggestion) !== 1,
        )));

        if ($suggestions === []) {
            return null;
        }

        $firstChar = mb_substr(mb_strtolower($word, 'UTF-8'), 0, 1, 'UTF-8');

        foreach ($suggestions as $suggestion) {
            if (mb_substr(mb_strtolower($suggestion, 'UTF-8'), 0, 1, 'UTF-8') === $firstChar) {
                return $suggestion;
            }
        }

        return $suggestions[0];
    }
}
