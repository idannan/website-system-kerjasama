<?php

namespace Tests\Feature;

use App\Enums\LogAksi;
use App\Models\Dokumen;
use App\Models\LogAktivitas;
use App\Models\Mou;
use App\Models\Perusahaan;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class DokumenTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_from_index(): void
    {
        $this->get(route('dokumen.index'))->assertRedirect(route('login'));
    }

    public function test_industri_cannot_access_dokumen(): void
    {
        $industri = User::factory()->industri()->create();
        $dokumen = Dokumen::factory()->create();

        $this->actingAs($industri)->get(route('dokumen.index'))->assertForbidden();
        $this->actingAs($industri)->get(route('dokumen.unduh', $dokumen))->assertForbidden();
        $this->actingAs($industri)->delete(route('dokumen.destroy', $dokumen))->assertForbidden();
    }

    public function test_admin_and_staff_can_access_index(): void
    {
        foreach (['admin', 'staff'] as $role) {
            $user = User::factory()->{$role}()->create();

            $this->actingAs($user)->get(route('dokumen.index'))
                ->assertOk()
                ->assertSee('Manajemen Dokumen');
        }
    }

    public function test_index_empty_state(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)->get(route('dokumen.index'))
            ->assertOk()
            ->assertSee('Belum ada dokumen.');
    }

    public function test_index_lists_documents_with_related_object(): void
    {
        $admin = User::factory()->admin()->create();
        $perusahaan = Perusahaan::factory()->create(['nama_perusahaan' => 'PT Arsip Mitra']);
        Dokumen::factory()->create([
            'nama_dokumen' => 'Surat Perjanjian PKL',
            'dokumentable_type' => Perusahaan::class,
            'dokumentable_id' => $perusahaan->id,
        ]);

        $this->actingAs($admin)->get(route('dokumen.index'))
            ->assertOk()
            ->assertSee('Surat Perjanjian PKL')
            ->assertSee('PT Arsip Mitra');
    }

    public function test_index_filters_by_search_and_jenis(): void
    {
        $admin = User::factory()->admin()->create();
        $mou = Mou::factory()->create();
        Dokumen::factory()->create([
            'nama_dokumen' => 'Dokumen Khusus MoU',
            'dokumentable_type' => Mou::class,
            'dokumentable_id' => $mou->id,
        ]);
        Dokumen::factory()->create(['nama_dokumen' => 'Dokumen Perusahaan Biasa']);

        $this->actingAs($admin)->get(route('dokumen.index', ['jenis' => 'mou']))
            ->assertSee('Dokumen Khusus MoU')
            ->assertDontSee('Dokumen Perusahaan Biasa');

        $this->actingAs($admin)->get(route('dokumen.index', ['search' => 'Biasa']))
            ->assertSee('Dokumen Perusahaan Biasa')
            ->assertDontSee('Dokumen Khusus MoU');
    }

    public function test_store_validates_required_fields(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)->post(route('dokumen.store'), [])
            ->assertSessionHasErrors(['nama_dokumen', 'jenis', 'objek_id', 'file']);
    }

    public function test_store_rejects_disallowed_file_type(): void
    {
        Storage::fake('local');
        $admin = User::factory()->admin()->create();
        $perusahaan = Perusahaan::factory()->create();

        $this->actingAs($admin)->post(route('dokumen.store'), [
            'nama_dokumen' => 'Berkas Berbahaya',
            'jenis' => 'perusahaan',
            'objek_id' => $perusahaan->id,
            'file' => UploadedFile::fake()->create('skrip.php', 10),
        ])->assertSessionHasErrors('file');

        $this->assertDatabaseCount('dokumen', 0);
    }

    public function test_store_rejects_unknown_related_object(): void
    {
        Storage::fake('local');
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)->post(route('dokumen.store'), [
            'nama_dokumen' => 'Dokumen Yatim',
            'jenis' => 'perusahaan',
            'objek_id' => 9999,
            'file' => UploadedFile::fake()->create('dok.pdf', 100, 'application/pdf'),
        ])->assertSessionHasErrors('objek_id');
    }

    public function test_store_persists_document_and_logs_activity(): void
    {
        Storage::fake('local');
        $staff = User::factory()->staff()->create();
        $perusahaan = Perusahaan::factory()->create();

        $this->actingAs($staff)->post(route('dokumen.store'), [
            'nama_dokumen' => 'Perjanjian PKL 2026',
            'jenis' => 'perusahaan',
            'objek_id' => $perusahaan->id,
            'file' => UploadedFile::fake()->create('perjanjian.pdf', 200, 'application/pdf'),
        ])->assertRedirect(route('dokumen.index'))->assertSessionHas('success');

        $dokumen = Dokumen::firstWhere('nama_dokumen', 'Perjanjian PKL 2026');
        $this->assertNotNull($dokumen);
        $this->assertSame(Perusahaan::class, $dokumen->dokumentable_type);
        $this->assertSame($perusahaan->id, $dokumen->dokumentable_id);
        $this->assertSame('pdf', $dokumen->tipe_file);
        $this->assertSame($staff->id, $dokumen->uploaded_by);
        Storage::disk('local')->assertExists($dokumen->file_path);

        $this->assertDatabaseHas('log_aktivitas', [
            'aksi' => LogAksi::Created->value,
            'model_type' => Dokumen::class,
            'model_id' => $dokumen->id,
            'user_id' => $staff->id,
        ]);
    }

    public function test_store_can_attach_to_mou(): void
    {
        Storage::fake('local');
        $admin = User::factory()->admin()->create();
        $mou = Mou::factory()->create();

        $this->actingAs($admin)->post(route('dokumen.store'), [
            'nama_dokumen' => 'Lampiran MoU',
            'jenis' => 'mou',
            'objek_id' => $mou->id,
            'file' => UploadedFile::fake()->create('lampiran.docx', 50),
        ])->assertRedirect(route('dokumen.index'));

        $this->assertDatabaseHas('dokumen', [
            'nama_dokumen' => 'Lampiran MoU',
            'dokumentable_type' => Mou::class,
            'dokumentable_id' => $mou->id,
        ]);
    }

    public function test_unduh_streams_stored_file(): void
    {
        Storage::fake('local');
        $admin = User::factory()->admin()->create();
        Storage::disk('local')->put('dokumen/contoh.pdf', 'isi-berkas');
        $dokumen = Dokumen::factory()->create([
            'nama_dokumen' => 'Contoh Dokumen',
            'file_path' => 'dokumen/contoh.pdf',
            'tipe_file' => 'pdf',
        ]);

        $this->actingAs($admin)->get(route('dokumen.unduh', $dokumen))
            ->assertOk()
            ->assertDownload('contoh-dokumen.pdf');
    }

    public function test_unduh_missing_file_redirects_back_with_error(): void
    {
        Storage::fake('local');
        $admin = User::factory()->admin()->create();
        $dokumen = Dokumen::factory()->create(['file_path' => 'dokumen/hilang.pdf']);

        $this->actingAs($admin)->from(route('dokumen.index'))
            ->get(route('dokumen.unduh', $dokumen))
            ->assertRedirect(route('dokumen.index'))
            ->assertSessionHas('error');
    }

    public function test_destroy_removes_record_and_file_and_logs_activity(): void
    {
        Storage::fake('local');
        $admin = User::factory()->admin()->create();
        Storage::disk('local')->put('dokumen/hapus.pdf', 'x');
        $dokumen = Dokumen::factory()->create(['file_path' => 'dokumen/hapus.pdf']);

        $this->actingAs($admin)->delete(route('dokumen.destroy', $dokumen))
            ->assertRedirect(route('dokumen.index'));

        $this->assertDatabaseMissing('dokumen', ['id' => $dokumen->id]);
        Storage::disk('local')->assertMissing('dokumen/hapus.pdf');
        $this->assertSame(1, LogAktivitas::where('aksi', LogAksi::Deleted)->where('model_id', $dokumen->id)->count());
    }
}
