<?php

namespace App\Http\Requests\Admin;

use App\Rules\NewsTags;
use Illuminate\Foundation\Http\FormRequest;

class StoreNewsRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check();
    }

    protected function prepareForValidation(): void
    {
        $this->normalizeNewsPayload();

        // Compact uploaded image slots on create so leaving an earlier slot blank
        // or deleting slot 1 still populates image_1 sequentially.
        $uploaded = [];
        foreach ([1, 2, 3] as $pos) {
            if ($this->hasFile("image_{$pos}")) {
                $uploaded[] = $this->file("image_{$pos}");
                $this->files->remove("image_{$pos}");
            }
        }
        foreach ($uploaded as $idx => $file) {
            $this->files->set('image_' . ($idx + 1), $file);
        }
        $this->convertedFiles = null;
    }

    protected function normalizeNewsPayload(): void
    {
        // Support tags submitted as JSON array from tags_array hidden input
        if (!$this->filled('tags') && $this->filled('tags_array')) {
            $decoded = json_decode((string) $this->input('tags_array'), true);
            if (is_array($decoded)) {
                $this->merge(['tags' => implode(',', array_map('trim', array_filter($decoded, 'is_string')))]);
            }
        }

        // Support subsections submitted as subs_titles / subs_contents JSON arrays
        if (!$this->has('subsections') && ($this->filled('subs_titles') || $this->filled('subs_contents'))) {
            $titles = json_decode((string) $this->input('subs_titles', '[]'), true) ?: [];
            $contents = json_decode((string) $this->input('subs_contents', '[]'), true) ?: [];
            $subs = [];
            foreach ($titles as $idx => $title) {
                $t = trim((string) $title);
                $c = trim((string) ($contents[$idx] ?? ''));
                if ($t !== '' || $c !== '') {
                    $subs[] = ['title' => $t, 'content' => $c];
                }
            }
            if (!empty($subs)) {
                $this->merge(['subsections' => $subs]);
            }
        } elseif (is_array($this->input('subsections'))) {
            $subs = array_values(array_filter(
                $this->input('subsections'),
                fn ($sub) => is_array($sub) && (trim((string) ($sub['title'] ?? '')) !== '' || trim((string) ($sub['content'] ?? '')) !== '')
            ));
            $this->merge(['subsections' => $subs ?: null]);
        }

        // Support images[] array fallback by mapping to image_1..image_3
        if ($this->hasFile('images')) {
            $files = array_values((array) $this->file('images'));
            foreach ([1, 2, 3] as $pos) {
                if (!$this->hasFile("image_{$pos}") && isset($files[$pos - 1])) {
                    $this->files->set("image_{$pos}", $files[$pos - 1]);
                }
            }
            $this->convertedFiles = null;
        }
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
            'tags' => ['bail', 'required', 'string', new NewsTags],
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
            'tags.required' => 'Tambahkan minimal satu tag berita.',
            'tags.string' => 'Tag berita harus diisi sebagai teks.',
        ];
    }
}
