<?php

namespace App\Http\Requests;

use App\Support\Permissions;
use Illuminate\Foundation\Http\FormRequest;

class UpsertGalleryItemRequest extends FormRequest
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
            'caption.ar' => ['nullable', 'string'],
            'caption.en' => ['nullable', 'string'],
            'sort_order' => ['required', 'integer', 'min:0'],
            'is_published' => ['boolean'],
            'image' => [$this->isMethod('post') ? 'required' : 'nullable', 'image', 'max:6144'],
        ];
    }
}
