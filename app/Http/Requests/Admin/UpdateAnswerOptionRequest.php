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
            'competency_id'          => ['required', 'integer', 'exists:competencies,id'],
            'option_label'           => ['required', 'string', 'in:' . implode(',', AnswerOption::LABELS)],
            'option_text'            => ['nullable', 'string'],
            'media_type'             => ['required', 'string', 'in:none,image,video'],
            'media_file'             => ['nullable', 'file', 'mimes:jpeg,png,jpg,gif,mp4,mov,avi,webm', 'max:51200'],
            'media_url'              => ['nullable', 'url', 'max:500'],
            'media_duration_seconds' => ['nullable', 'integer', 'min:0', 'max:300'],
            'weight'                 => ['required', 'numeric', 'min:0', 'max:1'],
        ];
    }

    public function messages(): array
    {
        return [
            'weight.min'                 => 'Bobot minimal 0.',
            'weight.max'                 => 'Bobot maksimal 1.',
            'media_duration_seconds.max' => 'Durasi video tidak boleh lebih dari 5 menit (300 detik).',
        ];
    }
}
