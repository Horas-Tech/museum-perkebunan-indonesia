<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class StoreNewsRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check();
    }

    public function rules(): array
    {
        return [
            'title' => 'required|string|max:255',
            'author' => 'required|string|max:255',
            'quote' => 'nullable|string',
            'content' => 'required|string',
            'image_1' => 'required|image|mimes:jpg,jpeg,png,webp|max:2048',
            'image_2' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'image_3' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'tags' => 'nullable|string',
            'subsections' => 'nullable|array|max:2',
            'subsections.*.title' => 'required_with:subsections|string|max:255',
            'subsections.*.content' => 'required_with:subsections|string',
        ];
    }

    public function messages(): array
    {
        return [
            'title.required' => 'Judul berita wajib diisi.',
            'author.required' => 'Nama penulis wajib diisi.',
            'content.required' => 'Konten berita wajib diisi.',
            'image_1.required' => 'Gambar utama wajib diunggah.',
            'image_1.max' => 'Ukuran gambar utama maksimal 2MB.',
        ];
    }
}
