<?php

namespace Database\Seeders;

use App\Enums\BeritaKategori;
use App\Models\Berita;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class BeritaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $beritas = [
            [
                'judul' => 'SMK Kosgoro dan PT Nusantara Otomotif tandatangani perpanjangan MoU tiga tahun',
                'kategori' => BeritaKategori::KerjaSama,
                'published_at' => '2026-09-24 09:00:00',
                'ringkas' => 'Perpanjangan MoU mencakup penempatan prakerin, guru tamu dari industri, dan penyusunan ulang materi praktik kendaraan ringan.',
                'penulis' => 'Humas Sekolah',
                'menit_baca' => 4,
                'poin' => ['Penempatan prakerin siswa', 'Guru tamu dari industri', 'Materi praktik kendaraan ringan disusun ulang'],
            ],
            [
                'judul' => 'Sebanyak 96 siswa kelas XI berangkat prakerin ke 38 perusahaan mitra',
                'kategori' => BeritaKategori::Prakerin,
                'published_at' => '2026-09-15 08:30:00',
                'ringkas' => 'Pelepasan dilakukan di lapangan upacara. Setiap siswa dibekali jurnal harian dan didampingi satu guru pembimbing.',
                'penulis' => 'Tim Prakerin',
                'menit_baca' => 3,
                'poin' => ['Pelepasan di lapangan upacara', 'Dibekali jurnal harian', 'Didampingi guru pembimbing'],
            ],
            [
                'judul' => 'Rekrutmen langsung: enam perusahaan buka lowongan untuk lulusan angkatan 2026',
                'kategori' => BeritaKategori::Rekrutmen,
                'published_at' => '2026-09-08 10:00:00',
                'ringkas' => 'Bursa kerja khusus berlangsung sehari penuh. Lulusan dapat mengikuti wawancara dan tes praktik di tempat.',
                'penulis' => 'BKK Sekolah',
                'menit_baca' => 3,
                'poin' => ['Bursa kerja khusus', 'Wawancara langsung di tempat', 'Tes praktik teknis'],
            ],
            [
                'judul' => 'Guru tamu dari industri elektronik ajarkan perbaikan papan sirkuit di bengkel',
                'kategori' => BeritaKategori::KelasIndustri,
                'published_at' => '2026-08-27 13:00:00',
                'ringkas' => 'Praktik dua hari ini memakai alat dan standar kerja yang sama dengan lini produksi perusahaan.',
                'penulis' => 'Humas Sekolah',
                'menit_baca' => 5,
                'poin' => ['Praktik dua hari', 'Standar lini produksi industri', 'Alat industri mutakhir'],
            ],
            [
                'judul' => 'Kunjungan industri ke pabrik komponen logam, siswa belajar alur kontrol kualitas',
                'kategori' => BeritaKategori::Prakerin,
                'published_at' => '2026-08-12 11:15:00',
                'ringkas' => 'Rombongan kelas X melihat langsung proses pemotongan, pengelasan, hingga pemeriksaan akhir produk.',
                'penulis' => 'Tim Prakerin',
                'menit_baca' => 4,
                'poin' => ['Melihat alur pemotongan & las', 'Pemeriksaan akhir mutu produk', 'Pengenalan K3 industri'],
            ],
            [
                'judul' => 'Tiga mitra baru bergabung, program kerja sama kini mencakup bidang kuliner',
                'kategori' => BeritaKategori::KerjaSama,
                'published_at' => '2026-07-30 14:00:00',
                'ringkas' => 'Penambahan mitra membuka tempat prakerin baru dan peluang kelas industri untuk jurusan tata boga.',
                'penulis' => 'Humas Sekolah',
                'menit_baca' => 3,
                'poin' => ['Tiga mitra hotel & resto', 'Tempat prakerin tata boga baru', 'Kurikulum berbasis industri kuliner'],
            ],
        ];

        foreach ($beritas as $item) {
            Berita::firstOrCreate(
                ['slug' => Str::slug($item['judul'])],
                [
                    'judul' => $item['judul'],
                    'kategori' => $item['kategori'],
                    'ringkas' => $item['ringkas'],
                    'isi' => $item['ringkas'],
                    'penulis' => $item['penulis'],
                    'menit_baca' => $item['menit_baca'],
                    'poin' => $item['poin'],
                    'is_published' => true,
                    'published_at' => $item['published_at'],
                ]
            );
        }
    }
}
