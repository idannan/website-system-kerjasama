<?php

namespace App\Http\Controllers;

use App\Enums\LogAksi;
use App\Enums\Role;
use App\Http\Requests\StoreUserRequest;
use App\Http\Requests\UpdateUserRequest;
use App\Models\LogAktivitas;
use App\Models\Perusahaan;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PenggunaController extends Controller
{
    /**
     * Daftar pengguna dengan pencarian dan filter role.
     */
    public function index(Request $request): View
    {
        $query = User::query()->with('perusahaan');

        if ($search = $request->string('search')->toString()) {
            $query->where(function ($q) use ($search): void {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%");
            });
        }

        if ($role = $request->string('role')->toString()) {
            $query->where('role', $role);
        }

        $pengguna = $query->latest()->paginate(15)->withQueryString();

        $stats = [
            'total' => User::count(),
            'admin' => User::where('role', Role::Admin)->count(),
            'staff' => User::where('role', Role::Staff)->count(),
            'industri' => User::where('role', Role::Industri)->count(),
        ];

        return view('pengguna.index', [
            'pengguna' => $pengguna,
            'stats' => $stats,
            'search' => $search,
            'role' => $role,
            'roles' => Role::cases(),
        ]);
    }

    /**
     * Tampilkan form tambah pengguna baru.
     */
    public function create(): View
    {
        $perusahaans = Perusahaan::query()->orderBy('nama_perusahaan')->get(['id', 'nama_perusahaan']);

        return view('pengguna.create', [
            'perusahaans' => $perusahaans,
            'roles' => Role::cases(),
        ]);
    }

    /**
     * Simpan pengguna baru ke database.
     */
    public function store(StoreUserRequest $request): RedirectResponse
    {
        $data = $request->validated();

        if ($data['role'] !== Role::Industri->value) {
            $data['perusahaan_id'] = null;
        }

        $user = User::create($data);

        $this->catat($request, LogAksi::Created, $user, dataBaru: [
            'name' => $user->name,
            'email' => $user->email,
            'role' => $user->role->value,
        ]);

        return redirect()->route('pengguna.index')
            ->with('success', "Pengguna {$user->name} berhasil ditambahkan.");
    }

    /**
     * Tampilkan form ubah pengguna.
     */
    public function edit(User $pengguna): View
    {
        $perusahaans = Perusahaan::query()->orderBy('nama_perusahaan')->get(['id', 'nama_perusahaan']);

        return view('pengguna.edit', [
            'pengguna' => $pengguna,
            'perusahaans' => $perusahaans,
            'roles' => Role::cases(),
        ]);
    }

    /**
     * Perbarui data pengguna.
     */
    public function update(UpdateUserRequest $request, User $pengguna): RedirectResponse
    {
        $data = $request->validated();

        if ($data['role'] !== Role::Industri->value) {
            $data['perusahaan_id'] = null;
        }

        // Jangan update password jika tidak diisi
        if (empty($data['password'])) {
            unset($data['password']);
        }

        $dataLama = [
            'name' => $pengguna->name,
            'email' => $pengguna->email,
            'role' => $pengguna->role->value,
        ];

        $pengguna->update($data);

        $this->catat($request, LogAksi::Updated, $pengguna, dataLama: $dataLama, dataBaru: [
            'name' => $pengguna->name,
            'email' => $pengguna->email,
            'role' => $pengguna->role->value,
        ]);

        return redirect()->route('pengguna.index')
            ->with('success', "Data pengguna {$pengguna->name} berhasil diperbarui.");
    }

    /**
     * Hapus pengguna dari database.
     */
    public function destroy(Request $request, User $pengguna): RedirectResponse
    {
        if ($pengguna->id === $request->user()->id) {
            return back()->with('error', 'Anda tidak dapat menghapus akun sendiri.');
        }

        $nama = $pengguna->name;

        $this->catat($request, LogAksi::Deleted, $pengguna, dataLama: [
            'name' => $pengguna->name,
            'email' => $pengguna->email,
            'role' => $pengguna->role->value,
        ]);

        $pengguna->delete();

        return redirect()->route('pengguna.index')
            ->with('success', "Pengguna {$nama} berhasil dihapus.");
    }

    /**
     * Catat aktivitas ke audit trail.
     *
     * @param  array<string, mixed>|null  $dataLama
     * @param  array<string, mixed>|null  $dataBaru
     */
    private function catat(Request $request, LogAksi $aksi, User $pengguna, ?array $dataLama = null, ?array $dataBaru = null): void
    {
        LogAktivitas::create([
            'user_id' => $request->user()->id,
            'aksi' => $aksi,
            'model_type' => User::class,
            'model_id' => $pengguna->id,
            'data_lama' => $dataLama,
            'data_baru' => $dataBaru,
            'ip_address' => $request->ip(),
        ]);
    }
}
