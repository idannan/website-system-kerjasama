<?php

namespace App\Http\Controllers;

use App\Enums\ProgramJenis;
use App\Enums\ProgramStatus;
use App\Http\Requests\StoreProgramKerjasamaRequest;
use App\Http\Requests\UpdateProgramKerjasamaRequest;
use App\Models\Mou;
use App\Models\ProgramKerjasama;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ProgramKerjasamaController extends Controller
{
    /**
     * Form tambah program kerjasama dalam konteks MoU.
     */
    public function create(Mou $mou): View
    {
        return view('mou.program.create', [
            'mou' => $mou,
            'jenisOptions' => ProgramJenis::cases(),
            'statusOptions' => ProgramStatus::cases(),
        ]);
    }

    /**
     * Simpan program kerjasama baru.
     */
    public function store(StoreProgramKerjasamaRequest $request, Mou $mou): RedirectResponse
    {
        $mou->programs()->create($request->validated());

        return redirect()->route('mou.show', $mou)
            ->with('success', 'Program kerjasama berhasil ditambahkan.');
    }

    /**
     * Form edit program kerjasama.
     */
    public function edit(ProgramKerjasama $program): View
    {
        $program->load('mou');

        return view('mou.program.edit', [
            'program' => $program,
            'mou' => $program->mou,
            'jenisOptions' => ProgramJenis::cases(),
            'statusOptions' => ProgramStatus::cases(),
        ]);
    }

    /**
     * Update program kerjasama.
     */
    public function update(UpdateProgramKerjasamaRequest $request, ProgramKerjasama $program): RedirectResponse
    {
        $program->update($request->validated());

        return redirect()->route('mou.show', $program->mou_id)
            ->with('success', 'Program kerjasama berhasil diperbarui.');
    }

    /**
     * Hapus program kerjasama.
     */
    public function destroy(ProgramKerjasama $program): RedirectResponse
    {
        $mouId = $program->mou_id;
        $program->delete();

        return redirect()->route('mou.show', $mouId)
            ->with('success', 'Program kerjasama berhasil dihapus.');
    }
}
