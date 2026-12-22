<?php

namespace App\Http\Requests\Admin;

use App\Models\Researcher;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ResearcherRequest extends FormRequest
{
    protected function prepareForValidation(): void
    {
        foreach (['expertise', 'education'] as $field) {
            $value = $this->input($field);
            if (is_string($value)) {
                $this->merge([$field => $value === '' ? [] : array_values(array_filter(array_map('trim', explode(',', $value))))]);
            }
        }
    }

    public function authorize(): bool
    {
        $researcher = $this->route('researcher');

        return $researcher instanceof Researcher
            ? $this->user()?->can('update', $researcher) ?? false
            : ($this->user()?->can('create', Researcher::class) ?? false);
    }

    public function rules(): array
    {
        $researcher = $this->route('researcher');

        return [
            'study_program_id' => ['nullable', 'integer', 'exists:study_programs,id'],
            'name' => ['required', 'string', 'max:255'],
            'academic_title' => ['nullable', 'string', 'max:100'],
            'position' => ['nullable', 'string', 'max:100'],
            'nidn' => ['nullable', 'string', 'max:30', Rule::unique('researchers', 'nidn')->ignore($researcher)],
            'email' => ['nullable', 'email', 'max:255', Rule::unique('researchers', 'email')->ignore($researcher)],
            'bio' => ['nullable', 'string'],
            'photo' => ['nullable', 'image', 'max:2048'],
            'expertise' => ['nullable', 'array'],
            'expertise.*' => ['string', 'max:100'],
            'education' => ['nullable', 'array'],
            'education.*' => ['string', 'max:255'],
            'is_active' => ['sometimes', 'boolean'],
        ];
    }
}
