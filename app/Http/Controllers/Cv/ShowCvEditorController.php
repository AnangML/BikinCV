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

        $templateIds = collect(config('cv_templates.groups', []))
            ->flatMap(fn (array $group): array => array_column($group['items'] ?? [], 'id'))
            ->all();
        $templateParam = $request->query('template');
        $languageParam = $request->query('lang');
        $initialTemplate = is_string($templateParam) && in_array($templateParam, $templateIds, true)
            ? $templateParam
            : null;
        $initialLanguage = is_string($languageParam) && in_array($languageParam, ['id', 'en'], true)
            ? $languageParam
            : null;

        $response = response()->view('cv-editor', [
            'seededCv' => $seededCv,
            'cvAiEnabled' => $refineAction->isAvailable(),
            'initialTemplate' => $initialTemplate,
            'initialLanguage' => $initialLanguage,
        ]);

        if ($seededCv !== null) {
            $response->header('Cache-Control', 'no-store, no-cache, must-revalidate');
        }

        return $response;
    }
}
