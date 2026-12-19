<?php

declare(strict_types=1);

namespace Tests\Unit;

use App\Actions\Cv\Ai\CvTextSegmenter;
use PHPUnit\Framework\TestCase;

final class CvTextSegmenterTest extends TestCase
{
    public function test_splits_prose_sentences_and_preserves_exact_text(): void
    {
        $segmenter = new CvTextSegmenter;
        $input = 'Software Engineer dengan pengalaman 5+ tahun. Berpengalaman memimpin tim di PT Contoh. Siap berkontribusi.';

        $parts = $segmenter->segment($input);

        $units = array_values(array_filter($parts, static fn (array $part): bool => $part['type'] === 'unit'));

        $this->assertCount(3, $units);
        $this->assertSame('sentence', $units[0]['kind']);
        $this->assertSame('Software Engineer dengan pengalaman 5+ tahun.', $units[0]['original']);
        $this->assertSame($input, $this->reconstruct($parts));
    }

    public function test_does_not_split_inside_abbreviations_decimals_or_urls(): void
    {
        $segmenter = new CvTextSegmenter;
        $input = 'Saya lulusan S.Kom. dari Universitas Indonesia. Dr. Budi memimpin proyek 12.5% di https://contoh.id.';

        $parts = $segmenter->segment($input);
        $units = array_values(array_filter($parts, static fn (array $part): bool => $part['type'] === 'unit'));

        $this->assertCount(2, $units);
        $this->assertSame('Saya lulusan S.Kom. dari Universitas Indonesia.', $units[0]['original']);
        $this->assertSame('Dr. Budi memimpin proyek 12.5% di https://contoh.id.', $units[1]['original']);
        $this->assertSame($input, $this->reconstruct($parts));
    }

    public function test_uses_paragraph_kind_for_single_prose_unit(): void
    {
        $segmenter = new CvTextSegmenter;

        $parts = $segmenter->segment('Membangun API pembayaran.');
        $units = array_values(array_filter($parts, static fn (array $part): bool => $part['type'] === 'unit'));

        $this->assertCount(1, $units);
        $this->assertSame('paragraph', $units[0]['kind']);
    }

    public function test_treats_bullet_as_single_unit_and_preserves_prefix_space(): void
    {
        $segmenter = new CvTextSegmenter;
        $input = '  • Membangun API. Menangani 1.000 request.';

        $parts = $segmenter->segment($input, 'bullet');

        $this->assertSame('  • ', $parts[0]['text']);
        $this->assertCount(1, array_filter($parts, static fn (array $part): bool => $part['type'] === 'unit'));
        $this->assertSame('bullet', $parts[1]['kind']);
        $this->assertSame('Membangun API. Menangani 1.000 request.', $parts[1]['original']);
        $this->assertSame($input, $this->reconstruct($parts));
    }

    public function test_preserves_line_breaks_between_paragraphs(): void
    {
        $segmenter = new CvTextSegmenter;
        $input = "Membangun API.\nMeningkatkan performa.";

        $parts = $segmenter->segment($input);

        $this->assertSame($input, $this->reconstruct($parts));
        $this->assertCount(2, array_filter($parts, static fn (array $part): bool => $part['type'] === 'unit'));
    }

    /**
     * @param  array<int, array<string, string>>  $parts
     */
    private function reconstruct(array $parts): string
    {
        $text = '';
        foreach ($parts as $part) {
            $text .= $part['type'] === 'fixed' ? $part['text'] : $part['original'];
        }

        return $text;
    }
}
