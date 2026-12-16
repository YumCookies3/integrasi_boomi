<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Translation\PotentiallyTranslatedString;

class StringOrStringList implements ValidationRule
{
    /**
     * Run the validation rule.
     *
     * @param  Closure(string, ?string=): PotentiallyTranslatedString  $fail
     */
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if (is_string($value) && trim($value) !== '') {
            return;
        }

        if (is_array($value) && $value !== []) {
            foreach ($value as $item) {
                if (! is_string($item) || trim($item) === '') {
                    $fail('The :attribute field must be a string or a non-empty list of strings.');

                    return;
                }
            }

            return;
        }

        $fail('The :attribute field must be a string or a non-empty list of strings.');
    }
}
