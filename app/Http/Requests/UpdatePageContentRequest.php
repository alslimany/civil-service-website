<?php

namespace App\Http\Requests;

use App\Support\Permissions;
use Illuminate\Foundation\Http\FormRequest;

class UpdatePageContentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can(Permissions::MANAGE_WEBSITE) ?? false;
    }

    public function rules(): array
    {
        return [
            'title.ar' => ['nullable', 'string', 'max:255'],
            'title.en' => ['nullable', 'string', 'max:255'],
            'summary.ar' => ['nullable', 'string'],
            'summary.en' => ['nullable', 'string'],
            'content.ar' => ['nullable', 'string'],
            'content.en' => ['nullable', 'string'],
        ];
    }
}
