<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Post;
use Inertia\Inertia;
use Inertia\Response;

class PostController extends Controller
{
    public function index(): Response
    {
        $locale = app()->getLocale();
        $posts = Post::query()->published()->latest('published_at')->paginate(9)->withQueryString();

        return Inertia::render('Public/Posts/Index', [
            'posts' => $posts->through(fn (Post $post) => [
                'id' => $post->id,
                'slug' => $post->localizedSlug($locale),
                'title' => $post->translate($post->title, $locale),
                'excerpt' => $post->translate($post->excerpt, $locale),
                'content' => $post->translate($post->content, $locale),
                'published_at' => optional($post->published_at)->toDateString(),
                'image_url' => $post->image_url,
            ]),
            'seo' => [
                'title' => $locale === 'ar' ? 'الأخبار' : 'News',
                'description' => $locale === 'ar' ? 'آخر الأخبار والمقالات' : 'Latest ministry news and articles',
            ],
        ]);
    }

    public function show(string $locale, string $postSlug): Response
    {
        $slugColumn = $locale === 'ar' ? 'slug_ar' : 'slug_en';

        $post = Post::query()
            ->published()
            ->where($slugColumn, $postSlug)
            ->firstOrFail();

        return Inertia::render('Public/Posts/Show', [
            'post' => [
                'id' => $post->id,
                'slug' => $post->localizedSlug($locale),
                'title' => $post->translate($post->title, $locale),
                'excerpt' => $post->translate($post->excerpt, $locale),
                'content' => $post->translate($post->content, $locale),
                'published_at' => optional($post->published_at)->toDateString(),
                'image_url' => $post->image_url,
            ],
            'relatedPosts' => Post::query()
                ->published()
                ->whereKeyNot($post->id)
                ->latest('published_at')
                ->take(3)
                ->get()
                ->map(fn (Post $related) => [
                    'id' => $related->id,
                    'slug' => $related->localizedSlug($locale),
                    'title' => $related->translate($related->title, $locale),
                    'published_at' => optional($related->published_at)->toDateString(),
                ]),
            'seo' => [
                'title' => $post->translate($post->title, $locale),
                'description' => $post->translate($post->excerpt, $locale),
            ],
        ]);
    }
}
