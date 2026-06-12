<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreCompetencyRequest;
use App\Http\Requests\Admin\UpdateCompetencyRequest;
use App\Models\Competency;

class CompetencyController extends Controller
{
    public function index()
    {
        $competencies = Competency::withCount(['questions', 'answerOptions', 'programWeights'])
            ->orderBy('code')
            ->get();

        return view('admin.competencies.index', compact('competencies'));
    }

    public function create()
    {
        return view('admin.competencies.create');
    }

    public function store(StoreCompetencyRequest $request)
    {
        Competency::create($request->validated());

        return redirect()
            ->route('admin.competencies.index')
            ->with('status', 'Kompetensi berhasil ditambahkan.');
    }

    public function show(Competency $competency)
    {
        $competency->loadCount(['questions', 'answerOptions']);
        $competency->load('programWeights.studyProgram');

        return view('admin.competencies.show', compact('competency'));
    }

    public function edit(Competency $competency)
    {
        return view('admin.competencies.edit', compact('competency'));
    }

    public function update(UpdateCompetencyRequest $request, Competency $competency)
    {
        $competency->update($request->validated());

        return redirect()
            ->route('admin.competencies.index')
            ->with('status', 'Kompetensi berhasil diperbarui.');
    }

    public function destroy(Competency $competency)
    {
        // Cegah hapus jika masih ada soal yang menggunakan kompetensi ini
        if ($competency->questions()->exists()) {
            return back()->with('status', 'Kompetensi tidak bisa dihapus karena masih digunakan oleh soal.');
        }

        $competency->delete();

        return redirect()
            ->route('admin.competencies.index')
            ->with('status', 'Kompetensi berhasil dihapus.');
    }
}