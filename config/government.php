<?php

return [
    'site_name' => [
        'ar' => 'وزارة الخدمة المدنية',
        'en' => 'Ministry of Civil Service',
    ],
    'default_locale' => 'ar',
    'fallback_locale' => 'ar',
    'locales' => ['ar', 'en'],
    'locale_labels' => [
        'ar' => 'العربية',
        'en' => 'English',
    ],
    'contact' => [
        'email' => env('GOVERNMENT_CONTACT_EMAIL', 'admin@example.com'),
    ],
    'external_links' => [
        [
            'title' => ['ar' => 'رئاسة الوزراء', 'en' => 'Prime Minister Office'],
            'url' => 'https://pm.gov.ly/',
            'icon' => 'building-office-2',
        ],
        [
            'title' => ['ar' => 'ديوان المحاسبة', 'en' => 'Audit Bureau'],
            'url' => 'https://www.audit.gov.ly/',
            'icon' => 'scale',
        ],
        [
            'title' => ['ar' => 'وزارة المالية', 'en' => 'Ministry of Finance'],
            'url' => 'https://mof.gov.ly/',
            'icon' => 'banknotes',
        ],
        [
            'title' => ['ar' => 'وزارة العمل', 'en' => 'Ministry of Labour'],
            'url' => 'https://labour.gov.ly/',
            'icon' => 'briefcase',
        ],
    ],
];
