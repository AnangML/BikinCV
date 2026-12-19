<?php

declare(strict_types=1);

namespace App\Actions\Cv;

use App\Actions\Cv\Ai\CvRefineProvider;
use App\Actions\Cv\Ai\CvRefineQuota;
use App\Actions\Cv\Ai\CvTextNormalizer;
use App\Actions\Cv\Ai\CvTextSegmenter;
use Illuminate\Support\Facades\Log;
use Throwable;

final class RefineCvTextAction
{
    public function __construct(
        private readonly CvRefineProvider $provider,
        private readonly CvRefineQuota $quota,
        private readonly CvTextNormalizer $normalizer,
        private readonly CvTextSegmenter $segmenter,
    ) {}

    public function isAvailable(): bool
    {
        return (bool) config('cv_ai.enabled', true)
            && (string) config('cv_ai.provider', 'cloudflare') === 'cloudflare'
            && $this->provider->isConfigured();
    }

    /**
     * @param  array<int, array{key: string, text: string}>  $targets
     * @return array<string, mixed>
     */
    public function handle(array $targets, string $language, string $ip): array
    {
        if (! $this->isAvailable()) {
            return $this->error(503, 'disabled', 'Fitur koreksi AI belum dikonfigurasi.');
        }

        $chars = 0;
        foreach ($targets as $target) {
            $chars += mb_strlen($target['text'], 'UTF-8');
        }
        $fields = count($targets);

        $plans = $this->prepareTargets($targets);
        $slot = $this->quota->acquireSlot();
        if ($slot === null) {
            return $this->error(
                503,
                'busy',
                'Layanan koreksi sedang sibuk. Coba lagi beberapa saat.',
                $this->quota->snapshot($ip),
            );
        }

        $reservation = null;

        try {
            $reservation = $this->quota->reserve($ip, $chars, $fields);
            if (! $reservation['ok']) {
                $status = ($reservation['code'] ?? '') === 'busy' ? 503 : 429;

                return $this->error(
                    $status,
                    (string) ($reservation['code'] ?? 'quota_exceeded'),
                    (string) ($reservation['message'] ?? 'Kuota AI tidak cukup.'),
                    $this->quota->snapshot($ip),
                );
            }

            try {
                $providerMap = $this->callProvider($plans, $language);
            } catch (Throwable $exception) {
                $this->quota->refund($ip, $reservation);
                Log::warning('CV AI refinement provider request failed.', [
                    'provider' => 'cloudflare',
                    'model' => (string) config('cv_ai.model'),
                    'error_type' => $exception::class,
                    'chars' => $chars,
                    'fields' => $fields,
                ]);

                return $this->error(
                    502,
                    'provider_error',
                    'Layanan AI sedang bermasalah. Kuota tidak dipotong; coba lagi nanti.',
                    $this->quota->snapshot($ip),
                );
            }

            $responseTargets = $this->buildResponse($plans, $providerMap);

            return [
                'ok' => true,
                'status' => 200,
                'targets' => $responseTargets,
                'quota' => $this->quota->snapshot($ip),
            ];
        } catch (Throwable $exception) {
            if (is_array($reservation) && ($reservation['ok'] ?? false)) {
                $this->quota->refund($ip, $reservation);
            }

            Log::error('CV AI refinement failed unexpectedly.', [
                'provider' => 'cloudflare',
                'model' => (string) config('cv_ai.model'),
                'error_type' => $exception::class,
                'chars' => $chars,
                'fields' => $fields,
            ]);

            return $this->error(
                500,
                'internal_error',
                'Terjadi kesalahan saat memproses koreksi. Kuota tidak dipotong.',
                $this->quota->snapshot($ip),
            );
        } finally {
            $this->quota->releaseSlot($slot);
        }
    }

    /**
     * @param  array<int, array{key: string, text: string}>  $targets
     * @return array<int, array{key: string, parts: array<int, array<string, string>>, units: array<string, array<string, string>>}>
     */
    private function prepareTargets(array $targets): array
    {
        $plans = [];

        foreach ($targets as $targetIndex => $target) {
            $section = $this->sectionForTarget($target['key']);
            $unitKind = preg_match('/^experiences\.\d+\.bullets\.\d+$/', $target['key']) === 1
                ? 'bullet'
                : 'prose';
            $rawParts = $this->segmenter->segment($target['text'], $unitKind);

            $parts = [];
            $units = [];
            $unitIndex = 0;

            foreach ($rawParts as $rawPart) {
                if ($rawPart['type'] === 'fixed') {
                    $parts[] = [
                        'type' => 'fixed',
                        'text' => $rawPart['text'],
                    ];

                    continue;
                }

                $unitId = 't'.$targetIndex.'u'.$unitIndex++;
                $original = $rawPart['original'];
                $normalized = $this->normalizer->normalize($original);

                $parts[] = [
                    'type' => 'unit',
                    'id' => $unitId,
                ];
                $units[$unitId] = [
                    'id' => $unitId,
                    'kind' => $rawPart['kind'],
                    'section' => $section,
                    'original' => $original,
                    'normalized' => $normalized,
                ];
            }

            $plans[] = [
                'key' => $target['key'],
                'parts' => $parts,
                'units' => $units,
            ];
        }

        return $plans;
    }

    private function sectionForTarget(string $key): string
    {
        return match (true) {
            $key === 'personal.summary' => 'summary',
            str_starts_with($key, 'experiences.') => 'experience',
            str_starts_with($key, 'skills.') => 'skills',
            str_starts_with($key, 'projects.') => 'project',
            str_starts_with($key, 'trainings.') => 'training',
            default => 'general',
        };
    }

    /**
     * @param  array<int, array{key: string, parts: array<int, array<string, string>>, units: array<string, array<string, string>>}>  $plans
     * @return array<string, string>
     */
    private function callProvider(array $plans, string $language): array
    {
        $maxFields = max(1, (int) config('cv_ai.limits.provider_batch_fields', 8));
        $maxChars = max(1, (int) config('cv_ai.limits.provider_batch_chars', 2000));

        $batches = [];
        $currentBatch = [];
        $currentFields = 0;
        $currentChars = 0;

        $flush = static function () use (&$batches, &$currentBatch, &$currentFields, &$currentChars): void {
            if ($currentBatch !== []) {
                $batches[] = $currentBatch;
                $currentBatch = [];
                $currentFields = 0;
                $currentChars = 0;
            }
        };

        foreach ($plans as $plan) {
            $unitList = array_values($plan['units']);
            if ($unitList === []) {
                continue;
            }

            $planChars = 0;
            foreach ($unitList as $unit) {
                $planChars += mb_strlen($unit['normalized'], 'UTF-8');
            }

            if ($currentBatch !== [] && (
                $currentFields + 1 > $maxFields
                || $currentChars + $planChars > $maxChars
            )) {
                $flush();
            }

            $currentBatch[] = $unitList;
            $currentFields++;
            $currentChars += $planChars;

            if ($currentFields >= $maxFields || $currentChars >= $maxChars) {
                $flush();
            }
        }
        $flush();

        $providerMap = [];

        foreach ($batches as $batch) {
            $units = [];
            foreach ($batch as $unitList) {
                foreach ($unitList as $unit) {
                    $units[] = [
                        'id' => $unit['id'],
                        'text' => $unit['normalized'],
                        'section' => $unit['section'],
                    ];
                }
            }

            $result = $this->provider->refine($units, $language);
            foreach ($result as $id => $revised) {
                if (is_string($id) && is_string($revised)) {
                    $providerMap[$id] = $revised;
                }
            }
        }

        return $providerMap;
    }

    /**
     * @param  array<int, array{key: string, parts: array<int, array<string, string>>, units: array<string, array<string, string>>}>  $plans
     * @param  array<string, string>  $providerMap
     * @return array<int, array{key: string, segments: array<int, array<string, string>>}>
     */
    private function buildResponse(array $plans, array $providerMap): array
    {
        $responseTargets = [];
        $suggestionCounter = 0;

        foreach ($plans as $plan) {
            $segments = [];

            foreach ($plan['parts'] as $part) {
                if ($part['type'] === 'fixed') {
                    $this->pushFixedSegment($segments, $part['text']);

                    continue;
                }

                $unit = $plan['units'][$part['id']];
                $aiProposal = $this->validatedProposal($unit, $providerMap[$unit['id']] ?? null);

                if ($aiProposal !== null && $aiProposal !== $unit['normalized']) {
                    $segments[] = [
                        'type' => 'suggestion',
                        'id' => 's_'.$suggestionCounter++,
                        'kind' => $unit['kind'],
                        'source' => 'ai',
                        'original' => $unit['original'],
                        'proposed' => $aiProposal,
                    ];

                    continue;
                }

                if ($unit['normalized'] !== $unit['original']) {
                    $segments[] = [
                        'type' => 'suggestion',
                        'id' => 's_'.$suggestionCounter++,
                        'kind' => $unit['kind'],
                        'source' => 'local',
                        'original' => $unit['original'],
                        'proposed' => $unit['normalized'],
                    ];

                    continue;
                }

                $this->pushFixedSegment($segments, $unit['original']);
            }

            $responseTargets[] = [
                'key' => $plan['key'],
                'segments' => $segments,
            ];
        }

        return $responseTargets;
    }

    /**
     * @param  array<string, string>  $unit
     */
    private function validatedProposal(array $unit, mixed $value): ?string
    {
        if (! is_string($value)) {
            return null;
        }

        $proposed = trim($value);
        if ($proposed === '') {
            return null;
        }

        $ratio = max(1.0, (float) config('cv_ai.limits.max_proposal_growth_ratio', 1.15));
        $extraChars = max(0, (int) config('cv_ai.limits.max_proposal_extra_chars', 20));
        $maxLength = (int) ceil(mb_strlen($unit['normalized'], 'UTF-8') * $ratio) + $extraChars;

        if (mb_strlen($proposed, 'UTF-8') > $maxLength) {
            return null;
        }

        if ($this->extractInvariants($unit['original']) !== $this->extractInvariants($proposed)) {
            return null;
        }

        return $proposed;
    }

    /**
     * @return array<int, string>
     */
    private function extractInvariants(string $text): array
    {
        $pattern = '~(?:https?://[^\s<>"\']+|www\.[^\s<>"\']+|[\w.+-]+@[\w.-]+\.[A-Za-z]{2,}|\p{N}+(?:[.,]\p{N}+)*(?:[%+])?)~u';
        $matches = [];
        $matched = preg_match_all($pattern, $text, $matches);

        if ($matched === false || $matched === 0) {
            return [];
        }

        $tokens = $matches[0] ?? [];
        sort($tokens, SORT_STRING);

        return array_values($tokens);
    }

    /**
     * @param  array<int, array<string, string>>  $segments
     */
    private function pushFixedSegment(array &$segments, string $text): void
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
     * @return array<string, mixed>
     */
    private function error(int $status, string $code, string $message, ?array $quota = null): array
    {
        $error = [
            'ok' => false,
            'status' => $status,
            'code' => $code,
            'message' => $message,
        ];

        if ($quota !== null) {
            $error['quota'] = $quota;
        }

        return $error;
    }
}
