<?php

declare(strict_types=1);

namespace App\Actions\Cv\Ai;

use Illuminate\Contracts\Cache\LockTimeoutException;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Cache;

final class CvRefineQuota
{
    public function snapshot(string $ip): array
    {
        $limits = $this->limits();
        $now = now('UTC');
        $date = $now->toDateString();
        $ipHash = $this->hashIp($ip);
        $ipUsage = $this->readIpUsage($this->ipKey($ipHash, $date));
        $globalChars = (int) Cache::get($this->globalKey($date), 0);

        $remainingChars = max(0, $limits['per_ip_daily_chars'] - (int) $ipUsage['chars']);
        $remainingFields = max(0, $limits['per_ip_daily_fields'] - (int) $ipUsage['fields']);
        $remainingRequests = max(0, $limits['per_ip_daily_requests'] - (int) $ipUsage['requests']);
        $globalRemaining = max(0, $limits['global_daily_chars'] - $globalChars);

        return [
            'limits' => [
                'chars' => $limits['per_ip_daily_chars'],
                'fields' => $limits['per_ip_daily_fields'],
                'requests' => $limits['per_ip_daily_requests'],
                'global_chars' => $limits['global_daily_chars'],
            ],
            'used' => [
                'chars' => (int) $ipUsage['chars'],
                'fields' => (int) $ipUsage['fields'],
                'requests' => (int) $ipUsage['requests'],
                'global_chars' => $globalChars,
            ],
            'remaining' => [
                'chars' => $remainingChars,
                'fields' => $remainingFields,
                'requests' => $remainingRequests,
                'global_chars' => $globalRemaining,
            ],
            'reset_at' => $this->nextReset($now)->toIso8601String(),
            'reset_label' => '07.00 WIB',
            'available' => $remainingChars > 0
                && $remainingFields > 0
                && $remainingRequests > 0
                && $globalRemaining > 0,
        ];
    }

    /**
     * @return array{ok: bool, code?: string, message?: string, ip_hash?: string, date?: string, chars?: int, fields?: int}
     */
    public function reserve(string $ip, int $chars, int $fields): array
    {
        $limits = $this->limits();
        $now = now('UTC');
        $date = $now->toDateString();
        $ipHash = $this->hashIp($ip);
        $ipKey = $this->ipKey($ipHash, $date);
        $globalKey = $this->globalKey($date);
        $ttl = $this->ttlUntilReset($now);

        try {
            return Cache::lock('cv_refine:quota_lock', 5)->block(3, function () use (
                $limits,
                $ipHash,
                $date,
                $ipKey,
                $globalKey,
                $ttl,
                $chars,
                $fields,
            ): array {
                $ipUsage = $this->readIpUsage($ipKey);
                $globalChars = (int) Cache::get($globalKey, 0);

                if ((int) $ipUsage['requests'] + 1 > $limits['per_ip_daily_requests']) {
                    return [
                        'ok' => false,
                        'code' => 'request_limit',
                        'message' => 'Batas '.$limits['per_ip_daily_requests'].' operasi koreksi AI per hari sudah tercapai. Coba lagi setelah pukul 07.00 WIB.',
                    ];
                }

                $remainingChars = max(0, $limits['per_ip_daily_chars'] - (int) $ipUsage['chars']);
                if ($chars > $remainingChars) {
                    return [
                        'ok' => false,
                        'code' => 'quota_exceeded',
                        'message' => 'Kuota gratis hari ini tidak cukup. Sisa '.$remainingChars.' karakter, permintaan ini '.$chars.' karakter.',
                    ];
                }

                $remainingFields = max(0, $limits['per_ip_daily_fields'] - (int) $ipUsage['fields']);
                if ($fields > $remainingFields) {
                    return [
                        'ok' => false,
                        'code' => 'quota_exceeded',
                        'message' => 'Kuota field gratis hari ini tidak cukup. Sisa '.$remainingFields.' field, permintaan ini '.$fields.' field.',
                    ];
                }

                if ($globalChars + $chars > $limits['global_daily_chars']) {
                    return [
                        'ok' => false,
                        'code' => 'global_quota_exceeded',
                        'message' => 'Kuota AI publik hari ini sudah penuh. Silakan coba lagi setelah pukul 07.00 WIB.',
                    ];
                }

                Cache::put($ipKey, [
                    'chars' => (int) $ipUsage['chars'] + $chars,
                    'fields' => (int) $ipUsage['fields'] + $fields,
                    'requests' => (int) $ipUsage['requests'] + 1,
                ], $ttl);

                Cache::put($globalKey, $globalChars + $chars, $ttl);

                return [
                    'ok' => true,
                    'ip_hash' => $ipHash,
                    'date' => $date,
                    'chars' => $chars,
                    'fields' => $fields,
                ];
            });
        } catch (LockTimeoutException) {
            return [
                'ok' => false,
                'code' => 'busy',
                'message' => 'Layanan koreksi sedang sibuk. Coba lagi beberapa saat.',
            ];
        }
    }

    /**
     * @param  array{ok: bool, date?: string, chars?: int, fields?: int}  $reservation
     */
    public function refund(string $ip, array $reservation): void
    {
        if (! ($reservation['ok'] ?? false) || ! isset($reservation['date'], $reservation['chars'], $reservation['fields'])) {
            return;
        }

        $now = now('UTC');
        if ($reservation['date'] !== $now->toDateString()) {
            return;
        }

        $ipHash = $this->hashIp($ip);
        $ipKey = $this->ipKey($ipHash, $reservation['date']);
        $ttl = $this->ttlUntilReset($now);

        try {
            Cache::lock('cv_refine:quota_lock', 5)->block(3, function () use ($ipKey, $reservation, $ttl): void {
                $usage = $this->readIpUsage($ipKey);

                Cache::put($ipKey, [
                    'chars' => max(0, (int) $usage['chars'] - $reservation['chars']),
                    'fields' => max(0, (int) $usage['fields'] - $reservation['fields']),
                    'requests' => max(0, (int) $usage['requests'] - 1),
                ], $ttl);
            });
        } catch (LockTimeoutException) {
            // Reserved quota remains conservative if the refund lock cannot be acquired.
        }
    }

    public function acquireSlot(): ?string
    {
        $max = max(1, (int) config('cv_ai.limits.max_concurrency', 3));
        $ttl = max(60, (int) config('cv_ai.limits.slot_ttl_seconds', 180));

        for ($slot = 1; $slot <= $max; $slot++) {
            $key = 'cv_refine:slot:'.$slot;
            if (Cache::add($key, true, $ttl)) {
                return $key;
            }
        }

        return null;
    }

    public function releaseSlot(string $key): void
    {
        Cache::forget($key);
    }

    /**
     * @return array<string, int>
     */
    private function limits(): array
    {
        return [
            'per_ip_daily_chars' => max(1, (int) config('cv_ai.limits.per_ip_daily_chars', 6000)),
            'per_ip_daily_fields' => max(1, (int) config('cv_ai.limits.per_ip_daily_fields', 30)),
            'per_ip_daily_requests' => max(1, (int) config('cv_ai.limits.per_ip_daily_requests', 6)),
            'global_daily_chars' => max(1, (int) config('cv_ai.limits.global_daily_chars', 400000)),
        ];
    }

    private function hashIp(string $ip): string
    {
        $key = (string) config('app.key');
        if ($key === '') {
            $key = 'bikincv-quota';
        }

        return hash_hmac('sha256', $ip, $key);
    }

    private function ipKey(string $ipHash, string $date): string
    {
        return 'cv_refine:quota:ip:'.$ipHash.':'.$date;
    }

    private function globalKey(string $date): string
    {
        return 'cv_refine:quota:global:'.$date;
    }

    /**
     * @return array{chars: int, fields: int, requests: int}
     */
    private function readIpUsage(string $key): array
    {
        $usage = Cache::get($key, []);
        if (! is_array($usage)) {
            $usage = [];
        }

        return [
            'chars' => (int) ($usage['chars'] ?? 0),
            'fields' => (int) ($usage['fields'] ?? 0),
            'requests' => (int) ($usage['requests'] ?? 0),
        ];
    }

    private function nextReset(Carbon $now): Carbon
    {
        return $now->copy()->startOfDay()->addDay();
    }

    private function ttlUntilReset(Carbon $now): int
    {
        return max(60, $this->nextReset($now)->getTimestamp() - $now->getTimestamp() + 60);
    }
}
