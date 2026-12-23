<?php

declare(strict_types=1);

namespace App\Http\Controllers\Cv;

use App\Actions\Cv\RefineCvTextAction;
use App\Http\Controllers\Controller;
use App\Models\Cv;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

final class ShowCvEditorController extends Controller
{
    /**
     * Menampilkan halaman editor pembuatan CV interaktif (100% Privacy-First & Client-Side).
     */
    public function __invoke(Request $request, RefineCvTextAction $refineAction): Response
    {
        $seededCv = null;
        $seedSlug = $request->query('seed');

        if ((! is_string($seedSlug) || trim($seedSlug) === '') && $this->isSocialPreviewCrawler($request->userAgent())) {
            $html = view('social-preview')->render();

            return response($html, 200, [
                'Content-Type' => 'text/html; charset=UTF-8',
                'Content-Length' => (string) strlen($html),
                'Cache-Control' => 'public, max-age=300',
                'Vary' => 'User-Agent',
            ]);
        }

        if (is_string($seedSlug) && trim($seedSlug) !== '') {
            $query = Cv::query()->where('slug', trim($seedSlug));

            if (! app()->environment(['local', 'testing'])) {
                $query->where('is_public', true);
            }

            $cvRecord = $query->first([
                'title',
                'template_id',
                'selected_font',
                'doc_font_size',
                'accent_color',
                'content',
            ]);

            if ($cvRecord !== null && is_array($cvRecord->content)) {
                $seededCv = [
                    'title' => $cvRecord->title,
                    'selectedTemplate' => $cvRecord->template_id,
                    'selectedFont' => $cvRecord->selected_font,
                    'docFontSize' => $cvRecord->doc_font_size,
                    'accentColor' => $cvRecord->accent_color,
                    'docLanguage' => 'id',
                    'cv' => $cvRecord->content,
                ];
            }
        }

        $response = response()->view('cv-editor', [
            'seededCv' => $seededCv,
            'cvAiEnabled' => $refineAction->isAvailable(),
        ]);

        if ($seededCv !== null) {
            $response->header('Cache-Control', 'no-store, no-cache, must-revalidate');
        }

        return $response;
    }

    /**
     * Mendeteksi crawler pembuat kartu preview link sosmed agar menerima HTML metadata ringan (< 2 KB).
     */
    private function isSocialPreviewCrawler(?string $userAgent): bool
    {
        if (! is_string($userAgent) || trim($userAgent) === '') {
            return false;
        }

        return preg_match(
            '/(WhatsApp|facebookexternalhit|Facebot|Twitterbot|LinkedInBot|TelegramBot|Discordbot|Slackbot|Pinterest|Line\/|vkShare|Embedly|Iframely|OpenGraph)/i',
            $userAgent
        ) === 1;
    }
}
