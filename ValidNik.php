<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

class ValidNik implements ValidationRule
{
    public function validate(
        string $attribute,
        mixed $value,
        Closure $fail
    ): void {
        if (!preg_match('/^[0-9]{16}$/', $value)) {
            $fail('NIK harus terdiri dari tepat 16 angka.');
        }
    }
}