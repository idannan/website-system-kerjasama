<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\View\View;

class KontakController extends Controller
{
    public function index(): View
    {
        return view('kontak');
    }

    public function kirim(Request $request): RedirectResponse
    {
        // Kolom jebakan bot: kalau terisi, pura-pura sukses tanpa memproses.
        if ($request->filled('website')) {
            return back()->with('sukses', 'Pesan Anda sudah terkirim. Tim BKK akan menghubungi lewat email.');
        }

        $data = $request->validate([
            'nama'      => ['required', 'string', 'max:100'],
            'instansi'  => ['nullable', 'string', 'max:150'],
            'email'     => ['required', 'email:rfc', 'max:150'],
            'telepon'   => ['nullable', 'string', 'max:30'],
            'keperluan' => ['required', 'in:Kerja sama / MoU,Rekrutmen siswa dan lulusan,Praktik kerja industri (PKL),Informasi lainnya'],
            'pesan'     => ['required', 'string', 'min:10', 'max:3000'],
        ], [
            'nama.required'      => 'Nama wajib diisi.',
            'email.required'     => 'Email wajib diisi.',
            'email.email'        => 'Format email belum benar.',
            'keperluan.required' => 'Pilih keperluan Anda.',
            'keperluan.in'       => 'Pilih keperluan dari daftar yang tersedia.',
            'pesan.required'     => 'Pesan wajib diisi.',
            'pesan.min'          => 'Pesan minimal 10 karakter.',
            'pesan.max'          => 'Pesan maksimal 3000 karakter.',
        ]);

        $isi = "Nama      : {$data['nama']}\n"
             . 'Instansi  : ' . ($data['instansi'] ?? '-') . "\n"
             . "Email     : {$data['email']}\n"
             . 'Telepon   : ' . ($data['telepon'] ?? '-') . "\n"
             . "Keperluan : {$data['keperluan']}\n\n"
             . $data['pesan'];

        try {
            // Atur MAIL_* di .env dan tujuan di config/mail.php atau .env (KONTAK_TUJUAN).
            Mail::raw($isi, function ($m) use ($data) {
                $m->to(env('KONTAK_TUJUAN', config('mail.from.address')))
                  ->replyTo($data['email'], $data['nama'])
                  ->subject('[Kontak BKK] ' . $data['keperluan'] . ' — ' . $data['nama']);
            });
        } catch (\Throwable $e) {
            Log::error('Gagal mengirim pesan kontak', ['error' => $e->getMessage()]);

            return back()->withInput()->withErrors([
                'pesan' => 'Pesan belum terkirim. Coba lagi sebentar, atau hubungi BKK lewat telepon.',
            ]);
        }

        return redirect()->route('kontak')->with('sukses', 'Pesan Anda sudah terkirim. Tim BKK akan menghubungi lewat email.');
    }
}