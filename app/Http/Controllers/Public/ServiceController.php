<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Service;
use Inertia\Inertia;
use Inertia\Response;

class ServiceController extends Controller
{
    public function __invoke(): Response
    {
        $locale = app()->getLocale();

        return Inertia::render('Public/Services', [
            'services' => Service::query()->active()->get()->map(fn (Service $service) => [
                'id' => $service->id,
                'title' => $service->translate($service->title, $locale),
                'description' => $service->translate($service->description, $locale),
                'url' => $service->url,
                'icon' => $service->icon,
            ]),
            'seo' => [
                'title' => $locale === 'ar' ? 'الخدمات' : 'Services',
                'description' => $locale === 'ar' ? 'روابط الخدمات الحكومية والخارجية' : 'Government and external service links',
            ],
        ]);
    }
}
