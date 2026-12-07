<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ContactRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:100'],
            'message' => ['required', 'string', 'max:5000'],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Lengkapi nama, email, dan pesan.',
            'email.required' => 'Lengkapi nama, email, dan pesan.',
            'email.email' => 'Lengkapi nama, email, dan pesan.',
            'message.required' => 'Lengkapi nama, email, dan pesan.',
        ];
    }
}
