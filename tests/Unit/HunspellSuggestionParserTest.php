<?php

declare(strict_types=1);

namespace Tests\Unit;

use App\Actions\Cv\Spellcheck\HunspellSuggestionParser;
use PHPUnit\Framework\TestCase;

final class HunspellSuggestionParserTest extends TestCase
{
    public function test_parses_hunspell_pipe_output_and_ignores_non_suggestion_lines(): void
    {
        $output = <<<'OUT'
@(#) International Ispell Version 3.2.06 (but really Hunspell 1.7.6)
*
& memimpn 2 0: memimpin, implemen
#
& hola 3 0: loha, halo, hol a
OUT;

        $parsed = (new HunspellSuggestionParser)->parse($output);

        $this->assertSame([
            'memimpn' => ['memimpin', 'implemen'],
            'hola' => ['loha', 'halo'],
        ], $parsed);
    }

    public function test_picks_first_suggestion_preserving_the_original_first_letter(): void
    {
        $parser = new HunspellSuggestionParser;

        $this->assertSame('memimpin', $parser->best('memimpn', ['implemen', 'memimpin']));
        $this->assertSame('halo', $parser->best('hola', ['loha', 'halo', 'hol', 'olah']));
        $this->assertSame('memimpin', $parser->best('nemimpin', ['memimpin', 'memimpikan']));
        $this->assertNull($parser->best('benar', []));
    }
}
