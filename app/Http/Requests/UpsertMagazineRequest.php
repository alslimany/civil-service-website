<?php

namespace App\Http\Requests;

use App\Support\Permissions;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpsertMagazineRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can(Permissions::MANAGE_WEBSITE) ?? false;
    }

    public function rules(): array
    {
        $magazineId = $this->route('magazine')?->id;

        return [
            'slug' => ['required', 'string', 'max:255', Rule::unique('magazines', 'slug')->ignore($magazineId)],
            'title.ar' => ['required', 'string', 'max:255'],
            'title.en' => ['nullable', 'string', 'max:255'],
            'description.ar' => ['nullable', 'string'],
            'description.en' => ['nullable', 'string'],
            'issue_date' => ['nullable', 'date'],
            'is_published' => ['boolean'],
            'cover_image' => ['nullable', 'image', 'max:4096'],
            'document' => [$this->isMethod('post') ? 'required' : 'nullable', 'file', 'mimes:pdf', 'max:20480'],
        ];
    }
}
