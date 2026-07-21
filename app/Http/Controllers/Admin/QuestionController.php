<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreQuestionRequest;
use App\Http\Requests\Admin\UpdateQuestionRequest;
use App\Models\Assessment;
use App\Models\Competency;
use App\Models\Question;

class QuestionController extends Controller
{
    public function index()
    {
        $filter = request('filter', 'all'); // 'all' | 'active' | 'inactive'

        $query = Question::with(['competency'])
            ->withCount('answerOptions')
            ->orderBy('order_number');

        if ($filter === 'active') {
            $query->where('is_active', true);
        } elseif ($filter === 'inactive') {
            $query->where('is_active', false);
        }

        $questions    = $query->paginate(20)->withQueryString();
        $countAll      = Question::count();
        $countActive   = Question::where('is_active', true)->count();
        $countInactive = Question::where('is_active', false)->count();

        return view('admin.questions.index', compact(
            'questions', 'filter', 'countAll', 'countActive', 'countInactive'
        ));
    }

    private function defaultAssessmentId(): int
    {
        return Assessment::firstOrCreate(
            ['id' => 1],
            ['title' => 'Asesmen Kompetensi Digital Digista', 'duration_minutes' => 60, 'is_active' => true]
        )->id;
    }

    public function create()
    {
        $competencies = Competency::orderBy('code')->get(['id', 'code', 'name']);
        $mediaTypes   = Question::MEDIA_TYPES;

        return view('admin.questions.create', compact('competencies', 'mediaTypes'));
    }

    public function store(StoreQuestionRequest $request)
    {
        $data = $request->validated();
        $data['assessment_id'] = $this->defaultAssessmentId();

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

        // Auto-assign order_number: lanjutkan dari soal terakhir dalam assessment
        $maxOrder = Question::where('assessment_id', $data['assessment_id'])->max('order_number') ?? 0;
        $data['order_number'] = $maxOrder + 1;

        $question = Question::create($data);

        return redirect()
            ->route('admin.questions.show', $question)
            ->with('success', 'Soal berhasil ditambahkan. Tambahkan 4 pilihan jawaban (A/B/C/D).');
    }

    public function show(Question $question)
    {
        $question->load(['assessment', 'competency', 'answerOptions.competencies']);

        return view('admin.questions.show', compact('question'));
    }

    public function edit(Question $question)
    {
        $question->load('answerOptions.competencies');
        $competencies = Competency::orderBy('code')->get(['id', 'code', 'name']);
        $mediaTypes   = Question::MEDIA_TYPES;

        return view('admin.questions.edit', compact('question', 'competencies', 'mediaTypes'));
    }

    public function update(UpdateQuestionRequest $request, Question $question)
    {
        $data = $request->validated();
        unset($data['assessment_id']); // jangan biarkan diubah lewat form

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



    /**
     * Toggle status aktif/nonaktif soal (dipanggil via PATCH/fetch).
     */
    public function toggleActive(Question $question)
    {
        $question->update(['is_active' => ! $question->is_active]);

        $status = $question->is_active ? 'diaktifkan' : 'dinonaktifkan';

        if (request()->expectsJson()) {
            return response()->json([
                'is_active' => $question->is_active,
                'message'   => "Soal berhasil {$status}.",
            ]);
        }

        return back()->with('success', "Soal berhasil {$status}.");
    }

    // Reorder soal dalam satu assessment via drag-and-drop (dipanggil via fetch/axios)
    public function reorder(Assessment $assessment)
    {
        $orderedIds = request()->validate([
            'order'   => ['required', 'array'],
            'order.*' => ['integer', 'exists:questions,id'],
        ])['order'];

        foreach ($orderedIds as $index => $id) {
            Question::where('id', $id)
                ->where('assessment_id', $assessment->id)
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
            'file' => ['required', 'file', 'mimes:xlsx,xls,csv', 'max:10240'],
        ]);

        try {
            \Maatwebsite\Excel\Facades\Excel::import(new \App\Imports\QuestionsImport($this->defaultAssessmentId()), $request->file('file'));
            return back()->with('success', 'Soal berhasil diimpor.');
        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::error('Question Import Error: ' . $e->getMessage());
            return back()->with('error', 'Terjadi kesalahan internal saat mengimpor soal. Periksa log sistem.');
        }
    }

    public function destroy(Question $question)
    {
        try {
            // Hapus jawaban siswa terkait soal ini agar tidak terjadi constraint violation
            \App\Models\StudentAnswer::where('question_id', $question->id)->delete();

            // Hapus soal (otomatis akan menghapus answer_options yang terkait karena cascade di database)
            $question->delete();

            return redirect()->route('admin.questions.index')->with('success', 'Soal berhasil dihapus permanen.');
        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::error('Question Delete Error: ' . $e->getMessage());
            return redirect()->route('admin.questions.index')->with('error', 'Terjadi kesalahan internal saat menghapus soal.');
        }
    }
}