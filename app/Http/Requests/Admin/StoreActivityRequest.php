<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class StoreActivityRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check();
    }

    protected function prepareForValidation(): void
    {
        $price = $this->input('price');
        if (!is_string($price)) {
            return;
        }

        if (preg_match('/^\d{1,3}(?:\.\d{3})+(?:,\d{1,2})?$/D', $price)) {
            $price = str_replace('.', '', $price);
        }

        $this->merge(['price' => str_replace(',', '.', $price)]);
    }

    public function rules(): array
    {
        return [
            'name' => 'required|string|max:255',
            'type' => 'required|in:permanent,special',
            'start_date' => 'nullable|required_if:type,special|date',
            'end_date' => 'nullable|required_if:type,special|date|after_or_equal:start_date',
            'time' => 'required|string|max:100',
            'price' => 'bail|nullable|numeric|decimal:0,2|min:0|max:9999999999.99',
            'features_json' => 'nullable|string',
            'contact' => 'required|string|max:255',
            'description' => 'required|string',
            'image' => 'required|image|mimes:jpg,jpeg,png,webp|max:2048',
            'status' => 'required|in:active,inactive',
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Nama kegiatan wajib diisi.',
            'description.required' => 'Deskripsi kegiatan wajib diisi.',
            'image.required' => 'Gambar kegiatan wajib diunggah.',
            'end_date.after_or_equal' => 'Tanggal selesai harus setelah tanggal mulai.',
            'price.numeric' => 'Harga harus berupa angka.',
            'price.decimal' => 'Harga boleh memiliki maksimal dua angka desimal.',
            'price.min' => 'Harga tidak boleh kurang dari nol.',
            'price.max' => 'Harga maksimal Rp 9.999.999.999,99.',
        ];
    }
}
