<?php

namespace App\Http\Controllers;

use App\Enums\TemplateDokumen;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class TemplateDokumenController extends Controller
{
    /**
     * Halaman publik template dokumen (untuk semua pengunjung, termasuk admin).
     */
    public function index(): View
    {
        return view('template.publik', [
            'templates' => TemplateDokumen::cases(),
        ]);
    }

    /**
     * Halaman template di dashboard (khusus admin/staff).
     */
    public function kelola(): View
    {
        return view('template.index', [
            'templates' => TemplateDokumen::cases(),
        ]);
    }

    /**
     * Unduh file template (.docx).
     */
    public function unduh(TemplateDokumen $template): BinaryFileResponse
    {
        abort_unless(is_file($template->path()), 404, 'File template tidak ditemukan.');

        return response()->download($template->path(), $template->namaFile());
    }
}
