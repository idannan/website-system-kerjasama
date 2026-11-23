<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicPagesTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_pages_are_accessible(): void
    {
        $this->get('/')->assertOk();
        $this->get('/testimoni')->assertOk();
        $this->get('/berita')->assertOk();
        $this->get('/layanan')->assertOk();
        $this->get('/mitra')->assertOk();
    }

    public function test_login_page_shows_indonesian_copy(): void
    {
        $this->get('/login')
            ->assertOk()
            ->assertSee('Pakai email yang didaftarkan administrator')
            ->assertSee('Lupa password?');
    }

    public function test_public_navbar_shows_login_button_for_guests(): void
    {
        $this->get('/')->assertSee('Masuk', false);
    }

    public function test_layanan_page_shows_services_and_application_flow(): void
    {
        $this->get(route('layanan'))
            ->assertOk()
            ->assertSee('Layanan Kerja Sama')
            ->assertSee('Prakerin')
            ->assertSee('Contoh Kebutuhan Mitra')
            ->assertSee('Alur Pengajuan Kerja Sama');
    }

    public function test_homepage_links_to_layanan_page(): void
    {
        $this->get('/')->assertSee(route('layanan'), false);
    }
}
