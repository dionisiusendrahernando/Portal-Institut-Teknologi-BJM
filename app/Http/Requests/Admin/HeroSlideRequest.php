<?php

namespace App\Http\Requests\Admin;

use App\Models\HeroSlide;
use Illuminate\Foundation\Http\FormRequest;

class HeroSlideRequest extends FormRequest
{
    public function authorize(): bool
    {
        $slide = $this->route('hero_slide');

        return $slide instanceof HeroSlide
            ? $this->user()?->can('update', $slide) ?? false
            : ($this->user()?->can('create', HeroSlide::class) ?? false);
    }

    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:255'],
            'subtitle' => ['nullable', 'string', 'max:1000'],
            'image' => ['nullable', 'image', 'max:2048'],
            'link_url' => ['nullable', 'url:http,https', 'max:2048'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'is_active' => ['sometimes', 'boolean'],
        ];
    }
}
