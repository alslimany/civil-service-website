<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Law;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class LawController extends Controller
{
    public function index(Request $request): Response
    {
        $locale = app()->getLocale();
        $laws = Law::query()->latestFirst()->get();

        return Inertia::render('Public/Laws', [
            'laws' => $laws->map(fn (Law $law) => [
                'id' => $law->id,
                'slug' => $law->slug,
                'title' => $law->translate($law->title, $locale),
                'summary' => $law->translate($law->summary, $locale),
                'category' => $law->translate($law->category, $locale),
                'issue_date' => optional($law->issue_date)->toDateString(),
                'issue_year' => $law->issue_year,
                'pdf_url' => $law->pdf_url,
            ]),
            'filters' => [
                'year' => $request->string('year')->toString(),
                'category' => $request->string('category')->toString(),
            ],
            'seo' => [
                'title' => $locale === 'ar' ? 'لوائح وقوانين' : 'Laws and Regulations',
                'description' => $locale === 'ar' ? 'أهم اللوائح والقوانين والملفات الرسمية' : 'Official laws, regulations, and documents',
            ],
        ]);
    }
}
