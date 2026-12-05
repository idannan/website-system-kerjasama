<?php

use App\Enums\MouStatus;
use App\Enums\RekrutmenStatus;
use App\Http\Controllers\BeritaController;
use App\Http\Controllers\BeritaPublikController;
use App\Http\Controllers\DokumenController;
use App\Http\Controllers\KontakController;
use App\Http\Controllers\MitraController;
use App\Http\Controllers\MouController;
use App\Http\Controllers\PenggunaController;
use App\Http\Controllers\PerusahaanController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ProgramKerjasamaController;
use App\Http\Controllers\RekrutmenController;
use App\Http\Controllers\TemplateDokumenController;
use App\Http\Controllers\TestimoniAdminController;
use App\Http\Controllers\TestimoniPublikController;
use App\Models\Mou;
use App\Models\Perusahaan;
use App\Models\ProgramKerjasama;
use App\Models\Rekrutmen;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
})->name('beranda');

Route::get('/testimoni', [TestimoniPublikController::class, 'index'])->name('testimoni');
Route::post('/testimoni', [TestimoniPublikController::class, 'store'])
    ->middleware('throttle:5,1')
    ->name('testimoni.store');
Route::get('/berita', [BeritaPublikController::class, 'index'])->name('berita');
Route::get('/berita/{berita:slug}', [BeritaPublikController::class, 'show'])->name('berita.detail');
Route::view('/layanan', 'layanan')->name('layanan');
Route::get('/mitra', [MitraController::class, 'index'])->name('mitra');
Route::get('/mitra/{perusahaan}', [MitraController::class, 'show'])->name('mitra.show');
Route::get('/template', [TemplateDokumenController::class, 'index'])->name('template.index');
Route::get('/template/{template}/unduh', [TemplateDokumenController::class, 'unduh'])->name('template.unduh');
Route::get('/kontak', [KontakController::class, 'index'])->name('kontak');
Route::post('/kontak', [KontakController::class, 'kirim'])
    ->middleware('throttle:5,1')
    ->name('kontak.kirim');
Route::get('/dashboard', function () {
    $user = Auth::user();
    $isPengelola = $user->isAdmin() || $user->isStaff();

    $totalMitra = $isPengelola ? Perusahaan::count() : 0;

    $stats = $isPengelola ? [
        ['label' => 'Perusahaan Mitra', 'value' => $totalMitra, 'icon' => 'fa-solid fa-building', 'color' => 'bg-primary/10 text-primary'],
        ['label' => 'MoU Aktif', 'value' => Mou::where('status', MouStatus::Active)->count(), 'icon' => 'fa-solid fa-file-signature', 'color' => 'bg-emerald-100 text-emerald-600'],
        ['label' => 'Program Kerjasama', 'value' => ProgramKerjasama::count(), 'icon' => 'fa-solid fa-gears', 'color' => 'bg-accent/15 text-accent-dark'],
        ['label' => 'Rekrutmen Terbuka', 'value' => Rekrutmen::where('status', RekrutmenStatus::Open)->count(), 'icon' => 'fa-solid fa-briefcase', 'color' => 'bg-indigo-100 text-indigo-600'],
    ] : [];

    $mitraTerbaru = $isPengelola
        ? Perusahaan::withCount('mous')->latest()->limit(6)->get()
        : collect();

    return view('dashboard', [
        'stats' => $stats,
        'totalMitra' => $totalMitra,
        'mitraTerbaru' => $mitraTerbaru,
    ]);
})->middleware(['auth'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::resource('pengguna', PenggunaController::class)->except(['show']);
});

Route::middleware(['auth', 'role:admin,staff'])->group(function () {
    Route::patch('perusahaan/{perusahaan}/status', [PerusahaanController::class, 'updateStatus'])
        ->name('perusahaan.status');
    Route::resource('perusahaan', PerusahaanController::class);

    Route::get('dokumen', [DokumenController::class, 'index'])->name('dokumen.index');
    Route::post('dokumen', [DokumenController::class, 'store'])->name('dokumen.store');
    Route::get('dokumen/{dokumen}/unduh', [DokumenController::class, 'unduh'])->name('dokumen.unduh');
    Route::delete('dokumen/{dokumen}', [DokumenController::class, 'destroy'])->name('dokumen.destroy');
    Route::get('template-dokumen', [TemplateDokumenController::class, 'kelola'])->name('template.kelola');

    Route::patch('mou/{mou}/status', [MouController::class, 'updateStatus'])->name('mou.status');
    Route::resource('mou', MouController::class)->except(['index', 'show']);
    Route::resource('mou.program', ProgramKerjasamaController::class)
        ->shallow()
        ->except(['index', 'show']);

    Route::get('kelola-testimoni', [TestimoniAdminController::class, 'index'])->name('testimoni.kelola');
    Route::patch('kelola-testimoni/{testimoni}/approve', [TestimoniAdminController::class, 'approve'])->name('testimoni.approve');
    Route::patch('kelola-testimoni/{testimoni}/reject', [TestimoniAdminController::class, 'reject'])->name('testimoni.reject');
    Route::patch('kelola-testimoni/{testimoni}/highlight', [TestimoniAdminController::class, 'highlight'])->name('testimoni.highlight');
    Route::delete('kelola-testimoni/{testimoni}', [TestimoniAdminController::class, 'destroy'])->name('testimoni.destroy');

    Route::resource('kelola-berita', BeritaController::class)->parameters(['kelola-berita' => 'berita'])->names('berita')->except(['show']);
});

Route::middleware(['auth', 'role:admin,staff,industri'])->group(function () {
    Route::get('mou', [MouController::class, 'index'])->name('mou.index');
    Route::get('mou/{mou}', [MouController::class, 'show'])->name('mou.show');

    Route::patch('rekrutmen/{rekrutmen}/status', [RekrutmenController::class, 'updateStatus'])->name('rekrutmen.status');
    Route::resource('rekrutmen', RekrutmenController::class)->parameters(['rekrutmen' => 'rekrutmen']);
});

require __DIR__.'/auth.php';
