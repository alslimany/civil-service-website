<?php

namespace App\Support;

class Locale
{
    public static function options(): array
    {
        return config('government.locale_labels', [
            'ar' => 'العربية',
            'en' => 'English',
        ]);
    }

    public static function current(): string
    {
        return app()->getLocale();
    }

    public static function direction(?string $locale = null): string
    {
        return ($locale ?? static::current()) === 'ar' ? 'rtl' : 'ltr';
    }

    public static function alternate(string $locale): string
    {
        return $locale === 'ar' ? 'en' : 'ar';
    }
}
