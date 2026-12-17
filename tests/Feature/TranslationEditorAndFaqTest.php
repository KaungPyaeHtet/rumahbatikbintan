<?php

namespace Tests\Feature;

use App\Models\Faq;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TranslationEditorAndFaqTest extends TestCase
{
    use RefreshDatabase;

    public function test_faq_panels_are_numbered_by_position_and_the_first_opens(): void
    {
        foreach (['Pertanyaan satu?', 'Pertanyaan dua?', 'Pertanyaan tiga?'] as $question) {
            Faq::create(['question' => $question, 'answer' => 'Jawaban.']);
        }

        $html = $this->get('/')->assertOk()->getContent();
        preg_match_all('/data-bs-target="#faqCollapse([^"]*)"/', $html, $targets);
        $this->assertSame(['1', '2', '3'], $targets[1]);
        $this->assertStringContainsString('id="faqCollapse1" class="accordion-collapse collapse show"', $html);
        $this->assertStringContainsString('id="faqCollapse3" class="accordion-collapse collapse "', $html);
    }

    public function test_translation_editor_opens_the_first_section_with_work_and_shows_counts(): void
    {
        // A new FAQ has no English translation yet, so "Tanya jawab" needs work.
        Faq::create(['question' => 'Pertanyaan baru tanpa terjemahan?', 'answer' => 'Jawaban baru tanpa terjemahan.']);

        $response = $this->withSession(['is_admin_logged_in' => true])->get('/admin?translations=1&translation_locale=en')->assertOk();
        $counts = $response->viewData('translationCounts');
        $this->assertGreaterThanOrEqual(2, $counts['Tanya jawab']);
        $this->assertSame(0, $counts['Beranda']);
        $this->assertSame(array_key_first(array_filter($counts)), $response->viewData('translationGroup'));
        $response->assertSee('perlu dikerjakan')->assertSee('data-translation-filter', false)->assertSee('Belum diterjemahkan');
    }
}
