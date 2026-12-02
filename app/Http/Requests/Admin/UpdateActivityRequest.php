<?php

namespace App\Http\Requests\Admin;

class UpdateActivityRequest extends StoreActivityRequest
{
    public function rules(): array
    {
        return array_replace(parent::rules(), [
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);
    }
}
