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
            'category' => 'required|string|max:255',
            'description' => 'required|string',
            'dimension' => 'nullable|string|max:255',
            'weight' => 'nullable|numeric|min:0|max:9999999.9',
            'material' => 'nullable|string|max:255',
            'condition' => 'nullable|string|max:255',
            'history' => 'nullable|string',
            'conservation' => 'nullable|string',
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
