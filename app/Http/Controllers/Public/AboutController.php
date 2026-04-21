<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Page;
use Inertia\Inertia;
use Inertia\Response;

class AboutController extends Controller
{
    public function __invoke(): Response
    {
        $locale = app()->getLocale();
        $page = Page::query()->firstOrCreate(
            ['key' => 'about'],
            [
                'title' => ['ar' => 'عن الوزارة', 'en' => 'About the Ministry'],
                'summary' => ['ar' => '', 'en' => ''],
                'content' => ['ar' => '', 'en' => ''],
            ]
        );

        return Inertia::render('Public/About', [
            'page' => [
                'key' => $page->key,
                'title' => $page->translate($page->title, $locale),
                'summary' => $page->translate($page->summary, $locale),
                'content' => $page->translate($page->content, $locale),
            ],
            'seo' => data_get($page->seo, $locale, []),
        ]);
    }
}
