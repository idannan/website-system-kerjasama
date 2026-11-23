<?php

namespace App\Http\Controllers;

use App\Enums\MouStatus;
use App\Http\Requests\StoreMouRequest;
use App\Http\Requests\UpdateMouRequest;
use App\Models\Mou;
use App\Models\Perusahaan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class MouController extends Controller
{
    /**
     * Daftar MoU dengan filter & statistik.
     */
    public function index(Request $request): View
    {
        $user = $request->user();
        $isIndustri = $user->isIndustri();

        $query = Mou::query()
            ->with(['perusahaan', 'pembuat'])
            ->withCount('programs');

        if ($isIndustri) {
            $query->where('perusahaan_id', $user->perusahaan_id ?? 0);
        }

        if ($search = $request->string('search')->toString()) {
            $query->where(function ($q) use ($search): void {
                $q->where('nomor_mou', 'like', "%{$search}%")
                    ->orWhere('judul', 'like', "%{$search}%")
                    ->orWhereHas('perusahaan', fn ($q) => $q->where('nama_perusahaan', 'like', "%{$search}%"));
            });
        }

        if ($status = $request->string('status')->toString()) {
            $query->where('status', $status);
        }

        $perusahaanId = null;
        if (! $isIndustri && ($perusahaanId = $request->integer('perusahaan_id'))) {
            $query->where('perusahaan_id', $perusahaanId);
        }

        $mous = $query->latest()->paginate(10)->withQueryString();

        $statsQuery = Mou::query();
        if ($isIndustri) {
            $statsQuery->where('perusahaan_id', $user->perusahaan_id ?? 0);
        }

        $stats = [
            'total' => (clone $statsQuery)->count(),
            'active' => (clone $statsQuery)->where('status', MouStatus::Active)->count(),
            'draft' => (clone $statsQuery)->where('status', MouStatus::Draft)->count(),
            'expired' => (clone $statsQuery)->where('status', MouStatus::Expired)->count(),
        ];

        $perusahaans = $isIndustri
            ? collect()
            : Perusahaan::orderBy('nama_perusahaan')->get(['id', 'nama_perusahaan']);

        return view('mou.index', [
            'mous' => $mous,
            'stats' => $stats,
            'perusahaans' => $perusahaans,
            'search' => $search,
            'status' => $status,
            'perusahaan_id' => $perusahaanId ?: '',
            'statuses' => MouStatus::cases(),
            'isIndustri' => $isIndustri,
        ]);
    }

    /**
     * Form buat MoU baru.
     */
    public function create(): View
    {
        $perusahaans = Perusahaan::orderBy('nama_perusahaan')->get(['id', 'nama_perusahaan']);

        return view('mou.create', [
            'perusahaans' => $perusahaans,
            'statuses' => MouStatus::cases(),
        ]);
    }

    /**
     * Simpan MoU baru.
     */
    public function store(StoreMouRequest $request): RedirectResponse
    {
        $mou = Mou::create([
            ...$request->validated(),
            'created_by' => $request->user()->id,
        ]);

        return redirect()->route('mou.show', $mou)
            ->with('success', 'MoU berhasil ditambahkan.');
    }

    /**
     * Detail MoU beserta daftar program kerjasama.
     */
    public function show(Request $request, Mou $mou): View
    {
        $user = $request->user();
        $isIndustri = $user->isIndustri();

        if ($isIndustri && $mou->perusahaan_id !== $user->perusahaan_id) {
            abort(403, 'Anda tidak memiliki akses ke MoU ini.');
        }

        $mou->load(['perusahaan', 'pembuat', 'penyetuju', 'programs']);

        return view('mou.show', [
            'mou' => $mou,
            'isIndustri' => $isIndustri,
        ]);
    }

    /**
     * Form edit MoU.
     */
    public function edit(Mou $mou): View
    {
        $perusahaans = Perusahaan::orderBy('nama_perusahaan')->get(['id', 'nama_perusahaan']);

        return view('mou.edit', [
            'mou' => $mou,
            'perusahaans' => $perusahaans,
            'statuses' => MouStatus::cases(),
        ]);
    }

    /**
     * Update MoU.
     */
    public function update(UpdateMouRequest $request, Mou $mou): RedirectResponse
    {
        $mou->update($request->validated());

        return redirect()->route('mou.show', $mou)
            ->with('success', 'MoU berhasil diperbarui.');
    }

    /**
     * Hapus MoU.
     */
    public function destroy(Mou $mou): RedirectResponse
    {
        if ($mou->programs()->exists()) {
            return back()->with('error', 'MoU tidak dapat dihapus karena masih memiliki program kerjasama. Hapus semua program terlebih dahulu.');
        }

        $mou->delete();

        return redirect()->route('mou.index')
            ->with('success', 'MoU berhasil dihapus.');
    }

    /**
     * Perbarui status MoU.
     */
    public function updateStatus(Request $request, Mou $mou): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', Rule::enum(MouStatus::class)],
        ]);

        $data = ['status' => $validated['status']];

        if ($validated['status'] === MouStatus::Active->value && ! $mou->approved_at) {
            $data['approved_at'] = now();
            $data['approved_by'] = $request->user()->id;
        }

        $mou->update($data);

        return back()->with('success', 'Status MoU berhasil diperbarui.');
    }
}
