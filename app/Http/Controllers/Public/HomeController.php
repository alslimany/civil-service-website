<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\GalleryItem;
use App\Models\Law;
use App\Models\Magazine;
use App\Models\Page;
use App\Models\Post;
use App\Models\Service;
use Inertia\Inertia;
use Inertia\Response;

class HomeController extends Controller
{
    public function __invoke(): Response
    {
        $locale = app()->getLocale();
        $heroPost = Post::query()->published()->latest('published_at')->first();
        $page = Page::query()->firstOrCreate(
            ['key' => 'home'],
            [
                'title' => ['ar' => 'الرئيسية', 'en' => 'Home'],
                'summary' => ['ar' => '', 'en' => ''],
                'content' => [
                    'ar' => 'البوابة الرسمية لوزارة الخدمة المدنية',
                    'en' => 'Official portal of the Ministry of Civil Service',
                ],
                'sections' => [],
            ]
        );

        return Inertia::render('Public/Home', [
            'page' => [
                'title' => $page?->translate($page?->title, $locale) ?? __('Home'),
                'summary' => $page?->translate($page?->summary, $locale),
                'content' => $page?->translate($page?->content, $locale),
                'sections' => $page?->sections ?? [],
            ],
            'heroPost' => $heroPost ? [
                'id' => $heroPost->id,
                'slug' => $heroPost->localizedSlug($locale),
                'title' => $heroPost->translate($heroPost->title, $locale),
                'excerpt' => $heroPost->translate($heroPost->excerpt, $locale),
                'content' => $heroPost->translate($heroPost->content, $locale),
                'published_at' => optional($heroPost->published_at)->toDateString(),
                'image_url' => $heroPost->image_url,
            ] : null,
            'posts' => Post::query()->published()
                ->when($heroPost, fn ($query) => $query->whereKeyNot($heroPost->id))
                ->latest('published_at')
                ->take(3)
                ->get()
                ->map(fn (Post $post) => [
                    'id' => $post->id,
                    'slug' => $post->localizedSlug($locale),
                    'title' => $post->translate($post->title, $locale),
                    'excerpt' => $post->translate($post->excerpt, $locale),
                    'published_at' => optional($post->published_at)->toDateString(),
                    'image_url' => $post->image_url,
                ]),
            'laws' => Law::query()->latestFirst()->take(4)->get()->map(fn (Law $law) => [
                'id' => $law->id,
                'title' => $law->translate($law->title, $locale),
                'category' => $law->translate($law->category, $locale),
                'issue_date' => optional($law->issue_date)->toDateString(),
                'pdf_url' => $law->pdf_url,
            ]),
            'services' => Service::query()->active()->take(6)->get()->map(fn (Service $service) => [
                'id' => $service->id,
                'title' => $service->translate($service->title, $locale),
                'description' => $service->translate($service->description, $locale),
                'url' => $service->url,
                'icon' => $service->icon,
            ]),
            'gallery' => GalleryItem::query()->published()->take(6)->get()->map(fn (GalleryItem $item) => [
                'id' => $item->id,
                'title' => $item->translate($item->title, $locale),
                'caption' => $item->translate($item->caption, $locale),
                'image_url' => $item->image_url,
            ]),
            'magazines' => Magazine::query()->published()->take(3)->get()->map(fn (Magazine $magazine) => [
                'id' => $magazine->id,
                'title' => $magazine->translate($magazine->title, $locale),
                'description' => $magazine->translate($magazine->description, $locale),
                'cover_image_url' => $magazine->cover_image_url,
                'pdf_url' => $magazine->pdf_url,
            ]),
            'seo' => data_get($page?->seo, $locale, []),
        ]);
    }
}
