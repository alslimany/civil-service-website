<?php

namespace App\Support;

trait InteractsWithTranslations
{
    public function translate(?array $value, ?string $locale = null, ?string $fallback = null): ?string
    {
        if (! is_array($value) || $value === []) {
            return null;
        }

        $locale ??= app()->getLocale();
        $fallback ??= config('government.fallback_locale', 'ar');

        return $value[$locale]
            ?? $value[$fallback]
            ?? collect($value)->filter()->first();
    }
}
