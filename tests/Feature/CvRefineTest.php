<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Actions\Cv\Ai\CvRefineProviderException;
use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Tests\TestCase;

final class CvRefineTest extends TestCase
{
    private const CLOUDFLARE_URL = 'https://api.cloudflare.com/client/v4/accounts/test-account/ai/v1/chat/completions';

    protected function setUp(): void
    {
        parent::setUp();

        config()->set('cv_ai.enabled', true);
        config()->set('cv_ai.provider', 'cloudflare');
        config()->set('cv_ai.model', '@cf/zai-org/glm-4.7-flash');
        config()->set('cv_ai.limits.per_ip_daily_chars', 6000);
        config()->set('cv_ai.limits.per_ip_daily_fields', 30);
        config()->set('cv_ai.limits.per_ip_daily_requests', 6);
        config()->set('cv_ai.limits.per_ip_minute_requests', 3);
        config()->set('cv_ai.limits.global_daily_chars', 400000);
        config()->set('services.cloudflare.account_id', 'test-account');
        config()->set('services.cloudflare.api_token', 'test-token');
        config()->set('services.cloudflare.base_url', 'https://api.cloudflare.com/client/v4');
    }

    public function test_refines_selected_field_and_returns_ai_review_segment(): void
    {
        $original = 'saya yg rajin.';
        $revised = 'Saya yang rajin dan teliti.';
        $this->fakeProvider([['id' => 't0u0', 'revised' => $revised]]);

        $response = $this->postJson('/cv/refine-ai', [
            'language' => 'id',
            'targets' => [
                ['key' => 'personal.summary', 'text' => $original],
            ],
        ]);

        $response->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonPath('targets.0.key', 'personal.summary')
            ->assertJsonPath('targets.0.segments.0.type', 'suggestion')
            ->assertJsonPath('targets.0.segments.0.source', 'ai')
            ->assertJsonPath('targets.0.segments.0.original', $original)
            ->assertJsonPath('targets.0.segments.0.proposed', $revised);

        Http::assertSent(function (Request $request) use ($revised): bool {
            $data = $request->data();
            $userContent = $data['messages'][1]['content'] ?? '';
            $payload = json_decode($userContent, true);

            return $request->url() === self::CLOUDFLARE_URL
                && $request->hasHeader('Authorization', 'Bearer test-token')
                && ($data['model'] ?? null) === '@cf/zai-org/glm-4.7-flash'
                && ($data['chat_template_kwargs']['enable_thinking'] ?? null) === false
                && ($data['store'] ?? null) === false
                && ($payload['language'] ?? null) === 'id'
                && ($payload['units'][0]['id'] ?? null) === 't0u0'
                && ($payload['units'][0]['text'] ?? null) === 'Saya yang rajin.'
                && ($payload['units'][0]['section'] ?? null) === 'summary'
                && $revised !== ''
                && ! str_contains($request->body(), 'personal')
                && ! str_contains($request->body(), 'budi@example.com');
        });
    }

    public function test_sends_canonical_section_for_each_supported_target_group(): void
    {
        $this->fakeProvider([]);

        $response = $this->postJson('/cv/refine-ai', [
            'language' => 'id',
            'targets' => [
                ['key' => 'personal.summary', 'text' => 'saya yg rajin.'],
                ['key' => 'experiences.0.bullets.0', 'text' => 'membangun api untuk pengguna.'],
                ['key' => 'projects.0.description', 'text' => 'membangun platform internal.'],
                ['key' => 'trainings.0.description', 'text' => 'pelatihan intensif backend.'],
            ],
        ]);

        $response->assertOk();

        Http::assertSent(function (Request $request): bool {
            $payload = json_decode($request->data()['messages'][1]['content'] ?? '', true);
            $sections = [];

            foreach ($payload['units'] ?? [] as $unit) {
                $sections[$unit['id']] = $unit['section'] ?? null;
            }

            return $sections === [
                't0u0' => 'summary',
                't1u0' => 'experience',
                't2u0' => 'project',
                't3u0' => 'training',
            ];
        });
    }

    public function test_keeps_local_normalization_as_suggestion_when_ai_returns_no_changes(): void
    {
        $this->fakeProvider([]);

        $response = $this->postJson('/cv/refine-ai', [
            'language' => 'id',
            'targets' => [
                ['key' => 'personal.summary', 'text' => 'saya yg rajin.'],
            ],
        ]);

        $response->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonPath('targets.0.segments.0.type', 'suggestion')
            ->assertJsonPath('targets.0.segments.0.source', 'local')
            ->assertJsonPath('targets.0.segments.0.original', 'saya yg rajin.')
            ->assertJsonPath('targets.0.segments.0.proposed', 'Saya yang rajin.');
    }

    public function test_rejects_ai_proposal_that_changes_a_number(): void
    {
        $this->fakeProvider([['id' => 't0u0', 'revised' => 'Membangun 7 sistem.']]);

        $response = $this->postJson('/cv/refine-ai', [
            'language' => 'id',
            'targets' => [
                ['key' => 'personal.summary', 'text' => 'Membangun 5 sistem.'],
            ],
        ]);

        $response->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonPath('targets.0.segments.0.type', 'fixed')
            ->assertJsonPath('targets.0.segments.0.text', 'Membangun 5 sistem.');
    }

    public function test_rejects_oversized_and_unknown_ai_suggestions(): void
    {
        $this->fakeProvider([
            ['id' => 't0u0', 'revised' => str_repeat('Membangun sistem. ', 8)],
            ['id' => 'unknown-id', 'revised' => 'Tidak boleh dipakai.'],
        ]);

        $response = $this->postJson('/cv/refine-ai', [
            'language' => 'id',
            'targets' => [
                ['key' => 'personal.summary', 'text' => 'Membangun sistem.'],
            ],
        ]);

        $response->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonPath('targets.0.segments.0.type', 'fixed')
            ->assertJsonPath('targets.0.segments.0.text', 'Membangun sistem.');
    }

    public function test_provider_error_returns_502_without_retry_and_refunds_user_quota(): void
    {
        Http::preventStrayRequests();
        Http::fake([
            self::CLOUDFLARE_URL => Http::response(['error' => 'upstream down'], 500),
        ]);

        $response = $this->postJson('/cv/refine-ai', [
            'language' => 'id',
            'targets' => [
                ['key' => 'personal.summary', 'text' => 'Halo!'],
            ],
        ]);

        $response->assertStatus(502)
            ->assertJsonPath('success', false)
            ->assertJsonPath('code', 'provider_error')
            ->assertJsonPath('quota.used.global_chars', 5)
            ->assertJsonPath('quota.used.chars', 0)
            ->assertJsonPath('quota.used.fields', 0)
            ->assertJsonPath('quota.used.requests', 0)
            ->assertJsonPath('quota.remaining.chars', 6000);

        Http::assertSentCount(1);
    }

    public function test_malformed_provider_json_returns_safe_error_and_refunds_quota(): void
    {
        Http::preventStrayRequests();
        Http::fake([
            self::CLOUDFLARE_URL => Http::response([
                'choices' => [
                    ['message' => ['content' => 'not valid json']],
                ],
            ], 200),
        ]);

        $response = $this->postJson('/cv/refine-ai', [
            'language' => 'id',
            'targets' => [
                ['key' => 'personal.summary', 'text' => 'Halo!'],
            ],
        ]);

        $response->assertStatus(502)
            ->assertJsonPath('code', 'provider_error')
            ->assertJsonPath('quota.remaining.chars', 6000);

        Http::assertSentCount(1);
    }

    public function test_provider_failure_logs_privacy_safe_context(): void
    {
        Log::spy();
        Http::preventStrayRequests();
        Http::fake([
            self::CLOUDFLARE_URL => Http::response(['error' => 'upstream down'], 500),
        ]);

        $response = $this->postJson('/cv/refine-ai', [
            'language' => 'id',
            'targets' => [
                ['key' => 'personal.summary', 'text' => 'Rahasia budi@example.com 08123456789'],
            ],
        ]);

        $response->assertStatus(502);

        Log::shouldHaveReceived('warning')
            ->once()
            ->withArgs(function (string $message, array $context): bool {
                $serialized = $message.' '.json_encode($context, JSON_UNESCAPED_UNICODE);

                return ($context['error_type'] ?? null) === CvRefineProviderException::class
                    && ($context['chars'] ?? 0) > 0
                    && ! str_contains($serialized, 'Rahasia')
                    && ! str_contains($serialized, 'budi@example.com')
                    && ! str_contains($serialized, '08123456789');
            });
    }

    public function test_missing_cloudflare_config_returns_503_and_disables_quota_endpoint(): void
    {
        config()->set('services.cloudflare.account_id', '');
        Http::preventStrayRequests();

        $refineResponse = $this->postJson('/cv/refine-ai', [
            'language' => 'id',
            'targets' => [
                ['key' => 'personal.summary', 'text' => 'Halo!'],
            ],
        ]);
        $quotaResponse = $this->getJson('/cv/refine-ai/quota');

        $refineResponse->assertStatus(503)
            ->assertJsonPath('code', 'disabled');
        $quotaResponse->assertOk()
            ->assertJsonPath('enabled', false)
            ->assertJsonPath('quota', null);

        Http::assertNothingSent();
    }

    public function test_quota_endpoint_reports_remaining_quota_when_enabled(): void
    {
        $response = $this->getJson('/cv/refine-ai/quota');

        $response->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonPath('enabled', true)
            ->assertJsonPath('quota.remaining.chars', 6000)
            ->assertJsonPath('quota.remaining.fields', 30)
            ->assertJsonPath('quota.remaining.requests', 6)
            ->assertJsonPath('quota.reset_label', '07.00 WIB');
    }

    public function test_validates_payload_and_refine_limits(): void
    {
        Http::preventStrayRequests();

        $empty = $this->postJson('/cv/refine-ai', []);
        $invalidKey = $this->postJson('/cv/refine-ai', [
            'language' => 'fr',
            'targets' => [
                ['key' => 'personal.fullName', 'text' => 'Budi'],
            ],
        ]);

        $empty->assertUnprocessable()
            ->assertJsonPath('errors.language.0', 'Bahasa dokumen wajib dipilih.')
            ->assertJsonPath('errors.targets.0', 'Pilih setidaknya satu teks untuk dikoreksi.');
        $invalidKey->assertUnprocessable()
            ->assertJsonPath('errors.language.0', 'Bahasa dokumen tidak didukung.');
        $errors = $invalidKey->json('errors');
        $this->assertSame(['Field target tidak didukung.'], $errors['targets.0.key'] ?? null);

        Http::assertNothingSent();
    }

    public function test_rejects_operation_over_configured_character_limit(): void
    {
        config()->set('cv_ai.limits.max_chars_per_operation', 10);

        $response = $this->postJson('/cv/refine-ai', [
            'language' => 'id',
            'targets' => [
                ['key' => 'personal.summary', 'text' => 'abcdefghijk'],
            ],
        ]);

        $response->assertUnprocessable()
            ->assertJsonPath('errors.targets.0', 'Total teks melebihi batas 10 karakter per permintaan.');
    }

    public function test_enforces_daily_request_limit_per_ip(): void
    {
        config()->set('cv_ai.limits.per_ip_daily_requests', 2);
        config()->set('cv_ai.limits.per_ip_daily_chars', 100);
        config()->set('cv_ai.limits.per_ip_daily_fields', 10);
        config()->set('cv_ai.limits.global_daily_chars', 1000);
        $this->fakeProvider([]);

        $payload = [
            'language' => 'id',
            'targets' => [
                ['key' => 'personal.summary', 'text' => 'Halo!'],
            ],
        ];

        $first = $this->postJson('/cv/refine-ai', $payload);
        $second = $this->postJson('/cv/refine-ai', $payload);
        $third = $this->postJson('/cv/refine-ai', $payload);

        $first->assertOk();
        $second->assertOk()
            ->assertJsonPath('quota.remaining.requests', 0);
        $third->assertStatus(429)
            ->assertJsonPath('success', false)
            ->assertJsonPath('code', 'request_limit')
            ->assertJsonPath('quota.remaining.requests', 0);

        Http::assertSentCount(2);
    }

    public function test_enforces_daily_character_limit_per_ip(): void
    {
        config()->set('cv_ai.limits.per_ip_daily_requests', 5);
        config()->set('cv_ai.limits.per_ip_daily_chars', 6);
        config()->set('cv_ai.limits.per_ip_daily_fields', 10);
        config()->set('cv_ai.limits.global_daily_chars', 100);
        $this->fakeProvider([]);

        $first = $this->postJson('/cv/refine-ai', [
            'language' => 'id',
            'targets' => [
                ['key' => 'personal.summary', 'text' => 'Halo!'],
            ],
        ]);
        $second = $this->postJson('/cv/refine-ai', [
            'language' => 'id',
            'targets' => [
                ['key' => 'personal.summary', 'text' => 'Halo!!'],
            ],
        ]);

        $first->assertOk()
            ->assertJsonPath('quota.remaining.chars', 1);
        $second->assertStatus(429)
            ->assertJsonPath('code', 'quota_exceeded')
            ->assertJsonPath('message', 'Kuota gratis hari ini tidak cukup. Sisa 1 karakter, permintaan ini 6 karakter.');

        Http::assertSentCount(1);
    }

    public function test_enforces_daily_field_limit_per_ip(): void
    {
        config()->set('cv_ai.limits.per_ip_daily_requests', 5);
        config()->set('cv_ai.limits.per_ip_daily_chars', 100);
        config()->set('cv_ai.limits.per_ip_daily_fields', 1);
        config()->set('cv_ai.limits.global_daily_chars', 1000);
        $this->fakeProvider([]);

        $first = $this->postJson('/cv/refine-ai', [
            'language' => 'id',
            'targets' => [
                ['key' => 'personal.summary', 'text' => 'Halo!'],
            ],
        ]);
        $second = $this->postJson('/cv/refine-ai', [
            'language' => 'id',
            'targets' => [
                ['key' => 'personal.summary', 'text' => 'Hai!'],
            ],
        ]);

        $first->assertOk();
        $second->assertStatus(429)
            ->assertJsonPath('code', 'quota_exceeded')
            ->assertJsonPath('message', 'Kuota field gratis hari ini tidak cukup. Sisa 0 field, permintaan ini 1 field.');

        Http::assertSentCount(1);
    }

    public function test_enforces_global_daily_character_budget(): void
    {
        config()->set('cv_ai.limits.per_ip_daily_requests', 10);
        config()->set('cv_ai.limits.per_ip_daily_chars', 100);
        config()->set('cv_ai.limits.per_ip_daily_fields', 10);
        config()->set('cv_ai.limits.global_daily_chars', 5);
        $this->fakeProvider([]);

        $first = $this->postJson('/cv/refine-ai', [
            'language' => 'id',
            'targets' => [
                ['key' => 'personal.summary', 'text' => 'Halo!'],
            ],
        ]);
        $second = $this->postJson('/cv/refine-ai', [
            'language' => 'id',
            'targets' => [
                ['key' => 'personal.summary', 'text' => 'A'],
            ],
        ]);

        $first->assertOk()
            ->assertJsonPath('quota.remaining.global_chars', 0);
        $second->assertStatus(429)
            ->assertJsonPath('code', 'global_quota_exceeded')
            ->assertJsonPath('quota.remaining.global_chars', 0);

        Http::assertSentCount(1);
    }

    public function test_resets_daily_quota_at_next_utc_midnight(): void
    {
        $this->travelTo('2026-12-19 23:59:00');
        config()->set('cv_ai.limits.per_ip_daily_requests', 5);
        config()->set('cv_ai.limits.per_ip_daily_chars', 5);
        config()->set('cv_ai.limits.per_ip_daily_fields', 5);
        config()->set('cv_ai.limits.global_daily_chars', 100);
        $this->fakeProvider([]);

        $payload = [
            'language' => 'id',
            'targets' => [
                ['key' => 'personal.summary', 'text' => 'Halo!'],
            ],
        ];

        $first = $this->postJson('/cv/refine-ai', $payload);
        $second = $this->postJson('/cv/refine-ai', $payload);
        $this->travel(2)->minutes();
        $third = $this->postJson('/cv/refine-ai', $payload);

        $first->assertOk()
            ->assertJsonPath('quota.remaining.chars', 0);
        $second->assertStatus(429)
            ->assertJsonPath('code', 'quota_exceeded');
        $third->assertOk()
            ->assertJsonPath('quota.remaining.chars', 0)
            ->assertJsonPath('quota.used.requests', 1);
    }

    public function test_returns_503_when_concurrency_slots_are_full(): void
    {
        config()->set('cv_ai.limits.max_concurrency', 1);
        Cache::put('cv_refine:slot:1', true, 60);
        Http::preventStrayRequests();

        $response = $this->postJson('/cv/refine-ai', [
            'language' => 'id',
            'targets' => [
                ['key' => 'personal.summary', 'text' => 'Halo!'],
            ],
        ]);

        $response->assertStatus(503)
            ->assertJsonPath('code', 'busy')
            ->assertJsonPath('quota.used.chars', 0);

        Http::assertNothingSent();
    }

    public function test_editor_page_shows_refine_controls_when_feature_is_configured(): void
    {
        $response = $this->get('/');

        $response->assertOk()
            ->assertSee('Poles AI')
            ->assertSee('Rapikan Typo')
            ->assertSee('Terapkan Perubahan')
            ->assertSee('openAiRefine(', false)
            ->assertSee('runToastAction(toast)', false)
            ->assertSee('window.__BIKINCV_AI_ENABLED__ = true;', false);
    }

    public function test_editor_marks_ai_controls_disabled_when_provider_is_missing(): void
    {
        config()->set('services.cloudflare.account_id', '');

        $this->get('/')
            ->assertOk()
            ->assertSee('window.__BIKINCV_AI_ENABLED__ = false;', false)
            ->assertSee(':disabled="!cvAiEnabled', false);
    }

    public function test_system_prompt_includes_bilingual_hrd_and_ats_guidelines(): void
    {
        $this->fakeProvider([]);

        $this->postJson('/cv/refine-ai', [
            'language' => 'en',
            'targets' => [
                ['key' => 'personal.summary', 'text' => 'I am a backend developer.'],
            ],
        ])->assertOk();

        Http::assertSent(function (Request $request): bool {
            $systemPrompt = (string) ($request->data()['messages'][0]['content'] ?? '');

            return str_contains($systemPrompt, 'HRD')
                && str_contains($systemPrompt, 'ATS')
                && str_contains($systemPrompt, 'language = "id"')
                && str_contains($systemPrompt, 'language = "en"')
                && str_contains($systemPrompt, 'EYD/PUEBI')
                && str_contains($systemPrompt, 'Dilarang mengarang');
        });
    }

    /**
     * @param  array<int, array{id: string, revised: string}>  $suggestions
     */
    private function fakeProvider(array $suggestions): void
    {
        Http::preventStrayRequests();
        Http::fake([
            self::CLOUDFLARE_URL => Http::response([
                'choices' => [
                    [
                        'message' => [
                            'content' => json_encode(['suggestions' => $suggestions], JSON_UNESCAPED_UNICODE),
                        ],
                    ],
                ],
            ], 200),
        ]);
    }
}
