<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Actions\Cv\Spellcheck\CvSpellChecker;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use RuntimeException;
use Tests\TestCase;

final class CvNormalizeTextTest extends TestCase
{
    public function test_normalizes_typos_into_reviewable_segments_without_ai(): void
    {
        Http::preventStrayRequests();

        $response = $this->postJson('/cv/normalize-text', [
            'targets' => [
                [
                    'key' => 'personal.summary',
                    'text' => 'saya yg membangun sistem',
                ],
            ],
        ]);

        $response->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonPath('targets.0.key', 'personal.summary');

        $segments = $response->json('targets.0.segments');
        $suggestions = array_values(array_filter(
            $segments,
            static fn (array $segment): bool => ($segment['type'] ?? '') === 'suggestion',
        ));
        $typo = array_values(array_filter(
            $suggestions,
            static fn (array $segment): bool => ($segment['kind'] ?? '') === 'typo',
        ))[0] ?? null;

        $this->assertNotNull($typo);
        $this->assertSame('yg', $typo['original']);
        $this->assertSame('yang', $typo['proposed']);
        $this->assertSame('local', $typo['source']);

        $original = '';
        $normalized = '';
        foreach ($segments as $segment) {
            if ($segment['type'] === 'fixed') {
                $original .= $segment['text'];
                $normalized .= $segment['text'];
            } else {
                $original .= $segment['original'];
                $normalized .= $segment['proposed'];
            }
        }

        $this->assertSame('saya yg membangun sistem', $original);
        $this->assertSame('Saya yang membangun sistem', $normalized);
    }

    public function test_rejects_empty_payload_with_validation_messages(): void
    {
        $response = $this->postJson('/cv/normalize-text', []);

        $response->assertUnprocessable()
            ->assertJsonPath('errors.targets.0', 'Pilih setidaknya satu teks untuk dirapikan.');
    }

    public function test_rejects_unsupported_target_key(): void
    {
        $response = $this->postJson('/cv/normalize-text', [
            'targets' => [
                ['key' => 'personal.email', 'text' => 'budi@example.com'],
            ],
        ]);

        $response->assertUnprocessable();
        $errors = $response->json('errors');
        $this->assertSame(['Field target tidak didukung.'], $errors['targets.0.key'] ?? null);
    }

    public function test_rejects_whitespace_only_target_text(): void
    {
        $response = $this->postJson('/cv/normalize-text', [
            'targets' => [
                ['key' => 'personal.summary', 'text' => '   '],
            ],
        ]);

        $response->assertUnprocessable();
        $errors = $response->json('errors');
        $this->assertSame(['Teks target wajib diisi.'], $errors['targets.0.text'] ?? null);
    }

    public function test_hunspell_suggests_misspelled_word_locally_without_ai_or_quota(): void
    {
        if (! app(CvSpellChecker::class)->isAvailable()) {
            $this->markTestSkipped('Hunspell binary or Indonesian dictionary is not installed.');
        }

        Http::preventStrayRequests();

        $response = $this->postJson('/cv/normalize-text', [
            'targets' => [
                [
                    'key' => 'personal.summary',
                    'text' => 'Saya memimpn tim dan hola semua.',
                ],
            ],
        ]);

        $response->assertOk()
            ->assertJsonPath('success', true);

        $suggestions = array_values(array_filter(
            $response->json('targets.0.segments'),
            static fn (array $segment): bool => ($segment['type'] ?? '') === 'suggestion',
        ));
        $byOriginal = [];
        foreach ($suggestions as $suggestion) {
            $byOriginal[$suggestion['original']] = $suggestion;
        }

        $this->assertSame('memimpin', $byOriginal['memimpn']['proposed'] ?? null);
        $this->assertSame('hunspell', $byOriginal['memimpn']['source'] ?? null);
        $this->assertSame('typo', $byOriginal['memimpn']['kind'] ?? null);
        $this->assertSame('halo', $byOriginal['hola']['proposed'] ?? null);
        $this->assertSame('hunspell', $byOriginal['hola']['source'] ?? null);

        Http::assertNothingSent();
    }

    public function test_hunspell_capitalizes_typo_at_sentence_start(): void
    {
        if (! app(CvSpellChecker::class)->isAvailable()) {
            $this->markTestSkipped('Hunspell binary or Indonesian dictionary is not installed.');
        }

        $response = $this->postJson('/cv/normalize-text', [
            'targets' => [
                ['key' => 'personal.summary', 'text' => 'memimpn tim sales'],
            ],
        ]);

        $suggestion = array_values(array_filter(
            $response->json('targets.0.segments'),
            static fn (array $segment): bool => ($segment['type'] ?? '') === 'suggestion',
        ))[0] ?? null;

        $response->assertOk();
        $this->assertNotNull($suggestion);
        $this->assertSame('memimpn', $suggestion['original']);
        $this->assertSame('Memimpin', $suggestion['proposed']);
        $this->assertSame('hunspell', $suggestion['source']);
    }

    public function test_hunspell_disabled_falls_back_to_curated_local_rules(): void
    {
        config()->set('cv_spellcheck.enabled', false);
        Http::preventStrayRequests();

        $response = $this->postJson('/cv/normalize-text', [
            'targets' => [
                ['key' => 'personal.summary', 'text' => 'Saya memimpn yg cepat'],
            ],
        ]);

        $response->assertOk()->assertJsonPath('success', true);
        $suggestions = array_values(array_filter(
            $response->json('targets.0.segments'),
            static fn (array $segment): bool => ($segment['type'] ?? '') === 'suggestion',
        ));
        $originals = array_column($suggestions, 'original');

        $this->assertContains('yg', $originals);
        $this->assertNotContains('memimpn', $originals);
        Http::assertNothingSent();
    }

    public function test_hunspell_failure_falls_back_and_logs_without_cv_text(): void
    {
        Log::spy();
        $this->app->instance(CvSpellChecker::class, new class implements CvSpellChecker
        {
            public function isAvailable(): bool
            {
                return true;
            }

            public function suggest(array $words): array
            {
                throw new RuntimeException('Hunspell failed.');
            }
        });
        Http::preventStrayRequests();

        $response = $this->postJson('/cv/normalize-text', [
            'targets' => [
                ['key' => 'personal.summary', 'text' => 'Saya memimpn rahasia@example.com dan yg cepat.'],
            ],
        ]);

        $response->assertOk()->assertJsonPath('success', true);
        $suggestions = array_values(array_filter(
            $response->json('targets.0.segments'),
            static fn (array $segment): bool => ($segment['type'] ?? '') === 'suggestion',
        ));
        $originals = array_column($suggestions, 'original');

        $this->assertContains('yg', $originals);
        $this->assertNotContains('memimpn', $originals);

        Log::shouldHaveReceived('warning')
            ->once()
            ->withArgs(function (string $message, array $context): bool {
                $serialized = $message.' '.json_encode($context, JSON_UNESCAPED_UNICODE);

                return ($context['error_type'] ?? null) === RuntimeException::class
                    && ! str_contains($serialized, 'memimpn')
                    && ! str_contains($serialized, 'rahasia@example.com');
            });
        Http::assertNothingSent();
    }

    public function test_rejects_operation_over_total_character_limit(): void
    {
        config()->set('cv_ai.limits.max_chars_per_operation', 10);

        $response = $this->postJson('/cv/normalize-text', [
            'targets' => [
                ['key' => 'personal.summary', 'text' => 'abcdefghijk'],
            ],
        ]);

        $response->assertUnprocessable()
            ->assertJsonPath('errors.targets.0', 'Total teks melebihi batas 10 karakter per permintaan.');
    }
}
