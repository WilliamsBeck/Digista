<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreQuestionRequest;
use App\Http\Requests\Admin\UpdateQuestionRequest;
use App\Models\Assestment;
use App\Models\Competency;
use App\Models\Question;

class QuestionController extends Controller
{
    public function index()
    {
        $questions = Question::with(['assestment', 'competency'])
            ->withCount('answerOptions')
            ->orderBy('assestment_id')
            ->orderBy('order_number')
            ->paginate(20);

        $assestments = Assestment::orderBy('title')->get(['id', 'title']);

        return view('admin.questions.index', compact('questions', 'assestments'));
    }

    public function create()
    {
        $assestments  = Assestment::orderBy('title')->get(['id', 'title']);
        $competencies = Competency::orderBy('code')->get(['id', 'code', 'name']);
        $mediaTypes   = Question::MEDIA_TYPES;

        return view('admin.questions.create', compact('assestments', 'competencies', 'mediaTypes'));
    }

    public function store(StoreQuestionRequest $request)
    {
        $data = $request->validated();

        // Auto-assign assessment if not provided
        if (empty($data['assestment_id'])) {
            $data['assestment_id'] = Assestment::first()?->id;
        }

        // Handle media upload
        if ($request->media_type !== 'none') {
            if ($request->hasFile('media_file')) {
                $file = $request->file('media_file');
                $path = $file->store('media', 'public');
                $data['media_url'] = asset('storage/' . $path);
            }
        } else {
            $data['media_url'] = null;
            $data['media_duration_seconds'] = null;
        }

        // Auto-assign order_number: lanjutkan dari soal terakhir dalam assestment
        $maxOrder = Question::where('assestment_id', $data['assestment_id'])->max('order_number') ?? 0;
        $data['order_number'] = $maxOrder + 1;

        $question = Question::create($data);

        return redirect()
            ->route('admin.questions.show', $question)
            ->with('success', 'Soal berhasil ditambahkan. Tambahkan 4 pilihan jawaban (A/B/C/D).');
    }

    public function show(Question $question)
    {
        $question->load(['assestment', 'competency', 'answerOptions.competency']);

        return view('admin.questions.show', compact('question'));
    }

    public function edit(Question $question)
    {
        $question->load('answerOptions.competency');
        $assestments  = Assestment::orderBy('title')->get(['id', 'title']);
        $competencies = Competency::orderBy('code')->get(['id', 'code', 'name']);
        $mediaTypes   = Question::MEDIA_TYPES;

        return view('admin.questions.edit', compact('question', 'assestments', 'competencies', 'mediaTypes'));
    }

    public function update(UpdateQuestionRequest $request, Question $question)
    {
        $data = $request->validated();

        // Auto-assign assessment if not provided
        if (empty($data['assestment_id'])) {
            $data['assestment_id'] = Assestment::first()?->id;
        }

        // Handle media upload
        if ($request->media_type !== 'none') {
            if ($request->hasFile('media_file')) {
                $file = $request->file('media_file');
                $path = $file->store('media', 'public');
                $data['media_url'] = asset('storage/' . $path);
            }
        } else {
            $data['media_url'] = null;
            $data['media_duration_seconds'] = null;
        }

        $question->update($data);

        return redirect()
            ->route('admin.questions.show', $question)
            ->with('success', 'Soal berhasil diperbarui.');
    }

    public function destroy(Question $question)
    {
        // Cegah hapus jika sudah ada jawaban siswa untuk soal ini
        if ($question->studentAnswers()->exists()) {
            return back()->with('error', 'Soal tidak bisa dihapus karena sudah dijawab oleh siswa.');
        }

        $question->delete();

        return redirect()
            ->route('admin.questions.index')
            ->with('success', 'Soal berhasil dihapus.');
    }

    // Reorder soal dalam satu assestment via drag-and-drop (dipanggil via fetch/axios)
    public function reorder(Assestment $assestment)
    {
        $orderedIds = request()->validate([
            'order'   => ['required', 'array'],
            'order.*' => ['integer', 'exists:questions,id'],
        ])['order'];

        foreach ($orderedIds as $index => $id) {
            Question::where('id', $id)
                ->where('assestment_id', $assestment->id)
                ->update(['order_number' => $index + 1]);
        }

        return response()->json(['message' => 'Urutan soal berhasil disimpan.']);
    }

    public function template()
    {
        return \Maatwebsite\Excel\Facades\Excel::download(new \App\Exports\QuestionsTemplateExport, 'template-soal.xlsx');
    }

    public function import(\Illuminate\Http\Request $request)
    {
        $request->validate([
            'assestment_id' => ['required', 'exists:assestments,id'],
            'file'          => ['required', 'file', 'mimes:xlsx,xls,csv', 'max:10240'],
        ]);

        try {
            \Maatwebsite\Excel\Facades\Excel::import(new \App\Imports\QuestionsImport($request->assestment_id), $request->file('file'));
            return back()->with('success', 'Soal berhasil diimpor.');
        } catch (\Exception $e) {
            return back()->with('error', 'Terjadi kesalahan saat impor: ' . $e->getMessage());
        }
    }
}