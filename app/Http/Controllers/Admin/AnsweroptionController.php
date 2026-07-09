<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreAnswerOptionRequest;
use App\Http\Requests\Admin\UpdateAnswerOptionRequest;
use App\Models\AnswerOption;
use App\Models\Competency;
use App\Models\Question;

class AnswerOptionController extends Controller
{
    // Pilihan jawaban selalu dikelola dalam konteks satu soal
    public function create(Question $question)
    {
        // Validasi: soal belum boleh punya lebih dari 4 pilihan
        $existingLabels = $question->answerOptions()->pluck('option_label')->toArray();
        $availableLabels = array_diff(AnswerOption::LABELS, $existingLabels);

        if (empty($availableLabels)) {
            return back()->with('error', 'Soal ini sudah memiliki 4 pilihan jawaban (A/B/C/D).');
        }

        $competencies = Competency::orderBy('code')->get(['id', 'code', 'name']);

        return view('admin.answer-options.create', compact('question', 'competencies', 'availableLabels'));
    }

    public function store(StoreAnswerOptionRequest $request, Question $question)
    {
        // Cegah duplikat label dalam satu soal
        $alreadyExists = $question->answerOptions()
            ->where('option_label', $request->option_label)
            ->exists();

        if ($alreadyExists) {
            return back()
                ->withInput()
                ->with('error', "Pilihan {$request->option_label} sudah ada untuk soal ini.");
        }

        $data = $request->validated();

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

        $answerOption = $question->answerOptions()->create($data);

        $syncData = [];
        if (isset($data['competencies']) && is_array($data['competencies'])) {
            foreach ($data['competencies'] as $index => $compId) {
                $syncData[$compId] = ['weight' => $data['weights'][$index] ?? 0];
            }
        }
        $answerOption->competencies()->sync($syncData);

        // Redirect kembali ke soal; kalau sudah 4 pilihan, beri notifikasi lengkap
        $count = $question->answerOptions()->count();
        $message = $count === 4
            ? 'Pilihan jawaban lengkap! Soal siap digunakan.'
            : "Pilihan {$request->option_label} ditambahkan. ({$count}/4)";

        return redirect()
            ->route('admin.questions.show', $question)
            ->with('success', $message);
    }

    public function edit(AnswerOption $answerOption)
    {
        $question = $answerOption->question;
        $competencies = Competency::orderBy('code')->get(['id', 'code', 'name']);

        return view('admin.answer-options.edit', compact('question', 'answerOption', 'competencies'));
    }

    public function update(UpdateAnswerOptionRequest $request, AnswerOption $answerOption)
    {
        $question = $answerOption->question;
        $data = $request->validated();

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

        $answerOption->update($data);

        $syncData = [];
        if (isset($data['competencies']) && is_array($data['competencies'])) {
            foreach ($data['competencies'] as $index => $compId) {
                $syncData[$compId] = ['weight' => $data['weights'][$index] ?? 0];
            }
        }
        $answerOption->competencies()->sync($syncData);

        return redirect()
            ->route('admin.questions.show', $question)
            ->with('success', "Pilihan {$answerOption->option_label} berhasil diperbarui.");
    }

    public function destroy(AnswerOption $answerOption)
    {
        $question = $answerOption->question;

        // Cegah hapus jika sudah dipilih oleh siswa
        if ($answerOption->studentAnswers()->exists()) {
            return back()->with('error', 'Pilihan ini tidak bisa dihapus karena sudah dipilih oleh siswa.');
        }

        $label = $answerOption->option_label;
        $answerOption->delete();

        return redirect()
            ->route('admin.questions.show', $question)
            ->with('success', "Pilihan {$label} berhasil dihapus.");
    }
}