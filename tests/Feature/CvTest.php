<?php

declare(strict_types=1);

namespace Tests\Feature;

use Illuminate\Support\Facades\Http;
use Tests\TestCase;

final class CvTest extends TestCase
{
    public function test_guest_can_access_editor_page(): void
    {
        $response = $this->get('/');
        $response->assertStatus(200);
        $response->assertSee('Bikin');
        $response->assertSee('Unduh PDF');
        $response->assertSee('The Swiss International (Timeline)');
        $response->assertSee('data-template-id="swiss"', false);
        $response->assertSee('The Bold Header (Foto & Banner)', false);
        $response->assertSee('data-template-id="bold"', false);
        $response->assertSee('The Editorial / Modern Creative', false);
        $response->assertSee('data-template-id="editorial"', false);

        // Verification for Auto Translate & Translation Controls
        $response->assertSee('Auto EN (AI)');
        $response->assertSee('Demo English ATS');
        $response->assertSee('translateAllToEnglish()', false);
        $response->assertSee('restoreOriginalIndonesian()', false);
        $response->assertSee('Bahasa yang Dikuasai');
        $response->assertSee('addLanguage()', false);
    }

    public function test_legacy_routes_redirect_to_editor(): void
    {
        $this->get('/login')->assertRedirect('/');
        $this->get('/register')->assertRedirect('/');
        $this->get('/dashboard')->assertRedirect('/');
        $this->get('/cv/save')->assertRedirect('/');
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
        $response = $this->get('/');

        $response->assertOk();
        $response->assertSee('Tanpa Foto (ATS Standar)');
        $response->assertSee('Dengan Foto (Opsional)');
        $response->assertSee('x-show="supportsPhoto"', false);
    }

    public function test_editor_has_photo_controls_shape_and_size(): void
    {
        $response = $this->get('/');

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
        $response = $this->get('/');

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
        $response = $this->get('/');

        $response->assertOk();
        $response->assertSee('cv-sidebar', false);
        $response->assertSee("x-text=\"sidebarFilledCount + '/' + sidebarTotalCount + ' bagian'\"", false);
        $response->assertSee(":style=\"'width: ' + sidebarProgressPercent + '%'\"", false);
        $response->assertSee('Bahasa Dokumen');
        $response->assertSee('title="Impor file .json"', false);
        $response->assertSee('title="Kosongkan formulir"', false);
        $response->assertSee(":aria-expanded=\"activeSection === 'personal'\"", false);
        $response->assertSee('group relative w-full px-4 py-2.5', false);
        $response->assertSee('bg-emerald-50 border-emerald-200 text-emerald-600', false);

        foreach (['personal', 'summary', 'experience', 'education', 'skills', 'projects', 'certifications', 'trainings', 'languages'] as $section) {
            $response->assertSee("isSidebarSectionFilled('{$section}')", false);
        }
    }

    public function test_editor_has_responsive_style_panel_and_refined_preview_controls(): void
    {
        $response = $this->get('/');

        $response->assertOk();
        $response->assertSee('aria-controls="style-panel"', false);
        $response->assertSee('id="style-panel"', false);
        $response->assertSee('Gaya Dokumen');
        $response->assertSee('Pilih template, tipografi, dan warna aksen CV.');
        $response->assertSee('Tanpa Foto (ATS Standar)');
        $response->assertSee('Dengan Foto (Opsional)');
        $response->assertSee('The Classic Executive');
        $response->assertSee('The Nordic Clean');
        $response->assertSee('The Swiss International (Timeline)');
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
        $response = $this->get('/');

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
        $content = (string) $this->get('/')->assertOk()->getContent();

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
}
