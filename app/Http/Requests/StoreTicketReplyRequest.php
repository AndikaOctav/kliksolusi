<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreTicketReplyRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isVolunteer() ?? false;
    }

    public function rules(): array
    {
        return [
            'message' => ['required', 'string', 'min:10', 'max:5000'],
            'attachment' => ['nullable', 'image', 'mimes:png,jpg,jpeg', 'max:5120'],
            'attachment_caption' => ['nullable', 'string', 'max:200'],
        ];
    }

    public function messages(): array
    {
        return [
            'message.required' => 'Tuliskan langkah jawaban terlebih dahulu sebelum mengirim.',
            'message.min' => 'Jawaban minimal 10 karakter agar jelas bagi pengguna.',
        ];
    }
}
