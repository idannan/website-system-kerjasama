<?php

namespace App\Http\Controllers;

use App\Enums\RekrutmenJenis;
use App\Enums\RekrutmenStatus;
use App\Http\Requests\StoreRekrutmenRequest;
use App\Http\Requests\UpdateRekrutmenRequest;
use App\Models\Perusahaan;
use App\Models\ProgramKerjasama;
use App\Models\Rekrutmen;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class RekrutmenController extends Controller
{
    /**
     * Tampilkan daftar lowongan rekrutmen.
     */
    public function index(Request $request): View
    {
        $user = $request->user();
        $isIndustri = $user->isIndustri();

        $query = Rekrutmen::query()
            ->with(['perusahaan', 'program']);

        if ($isIndustri) {
            $query->where('perusahaan_id', $user->perusahaan_id ?? 0);
        }

        if ($search = $request->string('search')->toString()) {
            $query->where(function ($q) use ($search): void {
                $q->where('judul_lowongan', 'like', "%{$search}%")
                    ->orWhere('lokasi_kerja', 'like', "%{$search}%")
                    ->orWhereHas('perusahaan', fn ($sub) => $sub->where('nama_perusahaan', 'like', "%{$search}%"));
            });
        }

        if ($status = $request->string('status')->toString()) {
            $query->where('status', $status);
        }

        if ($jenisKerja = $request->string('jenis_kerja')->toString()) {
            $query->where('jenis_kerja', $jenisKerja);
        }

        $perusahaanId = null;
        if (! $isIndustri && ($perusahaanId = $request->integer('perusahaan_id'))) {
            $query->where('perusahaan_id', $perusahaanId);
        }

        $rekrutmens = $query->latest('batas_pendaftaran')->paginate(10)->withQueryString();

        $statsQuery = Rekrutmen::query();
        if ($isIndustri) {
            $statsQuery->where('perusahaan_id', $user->perusahaan_id ?? 0);
        }

        $stats = [
            'total' => (clone $statsQuery)->count(),
            'open' => (clone $statsQuery)->where('status', RekrutmenStatus::Open)->count(),
            'closed' => (clone $statsQuery)->where('status', RekrutmenStatus::Closed)->count(),
            'filled' => (clone $statsQuery)->where('status', RekrutmenStatus::Filled)->count(),
        ];

        $perusahaans = $isIndustri
            ? collect()
            : Perusahaan::orderBy('nama_perusahaan')->get(['id', 'nama_perusahaan']);

        return view('rekrutmen.index', [
            'rekrutmens' => $rekrutmens,
            'stats' => $stats,
            'perusahaans' => $perusahaans,
            'search' => $search,
            'status' => $status,
            'jenis_kerja' => $jenisKerja,
            'perusahaan_id' => $perusahaanId ?: '',
            'statuses' => RekrutmenStatus::cases(),
            'jenisList' => RekrutmenJenis::cases(),
            'isIndustri' => $isIndustri,
        ]);
    }

    /**
     * Tampilkan form pembuatan lowongan baru.
     */
    public function create(Request $request): View
    {
        $user = $request->user();
        $isIndustri = $user->isIndustri();

        $perusahaans = $isIndustri
            ? Perusahaan::where('id', $user->perusahaan_id)->get(['id', 'nama_perusahaan'])
            : Perusahaan::orderBy('nama_perusahaan')->get(['id', 'nama_perusahaan']);

        $programsQuery = ProgramKerjasama::query()->with('mou.perusahaan');
        if ($isIndustri) {
            $programsQuery->whereHas('mou', fn ($q) => $q->where('perusahaan_id', $user->perusahaan_id));
        }
        $programs = $programsQuery->orderBy('nama_program')->get(['id', 'nama_program', 'mou_id']);

        return view('rekrutmen.create', [
            'perusahaans' => $perusahaans,
            'programs' => $programs,
            'statuses' => RekrutmenStatus::cases(),
            'jenisList' => RekrutmenJenis::cases(),
            'isIndustri' => $isIndustri,
            'defaultPerusahaanId' => $isIndustri ? $user->perusahaan_id : null,
        ]);
    }

    /**
     * Simpan lowongan baru ke database.
     */
    public function store(StoreRekrutmenRequest $request): RedirectResponse
    {
        $user = $request->user();
        $data = $request->validated();

        if ($user->isIndustri()) {
            $data['perusahaan_id'] = $user->perusahaan_id;
        }

        $rekrutmen = Rekrutmen::create($data);

        return redirect()->route('rekrutmen.show', $rekrutmen)
            ->with('success', 'Lowongan rekrutmen berhasil ditambahkan.');
    }

    /**
     * Tampilkan detail lowongan.
     */
    public function show(Request $request, Rekrutmen $rekrutmen): View
    {
        $user = $request->user();
        $isIndustri = $user->isIndustri();

        if ($isIndustri && $rekrutmen->perusahaan_id !== $user->perusahaan_id) {
            abort(403, 'Anda tidak memiliki akses ke lowongan ini.');
        }

        $rekrutmen->load(['perusahaan', 'program.mou']);

        return view('rekrutmen.show', [
            'rekrutmen' => $rekrutmen,
            'isIndustri' => $isIndustri,
        ]);
    }

    /**
     * Tampilkan form edit lowongan.
     */
    public function edit(Request $request, Rekrutmen $rekrutmen): View
    {
        $user = $request->user();
        $isIndustri = $user->isIndustri();

        if ($isIndustri && $rekrutmen->perusahaan_id !== $user->perusahaan_id) {
            abort(403, 'Anda tidak memiliki akses ke lowongan ini.');
        }

        $perusahaans = $isIndustri
            ? Perusahaan::where('id', $user->perusahaan_id)->get(['id', 'nama_perusahaan'])
            : Perusahaan::orderBy('nama_perusahaan')->get(['id', 'nama_perusahaan']);

        $programsQuery = ProgramKerjasama::query()->with('mou.perusahaan');
        if ($isIndustri) {
            $programsQuery->whereHas('mou', fn ($q) => $q->where('perusahaan_id', $user->perusahaan_id));
        }
        $programs = $programsQuery->orderBy('nama_program')->get(['id', 'nama_program', 'mou_id']);

        return view('rekrutmen.edit', [
            'rekrutmen' => $rekrutmen,
            'perusahaans' => $perusahaans,
            'programs' => $programs,
            'statuses' => RekrutmenStatus::cases(),
            'jenisList' => RekrutmenJenis::cases(),
            'isIndustri' => $isIndustri,
            'defaultPerusahaanId' => $isIndustri ? $user->perusahaan_id : $rekrutmen->perusahaan_id,
        ]);
    }

    /**
     * Perbarui lowongan di database.
     */
    public function update(UpdateRekrutmenRequest $request, Rekrutmen $rekrutmen): RedirectResponse
    {
        $user = $request->user();

        if ($user->isIndustri() && $rekrutmen->perusahaan_id !== $user->perusahaan_id) {
            abort(403, 'Anda tidak memiliki akses ke lowongan ini.');
        }

        $data = $request->validated();
        if ($user->isIndustri()) {
            $data['perusahaan_id'] = $user->perusahaan_id;
        }

        $rekrutmen->update($data);

        return redirect()->route('rekrutmen.show', $rekrutmen)
            ->with('success', 'Lowongan rekrutmen berhasil diperbarui.');
    }

    /**
     * Hapus lowongan dari database.
     */
    public function destroy(Request $request, Rekrutmen $rekrutmen): RedirectResponse
    {
        $user = $request->user();

        if ($user->isIndustri() && $rekrutmen->perusahaan_id !== $user->perusahaan_id) {
            abort(403, 'Anda tidak memiliki akses ke lowongan ini.');
        }

        $rekrutmen->delete();

        return redirect()->route('rekrutmen.index')
            ->with('success', 'Lowongan rekrutmen berhasil dihapus.');
    }

    /**
     * Perbarui status lowongan secara cepat.
     */
    public function updateStatus(Request $request, Rekrutmen $rekrutmen): RedirectResponse
    {
        $user = $request->user();

        if ($user->isIndustri() && $rekrutmen->perusahaan_id !== $user->perusahaan_id) {
            abort(403, 'Anda tidak memiliki akses ke lowongan ini.');
        }

        $validated = $request->validate([
            'status' => ['required', Rule::enum(RekrutmenStatus::class)],
        ]);

        $rekrutmen->update(['status' => $validated['status']]);

        return back()->with('success', 'Status lowongan berhasil diperbarui.');
    }
}
