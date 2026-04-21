<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Magazine;
use Inertia\Inertia;
use Inertia\Response;

class MagazineController extends Controller
{
    public function __invoke(): Response
    {
        $locale = app()->getLocale();
        $magazines = Magazine::query()->published()->paginate(12)->withQueryString();

        return Inertia::render('Public/Magazines', [
            'magazines' => $magazines->through(fn (Magazine $magazine) => [
                'id' => $magazine->id,
                'slug' => $magazine->slug,
                'title' => $magazine->translate($magazine->title, $locale),
                'description' => $magazine->translate($magazine->description, $locale),
                'issue_date' => optional($magazine->issue_date)->toDateString(),
                'cover_image_url' => $magazine->cover_image_url,
                'pdf_url' => $magazine->pdf_url,
            ]),
            'seo' => [
                'title' => $locale === 'ar' ? 'المجلة الإلكترونية' : 'E-Magazine',
                'description' => $locale === 'ar' ? 'الأعداد الإلكترونية القابلة للتنزيل' : 'Downloadable and embeddable digital issues',
            ],
        ]);
    }
}
