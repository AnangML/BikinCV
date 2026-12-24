<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Http\Requests\Cv\SaveCvRequest;
use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\RateLimiter;
use Tests\TestCase;

final class CvTest extends TestCase
{
    public function test_guest_can_access_editor_page(): void
    {
        $response = $this->get('/editor');
        $response->assertStatus(200);
        $response->assertSee('Bikin');
        $response->assertSee('Unduh PDF');
        $response->assertSee('The Bold Header (Foto & Banner)', false);
        $response->assertSee('data-template-id="bold"', false);
        $response->assertSee('The Editorial / Modern Creative', false);
        $response->assertSee('data-template-id="editorial"', false);
        $response->assertSee("The Harvard / Jake's ATS", false);
        $response->assertSee('data-template-id="harvard"', false);

        // Verification for Auto Translate & Translation Controls (Demo dropdown removed)
        $response->assertSee('Auto EN (AI)');
        $response->assertDontSee('Demo English ATS');
        $response->assertDontSee('Demo Multi-Page');
        $response->assertDontSee('loadDemoData', false);
        $response->assertSee('translateAllToEnglish()', false);
        $response->assertSee('restoreOriginalIndonesian()', false);
        $response->assertSee('Bahasa yang Dikuasai');
        $response->assertSee('addLanguage()', false);
    }

    public function test_legacy_routes_redirect_to_editor(): void
    {
        $this->get('/login')->assertRedirect('/editor');
        $this->get('/register')->assertRedirect('/editor');
        $this->get('/dashboard')->assertRedirect('/');
        $this->get('/cv/save')->assertRedirect('/editor');
    }

    public function test_ai_translate_endpoint_validates_payload(): void
    {
        $response = $this->postJson('/cv/translate-ai', []);
        $response->assertStatus(422);
    }

    public function test_ai_translate_endpoint_handles_gemini_single_text(): void
    {
        Http::fake([
            'generativelanguage.googleapis.com/*' => Http::response([
                'candidates' => [
                    [
                        'content' => [
                            'parts' => [
                                ['text' => 'Spearheaded 6 software engineers in payment systems'],
                            ],
                        ],
                    ],
                ],
            ], 200),
        ]);

        $response = $this->postJson('/cv/translate-ai', [
            'text' => 'Memimpin 6 insinyur perangkat lunak sistem pembayaran',
        ]);

        $response->assertStatus(200);
        $response->assertJson([
            'success' => true,
            'translated' => 'Spearheaded 6 software engineers in payment systems',
            'provider' => 'gemini',
        ]);
    }

    public function test_ai_translate_endpoint_translates_dates_and_months(): void
    {
        Http::fake([
            'generativelanguage.googleapis.com/*' => Http::response([
                'candidates' => [
                    [
                        'content' => [
                            'parts' => [
                                [
                                    'text' => json_encode([
                                        'job_title' => 'Software Engineer',
                                        'exp_0_start' => 'Agu 2023',
                                        'exp_0_end' => 'Okt 2023',
                                        'cert_0_expiry' => 'Seumur Hidup',
                                    ]),
                                ],
                            ],
                        ],
                    ],
                ],
            ], 200),
        ]);

        $response = $this->postJson('/cv/translate-ai', [
            'cv' => [
                'personal' => [
                    'jobTitle' => 'Rekayasa Perangkat Lunak',
                ],
                'experiences' => [
                    [
                        'position' => 'Developer',
                        'startDate' => 'Agu 2023',
                        'endDate' => 'Okt 2023',
                    ],
                ],
                'certifications' => [
                    [
                        'name' => 'Laravel Certified Developer',
                        'expiryDate' => 'Seumur Hidup',
                    ],
                ],
            ],
        ]);

        $response->assertStatus(200);
        $response->assertJson([
            'success' => true,
            'cv' => [
                'personal' => [
                    'jobTitle' => 'Software Engineer',
                ],
                'experiences' => [
                    [
                        'startDate' => 'Aug 2023',
                        'endDate' => 'Oct 2023',
                    ],
                ],
                'certifications' => [
                    [
                        'expiryDate' => 'Lifetime',
                    ],
                ],
            ],
            'provider' => 'gemini',
        ]);
    }

    public function test_ai_translate_endpoint_handles_batch_cv(): void
    {
        Http::fake([
            'generativelanguage.googleapis.com/*' => Http::response([
                'candidates' => [
                    [
                        'content' => [
                            'parts' => [
                                [
                                    'text' => json_encode([
                                        'job_title' => 'Software Engineering Manager',
                                        'summary' => 'Seasoned software engineer with 6+ years experience.',
                                    ]),
                                ],
                            ],
                        ],
                    ],
                ],
            ], 200),
        ]);

        $response = $this->postJson('/cv/translate-ai', [
            'cv' => [
                'personal' => [
                    'jobTitle' => 'Manajer Rekayasa Perangkat Lunak',
                    'summary' => 'Insinyur perangkat lunak berpengalaman 6+ tahun.',
                ],
            ],
        ]);

        $response->assertStatus(200);
        $response->assertJson([
            'success' => true,
            'cv' => [
                'personal' => [
                    'jobTitle' => 'Software Engineering Manager',
                    'summary' => 'Seasoned software engineer with 6+ years experience.',
                ],
            ],
            'provider' => 'gemini',
        ]);
    }

    public function test_ai_translate_endpoint_handles_languages(): void
    {
        Http::fake([
            'generativelanguage.googleapis.com/*' => Http::response([
                'candidates' => [
                    [
                        'content' => [
                            'parts' => [
                                [
                                    'text' => json_encode([
                                        'lang_0_name' => 'Indonesian',
                                        'lang_0_level' => 'Native or Bilingual Proficiency',
                                        'lang_0_info' => 'Mother Tongue',
                                        'lang_1_name' => 'English',
                                        'lang_1_level' => 'Full Professional Proficiency',
                                        'lang_1_info' => 'TOEFL ITP: 600',
                                    ]),
                                ],
                            ],
                        ],
                    ],
                ],
            ], 200),
        ]);

        $response = $this->postJson('/cv/translate-ai', [
            'cv' => [
                'languages' => [
                    [
                        'name' => 'Bahasa Indonesia',
                        'level' => 'Penutur Asli',
                        'info' => 'Bahasa Ibu',
                    ],
                    [
                        'name' => 'Bahasa Inggris',
                        'level' => 'Tingkat Kerja Profesional',
                        'info' => 'TOEFL ITP: 600',
                    ],
                ],
            ],
        ]);

        $response->assertStatus(200);
        $response->assertJson([
            'success' => true,
            'cv' => [
                'languages' => [
                    [
                        'name' => 'Indonesian',
                        'level' => 'Native or Bilingual Proficiency',
                        'info' => 'Mother Tongue',
                    ],
                    [
                        'name' => 'English',
                        'level' => 'Full Professional Proficiency',
                        'info' => 'TOEFL ITP: 600',
                    ],
                ],
            ],
            'provider' => 'gemini',
        ]);
    }

    public function test_editor_groups_templates_by_photo_support_and_guards_photo_upload(): void
    {
        $response = $this->get('/editor');

        $response->assertOk();
        $response->assertSee('Klasik & Korporat (1 Kolom · 100% ATS)');
        $response->assertSee('Modern & Ekspresif (1 Kolom · 100% ATS)');
        $response->assertSee('x-show="supportsPhoto"', false);
    }

    public function test_editor_has_photo_controls_shape_and_size(): void
    {
        $response = $this->get('/editor');

        $response->assertOk();
        // Bentuk foto controls
        $response->assertSee('Bentuk Foto', false);
        $response->assertSee('Lingkaran', false);
        $response->assertSee('Kotak Tumpul', false);
        $response->assertSee('Kotak', false);
        // Ukuran foto controls (slider px saja)
        $response->assertSee('Ukuran Foto', false);
        $response->assertSee('type="range"', false);
        $response->assertSee('min="48"', false);
        $response->assertSee('max="160"', false);
        $response->assertSee('getEffectivePhotoSize()', false);
        // photoShape & photoSize variables
        $response->assertSee('photoShape', false);
        $response->assertSee('photoSize', false);
        // Kontrol posisi & preset ukuran sudah dihapus
        $response->assertDontSee('Posisi Foto', false);
        $response->assertDontSee('photoPosition', false);
    }

    public function test_editor_uses_custom_unlimited_skill_categories(): void
    {
        $response = $this->get('/editor');

        $response->assertOk();
        $response->assertSee('Buat kategori keahlian sesuai kebutuhanmu', false);
        $response->assertSee('x-for="(category, catIdx) in (cv.skills?.categories || [])"', false);
        $response->assertSee('x-model="category.title"', false);
        $response->assertSee('addSkillCategory()', false);
        $response->assertSee('removeSkillCategory(category.id)', false);
        $response->assertSee('moveSkillCategory(catIdx, -1)', false);
        $response->assertSee('moveSkillCategory(catIdx, 1)', false);
        $response->assertSee('@blur="addSkillTag(category.id, $event)"', false);
        $response->assertSee('removeSkillTag(category.id, sIdx)', false);
        $response->assertSee('Tambah Kategori Keahlian', false);
        $response->assertSee('Belum ada kategori keahlian.', false);
        $response->assertDontSee("addSkillTag('core'", false);
        $response->assertDontSee("addSkillTag('tools'", false);
        $response->assertDontSee("addSkillTag('methods'", false);
    }

    public function test_editor_sidebar_has_progress_and_refined_navigation(): void
    {
        $response = $this->get('/editor');

        $response->assertOk();
        $response->assertSee('cv-sidebar', false);
        $response->assertSee("x-text=\"sidebarFilledCount + '/' + sidebarTotalCount + ' bagian'\"", false);
        $response->assertSee(":style=\"'width: ' + sidebarProgressPercent + '%'\"", false);
        $response->assertSee('Bahasa Dokumen');
        $response->assertSee('title="Impor file .json"', false);
        $response->assertSee('title="Kosongkan formulir"', false);
        $response->assertSee(":aria-expanded=\"activeSection === 'personal'\"", false);
        $response->assertSee('group relative w-full px-4 py-2.5', false);
        $response->assertSee('text-emerald-600 opacity-100', false);
        $response->assertSee('openDataMenu', false);
        $response->assertSee('backdrop-blur-md', false);
        $response->assertSee('bikincv-app-shell', false);
        $response->assertSee('fixed bottom-[calc(4.75rem+env(safe-area-inset-bottom))] left-3 lg:bottom-5 lg:left-5', false);
        $response->assertSee('overflow-auto', false);
        $response->assertSee('touch-pan-x touch-pan-y', false);
        $response->assertSee('isPinching', false);

        $appJs = (string) file_get_contents(resource_path('js/app.js'));
        $this->assertStringContainsString('initPreviewPinchZoom()', $appJs);
        $this->assertStringContainsString('requestAnimationFrame', $appJs);

        foreach (['personal', 'summary', 'experience', 'education', 'skills', 'projects', 'certifications', 'trainings', 'languages'] as $section) {
            $response->assertSee("isSidebarSectionFilled('{$section}')", false);
        }
    }

    public function test_editor_has_responsive_style_panel_and_refined_preview_controls(): void
    {
        $response = $this->get('/editor');

        $response->assertOk();
        $response->assertSee('aria-controls="style-panel"', false);
        $response->assertSee('id="style-panel"', false);
        $response->assertSee('Gaya Dokumen');
        $response->assertSee('Pilih template, tipografi, dan warna aksen CV.');
        $response->assertSee('Klasik & Korporat (1 Kolom · 100% ATS)');
        $response->assertSee('Modern & Ekspresif (1 Kolom · 100% ATS)');
        $response->assertSee('The Classic Executive');
        $response->assertSee('The Nordic Clean');
        $response->assertSee('The Signature Dark Banner');
        $response->assertSee('The Bold Header (Foto & Banner)', false);
        $response->assertSee('Font');
        $response->assertSee('Ukuran Teks');
        $response->assertSee('Warna Aksen');
        $response->assertSee('Plus Jakarta');
        $response->assertSee('Merriweather');
        $response->assertSee('aria-label="Perkecil tampilan"', false);
        $response->assertSee('aria-label="Perbesar tampilan"', false);
        $response->assertSee('Padatkan (10pt)');
        $response->assertSee('selectedTemplateLabel');
        $response->assertSee('selectedFontLabel');
        $response->assertSee('selectedFontSizeLabel');
        $response->assertSee('selectedAccentLabel');
    }

    public function test_editor_uses_unified_modals_confirm_toasts_and_mobile_safe_area(): void
    {
        $response = $this->get('/editor');

        $response->assertOk();
        $response->assertSee('role="dialog"', false);
        $response->assertSee('x-text="confirmDialog.title"', false);
        $response->assertSee('x-text="confirmDialog.message"', false);
        $response->assertSee('cancelConfirm()', false);
        $response->assertSee('acceptConfirm()', false);
        $response->assertSee('dismissToast(toast.id)', false);
        $response->assertSee('x-text="toast.title"', false);
        $response->assertSee('Belum ada pengalaman kerja.');
        $response->assertSee('Belum ada riwayat pendidikan.');
        $response->assertSee('Belum ada proyek.');
        $response->assertSee('Belum ada sertifikasi.');
        $response->assertSee('Belum ada pelatihan.');
        $response->assertSee('Belum ada bahasa yang dicantumkan.');
        $response->assertSee('mobile-tab-bar', false);
        $response->assertSee('env(safe-area-inset-bottom)', false);
        $response->assertSee('viewport-fit=cover', false);
    }

    public function test_all_templates_use_dynamic_custom_skill_categories(): void
    {
        $content = (string) $this->get('/editor')->assertOk()->getContent();

        $this->assertGreaterThanOrEqual(12, substr_count($content, 'hasVisibleSkills'));
        $this->assertGreaterThanOrEqual(12, substr_count($content, 'visibleSkillCategories'));
        $this->assertGreaterThanOrEqual(12, substr_count($content, 'skillCategoryTitle(category)'));
        $this->assertStringNotContainsString('cv.skills.core', $content);
        $this->assertStringNotContainsString('cv.skills.tools', $content);
        $this->assertStringNotContainsString('cv.skills.methods', $content);
        $this->assertStringNotContainsString('cv.skills.languages', $content);
        $this->assertStringNotContainsString('cv.skills.frameworks', $content);
        $this->assertStringNotContainsString('cv.skills.databases', $content);
    }

    public function test_ai_translate_endpoint_preserves_custom_skill_categories(): void
    {
        Http::fake([
            'generativelanguage.googleapis.com/*' => Http::response([
                'candidates' => [
                    [
                        'content' => [
                            'parts' => [
                                [
                                    'text' => json_encode([
                                        'job_title' => 'Software Engineer',
                                    ]),
                                ],
                            ],
                        ],
                    ],
                ],
            ], 200),
        ]);

        $skills = [
            'categories' => [
                ['id' => 'programming', 'title' => 'Bahasa Pemrograman', 'items' => ['PHP', 'TypeScript']],
                ['id' => 'operations', 'title' => 'Tools & Operations', 'items' => ['Docker', 'Linux']],
            ],
        ];

        $response = $this->postJson('/cv/translate-ai', [
            'cv' => [
                'personal' => [
                    'jobTitle' => 'Rekayasa Perangkat Lunak',
                ],
                'skills' => $skills,
            ],
        ]);

        $response->assertOk();
        $response->assertJson([
            'success' => true,
            'cv' => [
                'personal' => [
                    'jobTitle' => 'Software Engineer',
                ],
                'skills' => $skills,
            ],
            'provider' => 'gemini',
        ]);
    }

    public function test_editor_provides_paket_a_ux_improvements(): void
    {
        $response = $this->get('/editor');

        $response->assertOk();
        $content = (string) $response->getContent();

        $this->assertStringContainsString('<textarea x-model="exp.bullets[bIdx]"', $content);
        $this->assertStringContainsString('copyActionVerb(', $content);
        $this->assertStringContainsString('fitZoomToPreview(true)', $content);
        $this->assertStringContainsString('zoomOut()', $content);
        $this->assertStringContainsString('zoomIn()', $content);
        $this->assertStringContainsString('id="mobile-cv-title"', $content);
        $this->assertStringContainsString('URL halaman', $content);
        $this->assertStringNotContainsString('link localhost', $content);

        $classicTemplate = (string) file_get_contents(resource_path('views/components/cv-templates/classic.blade.php'));
        $financeTemplate = (string) file_get_contents(resource_path('views/components/cv-templates/finance.blade.php'));

        $this->assertStringContainsString('x-show="cv.personal.email || cv.personal.location || cv.personal.linkedin || cv.personal.github || cv.personal.website"', $classicTemplate);
        $this->assertStringContainsString('x-show="cv.personal.phone || cv.personal.email || cv.personal.linkedin || cv.personal.github || cv.personal.website"', $financeTemplate);
    }

    public function test_ai_translate_endpoint_translates_custom_skill_category_titles(): void
    {
        Http::fake([
            'generativelanguage.googleapis.com/*' => Http::response([
                'candidates' => [
                    [
                        'content' => [
                            'parts' => [
                                [
                                    'text' => json_encode([
                                        'skill_cat_0_title' => 'Programming Languages',
                                        'skill_cat_1_title' => 'Tools & Infrastructure',
                                    ]),
                                ],
                            ],
                        ],
                    ],
                ],
            ], 200),
        ]);

        $response = $this->postJson('/cv/translate-ai', [
            'cv' => [
                'skills' => [
                    'categories' => [
                        ['id' => 'programming', 'title' => 'Bahasa Pemrograman', 'items' => ['PHP', 'TypeScript']],
                        ['id' => 'infra', 'title' => 'Alat & Infrastruktur', 'items' => ['Docker', 'Linux']],
                    ],
                ],
            ],
        ]);

        $response->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonPath('cv.skills.categories.0.id', 'programming')
            ->assertJsonPath('cv.skills.categories.0.title', 'Programming Languages')
            ->assertJsonPath('cv.skills.categories.0.items', ['PHP', 'TypeScript'])
            ->assertJsonPath('cv.skills.categories.1.id', 'infra')
            ->assertJsonPath('cv.skills.categories.1.title', 'Tools & Infrastructure')
            ->assertJsonPath('cv.skills.categories.1.items', ['Docker', 'Linux']);
    }

    public function test_editor_provides_paket_b_ux_and_ai_discoverability_improvements(): void
    {
        $response = $this->get('/editor');

        $response->assertOk();
        $content = (string) $response->getContent();

        $this->assertStringContainsString('Koreksi Teks', $content);
        $this->assertStringNotContainsString('Rapikan Semua', $content);
        $this->assertStringContainsString('Poles Seluruh CV', $content);
        $this->assertStringNotContainsString("openLocalRefine('all')", $content);
        $this->assertStringContainsString("openAiRefine('all')", $content);
        $this->assertStringContainsString('refineQuotaSummaryText()', $content);
        $this->assertStringContainsString('title="Klik untuk langsung masuk"', $content);

        foreach (['classic', 'modern', 'tech', 'compact', 'academic', 'nordic', 'finance', 'corporate', 'harvard', 'formal', 'bold', 'banner', 'editorial'] as $templateId) {
            $this->assertStringContainsString('data-wireframe-id="'.$templateId.'"', $content);
        }
    }

    public function test_editor_provides_paket_c_multi_draft_keyword_matcher_density_and_section_order(): void
    {
        $response = $this->get('/editor');

        $response->assertOk();
        $content = (string) $response->getContent();

        // Multi-Draft Manager
        $this->assertStringContainsString('showDraftsModal', $content);
        $this->assertStringContainsString('Kelola Draft CV', $content);
        $this->assertStringContainsString('createNewDraft()', $content);
        $this->assertStringContainsString('duplicateDraft(', $content);
        $this->assertStringContainsString('switchDraft(', $content);
        $this->assertStringContainsString('deleteDraft(', $content);

        // ATS Job Description Keyword Matcher
        $this->assertStringContainsString('atsModalTab', $content);
        $this->assertStringContainsString('Cocokkan Lowongan (JD)', $content);
        $this->assertStringContainsString('runKeywordMatch()', $content);
        $this->assertStringContainsString('addMissingKeywordToSkills(', $content);

        // Document Spacing Density
        $this->assertStringContainsString('Kerapatan Spasi', $content);
        $this->assertStringContainsString('density-compact', $content);
        $this->assertStringContainsString('density-normal', $content);
        $this->assertStringContainsString('density-relaxed', $content);

        // Section Ordering across all 12 templates
        $this->assertStringContainsString('Urutan Seksi CV', $content);
        $this->assertStringContainsString('applySectionPreset(', $content);
        $this->assertStringContainsString('moveCvSection(', $content);
        $this->assertGreaterThanOrEqual(12, substr_count($content, 'data-cv-section="experience"'));
        $this->assertGreaterThanOrEqual(12, substr_count($content, 'data-cv-section="education"'));
        $this->assertGreaterThanOrEqual(12, substr_count($content, 'data-cv-section="summary"'));
    }

    public function test_editor_provides_studio_polish_and_pro_editor_ux(): void
    {
        $response = $this->get('/editor');

        $response->assertOk();
        $content = (string) $response->getContent();

        // Tahap 1: Studio Polish & Layout Craft
        $this->assertStringContainsString('preview-canvas-studio', $content);
        $this->assertStringContainsString('a4-sheet-paper', $content);
        $this->assertStringContainsString('stylePanelTab', $content);
        $this->assertStringContainsString('sidebarToolTab', $content);
        $this->assertStringContainsString('Tipografi &amp; Warna', $content);
        $this->assertStringContainsString('Spasi &amp; Urutan', $content);

        // Tahap 2: Pro-Editor UX
        $this->assertStringContainsString('handlePreviewClick($event)', $content);
        $this->assertStringContainsString('toggleFocusPreview()', $content);
        $this->assertStringNotContainsString('cycleTemplate(-1)', $content);
        $this->assertStringNotContainsString('cycleTemplate(1)', $content);
        $this->assertStringNotContainsString("'A4 · ' + totalPages", $content);
        $this->assertStringContainsString('openSection(', $content);
        $this->assertStringContainsString('summaryLengthMeta', $content);

        foreach (['personal', 'summary', 'experience', 'education', 'skills', 'projects', 'certifications', 'trainings', 'languages'] as $section) {
            $this->assertStringContainsString('data-sidebar-section="'.$section.'"', $content);
        }
    }

    public function test_multi_draft_manager_uses_reactive_method_and_safe_nested_modal_closing(): void
    {
        $response = $this->get('/editor');

        $response->assertOk();
        $content = (string) $response->getContent();

        $this->assertStringContainsString('openDraftsModal()', $content);
        $this->assertStringContainsString('closeDraftsModal()', $content);
        $this->assertStringContainsString('getSortedDrafts()', $content);
        $this->assertStringContainsString('startRenameDraft(', $content);
        $this->assertStringContainsString('templateLabel(draft.selectedTemplate)', $content);
        $this->assertStringContainsString('x-on:click.self', $content);

        $draftsJs = (string) file_get_contents(resource_path('js/cv-drafts.js'));
        $this->assertDoesNotMatchRegularExpression('/^\s*get\s+\w+\s*\(/m', $draftsJs);
    }

    public function test_ai_translate_uses_gemini_38_flash_with_hrd_ats_prompt_and_skips_thought_parts(): void
    {
        $this->assertSame('gemini-3.8-flash', config('services.gemini.model'));

        Http::fake([
            'generativelanguage.googleapis.com/*' => Http::response([
                'candidates' => [
                    [
                        'content' => [
                            'parts' => [
                                [
                                    'thought' => true,
                                    'text' => 'Internal thinking that should never be decoded as JSON.',
                                ],
                                [
                                    'text' => json_encode([
                                        'job_title' => 'Backend Developer',
                                        'exp_0_start' => 'Agu 2024',
                                    ]),
                                ],
                            ],
                        ],
                    ],
                ],
            ], 200),
        ]);

        $response = $this->postJson('/cv/translate-ai', [
            'cv' => [
                'personal' => [
                    'jobTitle' => 'Pengembang Backend',
                ],
                'experiences' => [
                    [
                        'startDate' => 'Agu 2024',
                    ],
                ],
            ],
        ]);

        $response->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonPath('provider', 'gemini')
            ->assertJsonPath('cv.personal.jobTitle', 'Backend Developer')
            ->assertJsonPath('cv.experiences.0.startDate', 'Aug 2024');

        Http::assertSent(function (Request $request): bool {
            $data = $request->data();
            $systemText = (string) ($data['systemInstruction']['parts'][0]['text'] ?? '');

            return str_contains($request->url(), 'gemini-3.8-flash:generateContent')
                && ($data['generationConfig']['responseMimeType'] ?? null) === 'application/json'
                && str_contains($systemText, 'ATS')
                && str_contains($systemText, 'Omit first-person') === false
                && str_contains(strtolower($systemText), 'first-person');
        });
    }

    public function test_editor_provides_studio_ui_polish_controls(): void
    {
        $response = $this->get('/editor');

        $response->assertOk();
        $content = (string) $response->getContent();

        $this->assertStringContainsString('toggleCardCollapse(', $content);
        $this->assertStringNotContainsString('togglePreviewBackdrop()', $content);
        $this->assertStringNotContainsString('preview-canvas-studio-dark', $content);
        $this->assertStringContainsString('toggleDarkMode()', $content);
        $this->assertStringContainsString('bikincv_theme', $content);

        $appCss = (string) file_get_contents(resource_path('css/app.css'));
        $this->assertStringContainsString('html.dark #cv-sheet', $appCss);
        $this->assertStringContainsString('brightness(', $appCss);
        $this->assertStringContainsString('filter: none !important;', $appCss);
        $this->assertStringContainsString('showSidebarTools', $content);
        $this->assertStringContainsString('Alat AI &amp; Bahasa', $content);
        $this->assertStringNotContainsString('showShortcutsPopover', $content);
        $this->assertStringNotContainsString('Pintasan Keyboard', $content);
        $this->assertStringContainsString('startSidebarResize($event)', $content);
        $this->assertStringContainsString('resetSidebarWidth()', $content);
        $this->assertStringContainsString('templateFilter', $content);
        $this->assertStringContainsString('Unggulan Foto', $content);
        $this->assertStringContainsString('cv-page-break-bar', $content);
        $this->assertStringContainsString('toast-progress-bar', $content);
        $this->assertStringContainsString('Bulat', $content);
        $this->assertStringContainsString('Tumpul', $content);
        $this->assertStringContainsString('Kotak', $content);
        $this->assertStringContainsString('bikincv-intro-doc', $content);
        $this->assertStringContainsString('bikincv-intro-scan', $content);
        $this->assertStringContainsString('bikincv-intro-badge', $content);
        $this->assertStringContainsString('<html lang="id"', $content);
        $this->assertStringContainsString('onload="this.media=\'all\'"', $content);
        $this->assertStringContainsString('x-if="selectedTemplate === \'classic\'"', $content);
        $this->assertStringContainsString('aria-label="Kelola Draft CV"', $content);
    }

    public function test_editor_provides_only_13_strict_ats_single_column_templates(): void
    {
        $response = $this->get('/editor');

        $response->assertOk();
        $content = (string) $response->getContent();

        $allowedTemplates = [
            'classic', 'modern', 'tech', 'compact', 'academic', 'nordic',
            'finance', 'corporate', 'harvard', 'formal', 'bold', 'banner', 'editorial',
        ];
        foreach ($allowedTemplates as $templateId) {
            $this->assertStringContainsString('data-template-id="'.$templateId.'"', $content);
            $this->assertStringContainsString('data-wireframe-id="'.$templateId.'"', $content);
            $this->assertStringContainsString('x-if="selectedTemplate === \''.$templateId.'\'"', $content);
        }

        $removedTemplates = ['dual', 'swiss', 'sidebar', 'rightrail'];
        foreach ($removedTemplates as $templateId) {
            $this->assertStringNotContainsString('data-template-id="'.$templateId.'"', $content);
            $this->assertStringNotContainsString('data-wireframe-id="'.$templateId.'"', $content);
        }

        $this->assertGreaterThanOrEqual(13, substr_count($content, 'data-cv-section="experience"'));
        $this->assertGreaterThanOrEqual(13, substr_count($content, 'data-cv-section="education"'));
        $this->assertGreaterThanOrEqual(13, substr_count($content, 'data-cv-section="summary"'));
        $this->assertStringContainsString('100% ATS', $content);
        $this->assertStringContainsString('Grafis latar belakang', $content);

        $request = new SaveCvRequest;
        $templateRule = implode(',', $request->rules()['template_id']);
        foreach ($allowedTemplates as $templateId) {
            $this->assertStringContainsString($templateId, $templateRule);
        }
        foreach ($removedTemplates as $templateId) {
            $this->assertStringNotContainsString($templateId, $templateRule);
        }
    }

    public function test_public_launch_seo_favicon_privacy_modal_and_custom_404(): void
    {
        $response = $this->get('/editor');

        $response->assertOk();
        $content = (string) $response->getContent();
        $this->assertStringContainsString('favicon.svg', $content);
        $this->assertStringContainsString('apple-touch-icon.png', $content);
        $this->assertStringContainsString('og-image.jpg?v=2', $content);
        $this->assertStringContainsString('property="og:image:secure_url"', $content);
        $this->assertStringContainsString('property="og:image:type" content="image/jpeg"', $content);
        $this->assertStringContainsString('property="og:title"', $content);
        $this->assertStringContainsString('property="og:description"', $content);
        $this->assertStringContainsString('summary_large_image', $content);
        $this->assertStringContainsString('name="twitter:card"', $content);
        $this->assertStringContainsString('rel="canonical"', $content);
        $this->assertStringContainsString('showPrivacyModal', $content);
        $this->assertStringContainsString('Privasi &amp; Cara Kerja', $content);
        $this->assertStringContainsString('showSampleBanner', $content);
        $this->assertStringContainsString('Mulai Kosong', $content);
        $this->assertStringContainsString('sidebarMode', $content);
        $this->assertStringContainsString("setDocumentLanguage('en')", $content);
        $this->assertStringContainsString('English (EN)', $content);
        $this->assertStringNotContainsString('showStylePanel', $content);

        $this->assertFileExists(public_path('favicon.svg'));
        $this->assertFileExists(public_path('favicon.ico'));
        $this->assertGreaterThan(0, filesize(public_path('favicon.ico')));
        $this->assertFileExists(public_path('apple-touch-icon.png'));
        $this->assertGreaterThan(0, filesize(public_path('apple-touch-icon.png')));
        $this->assertFileExists(public_path('og-image.jpg'));
        $this->assertGreaterThan(0, filesize(public_path('og-image.jpg')));
        $this->assertLessThan(150000, filesize(public_path('og-image.jpg')));

        $notFound = $this->get('/halaman-tidak-ada-xyz');
        $notFound->assertStatus(404);
        $notFound->assertSee('Halaman tidak ditemukan');
        $notFound->assertSee('Kembali ke Editor BikinCV');
    }

    public function test_social_preview_crawlers_receive_lightweight_open_graph_html_and_jpeg_asset(): void
    {
        $crawlers = [
            'WhatsApp/2.24.1.78 A',
            'facebookexternalhit/1.1 (+http://www.facebook.com/externalhit_uatext.php)',
            'Twitterbot/1.0',
            'LinkedInBot/1.0 (compatible; Mozilla/5.0; Apache-HttpClient)',
        ];

        foreach ($crawlers as $ua) {
            $response = $this->withHeaders(['User-Agent' => $ua])->get('/');

            $response->assertOk();
            $content = (string) $response->getContent();
            $this->assertLessThan(10000, strlen($content), "Expected lightweight OG HTML for {$ua}");
            $this->assertStringContainsString('property="og:title"', $content);
            $this->assertStringContainsString('property="og:image"', $content);
            $this->assertStringContainsString('property="og:image:secure_url"', $content);
            $this->assertStringContainsString('property="og:image:type" content="image/jpeg"', $content);
            $this->assertStringContainsString('og-image.jpg?v=2', $content);
            $this->assertStringContainsString('User-Agent', (string) $response->headers->get('Vary'));
            $this->assertNotEmpty($response->headers->get('Content-Length'));
        }
    }

    public function test_ai_translate_sanitizes_upstream_error_messages_and_enforces_rate_limiter(): void
    {
        $this->assertNotNull(RateLimiter::limiter('cv-translate-ai'));

        config(['services.gemini.api_key' => 'test-secret-key']);
        Http::fake([
            'generativelanguage.googleapis.com/*' => Http::response([
                'error' => ['message' => 'INTERNAL_SECRET_BODY_SHOULD_NOT_LEAK'],
            ], 500),
        ]);

        $response = $this->postJson(route('cv.translate.ai'), [
            'text' => 'Mengembangkan REST API menggunakan Laravel.',
        ]);

        $response->assertStatus(500);
        $response->assertJson(['success' => false, 'fallback' => true]);
        $this->assertStringNotContainsString('INTERNAL_SECRET_BODY_SHOULD_NOT_LEAK', (string) $response->getContent());
    }
}
