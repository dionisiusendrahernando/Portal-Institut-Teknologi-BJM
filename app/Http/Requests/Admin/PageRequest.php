<?php

namespace App\Http\Requests\Admin;

use App\Models\Page;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class PageRequest extends FormRequest
{
    public function authorize(): bool
    {
        $page = $this->route('page');

        return $page instanceof Page
            ? $this->user()?->can('update', $page) ?? false
            : ($this->user()?->can('create', Page::class) ?? false);
    }

    public function rules(): array
    {
        return [
            'page_type' => ['required', Rule::in(['greeting', 'vision_mission']), Rule::unique('pages', 'page_type')->ignore($this->route('page'))],
            'title' => ['required', 'string', 'max:255'],
            'content' => ['required', 'string'],
            'status' => ['required', Rule::in(['draft', 'published'])],
        ];
    }
}
