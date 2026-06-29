<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\MobileApp;
use Inertia\Inertia;
use Inertia\Response;

class MobileAppController extends Controller
{
    public function __invoke(): Response
    {
        $locale = app()->getLocale();

        return Inertia::render('Public/Apps', [
            'apps' => MobileApp::query()->active()->get()->map(fn (MobileApp $app) => [
                'id' => $app->id,
                'name' => $app->translate($app->name, $locale),
                'title' => $app->translate($app->title, $locale),
                'website_url' => $app->website_url,
                'app_store_url' => $app->app_store_url,
                'play_store_url' => $app->play_store_url,
                'icon_url' => $app->icon_url,
            ]),
            'seo' => [
                'title' => $locale === 'ar' ? 'التطبيقات' : 'Apps',
                'description' => $locale === 'ar'
                    ? 'تطبيقات وخدمات وزارة الخدمة المدنية الرقمية'
                    : 'Digital apps and services from the Ministry of Civil Service',
            ],
        ]);
    }
}
