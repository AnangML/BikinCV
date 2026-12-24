<?php

declare(strict_types=1);

namespace App\Http\Controllers\Cv;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

final class ShowLandingController extends Controller
{
    public function __invoke(Request $request): Response|RedirectResponse
    {
        if ($this->isSocialPreviewCrawler($request->userAgent())) {
            $html = view('social-preview')->render();

            return response($html, 200, [
                'Content-Type' => 'text/html; charset=UTF-8',
                'Content-Length' => (string) strlen($html),
                'Cache-Control' => 'public, max-age=300',
                'Vary' => 'User-Agent',
            ]);
        }

        $seedSlug = $request->query('seed');
        if (is_string($seedSlug) && trim($seedSlug) !== '') {
            return redirect()->route('cv.editor', ['seed' => trim($seedSlug)]);
        }

        return response()->view('landing', [
            'templateGroups' => config('cv_templates.groups', []),
        ]);
    }

    private function isSocialPreviewCrawler(?string $userAgent): bool
    {
        if (! is_string($userAgent) || trim($userAgent) === '') {
            return false;
        }

        return preg_match(
            '/(WhatsApp|facebookexternalhit|Facebot|Twitterbot|LinkedInBot|TelegramBot|Discordbot|Slackbot|Pinterest|Line\/|vkShare|Embedly|Iframely|OpenGraph)/i',
            $userAgent,
        ) === 1;
    }
}
