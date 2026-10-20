<?php

namespace Tests\Feature;

use App\Enums\PerusahaanStatus;
use App\Enums\ProgramJenis;
use App\Enums\RekrutmenStatus;
use App\Models\Mou;
use App\Models\Perusahaan;
use App\Models\ProgramKerjasama;
use App\Models\Rekrutmen;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MitraTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_can_view_mitra_page(): void
    {
        $this->get('/mitra')
            ->assertOk()
            ->assertSee('Daftar Mitra');
    }

    public function test_active_partner_is_listed(): void
    {
        Perusahaan::factory()->create([
            'nama_perusahaan' => 'PT Mitra Aktif Jaya',
            'bidang_usaha' => 'Manufaktur',
            'kota' => 'Bandung',
            'status' => PerusahaanStatus::Aktif,
        ]);

        $this->get('/mitra')
            ->assertOk()
            ->assertSee('PT Mitra Aktif Jaya')
            ->assertSee('Bandung')
            ->assertSee('data-filter="Manufaktur"', false);
    }

    public function test_inactive_partner_is_listed_with_status_and_sorted_after_active(): void
    {
        Perusahaan::factory()->create([
            'nama_perusahaan' => 'PT Zona Aktif',
            'status' => PerusahaanStatus::Aktif,
        ]);
        Perusahaan::factory()->create([
            'nama_perusahaan' => 'PT Abadi Mantan',
            'status' => PerusahaanStatus::NonAktif,
        ]);

        $this->get('/mitra')
            ->assertOk()
            ->assertSee('PT Abadi Mantan')
            ->assertSee('Non-Aktif')
            ->assertSeeInOrder(['PT Zona Aktif', 'PT Abadi Mantan']);
    }

    public function test_status_filter_is_available(): void
    {
        Perusahaan::factory()->create(['status' => PerusahaanStatus::Aktif]);

        $this->get('/mitra')
            ->assertOk()
            ->assertSee('id="mitra-status"', false)
            ->assertSee('data-aktif="1"', false);
    }

    public function test_partner_shows_year_from_earliest_mou(): void
    {
        $perusahaan = Perusahaan::factory()->create(['status' => PerusahaanStatus::Aktif]);
        Mou::factory()->create([
            'perusahaan_id' => $perusahaan->id,
            'tanggal_mulai' => '2021-03-01',
            'tanggal_berakhir' => '2023-02-28',
        ]);
        Mou::factory()->create([
            'perusahaan_id' => $perusahaan->id,
            'tanggal_mulai' => '2024-06-01',
            'tanggal_berakhir' => '2026-05-31',
        ]);

        $this->get('/mitra')
            ->assertOk()
            ->assertSee('Mitra sejak 2021');
    }

    public function test_partner_shows_program_types_from_mou(): void
    {
        $perusahaan = Perusahaan::factory()->create(['status' => PerusahaanStatus::Aktif]);
        $mou = Mou::factory()->create(['perusahaan_id' => $perusahaan->id]);
        ProgramKerjasama::factory()->create([
            'mou_id' => $mou->id,
            'jenis' => ProgramJenis::Pkl->value,
        ]);

        $this->get('/mitra')
            ->assertOk()
            ->assertSee('data-tipe="PKL"', false);
    }

    public function test_category_tabs_are_built_from_bidang_usaha(): void
    {
        Perusahaan::factory()->count(2)->create([
            'bidang_usaha' => 'Manufaktur',
            'status' => PerusahaanStatus::Aktif,
        ]);
        Perusahaan::factory()->create([
            'bidang_usaha' => 'Teknologi Informasi',
            'status' => PerusahaanStatus::Aktif,
        ]);

        $this->get('/mitra')
            ->assertOk()
            ->assertSee('data-filter="Manufaktur"', false)
            ->assertSee('data-filter="Teknologi Informasi"', false)
            ->assertSee('<sup class="text-xs">2</sup>', false);
    }

    public function test_statistics_use_real_numbers(): void
    {
        Perusahaan::factory()->count(2)->create(['status' => PerusahaanStatus::Aktif]);
        Perusahaan::factory()->create(['status' => PerusahaanStatus::NonAktif]);

        $this->get('/mitra')
            ->assertOk()
            ->assertSee('data-count="2"', false)
            ->assertSee('data-count="1"', false);
    }

    public function test_empty_state_shows_without_partners(): void
    {
        $this->get('/mitra')
            ->assertOk()
            ->assertSee('Belum ada mitra terdaftar')
            ->assertDontSee('id="mitra-tabs"', false);
    }

    public function test_guest_can_view_partner_detail(): void
    {
        $perusahaan = Perusahaan::factory()->create([
            'nama_perusahaan' => 'PT Detail Mitra Jaya',
            'deskripsi' => 'Perusahaan manufaktur yang bergerak di bidang otomotif.',
            'status' => PerusahaanStatus::Aktif,
        ]);

        $this->get('/mitra/'.$perusahaan->id)
            ->assertOk()
            ->assertSee('PT Detail Mitra Jaya')
            ->assertSee('Perusahaan manufaktur yang bergerak di bidang otomotif.')
            ->assertSee('Kontak Person (PIC)')
            ->assertSee('Kembali ke Daftar Mitra');
    }

    public function test_inactive_partner_detail_is_viewable_with_status(): void
    {
        $perusahaan = Perusahaan::factory()->create([
            'nama_perusahaan' => 'PT Mantan Mitra',
            'status' => PerusahaanStatus::NonAktif,
        ]);

        $this->get('/mitra/'.$perusahaan->id)
            ->assertOk()
            ->assertSee('PT Mantan Mitra')
            ->assertSee('Non-Aktif');
    }

    public function test_open_vacancy_is_shown_but_closed_is_hidden(): void
    {
        $perusahaan = Perusahaan::factory()->create(['status' => PerusahaanStatus::Aktif]);
        Rekrutmen::factory()->create([
            'perusahaan_id' => $perusahaan->id,
            'program_kerjasama_id' => null,
            'judul_lowongan' => 'Lowongan Terbuka Teknisi',
            'status' => RekrutmenStatus::Open,
        ]);
        Rekrutmen::factory()->create([
            'perusahaan_id' => $perusahaan->id,
            'program_kerjasama_id' => null,
            'judul_lowongan' => 'Lowongan Tutup Teknisi',
            'status' => RekrutmenStatus::Closed,
        ]);

        $this->get('/mitra/'.$perusahaan->id)
            ->assertOk()
            ->assertSee('Lowongan Terbuka Teknisi')
            ->assertDontSee('Lowongan Tutup Teknisi');
    }

    public function test_partner_detail_without_vacancy_shows_empty_note(): void
    {
        $perusahaan = Perusahaan::factory()->create(['status' => PerusahaanStatus::Aktif]);

        $this->get('/mitra/'.$perusahaan->id)
            ->assertOk()
            ->assertSee('Saat ini tidak ada lowongan terbuka');
    }

    public function test_invalid_partner_detail_returns_404(): void
    {
        $this->get('/mitra/99999')->assertNotFound();
    }

    public function test_partner_rows_link_to_detail_page(): void
    {
        $perusahaan = Perusahaan::factory()->create([
            'nama_perusahaan' => 'PT Tautan Mitra',
            'status' => PerusahaanStatus::Aktif,
        ]);

        $this->get('/mitra')
            ->assertOk()
            ->assertSee(route('mitra.show', $perusahaan), false);
    }
}
