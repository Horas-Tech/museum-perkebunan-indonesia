<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class UpdateCollectionRequest extends FormRequest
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
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:1024',
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Nama koleksi wajib diisi.',
            'description.required' => 'Deskripsi koleksi wajib diisi.',
        ];
    }
}
