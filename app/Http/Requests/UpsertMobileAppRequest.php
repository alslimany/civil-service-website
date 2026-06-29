<?php

namespace App\Http\Requests;

use App\Support\Permissions;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Validator;

class UpsertMobileAppRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can(Permissions::MANAGE_WEBSITE) ?? false;
    }

    public function rules(): array
    {
        return [
            'name.ar' => ['required', 'string', 'max:255'],
            'name.en' => ['nullable', 'string', 'max:255'],
            'title.ar' => ['required', 'string', 'max:255'],
            'title.en' => ['nullable', 'string', 'max:255'],
            'website_url' => ['nullable', 'url', 'max:2048'],
            'app_store_url' => ['nullable', 'url', 'max:2048'],
            'play_store_url' => ['nullable', 'url', 'max:2048'],
            'sort_order' => ['required', 'integer', 'min:0'],
            'is_active' => ['boolean'],
            'icon' => [$this->isMethod('post') ? 'required' : 'nullable', 'image', 'max:4096'],
        ];
    }

    public function after(): array
    {
        return [
            function (Validator $validator): void {
                if (
                    ! $this->filled('website_url')
                    && ! $this->filled('app_store_url')
                    && ! $this->filled('play_store_url')
                ) {
                    $validator->errors()->add('website_url', 'At least one link is required.');
                }
            },
        ];
    }
}
