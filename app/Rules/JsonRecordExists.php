<?php

namespace App\Rules;

use App\Enums\JsonTable;
use App\Services\JsonDatabaseService;
use Closure;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Translation\PotentiallyTranslatedString;

class JsonRecordExists implements ValidationRule
{
    public function __construct(
        public JsonTable $table,
        public JsonDatabaseService $database,
    ) {}

    /**
     * Run the validation rule.
     *
     * @param  Closure(string, ?string=): PotentiallyTranslatedString  $fail
     */
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if (filter_var($value, FILTER_VALIDATE_INT) === false) {
            return;
        }

        if (! $this->database->exists($this->table, (int) $value)) {
            $fail("The selected :attribute does not exist in {$this->table->value}.");
        }
    }
}
