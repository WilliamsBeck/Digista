<?php

namespace App\Http\Requests\Admin;

use App\Models\Question;
use Illuminate\Foundation\Http\FormRequest;

class UpdateQuestionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'assestment_id'          => ['nullable', 'integer', 'exists:assestments,id'],
            'competency_id'          => ['nullable', 'integer', 'exists:competencies,id'],
            'question_text'          => ['nullable', 'string'],
            'media_type'             => ['required', 'string', 'in:' . implode(',', Question::MEDIA_TYPES)],
            'media_file'             => ['nullable', 'file', 'mimes:jpeg,png,jpg,gif,mp4,mov,avi,webm', 'max:51200'],
            'media_url'              => ['nullable', 'url', 'max:500'],
            'media_duration_seconds' => ['nullable', 'integer', 'min:0', 'max:300'],
        ];
    }

    public function messages(): array
    {
        return [
            'media_duration_seconds.max' => 'Durasi video tidak boleh lebih dari 5 menit (300 detik).',
        ];
    }
}
