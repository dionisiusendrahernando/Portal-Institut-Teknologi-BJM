<?php

namespace App\Http\Requests\Admin;

use App\Models\SiteLink;
use Illuminate\Foundation\Http\FormRequest;

class SiteLinkRequest extends FormRequest
{
    public function authorize(): bool
    {
        $link = $this->route('site_link');

        return $link instanceof SiteLink
            ? $this->user()?->can('update', $link) ?? false
            : ($this->user()?->can('create', SiteLink::class) ?? false);
    }

    public function rules(): array
    {
        return [
            'label' => ['required', 'string', 'max:255'],
            'url' => ['required', 'url:http,https', 'max:2048'],
            'link_group' => ['required', 'string', 'max:50'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'is_active' => ['sometimes', 'boolean'],
        ];
    }
}
