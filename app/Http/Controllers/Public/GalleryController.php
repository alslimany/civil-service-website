<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\GalleryItem;
use Inertia\Inertia;
use Inertia\Response;

class GalleryController extends Controller
{
    public function __invoke(): Response
    {
        $locale = app()->getLocale();
        $items = GalleryItem::query()->published()->paginate(16)->withQueryString();

        return Inertia::render('Public/Gallery', [
            'items' => $items->through(fn (GalleryItem $item) => [
                'id' => $item->id,
                'title' => $item->translate($item->title, $locale),
                'caption' => $item->translate($item->caption, $locale),
                'image_url' => $item->image_url,
            ]),
            'seo' => [
                'title' => $locale === 'ar' ? 'المعرض' : 'Gallery',
                'description' => $locale === 'ar' ? 'معرض صور الوزارة' : 'Ministry image gallery',
            ],
        ]);
    }
}
