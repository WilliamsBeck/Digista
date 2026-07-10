<?php

namespace App\Http\Requests\Admin;

use App\Models\AnswerOption;
use Illuminate\Foundation\Http\FormRequest;

class UpdateAnswerOptionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'competencies'           => ['required', 'array', 'min:1'],
            'competencies.*'         => ['required', 'integer', 'exists:competencies,id'],
            'weights'                => ['required', 'array', 'min:1'],
            'weights.*'              => ['required', 'numeric', 'min:0'],
            'option_label'           => ['required', 'string', 'in:' . implode(',', AnswerOption::LABELS)],
            'option_text'            => ['nullable', 'string'],
            'media_type'             => ['required', 'string', 'in:none,image,video'],
            'media_file'             => ['nullable', 'file', 'mimetypes:image/jpeg,image/png,image/gif,video/mp4,video/quicktime,video/x-msvideo,video/webm', 'max:51200'],
            'media_url'              => ['nullable', 'url', 'max:500'],
            'media_duration_seconds' => ['nullable', 'integer', 'min:0', 'max:300'],
        ];
    }

    public function messages(): array
    {
        return [
            'weights.*.min'              => 'Bobot minimal 0.',
            'media_duration_seconds.max' => 'Durasi video tidak boleh lebih dari 5 menit (300 detik).',
        ];
    }
}
