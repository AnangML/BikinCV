<?php

declare(strict_types=1);

namespace Tests\Feature;

use Tests\TestCase;

final class LandingPageTest extends TestCase
{
    public function test_landing_page_renders_landing_content_and_editor_links(): void
    {
        $response = $this->get('/');

        $response->assertOk()
            ->assertViewIs('landing')
            ->assertSee('Buat CV Standar HRD dalam')
            ->assertSee('13 Template 1-Kolom 100% ATS')
            ->assertSee('Audit Skor ATS &amp; JD Matcher', false)
            ->assertSee('Galeri Template')
            ->assertSee('Cara Kerja')
            ->assertSee('Transparansi Privasi')
            ->assertSee('Buat CV Sekarang — Gratis')
            ->assertSee('Dibuat oleh Anang')
            ->assertSee('data-template-card', false)
            ->assertSee('data-cv-slider', false)
            ->assertSee('data-cv-slide', false)
            ->assertSee('data-slide-prev', false)
            ->assertSee('data-slide-next', false)
            ->assertSee('data-nav-link="fitur"', false)
            ->assertSee('data-open-donation', false)
            ->assertSee('data-donation-modal', false)
            ->assertSee('data-close-donation', false)
            ->assertSee('Dukung BikinCV')
            ->assertSee('Budi Pratama')
            ->assertSee('The Classic Executive')
            ->assertSee('Modern Minimalist')
            ->assertSee('Tech &amp; Engineering', false)
            ->assertSee('The Harvard / Jake&#039;s ATS', false)
            ->assertSee('Sertifikasi &amp; Lisensi', false)
            ->assertSee('Pelatihan &amp; Seminar', false)
            ->assertSee('linkedin.com/in/budipratama')
            ->assertSee('Semua (13)')
            ->assertSee('Klasik &amp; Korporat (10)', false)
            ->assertSee('Modern &amp; Ekspresif (3)', false)
            ->assertSee('Unggulan Foto (5)')
            ->assertSee("The Harvard / Jake's ATS")
            ->assertSee('href="'.route('cv.editor').'"', false)
            ->assertSee('href="'.route('cv.editor', ['lang' => 'en']).'"', false)
            ->assertSee('href="'.route('cv.editor', ['template' => 'harvard']).'"', false)
            ->assertDontSee('id="bikincv-intro"', false)
            ->assertDontSee('window.__BIKINCV_SEED__', false);
    }

    public function test_landing_page_does_not_load_editor_bundle(): void
    {
        $response = $this->get('/');

        $response->assertOk();
        $content = (string) $response->getContent();

        $this->assertMatchesRegularExpression('/assets\/landing-[^"]+\.js/', $content);
        $this->assertDoesNotMatchRegularExpression('/assets\/app-[^"]+\.js/', $content);
    }

    public function test_seed_query_on_landing_redirects_to_editor(): void
    {
        $this->get('/?seed=contoh')
            ->assertRedirect('/editor?seed=contoh');
    }

    public function test_editor_route_accepts_valid_template_and_language_query(): void
    {
        $response = $this->get('/editor?template=harvard&lang=en');

        $response->assertOk()
            ->assertViewIs('cv-editor')
            ->assertViewHas('initialTemplate', 'harvard')
            ->assertViewHas('initialLanguage', 'en')
            ->assertSee('window.__BIKINCV_INITIAL_TEMPLATE__ = "harvard";', false)
            ->assertSee('window.__BIKINCV_INITIAL_LANG__ = "en";', false)
            ->assertSee('data-open-donation', false)
            ->assertSee('data-donation-modal', false)
            ->assertSee('data-close-donation', false)
            ->assertSee('Dukung BikinCV')
            ->assertSee('id="bikincv-intro"', false);
    }

    public function test_editor_route_ignores_invalid_query_values(): void
    {
        $response = $this->get('/editor?template=unknown&lang=fr');

        $response->assertOk()
            ->assertViewIs('cv-editor')
            ->assertViewHas('initialTemplate', null)
            ->assertViewHas('initialLanguage', null)
            ->assertSee('window.__BIKINCV_INITIAL_TEMPLATE__ = null;', false)
            ->assertSee('window.__BIKINCV_INITIAL_LANG__ = null;', false);
    }
}
