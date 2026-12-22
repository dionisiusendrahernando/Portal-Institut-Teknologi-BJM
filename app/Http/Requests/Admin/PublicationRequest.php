<?php

namespace App\Http\Requests\Admin;

use App\Models\Publication;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class PublicationRequest extends FormRequest
{
    protected function prepareForValidation(): void
    {
        $keywords = $this->input('keywords');
        if (is_string($keywords)) {
            $this->merge(['keywords' => $keywords === '' ? [] : array_values(array_filter(array_map('trim', explode(',', $keywords))))]);
        }
    }

    public function authorize(): bool
    {
        $publication = $this->route('publication');

        return $publication instanceof Publication
            ? $this->user()?->can('update', $publication) ?? false
            : ($this->user()?->can('create', Publication::class) ?? false);
    }

    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:255'],
            'abstract' => ['required', 'string'],
            'type' => ['required', 'string', 'max:50'],
            'year' => ['required', 'integer', 'min:1900', 'max:'.(now()->year + 1)],
            'study_program_id' => ['required', 'integer', 'exists:study_programs,id'],
            'researchers' => ['required', 'array', 'min:1'],
            'researchers.*' => ['required', 'integer', 'distinct', 'exists:researchers,id'],
            'doi' => ['nullable', 'string', 'max:255', Rule::unique('publications', 'doi')->ignore($this->route('publication'))],
            'publisher' => ['nullable', 'string', 'max:255'],
            'published_at' => ['nullable', 'date'],
            'file' => ['nullable', 'file', 'mimes:pdf', 'max:2048'],
            'keywords' => ['nullable', 'array'],
            'keywords.*' => ['string', 'max:100'],
            'status' => ['required', Rule::in(['draft', 'published'])],
            'citation_count' => ['nullable', 'integer', 'min:0'],
        ];
    }
}
