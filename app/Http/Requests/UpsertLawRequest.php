<?php

namespace App\Http\Requests;

use App\Support\Permissions;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpsertLawRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can(Permissions::MANAGE_WEBSITE) ?? false;
    }

    public function rules(): array
    {
        $lawId = $this->route('law')?->id;

        return [
            'slug' => ['required', 'string', 'max:255', Rule::unique('laws', 'slug')->ignore($lawId)],
            'title.ar' => ['required', 'string', 'max:255'],
            'title.en' => ['nullable', 'string', 'max:255'],
            'summary.ar' => ['nullable', 'string'],
            'summary.en' => ['nullable', 'string'],
            'category.ar' => ['nullable', 'string', 'max:255'],
            'category.en' => ['nullable', 'string', 'max:255'],
            'issue_date' => ['nullable', 'date'],
            'is_featured' => ['boolean'],
            'document' => ['nullable', 'file', 'mimes:pdf', 'max:10240'],
        ];
    }
}
