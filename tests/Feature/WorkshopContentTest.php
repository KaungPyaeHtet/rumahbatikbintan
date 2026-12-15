<?php

namespace Tests\Feature;

use App\Models\SiteContent;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class WorkshopContentTest extends TestCase
{
    use RefreshDatabase;

    private function booking(array $overrides = []): array
    {
        return array_merge([
            'name' => 'Siti Rahmawati', 'phone' => '081234567890',
            'date' => now('Asia/Jakarta')->addDay()->toDateString(),
            'participants' => 2, 'package' => 'experience',
        ], $overrides);
    }

    public function test_workshop_packages_and_natural_dye_learning_use_saved_content_across_public_and_admin_views(): void
    {
        SiteContent::create(['key' => 'workshop_private_name', 'value' => 'Kelas privat tersimpan']);
        SiteContent::create(['key' => 'natural_dyes_title', 'value' => 'Belajar warna dari Bintan']);
        SiteContent::create(['key' => 'natural_dyes_colours', 'value' => 'Nuansa warna alami tersimpan.']);
        SiteContent::create(['key' => 'dye_plant_mangrove_description', 'value' => '<script>unsafe</script>']);
        $home = $this->get('/')->assertOk()->assertSee('Kelas privat tersimpan')->assertDontSee('Belajar warna dari Bintan')
            ->assertSee('data-book-workshop="private"', false)->assertSee('value="group"', false)
            ->assertDontSee('Kelas Membatik Inklusif &amp; Komunitas', false);
        $this->assertCount(3, $home->viewData('workshopPackages'));
        foreach (['/learn-batik', '/learn-batik?guide=1'] as $url) {
            $this->get($url)->assertOk()->assertSee('Belajar warna dari Bintan')
                ->assertSee('id="natural-dyes"', false)->assertDontSee('data-natural-dye-quiz', false)
                ->assertSee('Nuansa warna alami tersimpan.')
                ->assertSee('<script>unsafe</script>')->assertDontSee('<script>unsafe</script>', false);
        }
        $this->withSession(['is_admin_logged_in' => true])->get('/admin')->assertOk()
            ->assertSee('name="workshop_private_name"', false)->assertSee('data-batik-tab="dyes"', false)
            ->assertSee('name="dye_plant_mangrove_part"', false)->assertSee('name="natural_dyes_title"', false)
            ->assertSee('name="natural_dyes_colours"', false)
            ->assertDontSee('name="natural_dyes_extract"', false);
    }

    public function test_private_bookings_enforce_capacity_on_the_server_and_use_the_saved_package_name(): void
    {
        SiteContent::create(['key' => 'workshop_private_name', 'value' => 'Kelas privat tersimpan']);
        $this->postJson('/api/reservation', $this->booking(['package' => 'private', 'participants' => 3]))
            ->assertStatus(422)->assertJsonValidationErrors('participants');
        $this->assertDatabaseCount('reservations', 0);
        $this->postJson('/api/reservation', $this->booking(['package' => 'private']))
            ->assertOk()->assertJsonPath('reservation.package', 'Kelas privat tersimpan');
        $this->assertDatabaseHas('reservations', ['package' => 'Kelas privat tersimpan', 'participants' => '2']);
        $this->postJson('/api/reservation', $this->booking(['package' => 'made-up-package']))
            ->assertStatus(422)->assertJsonValidationErrors('package');
    }

    public function test_group_bookings_require_a_fabric_format_and_record_it_for_the_admin(): void
    {
        $this->postJson('/api/reservation', $this->booking(['package' => 'group', 'participants' => 12]))
            ->assertStatus(422)->assertJsonValidationErrors('fabric_option');
        foreach (['individual' => 'Kain individu 30 cm × 30 cm', 'shared' => 'Satu kain bersama'] as $format => $label) {
            $this->postJson('/api/reservation', $this->booking(['package' => 'group', 'participants' => 12, 'fabric_option' => $format]))
                ->assertOk()->assertJsonPath('reservation.package', 'Batik Group Workshop — '.$label);
            $this->assertDatabaseHas('reservations', ['package' => 'Batik Group Workshop — '.$label]);
        }
    }

    public function test_new_admin_fields_validate_before_saving_and_do_not_publish_editor_state(): void
    {
        $this->withSession(['is_admin_logged_in' => true])->from('/admin')->post(route('admin.content.update'), [
            '_workshop_editor' => '1', 'workshop_private_name' => 'Paket privat baru', 'workshop_private_price' => '',
        ])->assertRedirect('/admin')->assertSessionHasNoErrors()->assertSessionHas('workshop_editor', true);
        $this->assertDatabaseMissing('site_contents', ['key' => '_workshop_editor']);
        $this->get('/')->assertOk()->assertSee('Paket privat baru');
        $this->from('/admin')->post(route('admin.content.update'), [
            '_batik_editor_tab' => 'dyes', 'natural_dyes_title' => 'Warna baru', 'dye_plant_mangrove_image' => 'javascript:alert(1)',
        ])->assertRedirect('/admin')->assertSessionHasErrors('dye_plant_mangrove_image');
        $this->assertDatabaseMissing('site_contents', ['key' => 'natural_dyes_title', 'value' => 'Warna baru']);
    }
}
