<?php

namespace Tests\Feature;

use App\Models\SiteContent;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;
use Tests\TestCase;

class BatikInformationTest extends TestCase
{
    use RefreshDatabase;

    public function test_english_page_urls_support_guide_and_motif_query_parameters(): void
    {
        $this->assertSame(url('/learn-batik'), route('public.batik-information'));
        $this->assertSame(url('/design-batik'), route('public.batik-design'));

        $this->get(route('public.batik-information'))->assertOk()->assertViewHas('guidedMode', false);
        $this->get(route('public.batik-information', ['guide' => 1]))
            ->assertOk()->assertViewHas('guidedMode', true);
        $this->assertSame(url('/design-batik').'?motif=dugong', route('public.batik-design', ['motif' => 'dugong']));
        $this->get(route('public.batik-design', ['motif' => 'dugong']))
            ->assertOk()->assertViewIs('batik-design');
    }

    public function test_page_presents_indonesian_sections_in_the_requested_order(): void
    {
        $response = $this->get('/learn-batik');

        $response->assertOk()->assertSee('lang="id"', false)->assertSeeInOrder([
            'id="batik-manes"',
            'motif-manes.svg',
            'Batik Manes merupakan motif andalan sanggar yang unik dan khas Bintan',
            'Lima Desain Batik Manes',
            'id="bintan-motifs"',
            'motif-mangrove.svg',
            'motif-dugong.svg',
            'motif-gonggong.svg',
            'id="batik-process"',
            'Menyiapkan Alat &amp; Bahan',
            'Menggambar Pola',
            'Mengaplikasikan Lilin Batik',
            'Pewarnaan',
            'Mengunci Warna',
            'Penghilangan Lilin Batik (Melorod)',
            'Pengeringan',
        ], false);

        $this->assertCount(5, $response->viewData('designs'));
        $this->assertCount(3, $response->viewData('stampMotifs'));
        $this->assertCount(7, $response->viewData('processSteps'));
        $this->assertSame('', $response->viewData('processSteps')[0]['image']);
        $this->assertSame('/assets/batik-guide/process-drying.jpeg', $response->viewData('processSteps')[6]['image']);
    }

    public function test_each_supplied_motif_svg_appears_once_and_process_photos_are_present(): void
    {
        $html = $this->get('/learn-batik')->assertOk()->getContent();

        foreach (['manes', 'mangrove', 'dugong', 'gonggong'] as $motif) {
            $this->assertSame(1, substr_count($html, 'src="/assets/batik-guide/motif-'.$motif.'.svg"'));
            $this->assertFileExists(public_path('assets/batik-guide/motif-'.$motif.'.svg'));
        }

        foreach (['drawing', 'canting', 'colouring', 'fixing', 'melorod', 'drying'] as $stage) {
            $this->assertStringContainsString('src="/assets/batik-guide/process-'.$stage.'.jpeg"', $html);
        }

        $this->assertStringContainsString('id="batikImageDialog"', $html);
        $this->assertStringContainsString('href="'.url('/#workshop').'"', $html);
    }

    public function test_existing_saved_designs_are_reused_and_new_copy_is_escaped(): void
    {
        SiteContent::create(['key' => 'motif_1_name', 'value' => 'Desain tersimpan']);
        SiteContent::create(['key' => 'motif_1_image', 'value' => '/assets/motif_1_daun_sireh.jpg']);
        SiteContent::create(['key' => 'motif_1_philosophy', 'value' => '<strong>Cerita desain tersimpan.</strong>']);
        SiteContent::create(['key' => 'manes_origin_story', 'value' => '<script>alert(1)</script>']);

        $learn = $this->get('/learn-batik')->assertOk()
            ->assertSee('Desain tersimpan')
            ->assertSee('src="/assets/motif_1_daun_sireh.jpg"', false)
            ->assertSee('<strong>Cerita desain tersimpan.</strong>', false)
            ->assertSee('<script>alert(1)</script>')
            ->assertDontSee('<script>alert(1)</script>', false);

        $welcome = $this->get('/')->assertOk()
            ->assertSee('Desain tersimpan')
            ->assertSee('<strong>Cerita desain tersimpan.</strong>', false);

        $this->assertSame($welcome->viewData('motifs'), $learn->viewData('designs'));
    }

    public function test_homepage_links_to_the_page_from_navigation_and_content(): void
    {
        $response = $this->get('/')->assertOk()
            ->assertSee('Belajar Batik')
            ->assertSee('Kenali Motif &amp; Proses Membatik', false)
            ->assertSee('css/site.css', false)
            ->assertDontSee('batik-guide.css', false)
            ->assertDontSee('id="bintan-motifs"', false)
            ->assertDontSee('id="batik-process"', false);

        $this->assertGreaterThanOrEqual(5, substr_count($response->getContent(), 'href="'.route('public.batik-information').'"'));

        $this->get('/learn-batik')->assertOk()
            ->assertSee('class="nav-link-custom active"', false)
            ->assertSee('aria-current="page"', false)
            ->assertSee('class="main-footer"', false)
            ->assertSee('css/site.css', false)
            ->assertSee('js/site-navigation.js', false)
            ->assertSee('href="'.url('/#shop').'"', false)
            ->assertSee('href="'.url('/#gallery').'"', false);

        // Preserve the existing public URL's behavior.
        $this->get('/batik-manes')->assertRedirect('/#batik-manes');
    }

    public function test_admin_editor_uses_existing_upload_flow_and_requires_authentication(): void
    {
        $this->post(route('admin.content.update'), ['manes_origin_story' => 'Unauthorised edit'])
            ->assertRedirect(route('admin.login'));
        $this->assertDatabaseMissing('site_contents', ['key' => 'manes_origin_story']);

        $this->withSession(['is_admin_logged_in' => true])->get('/admin')->assertOk()
            ->assertSee('menu-sec-batik-information', false)
            ->assertSee('name="stamp_manes_image_file"', false)
            ->assertSee('name="process_7_image_file"', false)
            ->assertSee('name="manes_origin_story"', false)
            ->assertSee('name="motif_1_image_file"', false)
            ->assertSee('type="hidden" name="stamp_manes_image"', false)
            ->assertDontSee('Hapus Foto')
            ->assertDontSee('Lokasi Foto Saat Ini');
    }

    public function test_admin_photo_and_text_updates_appear_on_the_page_and_preserve_existing_designs(): void
    {
        SiteContent::create(['key' => 'motif_1_name', 'value' => 'Desain tersimpan']);
        $uploadRoot = storage_path('framework/testing/batik-information-'.bin2hex(random_bytes(6)));
        $this->app->usePublicPath($uploadRoot);

        try {
            $image = UploadedFile::fake()->createWithContent(
                'about_rbb.jpg',
                file_get_contents(base_path('tests/Fixtures/images/about_rbb.jpg')),
            );

            $this->withSession(['is_admin_logged_in' => true])->from('/admin')
                ->post(route('admin.content.update'), [
                    'stamp_manes_image_file' => $image,
                    'stamp_manes_image' => '/assets/batik-guide/motif-manes.svg',
                    'stamp_manes_image_alt' => 'Foto motif daun singkong.',
                    'manes_origin_story' => 'Cerita dari perajin.',
                ])->assertRedirect('/admin')->assertSessionHasNoErrors()->assertSessionHas('success');

            $path = SiteContent::where('key', 'stamp_manes_image')->value('value');
            $this->assertStringStartsWith('/uploads/content/', $path);
            $this->assertFileExists($uploadRoot.$path);
            $this->get('/learn-batik')->assertOk()->assertSee($path, false)
                ->assertSee('Cerita dari perajin.')->assertSee('Desain tersimpan');

            $this->from('/admin')->post(route('admin.content.update'), ['manes_origin_story' => 'Cerita diperbarui.'])
                ->assertRedirect('/admin')->assertSessionHasNoErrors();
            $this->get('/learn-batik')->assertOk()->assertSee($path, false)->assertSee('Cerita diperbarui.');
            $this->assertFileExists($uploadRoot.$path);
        } finally {
            File::deleteDirectory($uploadRoot);
        }
    }

    public function test_learn_editor_separates_tab_forms_and_groups_each_stage_without_duplicate_fields(): void
    {
        $html = $this->withSession(['is_admin_logged_in' => true])->get('/admin')->assertOk()
            ->assertSee('data-batik-tab="introduction"', false)
            ->assertSee('data-batik-tab="motifs"', false)
            ->assertSee('data-batik-tab="workshop"', false)
            ->assertSee('data-batik-stage-select', false)
            ->assertSee('Edit lima desain Batik Manes')
            ->assertSee('Ringkasan tahap')->assertSee('Instruksi praktik')->assertSee('Detail tambahan (opsional)')
            ->getContent();

        $this->assertSame(4, substr_count($html, 'data-batik-form'));
        foreach (config('batik-guide.steps') as $id => $step) {
            $this->assertSame(1, substr_count($html, 'data-batik-stage="'.$id.'"'));
            foreach (array_keys(config('batik-guide.step_detail_fields')) as $field) {
                $unusedTechnique = in_array($field, ['canting_instructions', 'stamping_instructions'], true) && !in_array($id, [2, 3], true);
                $this->assertSame($unusedTechnique ? 0 : 1, substr_count($html, 'name="process_'.$id.'_'.$field.'"'));
            }
        }

        preg_match_all('~<details class="batik-editor-support">(.*?)</details>~s', $html, $sections);
        $this->assertCount(7, $sections[1]);
        foreach ($sections[1] as $index => $section) {
            $id = $index + 1;
            foreach (['goal', 'duration', 'checkpoint', 'tips'] as $field) {
                $this->assertStringContainsString('name="process_'.$id.'_'.$field.'"', $section);
            }
            $this->assertSame(!in_array($id, [5, 6], true), str_contains($section, 'name="process_'.$id.'_roles"'));
        }
    }

    public function test_saved_technique_details_remain_editable_in_optional_fields_and_survive_other_edits(): void
    {
        SiteContent::create(['key' => 'process_7_canting_instructions', 'value' => 'Catatan teknik tersimpan.']);
        $html = $this->withSession(['is_admin_logged_in' => true])->get('/admin')->assertOk()->getContent();
        preg_match_all('~<details class="batik-editor-support">(.*?)</details>~s', $html, $sections);
        $this->assertStringContainsString('name="process_7_canting_instructions"', $sections[1][6]);
        $this->assertStringContainsString('Catatan teknik tersimpan.', $sections[1][6]);
        $this->assertSame(1, substr_count($html, 'name="process_7_canting_instructions"'));

        $this->from('/admin')->post(route('admin.content.update'), [
            '_batik_editor_tab' => 'workshop', '_batik_editor_stage' => '7',
            'process_7_description' => 'Ringkasan diperbarui.',
        ])->assertRedirect('/admin')->assertSessionHasNoErrors();
        $this->assertDatabaseHas('site_contents', ['key' => 'process_7_canting_instructions', 'value' => 'Catatan teknik tersimpan.']);

        $this->from('/admin')->post(route('admin.content.update'), [
            '_batik_editor_tab' => 'workshop', '_batik_editor_stage' => '7',
            'process_7_canting_instructions' => '',
        ])->assertRedirect('/admin')->assertSessionHasNoErrors();
        $this->assertDatabaseHas('site_contents', ['key' => 'process_7_canting_instructions', 'value' => '']);
        $this->get('/admin')->assertOk()->assertDontSee('name="process_7_canting_instructions"', false);
    }

    public function test_tab_saves_preserve_other_content_and_restore_editor_context_without_publishing_ui_fields(): void
    {
        SiteContent::create(['key' => 'stamp_dugong_title', 'value' => 'Dugong tersimpan']);
        SiteContent::create(['key' => 'motif_1_name', 'value' => 'Desain bersama']);

        $this->withSession(['is_admin_logged_in' => true])->from('/admin')
            ->post(route('admin.content.update'), [
                '_batik_editor_tab' => 'workshop',
                '_batik_editor_stage' => '3',
                'process_3_instructions' => 'Instruksi baru.',
            ])->assertRedirect('/admin')->assertSessionHasNoErrors()
            ->assertSessionHas('batik_editor_tab', 'workshop')->assertSessionHas('batik_editor_stage', '3');

        $this->assertDatabaseHas('site_contents', ['key' => 'process_3_instructions', 'value' => 'Instruksi baru.']);
        $this->assertDatabaseHas('site_contents', ['key' => 'stamp_dugong_title', 'value' => 'Dugong tersimpan']);
        $this->assertDatabaseHas('site_contents', ['key' => 'motif_1_name', 'value' => 'Desain bersama']);
        $this->assertDatabaseMissing('site_contents', ['key' => '_batik_editor_tab']);
        $this->assertDatabaseMissing('site_contents', ['key' => '_batik_editor_stage']);
        $this->get('/admin')->assertOk()->assertSee('data-initial-tab="workshop"', false)
            ->assertSee('data-initial-stage="3"', false)->assertSee('data-restore-editor="true"', false);

        $this->from('/admin')->post(route('admin.content.update'), [
            '_batik_editor_tab' => 'workshop', '_batik_editor_stage' => '6',
            'process_6_roles' => str_repeat('x', 3001),
        ])->assertRedirect('/admin')->assertSessionHasErrors('process_6_roles');
        $this->get('/admin')->assertOk()->assertSee('data-initial-tab="workshop"', false)
            ->assertSee('data-initial-stage="6"', false)->assertSee('data-restore-editor="true"', false);
    }

    public function test_invalid_new_page_media_is_rejected_before_any_content_is_saved(): void
    {
        $this->withSession(['is_admin_logged_in' => true])->from('/admin')
            ->post(route('admin.content.update'), [
                'stamp_manes_image_file' => UploadedFile::fake()->create('motif.php', 1, 'text/plain'),
                'process_2_image' => 'javascript:alert(1)',
                'manes_origin_story' => 'Should not be saved.',
            ])->assertRedirect('/admin')
            ->assertSessionHasErrors(['stamp_manes_image_file', 'process_2_image']);

        $this->assertDatabaseMissing('site_contents', ['key' => 'manes_origin_story']);
    }

    public function test_motif_links_select_the_matching_canvas_motif_and_guided_mode_is_available(): void
    {
        $response = $this->get('/learn-batik')->assertOk()
            ->assertSee('Mulai Panduan Membatik')
            ->assertSee('id="guideComplete"', false)
            ->assertSee('id="guideProgress"', false);

        foreach (['manes', 'mangrove', 'dugong', 'gonggong'] as $motif) {
            $response->assertSee('href="'.route('public.batik-design', ['motif' => $motif]).'"', false);
        }

        // The server keeps all stages readable before JavaScript enhances the page.
        $this->get('/learn-batik?guide=1')->assertOk()->assertSee('id="step-7"', false);
        $response->assertDontSee('Tujuan tahap ini')->assertDontSee('Perkiraan waktu');
    }

    public function test_guide_includes_the_supplied_workshop_notes_for_both_techniques(): void
    {
        $this->get('/learn-batik?guide=1')->assertOk()
            ->assertSee('Panduan pendamping workshop bersama perajin.')
            ->assertSee('Batik tulis · Menggunakan canting')
            ->assertSee('Batik cap · Menggunakan cap')
            ->assertSee('kain percobaan')
            ->assertSee('Detail yang terlalu kecil')
            ->assertSee('lilin batik menembus hingga ke belakang')
            ->assertSee('selama 3 detik')
            ->assertSee('hijau, kuning, biru, merah, dan hitam')
            ->assertSee('Setiap bidang tertutup menggunakan satu warna')
            ->assertSee('bekas garisnya menjadi putih')
            ->assertSee('Penguncian warna dilakukan oleh perajin.')
            ->assertSee('Melorod dilakukan oleh perajin menggunakan air panas.')
            ->assertDontSee('Perkiraan waktu');
    }

    public function test_overview_and_guide_reuse_stage_content_with_details_visible_only_in_the_guide(): void
    {
        SiteContent::create(['key' => 'process_2_description', 'value' => 'Deskripsi bersama yang diperbarui.']);
        SiteContent::create(['key' => 'process_2_goal', 'value' => 'Tujuan khusus panduan.']);

        $overview = $this->get('/learn-batik')->assertOk()->assertViewHas('guidedMode', false);
        $guide = $this->get('/learn-batik?guide=1')->assertOk()->assertViewHas('guidedMode', true);
        $this->assertSame($overview->viewData('processSteps'), $guide->viewData('processSteps'));

        foreach ([$overview, $guide] as $index => $response) {
            $document = new \DOMDocument;
            $previousErrors = libxml_use_internal_errors(true);
            try {
                $document->loadHTML('<?xml encoding="UTF-8">'.$response->getContent());
            } finally {
                libxml_clear_errors();
                libxml_use_internal_errors($previousErrors);
            }
            $xpath = new \DOMXPath($document);
            $stage = $xpath->query('//li[@data-process-step="2"]')->item(0);
            $summary = $xpath->query('.//p[@class="process-stage-summary"]', $stage);
            $this->assertSame(1, $summary->length);
            $this->assertSame('Deskripsi bersama yang diperbarui.', $summary->item(0)->textContent);
            $detail = $xpath->query('.//*[@data-guide-only]', $stage)->item(0);
            $this->assertSame($index === 0, $detail->hasAttribute('hidden'));
            $this->assertStringContainsString('Tujuan khusus panduan.', $detail->textContent);
            $link = $xpath->query('.//a[@data-start-guide="2"]', $stage)->item(0);
            $this->assertSame(route('public.batik-information', ['guide' => 1]).'#step-2', $link->getAttribute('href'));
        }

        $this->withSession(['is_admin_logged_in' => true])->get('/admin')->assertOk()
            ->assertSee('Deskripsi utama (kedua tampilan)')
            ->assertSee('Detail tambahan (opsional)')
            ->assertSee('Lihat ringkasan')->assertSee('Lihat panduan lengkap');
    }

    public function test_admin_can_publish_and_clear_optional_workshop_instructions(): void
    {
        $this->withSession(['is_admin_logged_in' => true])->from('/admin')
            ->post(route('admin.content.update'), [
                'process_2_goal' => 'Susun pola pilihan Anda.',
                'process_2_materials' => "Kain\nPensil",
                'process_2_instructions' => "Pilih motif.\n<script>contoh</script>",
                'process_2_roles' => 'Perajin memeriksa pola.',
            ])->assertRedirect('/admin')->assertSessionHasNoErrors();

        $this->get('/learn-batik')->assertOk()
            ->assertSee('Susun pola pilihan Anda.')
            ->assertSee('<li>Kain</li>', false)
            ->assertSee('<li>Pensil</li>', false)
            ->assertSee('<li>Pilih motif.</li>', false)
            ->assertSee('<script>contoh</script>')
            ->assertDontSee('<script>contoh</script>', false)
            ->assertSee('Perajin memeriksa pola.');

        $this->from('/admin')->post(route('admin.content.update'), ['process_2_goal' => ''])
            ->assertRedirect('/admin')->assertSessionHasNoErrors();
        $this->get('/learn-batik')->assertOk()
            ->assertDontSee('Tujuan tahap ini')->assertSee('Pilih motif.');
    }

    public function test_workshop_details_are_validated_and_editable_in_admin(): void
    {
        $this->withSession(['is_admin_logged_in' => true])->get('/admin')->assertOk()
            ->assertSee('name="process_2_instructions"', false)
            ->assertSee('name="process_3_canting_instructions"', false)
            ->assertSee('name="process_3_stamping_instructions"', false)
            ->assertSee('name="process_7_duration"', false);

        $this->from('/admin')->post(route('admin.content.update'), [
            'process_2_instructions' => str_repeat('x', 3001),
            'process_2_roles' => ['invalid'],
        ])->assertRedirect('/admin')->assertSessionHasErrors(['process_2_instructions', 'process_2_roles']);

        $this->assertDatabaseMissing('site_contents', ['key' => 'process_2_instructions']);
    }
}
