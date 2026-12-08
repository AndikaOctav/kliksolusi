<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreTicketRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'nama' => ['required', 'string', 'max:100'],
            'kategori' => ['required', 'integer', 'exists:categories,id'],
            'judul' => ['required', 'string', 'max:200'],
            'detail' => ['required', 'string', 'min:10', 'max:4000'],
            'kontak' => ['nullable', 'string', 'max:120'],
            'device' => ['nullable', 'string', 'max:100'],
            'screenshot' => ['nullable', 'image', 'mimes:png,jpg,jpeg', 'max:5120'],
        ];
    }

    public function messages(): array
    {
        return [
            'nama.required' => 'Nama panggilan wajib diisi.',
            'kategori.required' => 'Kategori masalah wajib dipilih.',
            'judul.required' => 'Judul kendala wajib diisi.',
            'detail.required' => 'Detail masalah wajib diisi.',
            'detail.min' => 'Ceritakan detail kendala minimal 10 karakter.',
            'screenshot.max' => 'Ukuran gambar maksimal 5 MB.',
        ];
    }
}
