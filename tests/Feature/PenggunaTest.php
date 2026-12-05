<?php

namespace Tests\Feature;

use App\Enums\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PenggunaTest extends TestCase
{
    use RefreshDatabase;

    // ─── Access Control ────────────────────────────────────────────────────

    public function test_tamu_tidak_bisa_akses_halaman_pengguna(): void
    {
        $this->get(route('pengguna.index'))->assertRedirect(route('login'));
    }

    public function test_staff_tidak_bisa_akses_halaman_pengguna(): void
    {
        $staff = User::factory()->staff()->create();

        $this->actingAs($staff)->get(route('pengguna.index'))->assertForbidden();
    }

    public function test_industri_tidak_bisa_akses_halaman_pengguna(): void
    {
        $industri = User::factory()->industri()->create();

        $this->actingAs($industri)->get(route('pengguna.index'))->assertForbidden();
    }

    // ─── Index ─────────────────────────────────────────────────────────────

    public function test_admin_bisa_melihat_daftar_pengguna(): void
    {
        $admin = User::factory()->admin()->create();
        User::factory()->staff()->count(3)->create();

        $this->actingAs($admin)
            ->get(route('pengguna.index'))
            ->assertOk()
            ->assertViewIs('pengguna.index')
            ->assertViewHas('pengguna');
    }

    public function test_admin_bisa_mencari_pengguna(): void
    {
        $admin = User::factory()->admin()->create();
        $target = User::factory()->staff()->create(['name' => 'Budi Santoso']);
        User::factory()->staff()->create(['name' => 'Ani Rahayu']);

        $this->actingAs($admin)
            ->get(route('pengguna.index', ['search' => 'Budi']))
            ->assertOk()
            ->assertSee('Budi Santoso')
            ->assertDontSee('Ani Rahayu');
    }

    // ─── Create ────────────────────────────────────────────────────────────

    public function test_admin_bisa_membuka_form_tambah_pengguna(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->get(route('pengguna.create'))
            ->assertOk()
            ->assertViewIs('pengguna.create');
    }

    // ─── Store ─────────────────────────────────────────────────────────────

    public function test_admin_bisa_menambah_pengguna_staff(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->post(route('pengguna.store'), [
                'name' => 'Staff Baru',
                'email' => 'staff@contoh.com',
                'password' => 'Password1!',
                'password_confirmation' => 'Password1!',
                'role' => Role::Staff->value,
            ])
            ->assertRedirect(route('pengguna.index'))
            ->assertSessionHas('success');

        $this->assertDatabaseHas('users', [
            'email' => 'staff@contoh.com',
            'role' => Role::Staff->value,
        ]);
    }

    public function test_store_gagal_jika_email_sudah_ada(): void
    {
        $admin = User::factory()->admin()->create();
        User::factory()->create(['email' => 'duplikat@contoh.com']);

        $this->actingAs($admin)
            ->post(route('pengguna.store'), [
                'name' => 'Pengguna Lain',
                'email' => 'duplikat@contoh.com',
                'password' => 'Password1!',
                'password_confirmation' => 'Password1!',
                'role' => Role::Staff->value,
            ])
            ->assertSessionHasErrors('email');
    }

    // ─── Edit ──────────────────────────────────────────────────────────────

    public function test_admin_bisa_membuka_form_ubah_pengguna(): void
    {
        $admin = User::factory()->admin()->create();
        $target = User::factory()->staff()->create();

        $this->actingAs($admin)
            ->get(route('pengguna.edit', $target))
            ->assertOk()
            ->assertViewIs('pengguna.edit')
            ->assertViewHas('pengguna', $target);
    }

    // ─── Update ────────────────────────────────────────────────────────────

    public function test_admin_bisa_memperbarui_pengguna(): void
    {
        $admin = User::factory()->admin()->create();
        $target = User::factory()->staff()->create();

        $this->actingAs($admin)
            ->patch(route('pengguna.update', $target), [
                'name' => 'Nama Baru',
                'email' => $target->email,
                'role' => Role::Staff->value,
            ])
            ->assertRedirect(route('pengguna.index'))
            ->assertSessionHas('success');

        $this->assertDatabaseHas('users', ['id' => $target->id, 'name' => 'Nama Baru']);
    }

    public function test_password_tidak_berubah_jika_kosong_saat_update(): void
    {
        $admin = User::factory()->admin()->create();
        $target = User::factory()->staff()->create();
        $hashLama = $target->password;

        $this->actingAs($admin)
            ->patch(route('pengguna.update', $target), [
                'name' => $target->name,
                'email' => $target->email,
                'role' => Role::Staff->value,
            ]);

        $this->assertEquals($hashLama, $target->fresh()->password);
    }

    // ─── Destroy ───────────────────────────────────────────────────────────

    public function test_admin_bisa_menghapus_pengguna_lain(): void
    {
        $admin = User::factory()->admin()->create();
        $target = User::factory()->staff()->create();

        $this->actingAs($admin)
            ->delete(route('pengguna.destroy', $target))
            ->assertRedirect(route('pengguna.index'))
            ->assertSessionHas('success');

        $this->assertDatabaseMissing('users', ['id' => $target->id]);
    }

    public function test_admin_tidak_bisa_menghapus_diri_sendiri(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->delete(route('pengguna.destroy', $admin))
            ->assertRedirect()
            ->assertSessionHas('error');

        $this->assertDatabaseHas('users', ['id' => $admin->id]);
    }
}
