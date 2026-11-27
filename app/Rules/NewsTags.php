<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Support\Str;

class NewsTags implements ValidationRule
{
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        $names = array_filter(array_map('trim', explode(',', $value)), fn ($name) => $name !== '');
        $hasUsableTag = false;
        foreach ($names as $name) {
            $slug = Str::slug($name);
            if (mb_strlen($name) > 255 || strlen($slug) > 255) {
                $fail('Panjang setiap tag berita maksimal 255 karakter.');
                return;
            }
            $hasUsableTag = $hasUsableTag || $slug !== '';
        }

        if (!$hasUsableTag) {
            $fail('Tambahkan minimal satu tag berita yang dapat digunakan.');
        }
    }
}
