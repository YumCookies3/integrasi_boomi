<?php

namespace App\Rules;

use App\Services\JsonDatabaseService;
use Closure;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Translation\PotentiallyTranslatedString;

class UniqueJsonUserEmail implements ValidationRule
{
    public function __construct(
        public JsonDatabaseService $database,
        public ?int $ignoreUserId = null,
    ) {}

    /**
     * Run the validation rule.
     *
     * @param  Closure(string, ?string=): PotentiallyTranslatedString  $fail
     */
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if (! is_string($value) || $value === '') {
            return;
        }

        if ($this->database->emailExists($value, $this->ignoreUserId)) {
            $fail('The :attribute has already been taken.');
        }
    }
}
