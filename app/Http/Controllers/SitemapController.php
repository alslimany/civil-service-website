<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Response;

class SitemapController extends Controller
{
    public function __invoke(): Response
    {
        $urls = [];

        foreach (config('government.locales') as $locale) {
            $urls[] = route('home', ['locale' => $locale]);
            $urls[] = route('about', ['locale' => $locale]);
            $urls[] = route('laws.index', ['locale' => $locale]);
            $urls[] = route('services.index', ['locale' => $locale]);
            $urls[] = route('apps.index', ['locale' => $locale]);
            $urls[] = route('contact.create', ['locale' => $locale]);
            $urls[] = route('posts.index', ['locale' => $locale]);
            $urls[] = route('gallery.index', ['locale' => $locale]);
            $urls[] = route('magazines.index', ['locale' => $locale]);

            foreach (Post::query()->published()->get() as $post) {
                $urls[] = route('posts.show', ['locale' => $locale, 'postSlug' => $post->localizedSlug($locale)]);
            }
        }

        $content = view('sitemap', ['urls' => array_unique($urls)])->render();

        return response($content, 200, ['Content-Type' => 'application/xml']);
    }
}
