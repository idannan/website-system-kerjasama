<?php

namespace App\Http\Controllers;

use App\Enums\TestimoniStatus;
use App\Http\Requests\StoreTestimoniPublikRequest;
use App\Models\Perusahaan;
use App\Models\Testimoni;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class TestimoniPublikController extends Controller
{
    /**
     * Tampilkan halaman publik testimoni kerja sama.
     */
    public function index(): View
    {
        $testimonis = Testimoni::where('status', TestimoniStatus::Approved)
            ->latest()
            ->get();

        $utama = $testimonis->firstWhere('is_highlight', true) ?? $testimonis->first();

        // Kategori dinamis
        $kategori = $testimonis->pluck('kategori')->unique()->values();

        // Statistik
        $mitraCount = Perusahaan::count();
        $statistik = [
            ['angka' => $mitraCount > 0 ? $mitraCount : 85, 'suffix' => '+', 'label' => 'Mitra industri aktif'],
            ['angka' => 420, 'suffix' => '', 'label' => 'Siswa prakerin per tahun'],
            ['angka' => 92, 'suffix' => '%', 'label' => 'Mitra yang memperpanjang kerja sama'],
        ];

        return view('testimoni', [
            'testimonis' => $testimonis,
            'utama' => $utama,
            'kategori' => $kategori,
            'statistik' => $statistik,
        ]);
    }

    /**
     * Simpan testimoni baru dari pengunjung publik (status: pending).
     */
    public function store(StoreTestimoniPublikRequest $request): RedirectResponse
    {
        Testimoni::create([
            ...$request->validated(),
            'status' => TestimoniStatus::Pending,
            'is_highlight' => false,
        ]);

        return redirect()->route('testimoni')
            ->with('success', 'Terima kasih atas ulasan Anda! Testimoni telah kami terima dan akan diverifikasi oleh tim admin sebelum ditampilkan.');
    }
}
