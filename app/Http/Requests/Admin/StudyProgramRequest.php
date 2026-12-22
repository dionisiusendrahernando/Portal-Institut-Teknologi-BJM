<?php

namespace App\Http\Requests\Admin;

use App\Models\StudyProgram;
use Illuminate\Foundation\Http\FormRequest;

class StudyProgramRequest extends FormRequest
{
    public function authorize(): bool
    {
        $program = $this->route('study_program');

        return $program instanceof StudyProgram
            ? $this->user()?->can('update', $program) ?? false
            : ($this->user()?->can('create', StudyProgram::class) ?? false);
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'degree' => ['required', 'string', 'max:50'],
            'description' => ['nullable', 'string'],
            'accreditation' => ['nullable', 'string', 'max:100'],
            'is_active' => ['sometimes', 'boolean'],
        ];
    }
}
