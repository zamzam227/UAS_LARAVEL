<?php

namespace App\Http\Requests;

use App\Models\Listing;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreListingRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isSeller() ?? false;
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'title' => trim((string) $this->input('title')),
            'city' => trim((string) $this->input('city')),
            'desc' => trim((string) $this->input('desc')),
        ]);
    }

    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:60'],
            'type' => ['required', Rule::in(['motor', 'mobil'])],
            'year' => ['required', 'integer', 'min:1990', 'max:' . (now()->year + 1)],
            'price' => ['required', 'numeric', 'min:500000', 'max:999999999999'],
            'city' => ['required', 'string', 'max:40'],
            'desc' => ['required', 'string', 'max:500'],
            'images' => ['required', 'array', 'min:1', 'max:' . Listing::MAX_IMAGES],
            'images.*' => ['file', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ];
    }

    public function messages(): array
    {
        return [
            'title.required' => 'Judul wajib diisi.',
            'title.max' => 'Judul maksimal 60 karakter.',
            'type.in' => 'Jenis harus motor atau mobil.',
            'year.required' => 'Tahun wajib diisi.',
            'year.min' => 'Tahun minimal 1990.',
            'year.max' => 'Tahun tidak boleh melebihi ' . (now()->year + 1) . '.',
            'price.required' => 'Harga wajib diisi.',
            'price.min' => 'Harga minimal Rp 500.000.',
            'city.required' => 'Kota wajib diisi.',
            'desc.required' => 'Deskripsi wajib diisi.',
            'desc.max' => 'Deskripsi maksimal 500 karakter.',
            'images.required' => 'Unggah 1 sampai ' . Listing::MAX_IMAGES . ' foto.',
            'images.min' => 'Unggah 1 sampai ' . Listing::MAX_IMAGES . ' foto.',
            'images.max' => 'Unggah 1 sampai ' . Listing::MAX_IMAGES . ' foto.',
            'images.*.mimes' => 'Format foto harus JPG, PNG, atau WEBP.',
            'images.*.max' => 'Ukuran foto maksimal 5 MB.',
            'images.*.file' => 'Gagal mengunggah salah satu foto.',
            'images.*.uploaded' => 'Gagal mengunggah salah satu foto.',
        ];
    }
}
