<?php

namespace Tests\Feature;

use App\Models\SiteContent;
use App\Support\SiteLanguage;
use App\Support\VisitorFeedback;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class VisitorFeedbackTest extends TestCase
{
    use RefreshDatabase;

    public function test_verified_summaries_are_localized_and_placed_after_the_workshop_with_original_source_links(): void
    {
        foreach (['id' => '/', 'en' => '/en', 'zh' => '/zh'] as $locale => $url) {
            $response = $this->get($url)->assertOk()->assertSeeInOrder(['id="workshop"', 'id="visitor-feedback"', 'id="events"'], false);
            $entries = $response->viewData('visitorFeedback');
            $this->assertCount(3, $entries);
            $this->assertSame(['TK O', 'Bee', 'Fitria 4186'], array_column($entries, 'author'));
            foreach (config('visitor-feedback.entries') as $index => $entry) {
                $response->assertSee($entry['author'])->assertSee('href="'.e($entry['source_url']).'"', false);
                foreach (['title', 'summary'] as $field) {
                    $this->assertSame(SiteLanguage::text($entry[$field], $locale), $entries[$index][$field]);
                    if ($locale !== 'id') {
                        $this->assertNotSame($entry[$field], $entries[$index][$field]);
                    }
                }
            }
            $response->assertDontSee('<blockquote', false)->assertDontSee('aggregateRating');
        }
    }

    public function test_shared_navigation_links_to_visitor_reviews_from_every_public_page_and_language(): void
    {
        foreach (['id' => ['', 'Ulasan Pengunjung'], 'en' => ['/en', 'Visitor Reviews'], 'zh' => ['/zh', '访客评价']] as [$prefix, $label]) {
            foreach (['', '/learn-batik', '/design-batik'] as $path) {
                $response = $this->get(($prefix.$path) ?: '/')->assertOk()->assertSee($label);
                $href = ($path === '' ? '' : SiteLanguage::route('public.home')).'#visitor-feedback';
                $this->assertSame(2, substr_count($response->getContent(), 'href="'.$href.'"'), 'Both desktop and mobile navigation must point to the correct localized homepage section.');
            }
        }
    }

    public function test_only_admins_can_change_feedback_and_the_editor_exposes_add_edit_hide_and_order_controls(): void
    {
        $this->post(route('admin.feedback.store'), $this->entry())->assertRedirect(route('admin.login'));
        $this->put(route('admin.feedback.update', 'patient-guidance'), $this->entry())->assertRedirect(route('admin.login'));
        $this->delete(route('admin.feedback.delete', 'patient-guidance'))->assertRedirect(route('admin.login'));
        $this->post(route('admin.feedback.settings'))->assertRedirect(route('admin.login'));
        $this->assertDatabaseMissing('site_contents', ['key' => VisitorFeedback::STORAGE_KEY]);

        $this->withSession(['is_admin_logged_in' => true])->get('/admin')->assertOk()
            ->assertSee('id="menu-sec-feedback"', false)->assertSee('Tambah sorotan ulasan')
            ->assertSee('name="sort_order"', false)->assertSee('name="is_visible"', false)
            ->assertSee('Hapus sorotan');
    }

    public function test_an_owner_can_add_reorder_hide_and_update_a_highlight_without_replacing_other_entries(): void
    {
        $this->withSession(['is_admin_logged_in' => true])->post(route('admin.feedback.store'), $this->entry())
            ->assertRedirect(route('admin.dashboard'))->assertSessionHasNoErrors()->assertSessionHas('feedback_open', true);
        $entries = VisitorFeedback::entries();
        $this->assertCount(4, $entries);
        $new = $entries[0];
        $this->assertSame('Sorotan baru', $new['title']);
        $this->get('/admin')->assertOk()->assertSee("        switchTab('sec-feedback');", false)->assertSee('Sorotan baru');
        $this->get('/')->assertOk()->assertViewHas('visitorFeedback', fn ($entries) => $entries[0]['id'] === $new['id']);

        $this->put(route('admin.feedback.update', $new['id']), $this->entry(['title' => 'Sorotan diperbarui', 'is_visible' => 0]))
            ->assertRedirect()->assertSessionHasNoErrors();
        $this->assertCount(4, VisitorFeedback::entries());
        $this->get('/')->assertOk()->assertDontSee('Sorotan diperbarui')->assertViewHas('visitorFeedback', fn ($entries) => count($entries) === 3);
        $this->assertSame($new['id'], VisitorFeedback::entries()[0]['id']);
    }

    public function test_deleting_all_defaults_keeps_the_collection_empty_and_removes_associated_translations(): void
    {
        $this->withSession(['is_admin_logged_in' => true]);
        SiteContent::create(['key' => 'i18n:en:feedback_patient-guidance_summary', 'value' => 'A saved summary']);
        SiteContent::create(['key' => 'i18n:en:feedback_patient-guidance_summary:source', 'value' => 'old fingerprint']);
        foreach (config('visitor-feedback.entries') as $entry) {
            $this->delete(route('admin.feedback.delete', $entry['id']))->assertRedirect();
        }
        $this->assertSame([], VisitorFeedback::entries());
        $this->assertDatabaseHas('site_contents', ['key' => VisitorFeedback::STORAGE_KEY, 'value' => '[]']);
        $this->assertDatabaseMissing('site_contents', ['key' => 'i18n:en:feedback_patient-guidance_summary']);
        $this->assertDatabaseMissing('site_contents', ['key' => 'i18n:en:feedback_patient-guidance_summary:source']);
        $this->get('/')->assertOk()->assertDontSee('id="visitor-feedback"', false)->assertDontSee('href="#visitor-feedback"', false);
        $this->get('/en/learn-batik')->assertOk()->assertDontSee('href="'.SiteLanguage::route('public.home').'#visitor-feedback"', false);
        $sources = SiteLanguage::editorSources();
        $this->assertArrayNotHasKey('feedback_patient-guidance_summary', $sources);
        $this->assertFalse(SiteLanguage::isText(VisitorFeedback::STORAGE_KEY, '[]'));
    }

    public function test_feedback_changes_use_the_existing_translation_review_workflow(): void
    {
        $entry = config('visitor-feedback.entries.0');
        $key = 'feedback_'.$entry['id'].'_summary';
        $originalEnglish = SiteLanguage::text($entry['summary'], 'en');
        $updated = $entry;
        $updated['summary'] = 'Ringkasan pengalaman pengunjung yang telah diperbarui.';
        $this->withSession(['is_admin_logged_in' => true])->put(route('admin.feedback.update', $entry['id']), $updated)
            ->assertRedirect()->assertSessionHasNoErrors();
        $this->get('/en')->assertOk()->assertSee($updated['summary'])->assertDontSee($originalEnglish);
        $this->get('/admin?translations=1&translation_locale=en&translation_group=Ulasan%20pengunjung')->assertOk()
            ->assertSee($originalEnglish)->assertSee('name="reviewed['.$key.']"', false)
            ->assertDontSee('name="translations['.VisitorFeedback::STORAGE_KEY.']"', false);
        $this->post(route('admin.translations.update'), [
            '_translation_locale' => 'en', '_translation_group' => 'Ulasan pengunjung',
            'translations' => [$key => $originalEnglish],
            'source_hashes' => [$key => hash('sha256', $updated['summary'])],
            'reviewed' => [$key => '1'],
        ])->assertRedirect()->assertSessionHasNoErrors();
        $this->get('/en')->assertOk()->assertSee($originalEnglish)->assertDontSee($updated['summary']);
    }

    public function test_validation_blocks_unsafe_links_and_escaped_content_cannot_inject_html(): void
    {
        $this->withSession(['is_admin_logged_in' => true])->from('/admin')
            ->post(route('admin.feedback.store'), $this->entry(['source_url' => 'javascript:alert(1)']))
            ->assertRedirect('/admin')->assertSessionHasErrors('source_url');
        $this->assertCount(3, VisitorFeedback::entries());
        $this->put(route('admin.feedback.update', 'unknown'), $this->entry())->assertNotFound();
        $this->delete(route('admin.feedback.delete', 'unknown'))->assertNotFound();
        $this->post(route('admin.feedback.store'), $this->entry(['summary' => '<script>alert(1)</script>']))->assertRedirect();
        $this->get('/')->assertOk()->assertSee('<script>alert(1)</script>')->assertDontSee('<script>alert(1)</script>', false);
    }

    public function test_heading_settings_are_editable_and_use_the_existing_content_table(): void
    {
        $this->withSession(['is_admin_logged_in' => true])->post(route('admin.feedback.settings'), [
            'feedback_section_title' => 'Cerita pilihan pengunjung',
            'feedback_section_intro' => 'Ringkasan ulasan yang dipilih oleh pemilik.',
            'feedback_reviews_url' => 'https://maps.app.goo.gl/tRsrG5QJBeQVhRGE6',
        ])->assertRedirect()->assertSessionHasNoErrors();
        $this->get('/')->assertOk()->assertSee('Cerita pilihan pengunjung')->assertSee('Ringkasan ulasan yang dipilih oleh pemilik.');
    }

    public function test_validation_returns_the_owner_to_the_feedback_editor_and_preserves_the_new_entry_draft(): void
    {
        $this->withSession(['is_admin_logged_in' => true])->from('/admin')
            ->post(route('admin.feedback.store'), $this->entry([
                'source_url' => 'javascript:alert(1)', '_feedback_editor' => '1', '_feedback_entry' => 'new',
            ]))->assertRedirect('/admin')->assertSessionHasErrors('source_url');
        $this->get('/admin')->assertOk()->assertSee("        switchTab('sec-feedback');", false)
            ->assertSee('id="feedback-new-title" name="title" class="form-control" value="Sorotan baru"', false);
        $this->assertCount(3, VisitorFeedback::entries());
        $this->assertDatabaseMissing('site_contents', ['key' => VisitorFeedback::STORAGE_KEY]);
    }

    private function entry(array $overrides = []): array
    {
        return array_replace([
            'title' => 'Sorotan baru', 'summary' => 'Pengalaman membatik yang dibagikan oleh seorang pengunjung.',
            'author' => 'Pengunjung', 'source_label' => 'Google', 'source_url' => 'https://www.google.com/maps/',
            'sort_order' => 0, 'is_visible' => 1,
        ], $overrides);
    }
}
