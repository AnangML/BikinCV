<?php

declare(strict_types=1);

namespace Tests\Unit;

use App\Actions\Cv\Ai\CvTextNormalizer;
use PHPUnit\Framework\TestCase;

final class CvTextNormalizerTest extends TestCase
{
    public function test_normalizes_curated_typos_and_sentence_capitalization(): void
    {
        $normalizer = $this->normalizer();

        $segments = $normalizer->segments('saya yg sdh makan ,  minum !!');
        $result = $this->compose($segments, true);

        $this->assertSame('Saya yang sudah makan, minum!', $result);
        $this->assertSame('saya yg sdh makan ,  minum !!', $this->compose($segments, false));
    }

    public function test_preserves_protected_tokens_and_mixed_case_terms(): void
    {
        $normalizer = $this->normalizer();

        $input = 'Hubungi budi@example.com atau https://contoh.id yg aktif. JavaScript dan MySQL 2024 tetap.';
        $result = $normalizer->normalize($input);

        $this->assertSame(
            'Hubungi budi@example.com atau https://contoh.id yang aktif. JavaScript dan MySQL 2024 tetap.',
            $result,
        );
    }

    public function test_applies_case_pattern_to_typo_replacements(): void
    {
        $normalizer = $this->normalizer();

        $this->assertSame('YANG sudah hadir', $normalizer->normalize('YG sdh hadir'));
        $this->assertSame('Yang sudah hadir', $normalizer->normalize('Yg sdh hadir'));
    }

    public function test_keeps_preserved_words_lowercase_at_sentence_start(): void
    {
        $normalizer = $this->normalizer();

        $this->assertSame(
            'laravel memudahkan yang dengan cepat',
            $normalizer->normalize('laravel memudahkan yg dgn cepat'),
        );
    }

    public function test_preserves_newlines_and_handles_bullet_capitalization(): void
    {
        $normalizer = $this->normalizer();
        $input = "Membangun sistem yg cepat.\n- meningkatkan efisiensi dgn cache.";

        $result = $normalizer->normalize($input);

        $this->assertSame(
            "Membangun sistem yang cepat.\n- Meningkatkan efisiensi dengan cache.",
            $result,
        );
    }

    public function test_capitalizes_sentence_starts_around_quotes_and_brackets(): void
    {
        $normalizer = $this->normalizer();

        $this->assertSame(
            'Dia berkata "Halo." Kemudian pergi.',
            $normalizer->normalize('dia berkata "Halo." kemudian pergi.'),
        );
        $this->assertSame(
            '"Saya hadir."',
            $normalizer->normalize('"saya hadir."'),
        );
    }

    public function test_applies_hunspell_suggestion_without_overriding_curated_typo_map(): void
    {
        $normalizer = $this->normalizer();

        $segments = $normalizer->segments('saya memimpn yg aktif', [
            'memimpn' => 'memimpin',
            'yg' => 'yang',
        ]);

        $suggestions = array_values(array_filter(
            $segments,
            static fn (array $segment): bool => $segment['type'] === 'suggestion',
        ));
        $spell = array_values(array_filter(
            $suggestions,
            static fn (array $segment): bool => $segment['original'] === 'memimpn',
        ))[0] ?? null;
        $curated = array_values(array_filter(
            $suggestions,
            static fn (array $segment): bool => $segment['original'] === 'yg',
        ))[0] ?? null;

        $this->assertNotNull($spell);
        $this->assertSame('memimpin', $spell['proposed']);
        $this->assertSame('hunspell', $spell['source']);
        $this->assertSame('typo', $spell['kind']);

        $this->assertNotNull($curated);
        $this->assertSame('yang', $curated['proposed']);
        $this->assertSame('local', $curated['source']);

        $this->assertSame('Saya memimpin yang aktif', $this->compose($segments, true));
    }

    public function test_capitalizes_hunspell_suggestion_at_sentence_start(): void
    {
        $normalizer = $this->normalizer();

        $segments = $normalizer->segments('memimpn tim', ['memimpn' => 'memimpin']);
        $suggestion = array_values(array_filter(
            $segments,
            static fn (array $segment): bool => $segment['type'] === 'suggestion',
        ))[0] ?? null;

        $this->assertNotNull($suggestion);
        $this->assertSame('Memimpin', $suggestion['proposed']);
        $this->assertSame('hunspell', $suggestion['source']);
    }

    public function test_collects_only_eligible_hunspell_candidates(): void
    {
        $normalizer = $this->normalizer();

        $candidates = $normalizer->spellcheckCandidates(
            'Saya memimpn JavaScript dan laravel Budi memimpn.',
        );

        $this->assertSame(['Saya', 'memimpn'], $candidates);
    }

    public function test_normalization_is_idempotent(): void
    {
        $normalizer = $this->normalizer();
        $once = $normalizer->normalize('saya  makan , minum !! yg enak');

        $secondSegments = $normalizer->segments($once);

        $this->assertSame($once, $normalizer->normalize($once));
        $this->assertSame(
            [],
            array_values(array_filter(
                $secondSegments,
                static fn (array $segment): bool => $segment['type'] === 'suggestion',
            )),
        );
    }

    private function normalizer(): CvTextNormalizer
    {
        return new CvTextNormalizer(
            typos: [
                'yg' => 'yang',
                'sdh' => 'sudah',
                'dgn' => 'dengan',
            ],
            preserveWords: ['laravel'],
        );
    }

    /**
     * @param  array<int, array<string, string>>  $segments
     */
    private function compose(array $segments, bool $accepted): string
    {
        $text = '';
        foreach ($segments as $segment) {
            if ($segment['type'] === 'fixed') {
                $text .= $segment['text'];
            } else {
                $text .= $accepted ? $segment['proposed'] : $segment['original'];
            }
        }

        return $text;
    }
}
