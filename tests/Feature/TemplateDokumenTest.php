<?php

namespace Tests\Feature;

use App\Enums\TemplateDokumen;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TemplateDokumenTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_can_view_public_template_page(): void
    {
        $response = $this->get(route('template.index'))
            ->assertOk()
            ->assertSee('Dokumen & Template')
            ->assertDontSee('Ke Dokumen');

        foreach (TemplateDokumen::cases() as $template) {
            $response->assertSee($template->label())
                ->assertSee(route('template.unduh', $template), false);
        }
    }

    public function test_public_page_is_shown_to_every_role_including_admin(): void
    {
        foreach (['admin', 'staff', 'industri'] as $role) {
            $user = User::factory()->{$role}()->create();

            $this->actingAs($user)->get(route('template.index'))
                ->assertOk()
                ->assertSee('Program Kerja Sama')
                ->assertDontSee('Ke Dokumen');
        }
    }

    public function test_guest_is_redirected_from_dashboard_template_page(): void
    {
        $this->get(route('template.kelola'))->assertRedirect(route('login'));
    }

    public function test_industri_cannot_access_dashboard_template_page(): void
    {
        $industri = User::factory()->industri()->create();

        $this->actingAs($industri)->get(route('template.kelola'))->assertForbidden();
    }

    public function test_admin_and_staff_can_access_dashboard_template_page(): void
    {
        foreach (['admin', 'staff'] as $role) {
            $user = User::factory()->{$role}()->create();

            $this->actingAs($user)->get(route('template.kelola'))
                ->assertOk()
                ->assertSee('Ke Dokumen')
                ->assertSee(TemplateDokumen::Mou->label());
        }
    }

    public function test_homepage_navbar_links_to_template_page(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee(route('template.index'), false);
    }

    public function test_every_template_file_exists_and_guest_can_download_it(): void
    {
        foreach (TemplateDokumen::cases() as $template) {
            $this->assertFileExists($template->path());

            $this->get(route('template.unduh', $template))
                ->assertOk()
                ->assertDownload($template->namaFile());
        }
    }

    public function test_unknown_template_returns_not_found(): void
    {
        $this->get('/template/tidak-ada/unduh')->assertNotFound();
    }
}
