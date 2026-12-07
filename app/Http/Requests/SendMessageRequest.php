<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

/** Memulai chat dari iklan (listingId) atau membalas percakapan (conversationId). */
class SendMessageRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'message' => trim((string) $this->input('message')),
            'offer' => $this->input('offer') === '' ? null : $this->input('offer'),
        ]);
    }

    public function rules(): array
    {
        return [
            'message' => ['required', 'string', 'max:1000'],
            'offer' => ['nullable', 'numeric', 'min:100000', 'max:99999999999'],
            'conversationId' => ['nullable', 'integer'],
            'listingId' => ['nullable', 'integer', 'required_without:conversationId'],
        ];
    }

    public function messages(): array
    {
        return [
            'message.required' => 'Pesan wajib diisi (maksimal 1000 karakter).',
            'message.max' => 'Pesan wajib diisi (maksimal 1000 karakter).',
            'offer.numeric' => 'Tawaran harga tidak valid.',
            'offer.min' => 'Tawaran harga minimal Rp 100.000.',
            'offer.max' => 'Tawaran harga tidak valid.',
            'listingId.required_without' => 'Iklan atau percakapan tidak ditentukan.',
        ];
    }
}
