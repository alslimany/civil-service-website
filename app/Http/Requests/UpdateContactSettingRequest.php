<?php

namespace App\Http\Requests;

use App\Support\Permissions;
use Illuminate\Foundation\Http\FormRequest;

class UpdateContactSettingRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can(Permissions::MANAGE_WEBSITE) ?? false;
    }

    public function rules(): array
    {
        return [
            'address.ar' => ['required', 'string'],
            'address.en' => ['nullable', 'string'],
            'phone' => ['nullable', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:255'],
            'map_url' => ['nullable', 'url'],
            'secondary_map_url' => ['nullable', 'url'],
            'social_links.facebook' => ['nullable', 'url'],
            'social_links.twitter' => ['nullable', 'url'],
            'social_links.instagram' => ['nullable', 'url'],
            'social_links.youtube' => ['nullable', 'url'],
        ];
    }
}
