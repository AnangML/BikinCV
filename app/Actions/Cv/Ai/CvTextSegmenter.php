<?php

declare(strict_types=1);

namespace App\Actions\Cv\Ai;

final class CvTextSegmenter
{
    /**
     * @var array<int, string>
     */
    private const ABBREVIATIONS = [
        'dr', 'drs', 'dra', 'prof', 'ir', 'hj', 'h', 'no', 'jl', 'rt', 'rw',
        'kel', 'kec', 'kab', 'prov', 'pt', 'cv', 'tbk', 'dll', 'dsb', 'dst',
        'dkk', 'tsb', 'yth', 'bpk', 'ibu', 'sd', 'smp', 'sma', 'smk',
    ];

    /**
     * @return array<int, array<string, string>>
     */
    public function segment(string $text, string $unitKind = 'prose'): array
    {
        if ($text === '') {
            return [];
        }

        if ($unitKind === 'bullet') {
            return $this->segmentBullet($text);
        }

        return $this->segmentProse($text);
    }

    /**
     * @return array<int, array<string, string>>
     */
    private function segmentBullet(string $text): array
    {
        if (preg_match('/^(\s*(?:[•\-*]\s+)?)(.*?)(\s*)$/us', $text, $matches) !== 1 || $matches[2] === '') {
            return [['type' => 'fixed', 'text' => $text]];
        }

        $parts = [];
        $this->pushFixed($parts, $matches[1]);
        $parts[] = ['type' => 'unit', 'kind' => 'bullet', 'original' => $matches[2]];
        $this->pushFixed($parts, $matches[3]);

        return $parts;
    }

    /**
     * @return array<int, array<string, string>>
     */
    private function segmentProse(string $text): array
    {
        $parts = [];
        $lineFragments = preg_split('/(\r\n|\n|\r)/u', $text, -1, PREG_SPLIT_DELIM_CAPTURE);

        if ($lineFragments === false) {
            return [['type' => 'fixed', 'text' => $text]];
        }

        foreach ($lineFragments as $index => $fragment) {
            if ($index % 2 === 1) {
                $this->pushFixed($parts, $fragment);

                continue;
            }

            if ($fragment === '') {
                continue;
            }

            $this->appendLineParts($parts, $fragment);
        }

        $unitCount = count(array_filter($parts, static fn (array $part): bool => $part['type'] === 'unit'));
        $resolvedKind = $unitCount > 1 ? 'sentence' : 'paragraph';

        foreach ($parts as &$part) {
            if ($part['type'] === 'unit') {
                $part['kind'] = $resolvedKind;
            }
        }
        unset($part);

        return $parts;
    }

    /**
     * @param  array<int, array<string, string>>  $parts
     */
    private function appendLineParts(array &$parts, string $line): void
    {
        $prefix = '';
        $content = $line;

        if (preg_match('/^(\s*[•\-*]\s+)(.*)$/us', $line, $matches) === 1) {
            $prefix = $matches[1];
            $content = $matches[2];
        }

        $this->pushFixed($parts, $prefix);

        if (trim($content) === '') {
            $this->pushFixed($parts, $content);

            return;
        }

        $chars = preg_split('//u', $content, -1, PREG_SPLIT_NO_EMPTY);
        if ($chars === false) {
            $this->appendRawUnit($parts, $content);

            return;
        }

        $count = count($chars);
        $start = 0;
        $index = 0;

        while ($index < $count) {
            $char = $chars[$index];

            if (in_array($char, ['.', '!', '?'], true)) {
                $nextChar = $chars[$index + 1] ?? null;
                if ($nextChar !== null && in_array($nextChar, ['.', '!', '?'], true)) {
                    $index++;

                    continue;
                }

                $sentence = implode('', array_slice($chars, $start, $index - $start + 1));

                if ($this->isSentenceBoundary($chars, $index) && ! $this->endsWithAbbreviation($char, $sentence)) {
                    $this->appendRawUnit($parts, $sentence);
                    $index++;

                    $spaces = '';
                    while ($index < $count && in_array($chars[$index], [' ', "\t"], true)) {
                        $spaces .= $chars[$index];
                        $index++;
                    }

                    $this->pushFixed($parts, $spaces);
                    $start = $index;

                    continue;
                }
            }

            $index++;
        }

        if ($start < $count) {
            $this->appendRawUnit($parts, implode('', array_slice($chars, $start)));
        }
    }

    /**
     * @param  array<int, array<string, string>>  $parts
     */
    private function appendRawUnit(array &$parts, string $raw): void
    {
        if (preg_match('/^(\s*)(.*?)(\s*)$/us', $raw, $matches) !== 1 || $matches[2] === '') {
            $this->pushFixed($parts, $raw);

            return;
        }

        $this->pushFixed($parts, $matches[1]);
        $parts[] = ['type' => 'unit', 'kind' => 'sentence', 'original' => $matches[2]];
        $this->pushFixed($parts, $matches[3]);
    }

    /**
     * @param  array<int, string>  $chars
     */
    private function isSentenceBoundary(array $chars, int $punctuationIndex): bool
    {
        $count = count($chars);
        $nextIndex = $punctuationIndex + 1;

        if ($nextIndex < $count && ! in_array($chars[$nextIndex], [' ', "\t"], true)) {
            return false;
        }

        while ($nextIndex < $count && in_array($chars[$nextIndex], [' ', "\t"], true)) {
            $nextIndex++;
        }

        if ($nextIndex >= $count) {
            return true;
        }

        $nextChar = $chars[$nextIndex];
        if (in_array($nextChar, ['"', "'", '“', '‘', '(', '['], true)) {
            $nextIndex++;
            if ($nextIndex >= $count) {
                return true;
            }
            $nextChar = $chars[$nextIndex];
        }

        return preg_match('/[\p{Lu}\p{N}]/u', $nextChar) === 1;
    }

    private function endsWithAbbreviation(string $terminal, string $sentence): bool
    {
        if ($terminal !== '.') {
            return false;
        }

        $withoutDot = mb_substr($sentence, 0, -1, 'UTF-8');
        if (preg_match('/([\p{L}.]+)$/u', $withoutDot, $matches) !== 1) {
            return false;
        }

        $token = $matches[1];
        $plain = rtrim(mb_strtolower($token, 'UTF-8'), '.');

        if ($plain === '') {
            return false;
        }

        if (mb_strlen($plain, 'UTF-8') === 1) {
            return true;
        }

        if (in_array($plain, self::ABBREVIATIONS, true)) {
            return true;
        }

        return str_contains($token, '.')
            && preg_match('/^(?:\p{L}\.){1,}\p{L}*$/u', $token) === 1;
    }

    /**
     * @param  array<int, array<string, string>>  $parts
     */
    private function pushFixed(array &$parts, string $text): void
    {
        if ($text === '') {
            return;
        }

        $lastIndex = array_key_last($parts);
        if ($lastIndex !== null && $parts[$lastIndex]['type'] === 'fixed') {
            $parts[$lastIndex]['text'] .= $text;

            return;
        }

        $parts[] = ['type' => 'fixed', 'text' => $text];
    }
}
