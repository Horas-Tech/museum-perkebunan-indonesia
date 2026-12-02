<?php

namespace App\Http\Requests\Admin;

class UpdateNewsRequest extends StoreNewsRequest
{
    protected function prepareForValidation(): void
    {
        $this->normalizeNewsPayload();
    }

    public function rules(): array
    {
        return array_replace(parent::rules(), [
            'image_1' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'delete_image_ids' => 'nullable|array',
            'delete_image_ids.*' => 'integer',
        ]);
    }
}
