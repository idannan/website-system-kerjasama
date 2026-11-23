<?php

namespace Database\Seeders;

use App\Enums\TestimoniStatus;
use App\Models\Testimoni;
use Illuminate\Database\Seeder;

class TestimoniSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $testimonis = [
            [
                'nama' => 'Rudi Hartono',
                'jabatan' => 'HRD Manager',
                'perusahaan' => 'PT Nusantara Otomotif',
                'kategori' => 'Rekrutmen',
                'bidang' => 'Teknik Kendaraan Ringan',
                'isi' => 'Lulusan SMK Kosgoro yang kami rekrut siap kerja sejak minggu pertama. Dasar teknis dan disiplinnya terlihat jelas.',
                'rating' => 5,
                'status' => TestimoniStatus::Approved,
                'is_highlight' => true,
            ],
            [
                'nama' => 'Sinta Maharani',
                'jabatan' => 'Supervisor Produksi',
                'perusahaan' => 'CV Karya Logam Mandiri',
                'kategori' => 'Prakerin',
                'bidang' => 'Teknik Pengelasan',
                'isi' => 'Siswa prakerin datang tepat waktu, mau bertanya, dan cepat belajar mesin baru. Kami senang membimbing mereka.',
                'rating' => 5,
                'status' => TestimoniStatus::Approved,
                'is_highlight' => false,
            ],
            [
                'nama' => 'Andi Prasetyo',
                'jabatan' => 'Direktur',
                'perusahaan' => 'PT Digital Kreasi Indonesia',
                'kategori' => 'Kelas Industri',
                'bidang' => 'Pengembangan Perangkat Lunak',
                'isi' => 'Kurikulum kelas industri disusun bersama tim kami, jadi materi yang diajarkan sesuai kebutuhan di lapangan.',
                'rating' => 5,
                'status' => TestimoniStatus::Approved,
                'is_highlight' => false,
            ],
            [
                'nama' => 'Maya Lestari',
                'jabatan' => 'Kepala Cabang',
                'perusahaan' => 'Bengkel Sentosa Motor',
                'kategori' => 'Prakerin',
                'bidang' => 'Teknik Kendaraan Ringan',
                'isi' => 'Komunikasi dengan guru pembimbing lancar. Setiap masalah selama prakerin langsung ditindaklanjuti.',
                'rating' => 5,
                'status' => TestimoniStatus::Approved,
                'is_highlight' => false,
            ],
            [
                'nama' => 'Hendra Wijaya',
                'jabatan' => 'Talent Acquisition',
                'perusahaan' => 'PT Jaya Elektronik',
                'kategori' => 'Rekrutmen',
                'bidang' => 'Teknik Elektronika',
                'isi' => 'Proses rekrutmen di sekolah tertata rapi. Kami bisa bertemu banyak kandidat dalam satu hari.',
                'rating' => 5,
                'status' => TestimoniStatus::Approved,
                'is_highlight' => false,
            ],
            [
                'nama' => 'Dewi Anggraini',
                'jabatan' => 'Manajer Operasional',
                'perusahaan' => 'PT Boga Sejahtera',
                'kategori' => 'Kelas Industri',
                'bidang' => 'Kuliner & Tata Boga',
                'isi' => 'Kunjungan industri dan guru tamu dari tim kami berjalan baik. Siswa antusias dan sopan.',
                'rating' => 5,
                'status' => TestimoniStatus::Approved,
                'is_highlight' => false,
            ],
        ];

        foreach ($testimonis as $data) {
            Testimoni::firstOrCreate(
                ['nama' => $data['nama'], 'perusahaan' => $data['perusahaan']],
                $data
            );
        }
    }
}
