<?php

namespace App\Http\Requests\Admin;

use App\Models\Competency;
use Illuminate\Foundation\Http\FormRequest;

class StoreCompetencyRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'code' => ['required', 'string', 'in:' . implode(',', Competency::CODES), 'unique:competencies,code'],
            'name' => ['required', 'string', 'max:255'],
        ];
    }

    public function messages(): array
    {
        return [
            'code.required' => 'Kode kompetensi wajib diisi.',
            'code.in'       => 'Kode kompetensi tidak valid. Pilih salah satu: ' . implode(', ', Competency::CODES) . '.',
            'code.unique'   => 'Kode kompetensi sudah digunakan.',
            'name.required' => 'Nama kompetensi wajib diisi.',
            'name.max'      => 'Nama kompetensi maksimal 255 karakter.',
        ];
    }
}
