<?php

namespace Tests\Feature;

use App\Enums\BeritaKategori;
use App\Models\Berita;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class BeritaTest extends TestCase
{
    use RefreshDatabase;

    // ─── Halaman Publik ───────────────────────────────────────────────────

    public function test_tamu_bisa_melihat_halaman_berita_publik(): void
    {
        $berita = Berita::factory()->create([
            'judul' => 'Kerjasama Strategis dengan Industri 4.0',
            'is_published' => true,
        ]);

        $response = $this->get(route('berita'));

        $response->assertOk()
            ->assertViewIs('berita')
            ->assertSee('Kerjasama Strategis dengan Industri 4.0');
    }

    public function test_tamu_tidak_melihat_berita_draft_di_halaman_publik(): void
    {
        Berita::factory()->draft()->create([
            'judul' => 'Berita Rahasia Masih Draft',
        ]);

        $response = $this->get(route('berita'));

        $response->assertOk()
            ->assertDontSee('Berita Rahasia Masih Draft');
    }

    public function test_tamu_bisa_membuka_halaman_detail_berita_published(): void
    {
        $berita = Berita::factory()->create([
            'judul' => 'Kunjungan Edukasi Siswa ke Industri',
            'isi' => '<p>Konten lengkap mengenai kunjungan edukasi siswa.</p>',
            'is_published' => true,
        ]);

        $response = $this->get(route('berita.detail', $berita->slug));

        $response->assertOk()
            ->assertViewIs('berita-detail')
            ->assertViewHas('berita', $berita)
            ->assertSee('Kunjungan Edukasi Siswa ke Industri')
            ->assertSee('Konten lengkap mengenai kunjungan edukasi siswa.', false);
    }

    public function test_tamu_tidak_bisa_membuka_detail_berita_draft(): void
    {
        $draft = Berita::factory()->draft()->create([
            'judul' => 'Detail Berita Draft',
        ]);

        $response = $this->get(route('berita.detail', $draft->slug));

        $response->assertNotFound();
    }

    public function test_admin_bisa_membuka_preview_detail_berita_draft(): void
    {
        $admin = User::factory()->admin()->create();
        $draft = Berita::factory()->draft()->create([
            'judul' => 'Preview Berita Draft untuk Admin',
        ]);

        $response = $this->actingAs($admin)->get(route('berita.detail', $draft->slug));

        $response->assertOk()
            ->assertSee('Preview Berita Draft untuk Admin')
            ->assertSee('Mode Preview Draft');
    }

    // ─── Hak Akses Admin ───────────────────────────────────────────────────

    public function test_tamu_tidak_bisa_akses_halaman_crud_berita(): void
    {
        $this->get(route('berita.index'))->assertRedirect(route('login'));
        $this->get(route('berita.create'))->assertRedirect(route('login'));
    }

    public function test_user_industri_tidak_bisa_akses_crud_berita(): void
    {
        $industri = User::factory()->industri()->create();

        $this->actingAs($industri)->get(route('berita.index'))->assertForbidden();
    }

    public function test_admin_dan_staff_bisa_akses_index_berita(): void
    {
        $admin = User::factory()->admin()->create();
        $staff = User::factory()->staff()->create();

        $this->actingAs($admin)->get(route('berita.index'))->assertOk();
        $this->actingAs($staff)->get(route('berita.index'))->assertOk();
    }

    // ─── Fitur CRUD Admin ──────────────────────────────────────────────────

    public function test_admin_bisa_mencari_dan_memfilter_berita(): void
    {
        $admin = User::factory()->admin()->create();

        Berita::factory()->create([
            'judul' => 'Prakerin Siswa ke Industri Otomotif',
            'kategori' => BeritaKategori::Prakerin,
        ]);
        Berita::factory()->create([
            'judul' => 'Rekrutmen Tenaga Kerja IT',
            'kategori' => BeritaKategori::Rekrutmen,
        ]);

        $this->actingAs($admin)
            ->get(route('berita.index', ['search' => 'Otomotif']))
            ->assertOk()
            ->assertSee('Prakerin Siswa ke Industri Otomotif')
            ->assertDontSee('Rekrutmen Tenaga Kerja IT');
    }

    public function test_admin_bisa_membuka_form_tambah_berita(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->get(route('berita.create'))
            ->assertOk()
            ->assertViewIs('berita.create');
    }

    public function test_admin_bisa_menyimpan_berita_baru_dengan_foto(): void
    {
        Storage::fake('public');
        $admin = User::factory()->admin()->create();

        $foto = UploadedFile::fake()->image('kegiatan.jpg');

        $response = $this->actingAs($admin)->post(route('berita.store'), [
            'judul' => 'Kunjungan Industri ke Pabrik Robotika',
            'kategori' => BeritaKategori::KerjaSama->value,
            'ringkas' => 'Siswa mengunjungi pabrik perakitan robot industri.',
            'isi' => 'Konten lengkap tentang kegiatan kunjungan industri ke pabrik robotika...',
            'poin' => ['Pengenalan robotika', 'Praktik sensor'],
            'penulis' => 'Humas Kosgoro',
            'menit_baca' => 4,
            'is_published' => '1',
            'foto' => $foto,
        ]);

        $response->assertRedirect(route('berita.index'))
            ->assertSessionHas('success');

        $this->assertDatabaseHas('berita', [
            'judul' => 'Kunjungan Industri ke Pabrik Robotika',
            'kategori' => BeritaKategori::KerjaSama->value,
            'is_published' => true,
        ]);

        $berita = Berita::where('judul', 'Kunjungan Industri ke Pabrik Robotika')->first();
        $this->assertNotNull($berita->foto);
        Storage::disk('public')->assertExists($berita->foto);
    }

    public function test_admin_bisa_membuka_form_edit_berita(): void
    {
        $admin = User::factory()->admin()->create();
        $berita = Berita::factory()->create();

        $this->actingAs($admin)
            ->get(route('berita.edit', $berita))
            ->assertOk()
            ->assertViewIs('berita.edit')
            ->assertViewHas('berita', $berita);
    }

    public function test_admin_bisa_memperbarui_berita(): void
    {
        $admin = User::factory()->admin()->create();
        $berita = Berita::factory()->create([
            'judul' => 'Judul Lama Berita',
        ]);

        $response = $this->actingAs($admin)->patch(route('berita.update', $berita), [
            'judul' => 'Judul Baru Berita Yang Telah Diperbarui',
            'kategori' => BeritaKategori::Prakerin->value,
            'ringkas' => 'Ringkasan yang diperbarui.',
            'penulis' => 'Tim Media',
            'menit_baca' => 5,
            'is_published' => '0',
        ]);

        $response->assertRedirect(route('berita.index'))
            ->assertSessionHas('success');

        $this->assertDatabaseHas('berita', [
            'id' => $berita->id,
            'judul' => 'Judul Baru Berita Yang Telah Diperbarui',
            'is_published' => false,
        ]);
    }

    public function test_admin_bisa_menghapus_berita(): void
    {
        Storage::fake('public');
        $admin = User::factory()->admin()->create();
        $fotoPath = UploadedFile::fake()->image('gambar.jpg')->store('berita', 'public');

        $berita = Berita::factory()->create([
            'foto' => $fotoPath,
        ]);

        $response = $this->actingAs($admin)->delete(route('berita.destroy', $berita));

        $response->assertRedirect(route('berita.index'))
            ->assertSessionHas('success');

        $this->assertDatabaseMissing('berita', [
            'id' => $berita->id,
        ]);
        Storage::disk('public')->assertMissing($fotoPath);
    }
}
