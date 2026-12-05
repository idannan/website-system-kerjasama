<?php

namespace App\Http\Controllers;

use App\Models\Berita;
use Illuminate\View\View;

class BeritaPublikController extends Controller
{
    /**
     * Tampilkan halaman berita publik.
     */
    public function index(): View
    {
        $beritas = Berita::published()
            ->latest('published_at')
            ->get();

        return view('berita', [
            'beritas' => $beritas,
        ]);
    }

    /**
     * Tampilkan halaman detail satu berita.
     */
    public function show(Berita $berita): View
    {
        if (! $berita->is_published) {
            $user = auth()->user();
            if (! $user || (! $user->isAdmin() && ! $user->isStaff())) {
                abort(404);
            }
        }

        $beritaTerkait = Berita::published()
            ->where('id', '!=', $berita->id)
            ->latest('published_at')
            ->limit(4)
            ->get();

        return view('berita-detail', [
            'berita' => $berita,
            'beritaTerkait' => $beritaTerkait,
        ]);
    }
}
