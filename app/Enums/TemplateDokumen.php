<?php

namespace App\Enums;

enum TemplateDokumen: string
{
    case Mou = 'mou-kerjasama';

    case PerjanjianKerjasama = 'perjanjian-kerjasama';

    case SuratPermohonan = 'surat-permohonan-kerjasama';

    case BeritaAcara = 'berita-acara-kegiatan';

    case LaporanPelaksanaan = 'laporan-pelaksanaan';

    /**
     * Label human-readable untuk ditampilkan di UI.
     */
    public function label(): string
    {
        return match ($this) {
            self::Mou => 'Nota Kesepahaman (MoU)',
            self::PerjanjianKerjasama => 'Perjanjian Kerja Sama (PKS)',
            self::SuratPermohonan => 'Surat Permohonan Kerja Sama',
            self::BeritaAcara => 'Berita Acara Kegiatan',
            self::LaporanPelaksanaan => 'Laporan Pelaksanaan Kerja Sama',
        };
    }

    /**
     * Penjelasan singkat kapan template dipakai.
     */
    public function deskripsi(): string
    {
        return match ($this) {
            self::Mou => 'Dasar kesepahaman awal antara sekolah dan perusahaan mitra: tujuan, ruang lingkup, dan jangka waktu.',
            self::PerjanjianKerjasama => 'Perjanjian teknis turunan MoU untuk satu program (PKL, rekrutmen, guru tamu, dll.).',
            self::SuratPermohonan => 'Surat resmi pengajuan kerja sama kepada pimpinan perusahaan.',
            self::BeritaAcara => 'Catatan hasil pertemuan atau kegiatan beserta tindak lanjutnya.',
            self::LaporanPelaksanaan => 'Laporan akhir pelaksanaan program: hasil, kendala, dan rekomendasi.',
        };
    }

    /**
     * Kelas ikon Font Awesome.
     */
    public function ikon(): string
    {
        return match ($this) {
            self::Mou => 'fa-solid fa-file-signature',
            self::PerjanjianKerjasama => 'fa-solid fa-handshake',
            self::SuratPermohonan => 'fa-solid fa-envelope-open-text',
            self::BeritaAcara => 'fa-solid fa-clipboard-check',
            self::LaporanPelaksanaan => 'fa-solid fa-chart-line',
        };
    }

    /**
     * Nama file yang diunduh pengguna.
     */
    public function namaFile(): string
    {
        return 'Template-'.$this->value.'.docx';
    }

    /**
     * Lokasi absolut file template di server.
     */
    public function path(): string
    {
        return resource_path('templates/'.$this->value.'.docx');
    }
}
