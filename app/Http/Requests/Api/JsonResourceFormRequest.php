<?php

namespace App\Http\Requests\Api;

use App\Enums\JsonTable;
use App\Services\JsonDatabaseService;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Validator;

abstract class JsonResourceFormRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Identify the target JSON table for this Form Request.
     */
    abstract protected function table(): JsonTable;

    /**
     * Define the 10-field validation schema for POST requests.
     *
     * @return array<string, list<mixed>>
     */
    abstract protected function schemaRules(JsonDatabaseService $database): array;

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, list<mixed>>
     */
    public function rules(JsonDatabaseService $database): array
    {
        $rules = $this->schemaRules($database);

        if ($this->isMethod('POST')) {
            return $rules;
        }

        $updateRules = [];
        foreach ($rules as $field => $fieldRules) {
            $updateRules[$field] = ['sometimes', ...$fieldRules];
        }

        return $updateRules;
    }

    /**
     * Configure post-rule validation checks.
     *
     * @return list<callable(Validator): void>
     */
    public function after(JsonDatabaseService $database): array
    {
        return [
            function (Validator $validator): void {
                if ($this->isMethod('POST')) {
                    return;
                }

                $providedFields = array_intersect(
                    array_keys($this->all()),
                    $this->table()->fields()
                );

                if ($providedFields === []) {
                    $validator->errors()->add(
                        'payload',
                        'At least one valid schema field must be provided for update.'
                    );
                }
            },
            ...$this->additionalAfterCallbacks($database),
        ];
    }

    /**
     * Return only validated attributes belonging to the 10-field schema.
     *
     * @return array<string, mixed>
     */
    public function validatedSchemaAttributes(): array
    {
        return $this->safe()->only($this->table()->fields());
    }

    /**
     * Hook for subclasses to append cross-field validation callbacks.
     *
     * @return list<callable(Validator): void>
     */
    protected function additionalAfterCallbacks(JsonDatabaseService $database): array
    {
        return [];
    }
}
