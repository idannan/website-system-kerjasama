<?php

namespace App\Http\Controllers;

use App\Enums\PerusahaanStatus;
use App\Enums\ProgramJenis;
use App\Enums\ProgramStatus;
use App\Enums\RekrutmenStatus;
use App\Models\Perusahaan;
use App\Models\ProgramKerjasama;
use App\Models\Rekrutmen;
use Illuminate\Support\Collection;
use Illuminate\View\View;

class MitraController extends Controller
{
    public function index(): View
    {
        /** @var Collection<int, array<string, mixed>> $mitras */
        $mitras = Perusahaan::with('mous.programs')
            ->get()
            ->map(function (Perusahaan $perusahaan) {
                $tahunMoU = $perusahaan->mous->min('tanggal_mulai');

                return [
                    'id' => $perusahaan->id,
                    'nama' => $perusahaan->nama_perusahaan,
                    'inisial' => $this->inisialDariNama($perusahaan->nama_perusahaan),
                    'bidang' => $perusahaan->bidang_usaha,
                    'kota' => $perusahaan->kota,
                    'logo' => $perusahaan->logo,
                    'aktif' => $perusahaan->status === PerusahaanStatus::Aktif,
                    'tipe' => $this->labelJenisProgram($perusahaan),
                    'tahun' => $tahunMoU ? (int) $tahunMoU->year : $perusahaan->created_at->year,
                ];
            })
            ->sortBy([['aktif', 'desc'], ['nama', 'asc']])
            ->values();

        /** @var Collection<string, int> $kategori */
        $kategori = $mitras->countBy(fn (array $mitra) => $mitra['bidang'])->sortDesc();

        $statistik = [
            'mitra_aktif' => $mitras->where('aktif', true)->count(),
            'mitra_terdahulu' => $mitras->where('aktif', false)->count(),
            'program' => ProgramKerjasama::where('status', ProgramStatus::Ongoing)->count(),
            'lowongan' => Rekrutmen::where('status', RekrutmenStatus::Open)->count(),
        ];

        return view('mitra', [
            'mitras' => $mitras,
            'kategori' => $kategori,
            'statistik' => $statistik,
            'inisialJaringan' => $mitras->filter(fn (array $mitra) => $mitra['aktif'])
                ->take(8)
                ->pluck('inisial')
                ->values(),
        ]);
    }

    /**
     * Halaman detail publik untuk satu perusahaan mitra.
     */
    public function show(Perusahaan $perusahaan): View
    {
        $perusahaan->load([
            'mous' => fn ($query) => $query->orderByDesc('tanggal_mulai'),
            'mous.programs',
            'rekrutmen',
        ]);

        $tahunMoU = $perusahaan->mous->min('tanggal_mulai');

        $lowongan = $perusahaan->rekrutmen
            ->where('status', RekrutmenStatus::Open)
            ->sortBy('batas_pendaftaran')
            ->values();

        return view('mitra-detail', [
            'perusahaan' => $perusahaan,
            'inisial' => $this->inisialDariNama($perusahaan->nama_perusahaan),
            'tipe' => $this->labelJenisProgram($perusahaan),
            'tahun' => $tahunMoU ? (int) $tahunMoU->year : $perusahaan->created_at->year,
            'lowongan' => $lowongan,
        ]);
    }

    /**
     * Ambil label bentuk kerja sama dari jenis program pada seluruh MoU mitra.
     *
     * @return array<int, string>
     */
    private function labelJenisProgram(Perusahaan $perusahaan): array
    {
        return $perusahaan->mous->pluck('programs')
            ->flatten()
            ->pluck('jenis')
            ->map(fn ($jenis) => $jenis instanceof ProgramJenis ? $jenis->value : (string) $jenis)
            ->unique()
            ->filter(fn (string $jenis) => $jenis !== ProgramJenis::Lainnya->value)
            ->map(fn (string $jenis) => ProgramJenis::tryFrom($jenis)?->label() ?? ucfirst($jenis))
            ->values()
            ->all();
    }

    /**
     * Inisial dari dua kata pertama nama perusahaan tanpa awalan PT/CV.
     */
    private function inisialDariNama(string $nama): string
    {
        return collect(explode(' ', preg_replace('/^(PT|CV)\s+/i', '', $nama)))
            ->take(2)
            ->map(fn (string $kata) => mb_strtoupper(mb_substr($kata, 0, 1)))
            ->implode('');
    }
}
