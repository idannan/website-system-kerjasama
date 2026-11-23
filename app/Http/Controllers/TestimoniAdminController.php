<?php

namespace App\Http\Controllers;

use App\Enums\TestimoniStatus;
use App\Models\Testimoni;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TestimoniAdminController extends Controller
{
    /**
     * Tampilkan daftar moderasi testimoni di dashboard admin.
     */
    public function index(Request $request): View
    {
        $query = Testimoni::query();

        if ($search = $request->string('search')->toString()) {
            $query->where(function ($q) use ($search): void {
                $q->where('nama', 'like', "%{$search}%")
                    ->orWhere('perusahaan', 'like', "%{$search}%")
                    ->orWhere('jabatan', 'like', "%{$search}%")
                    ->orWhere('isi', 'like', "%{$search}%");
            });
        }

        if ($status = $request->string('status')->toString()) {
            $query->where('status', $status);
        }

        $testimonis = $query->latest()->paginate(10)->withQueryString();

        $stats = [
            'total' => Testimoni::count(),
            'pending' => Testimoni::where('status', TestimoniStatus::Pending)->count(),
            'approved' => Testimoni::where('status', TestimoniStatus::Approved)->count(),
            'rejected' => Testimoni::where('status', TestimoniStatus::Rejected)->count(),
        ];

        return view('testimoni.admin.index', [
            'testimonis' => $testimonis,
            'stats' => $stats,
            'search' => $search,
            'status' => $status,
            'statuses' => TestimoniStatus::cases(),
        ]);
    }

    /**
     * Setujui testimoni untuk ditampilkan ke publik.
     */
    public function approve(Testimoni $testimoni): RedirectResponse
    {
        $testimoni->update(['status' => TestimoniStatus::Approved]);

        return back()->with('success', "Testimoni dari {$testimoni->nama} berhasil disetujui.");
    }

    /**
     * Tolak testimoni.
     */
    public function reject(Testimoni $testimoni): RedirectResponse
    {
        $testimoni->update([
            'status' => TestimoniStatus::Rejected,
            'is_highlight' => false,
        ]);

        return back()->with('success', "Testimoni dari {$testimoni->nama} telah ditolak.");
    }

    /**
     * Jadikan testimoni sebagai ulasan utama (highlight).
     */
    public function highlight(Testimoni $testimoni): RedirectResponse
    {
        if ($testimoni->is_highlight) {
            $testimoni->update(['is_highlight' => false]);
            $pesan = "Testimoni dari {$testimoni->nama} tidak lagi dijadikan ulasan utama.";
        } else {
            Testimoni::where('is_highlight', true)->update(['is_highlight' => false]);
            $testimoni->update([
                'is_highlight' => true,
                'status' => TestimoniStatus::Approved,
            ]);
            $pesan = "Testimoni dari {$testimoni->nama} berhasil dijadikan ulasan utama.";
        }

        return back()->with('success', $pesan);
    }

    /**
     * Hapus testimoni dari database.
     */
    public function destroy(Testimoni $testimoni): RedirectResponse
    {
        $testimoni->delete();

        return back()->with('success', 'Testimoni berhasil dihapus.');
    }
}
