<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreFeedbackRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'solution_id' => ['required', 'integer', 'exists:solutions,id'],
            'is_helpful' => ['required', 'boolean'],
            'note' => ['nullable', 'string', 'max:500'],
        ];
    }

    public function messages(): array
    {
        return [
            'solution_id.required' => 'Panduan tidak ditemukan.',
            'is_helpful.required' => 'Pilih salah satu penilaian terlebih dahulu.',
        ];
    }
}
