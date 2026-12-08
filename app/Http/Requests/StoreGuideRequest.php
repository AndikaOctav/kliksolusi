<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreGuideRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isAdmin() ?? false;
    }

    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'min:8', 'max:200'],
            'category_id' => ['required', 'integer', 'exists:categories,id'],
            'problem_summary' => ['required', 'string', 'min:15', 'max:400'],
            'difficulty' => ['required', 'in:Pemula,Menengah'],
            'estimated_minutes' => ['required', 'integer', 'min:1', 'max:60'],
            'is_featured' => ['nullable', 'boolean'],
            'steps' => ['required', 'array', 'min:1', 'max:10'],
            'steps.*.step_title' => ['required', 'string', 'max:180'],
            'steps.*.instruction' => ['required', 'string', 'min:10', 'max:2000'],
            'steps.*.tip_text' => ['nullable', 'string', 'max:255'],
            'steps.*.illustration_caption' => ['nullable', 'string', 'max:180'],
            'steps.*.icon_key' => ['nullable', 'in:doc,export,folder,download'],
        ];
    }

    public function messages(): array
    {
        return [
            'title.required' => 'Judul panduan wajib diisi.',
            'title.min' => 'Judul panduan minimal 8 karakter.',
            'category_id.required' => 'Kategori wajib dipilih.',
            'problem_summary.required' => 'Ringkasan masalah wajib diisi.',
            'problem_summary.min' => 'Ringkasan masalah minimal 15 karakter.',
            'steps.required' => 'Minimal harus ada 1 langkah panduan.',
            'steps.*.step_title.required' => 'Judul langkah wajib diisi.',
            'steps.*.instruction.required' => 'Instruksi langkah wajib diisi.',
        ];
    }
}
