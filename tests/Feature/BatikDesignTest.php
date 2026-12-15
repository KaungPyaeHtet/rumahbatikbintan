<?php

namespace Tests\Feature;

use App\Models\SiteContent;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BatikDesignTest extends TestCase
{
    use RefreshDatabase;

    public function test_mobile_designer_loads_with_shared_site_navigation_and_without_external_editor_libraries(): void
    {
        $response = $this->get('/design-batik')->assertOk()
            ->assertSee('lang="id"', false)
            ->assertSee('30 × 30 cm')
            ->assertSee('20 × 20 cm')
            ->assertSee('id="designCanvas"', false)
            ->assertSee('Unduh Desain PNG')
            ->assertSee('Wax line')
            ->assertSee('Hasil akhir')
            ->assertSee('data-tool="brush"', false)
            ->assertSee('aria-label="Redo"', false)
            ->assertSee('js/batik-canvas.js', false)
            ->assertSee('css/site.css', false)
            ->assertSee('js/site-navigation.js', false)
            ->assertSee('class="main-footer"', false)
            ->assertSeeInOrder(['id="headerWrap"', 'id="designer"', 'id="canvasInstructions" open', 'class="workspace"', 'id="undo"', 'id="redo"', 'class="workspace-toolbar"', 'id="toolSettings"', 'id="brushSize"', 'id="penWidth"', 'id="quickPalette"', 'id="designCanvas"', '<footer'], false)
            ->assertDontSee('class="designer-header"', false)
            ->assertDontSee('STATISTIK KUNJUNGAN');

        foreach (['manes', 'mangrove', 'dugong', 'gonggong'] as $motif) {
            $response->assertSee('data-motif="'.$motif.'"', false);
            $response->assertSee('/assets/batik-canvas/motif-'.$motif.'.svg', false);
            $path = public_path('assets/batik-canvas/motif-'.$motif.'.svg');
            $this->assertFileExists($path);
            $svg = simplexml_load_file($path);
            $this->assertSame('round', (string) $svg['stroke-linecap']);
            $this->assertSame('round', (string) $svg['stroke-linejoin']);
        }
    }

    public function test_designer_is_linked_from_workshop_information_and_footer(): void
    {
        $url = route('public.batik-design');
        $this->get('/')->assertOk()->assertSee('href="'.$url.'"', false)->assertSee('Rancang desain batik Anda');
        $this->get('/learn-batik')->assertOk()->assertSee('href="'.$url.'"', false)->assertSee('Rancang Desain Batik');
    }

    public function test_shared_navigation_highlights_the_designer_and_uses_saved_site_details(): void
    {
        SiteContent::create(['key' => 'address', 'value' => 'Alamat sanggar tersimpan']);
        SiteContent::create(['key' => 'whatsapp_number', 'value' => '0851 7991 5856']);
        SiteContent::create(['key' => 'nav_cta_btn', 'value' => 'Pesan workshop']);

        $this->get('/design-batik')->assertOk()
            ->assertSee('Alamat sanggar tersimpan')
            ->assertSee('href="https://wa.me/6285179915856"', false)
            ->assertSee('class="nav-link-custom nav-design-link active"', false)
            ->assertDontSee('nav-design-shortcut', false)
            ->assertSeeInOrder(['class="desktop-nav-actions"', 'class="nav-cta-btn border-0"', 'class="nav-link-custom nav-design-link active"'], false)
            ->assertSee('href="'.url('/#workshop').'"', false)
            ->assertSee('Pesan workshop')
            ->assertSee('onclick="bookWorkshop(', false);

        foreach (['/', '/learn-batik'] as $page) {
            $this->get($page)->assertOk()
                ->assertSee('class="nav-link-custom nav-design-link"', false)
                ->assertDontSee('nav-design-shortcut', false)
                ->assertSee('class="sidebar-link sidebar-design-link"', false);
        }
    }

    public function test_reservation_popup_and_workshop_details_link_are_available_on_every_public_page(): void
    {
        SiteContent::create(['key' => 'workshop_experience_name', 'value' => 'Workshop tersimpan']);

        foreach (['/', '/learn-batik', '/learn-batik?guide=1', '/design-batik'] as $page) {
            $response = $this->get($page)->assertOk()
                ->assertSee('name="csrf-token"', false)
                ->assertSee('id="workshopFormSubmit"', false)
                ->assertSee('js/workshop-booking.js', false)
                ->assertSee('js/bootstrap.bundle.min.js', false)
                ->assertSee('css/workshop-learning.css', false)
                ->assertSee('onclick="bookWorkshop(', false)
                ->assertSee('id="ws_workshop_details" class="workshop-details-link" href="'.url('/#workshop').'"', false)
                ->assertSee('Workshop tersimpan');
            $this->assertSame(1, substr_count($response->getContent(), 'id="workshopBookingModal"'));
        }
    }

    public function test_linked_designer_offers_a_return_to_the_guide_and_preserves_the_draft_choice(): void
    {
        $this->get('/design-batik?motif=dugong')->assertOk()
            ->assertSee('href="'.route('public.batik-information', ['guide' => 1]).'#batik-process"', false)
            ->assertSee('id="motifEntry"', false)
            ->assertSee('Tambahkan ke desain')
            ->assertSee('Lanjutkan desain tersimpan');

        $this->get('/design-batik?motif=unknown')->assertOk()->assertSee('id="designCanvas"', false);
    }
}
