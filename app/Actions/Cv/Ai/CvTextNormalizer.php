<?php

declare(strict_types=1);

namespace App\Actions\Cv\Ai;

final class CvTextNormalizer
{
    /**
     * @var array<string, string>
     */
    private array $typos = [];

    /**
     * @var array<string, true>
     */
    private array $preserveWords = [];

    /**
     * @param  array<string, string>|null  $typos
     * @param  array<int, string>|null  $preserveWords
     */
    public function __construct(?array $typos = null, ?array $preserveWords = null)
    {
        $typos ??= config('cv_typo_map.typos', []);
        $preserveWords ??= config('cv_typo_map.preserve_words', []);

        if (is_array($typos)) {
            foreach ($typos as $from => $to) {
                if (is_string($from) && is_string($to) && $from !== '' && $to !== '') {
                    $this->typos[mb_strtolower($from, 'UTF-8')] = $to;
                }
            }
        }

        if (is_array($preserveWords)) {
            foreach ($preserveWords as $word) {
                if (is_string($word) && $word !== '') {
                    $this->preserveWords[mb_strtolower($word, 'UTF-8')] = true;
                }
            }
        }
    }

    public function normalize(string $text): string
    {
        $segments = $this->segments($text);
        $result = '';

        foreach ($segments as $segment) {
            $result .= $segment['type'] === 'suggestion'
                ? $segment['proposed']
                : $segment['text'];
        }

        return $result;
    }

    /**
     * @param  array<string, string>  $spellSuggestions
     * @return array<int, array<string, string>>
     */
    public function segments(string $text, array $spellSuggestions = []): array
    {
        $tokens = $this->tokenize($text);
        $segments = [];
        $atSentenceStart = true;

        foreach ($tokens as $index => $token) {
            $type = $this->tokenType($token);

            if ($type === 'protected') {
                $this->pushFixed($segments, $token);
                $atSentenceStart = false;

                continue;
            }

            if ($type === 'whitespace') {
                if (preg_match('/[\r\n]/u', $token) === 1) {
                    $this->pushFixed($segments, $token);
                    $atSentenceStart = true;

                    continue;
                }

                $proposed = $this->normalizeHorizontalWhitespace(
                    $token,
                    $tokens[$index - 1] ?? null,
                    $tokens[$index + 1] ?? null,
                );

                if ($proposed !== $token) {
                    $this->pushSuggestion($segments, 'format', $token, $proposed);
                } else {
                    $this->pushFixed($segments, $token);
                }

                continue;
            }

            if ($type === 'punctuation') {
                $proposed = preg_replace('/([,;:!?])\1+/u', '$1', $token) ?? $token;
                $atSentenceStart = $this->sentenceStartAfterPunctuation($atSentenceStart, $token);

                if ($proposed !== $token) {
                    $this->pushSuggestion($segments, 'format', $token, $proposed);
                } else {
                    $this->pushFixed($segments, $token);
                }

                continue;
            }

            $spellReplacement = $this->resolveSpellReplacement(
                $token,
                $spellSuggestions[$token] ?? null,
                $atSentenceStart,
            );
            $proposed = $this->normalizeWord($token, $atSentenceStart, $spellReplacement);
            $atSentenceStart = false;

            if ($proposed === null || $proposed === $token) {
                $this->pushFixed($segments, $token);
            } else {
                $isCurated = $this->isCuratedTypo($token);
                $kind = ($isCurated || $spellReplacement !== null) ? 'typo' : 'format';
                $source = $spellReplacement !== null && ! $isCurated ? 'hunspell' : 'local';
                $this->pushSuggestion($segments, $kind, $token, $proposed, $source);
            }
        }

        return $segments;
    }

    /**
     * @return array<int, string>
     */
    public function spellcheckCandidates(string $text): array
    {
        $tokens = $this->tokenize($text);
        $candidates = [];
        $atSentenceStart = true;

        foreach ($tokens as $token) {
            $type = $this->tokenType($token);

            if ($type === 'protected') {
                $atSentenceStart = false;

                continue;
            }

            if ($type === 'whitespace') {
                if (preg_match('/[\r\n]/u', $token) === 1) {
                    $atSentenceStart = true;
                }

                continue;
            }

            if ($type === 'punctuation') {
                $atSentenceStart = $this->sentenceStartAfterPunctuation($atSentenceStart, $token);

                continue;
            }

            if ($this->isSpellcheckCandidate($token)
                && (preg_match('/^\p{Lu}/u', $token) !== 1 || $atSentenceStart)
            ) {
                $candidates[$token] = true;
            }

            $atSentenceStart = false;
        }

        return array_keys($candidates);
    }

    /**
     * @return array<int, string>
     */
    private function tokenize(string $text): array
    {
        if ($text === '') {
            return [];
        }

        $pattern = '~(?:https?://[^\s<>"\']+|www\.[^\s<>"\']+|[\w.+-]+@[\w.-]+\.[A-Za-z]{2,}|\+?\d[\d\s().-]{6,}\d|[\p{L}\p{M}]+(?:[\'’-][\p{L}\p{M}]+)*|\p{N}+|\s+|[^\p{L}\p{M}\p{N}\s]+)~u';

        if (preg_match_all($pattern, $text, $matches) === false) {
            return [$text];
        }

        $tokens = $matches[0] ?? [];
        if (implode('', $tokens) !== $text) {
            return [$text];
        }

        return $tokens;
    }

    private function tokenType(string $token): string
    {
        if (preg_match('/^\s+$/u', $token) === 1) {
            return 'whitespace';
        }

        if ($this->isProtected($token)) {
            return 'protected';
        }

        if (preg_match('/^[\p{L}\p{M}]+(?:[\'’-][\p{L}\p{M}]+)*$/u', $token) === 1) {
            return 'word';
        }

        return 'punctuation';
    }

    private function isProtected(string $token): bool
    {
        if (preg_match('/\p{N}/u', $token) === 1) {
            return true;
        }

        return preg_match('/^(?:https?:\/\/|www\.)/iu', $token) === 1
            || preg_match('/^[\w.+-]+@[\w.-]+\.[A-Za-z]{2,}$/u', $token) === 1;
    }

    private function normalizeHorizontalWhitespace(string $whitespace, ?string $previous, ?string $next): string
    {
        if ($next !== null && preg_match('/^[,.!:;?%)\]}]+/u', $next) === 1) {
            return '';
        }

        if ($previous !== null && preg_match('/[([{]$/u', $previous) === 1) {
            return '';
        }

        if ($whitespace !== ' ') {
            return ' ';
        }

        return $whitespace;
    }

    private function normalizeWord(string $word, bool $atSentenceStart, ?string $spellReplacement = null): ?string
    {
        $lower = mb_strtolower($word, 'UTF-8');

        $isCurated = isset($this->typos[$lower]);
        $isAllUpper = $this->isAllUppercase($word);

        if (! $isAllUpper && $this->hasInternalUppercase($word)) {
            return null;
        }

        if (! $isCurated && $isAllUpper) {
            return null;
        }

        if ($isCurated) {
            $proposed = $this->applyCase($this->typos[$lower], $word);
        } elseif ($spellReplacement !== null) {
            $proposed = $this->applyCase($spellReplacement, $word);
        } else {
            $proposed = $word;
        }

        if ($atSentenceStart
            && ! isset($this->preserveWords[$lower])
            && $this->startsWithLowercase($proposed)
            && preg_match('/[\'’-]/u', $word) !== 1
        ) {
            $proposed = $this->capitalizeFirst($proposed);
        }

        return $proposed;
    }

    private function resolveSpellReplacement(string $word, mixed $suggestion, bool $atSentenceStart): ?string
    {
        if (! is_string($suggestion)) {
            return null;
        }

        $suggestion = trim($suggestion);
        if ($suggestion === '' || ! $this->isSpellcheckCandidate($word)) {
            return null;
        }

        if (preg_match('/^\p{Lu}/u', $word) === 1 && ! $atSentenceStart) {
            return null;
        }

        if (mb_strtolower($suggestion, 'UTF-8') === mb_strtolower($word, 'UTF-8')) {
            return null;
        }

        return $suggestion;
    }

    private function isSpellcheckCandidate(string $word): bool
    {
        if (mb_strlen($word, 'UTF-8') < 4) {
            return false;
        }

        $lower = mb_strtolower($word, 'UTF-8');
        if (isset($this->typos[$lower]) || isset($this->preserveWords[$lower])) {
            return false;
        }

        if (preg_match('/[\'’-]/u', $word) === 1) {
            return false;
        }

        return ! $this->isAllUppercase($word) && ! $this->hasInternalUppercase($word);
    }

    private function sentenceStartAfterPunctuation(bool $current, string $token): bool
    {
        if (preg_match('/[.!?]/u', $token) === 1) {
            return true;
        }

        if ($current && preg_match('/^["\'“”‘’(\[{•\-*]+$/u', $token) === 1) {
            return true;
        }

        return false;
    }

    private function hasInternalUppercase(string $word): bool
    {
        $rest = mb_substr($word, 1, null, 'UTF-8');

        return $rest !== '' && preg_match('/\p{Lu}/u', $rest) === 1;
    }

    private function isAllUppercase(string $word): bool
    {
        return mb_strtoupper($word, 'UTF-8') === $word
            && mb_strtolower($word, 'UTF-8') !== $word;
    }

    private function isCuratedTypo(string $word): bool
    {
        return isset($this->typos[mb_strtolower($word, 'UTF-8')]);
    }

    private function applyCase(string $replacement, string $original): string
    {
        if (mb_strtoupper($original, 'UTF-8') === $original && mb_strtolower($original, 'UTF-8') !== $original) {
            return mb_strtoupper($replacement, 'UTF-8');
        }

        if (preg_match('/^\p{Lu}/u', $original) === 1) {
            return $this->capitalizeFirst($replacement);
        }

        return $replacement;
    }

    private function capitalizeFirst(string $text): string
    {
        if ($text === '') {
            return $text;
        }

        return mb_strtoupper(mb_substr($text, 0, 1, 'UTF-8'), 'UTF-8')
            .mb_substr($text, 1, null, 'UTF-8');
    }

    private function startsWithLowercase(string $text): bool
    {
        return preg_match('/^\p{Ll}/u', $text) === 1;
    }

    /**
     * @param  array<int, array<string, string>>  $segments
     */
    private function pushFixed(array &$segments, string $text): void
    {
        if ($text === '') {
            return;
        }

        $lastIndex = array_key_last($segments);
        if ($lastIndex !== null && $segments[$lastIndex]['type'] === 'fixed') {
            $segments[$lastIndex]['text'] .= $text;

            return;
        }

        $segments[] = [
            'type' => 'fixed',
            'text' => $text,
        ];
    }

    /**
     * @param  array<int, array<string, string>>  $segments
     */
    private function pushSuggestion(
        array &$segments,
        string $kind,
        string $original,
        string $proposed,
        string $source = 'local',
    ): void {
        $segments[] = [
            'type' => 'suggestion',
            'kind' => $kind,
            'source' => $source,
            'original' => $original,
            'proposed' => $proposed,
        ];
    }
}
