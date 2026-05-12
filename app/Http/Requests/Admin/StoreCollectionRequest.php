<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class StoreCollectionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check();
    }

    public function rules(): array
    {
        return [
            'name' => 'required|string|max:255',
            'category_id' => 'nullable|exists:collection_categories,id',
            'description' => 'required|string',
            'image' => 'required|image|mimes:jpg,jpeg,png,webp|max:1024',
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Nama koleksi wajib diisi.',
            'description.required' => 'Deskripsi koleksi wajib diisi.',
            'image.required' => 'Gambar koleksi wajib diunggah.',
            'image.max' => 'Ukuran gambar maksimal 1MB.',
        ];
    }
}
