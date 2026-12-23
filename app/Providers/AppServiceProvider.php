<?php

declare(strict_types=1);

namespace App\Providers;

use App\Actions\Cv\Ai\CloudflareWorkersAiProvider;
use App\Actions\Cv\Ai\CvRefineProvider;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->bind(CvRefineProvider::class, function (): CvRefineProvider {
            return new CloudflareWorkersAiProvider(
                accountId: (string) config('services.cloudflare.account_id'),
                apiToken: (string) config('services.cloudflare.api_token'),
                baseUrl: (string) config('services.cloudflare.base_url', 'https://api.cloudflare.com/client/v4'),
                model: (string) config('cv_ai.model', '@cf/zai-org/glm-4.7-flash'),
                timeoutSeconds: (int) config('cv_ai.limits.timeout_seconds', 30),
                connectTimeoutSeconds: (int) config('cv_ai.limits.connect_timeout_seconds', 5),
            );
        });
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        RateLimiter::for('cv-refine-ai', function (Request $request): Limit {
            $perMinute = max(1, (int) config('cv_ai.limits.per_ip_minute_requests', 3));

            return Limit::perMinute($perMinute)->by((string) $request->ip());
        });

        RateLimiter::for('cv-refine-quota', function (Request $request): Limit {
            return Limit::perMinute(60)->by((string) $request->ip());
        });

        RateLimiter::for('cv-translate-ai', function (Request $request): array {
            $perMinute = max(1, (int) config('cv_ai.translate.minute_requests', 5));
            $perDay = max(1, (int) config('cv_ai.translate.daily_requests', 25));
            $ip = (string) $request->ip();

            return [
                Limit::perMinute($perMinute)->by($ip),
                Limit::perDay($perDay)->by($ip),
            ];
        });
    }
}
