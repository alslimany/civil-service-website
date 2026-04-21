<?php

namespace App\Services;

use App\Models\ContactSetting;
use App\Models\GalleryItem;
use App\Models\Law;
use App\Models\Page;
use App\Models\Service;
use DOMDocument;
use DOMXPath;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

class CivilServiceImporter
{
    private string $baseUrl = 'https://civil-service.gov.ly';

    public function import(): void
    {
        $home = $this->fetch('/');
        $about = $this->fetch('/MyDefinition');
        $laws = $this->fetch('/RegulationsAndLaws');
        $contact = $this->fetch('/ContactUse');

        $this->seedServices();
        $this->seedHomePage($home);
        $this->seedAboutPage($about);
        $this->seedGallery($home);
        $this->seedLaws($laws);
        $this->seedContact($contact);
    }

    private function fetch(string $path): string
    {
        return Http::baseUrl($this->baseUrl)->timeout(30)->get($path)->throw()->body();
    }

    private function xpath(string $html): DOMXPath
    {
        libxml_use_internal_errors(true);

        $dom = new DOMDocument;
        $dom->loadHTML(mb_convert_encoding($html, 'HTML-ENTITIES', 'UTF-8'));

        libxml_clear_errors();

        return new DOMXPath($dom);
    }

    private function normalize(string $value): string
    {
        return trim(preg_replace('/\s+/u', ' ', strip_tags($value)) ?? '');
    }

    private function absoluteUrl(string $path): string
    {
        return Str::startsWith($path, 'http') ? $path : "{$this->baseUrl}/".ltrim($path, '/');
    }

    private function seedServices(): void
    {
        foreach (config('government.external_links') as $index => $link) {
            Service::query()->updateOrCreate(
                ['url' => $link['url']],
                [
                    'title' => $link['title'],
                    'description' => $link['title'],
                    'icon' => $link['icon'],
                    'sort_order' => $index + 1,
                    'is_active' => true,
                ]
            );
        }

        Service::query()->updateOrCreate(
            ['url' => "{$this->baseUrl}/addLicence"],
            [
                'title' => ['ar' => 'طلب اعتماد مؤسسي', 'en' => 'Institutional Accreditation Request'],
                'description' => ['ar' => 'رابط خارجي لخدمة الاعتماد المؤسسي', 'en' => 'External link for the accreditation service'],
                'icon' => 'arrow-top-right-on-square',
                'sort_order' => 0,
                'is_active' => true,
            ]
        );
    }

    private function seedHomePage(string $html): void
    {
        $xpath = $this->xpath($html);
        $slides = [];

        foreach ($xpath->query("//div[contains(@class, 'carousel-item')]//img") as $imageNode) {
            $src = $imageNode->attributes?->getNamedItem('src')?->nodeValue;
            if ($src) {
                $slides[] = [
                    'image_url' => $this->absoluteUrl($src),
                    'title' => ['ar' => 'وزارة الخدمة المدنية', 'en' => 'Ministry of Civil Service'],
                    'subtitle' => ['ar' => 'وزارة الخدمة المدنية - الموقع الرسمي 2023', 'en' => 'Official ministry website 2023'],
                ];
            }
        }

        $newsBody = $xpath->query("(//section[contains(@class, 'section-padding')]//div[contains(@class,'custom-block')])[1]")->item(0);
        $workTitleNode = $xpath->query("(//h2[contains(., 'أعمــــــال')]/following::div[contains(@class,'custom-text-box') or self::div][1])")->item(0);

        Page::query()->updateOrCreate(
            ['key' => 'home'],
            [
                'title' => ['ar' => 'الرئيسية', 'en' => 'Home'],
                'summary' => [
                    'ar' => 'البوابة الرسمية لوزارة الخدمة المدنية الليبية.',
                    'en' => 'Official portal of the Libyan Ministry of Civil Service.',
                ],
                'content' => [
                    'ar' => 'موقع رسمي حديث يوفّر الأخبار والتشريعات والخدمات ووسائل التواصل الخاصة بوزارة الخدمة المدنية.',
                    'en' => 'A modern official website for the ministry news, legislation, services, and contact information.',
                ],
                'seo' => [
                    'ar' => ['title' => 'وزارة الخدمة المدنية', 'description' => 'الموقع الرسمي لوزارة الخدمة المدنية'],
                    'en' => ['title' => 'Ministry of Civil Service', 'description' => 'Official website of the Ministry of Civil Service'],
                ],
                'sections' => [
                    'hero_slides' => $slides,
                    'featured_work' => [
                        'title' => ['ar' => 'أعمال الوزارة', 'en' => 'Ministry Activities'],
                        'body' => [
                            'ar' => 'متابعة سير العمل بالادارات والمكاتب.',
                            'en' => 'Monitoring the workflow across departments and offices.',
                        ],
                    ],
                ],
            ]
        );
    }

    private function seedAboutPage(string $html): void
    {
        $xpath = $this->xpath($html);
        $title = $this->normalize($xpath->query("//div[contains(@class,'news-block-title')]//a")->item(0)?->textContent ?? 'عن الوزارة');
        $body = $this->normalize($xpath->query("//div[contains(@class,'news-block-body')]")->item(0)?->textContent ?? '');

        Page::query()->updateOrCreate(
            ['key' => 'about'],
            [
                'title' => ['ar' => 'عن الوزارة', 'en' => 'About the Ministry'],
                'summary' => ['ar' => $title, 'en' => $title],
                'content' => ['ar' => nl2br($body), 'en' => nl2br($body)],
                'seo' => [
                    'ar' => ['title' => 'عن الوزارة', 'description' => $title],
                    'en' => ['title' => 'About the Ministry', 'description' => 'Overview of the ministry mandate and responsibilities'],
                ],
                'sections' => [],
            ]
        );
    }

    private function seedGallery(string $html): void
    {
        $xpath = $this->xpath($html);
        $images = $xpath->query("//section[contains(@class,'hero-section')]//img | //section[contains(@class,'section-padding')]//img");

        foreach ($images as $index => $imageNode) {
            $src = $imageNode->attributes?->getNamedItem('src')?->nodeValue;

            if (! $src) {
                continue;
            }

            GalleryItem::query()->updateOrCreate(
                ['sort_order' => $index + 1],
                [
                    'title' => ['ar' => 'معرض الوزارة', 'en' => 'Ministry Gallery'],
                    'caption' => ['ar' => 'صورة مستوردة من الموقع الحالي', 'en' => 'Imported image from the current website'],
                    'meta' => ['image_url' => $this->absoluteUrl($src)],
                    'is_published' => true,
                ]
            );
        }
    }

    private function seedLaws(string $html): void
    {
        $xpath = $this->xpath($html);

        foreach ($xpath->query('//tbody/tr') as $row) {
            $title = $this->normalize($xpath->query('./td[1]', $row)->item(0)?->textContent ?? '');
            $pdf = $xpath->query('./td[2]//a', $row)->item(0)?->attributes?->getNamedItem('href')?->nodeValue;
            preg_match('/(19|20)\d{2}/', $title, $matches);
            $year = isset($matches[0]) ? (int) $matches[0] : null;

            if (! $title) {
                continue;
            }

            Law::query()->updateOrCreate(
                ['slug' => Str::slug($title, '-', 'ar')],
                [
                    'title' => ['ar' => $title, 'en' => $title],
                    'summary' => ['ar' => $title, 'en' => $title],
                    'category' => ['ar' => 'لوائح وقوانين', 'en' => 'Laws and Regulations'],
                    'meta' => ['pdf_url' => $pdf ? $this->absoluteUrl($pdf) : null],
                    'issue_year' => $year,
                    'issue_date' => $year ? "{$year}-01-01" : null,
                ]
            );
        }
    }

    private function seedContact(string $html): void
    {
        $xpath = $this->xpath($html);
        $address = $this->normalize($xpath->query("(//div[contains(@class,'contact-info')]//p)[1]")->item(0)?->textContent ?? '');
        $email = $this->normalize($xpath->query("(//div[contains(@class,'contact-info')]//a)[1]")->item(0)?->textContent ?? config('government.contact.email'));
        $mapUrls = [];

        foreach ($xpath->query('//iframe') as $iframe) {
            $src = $iframe->attributes?->getNamedItem('src')?->nodeValue;
            if ($src) {
                $mapUrls[] = $src;
            }
        }

        ContactSetting::query()->updateOrCreate(
            ['id' => 1],
            [
                'address' => ['ar' => $address, 'en' => $address],
                'phone' => '+218',
                'email' => $email,
                'map_url' => $mapUrls[0] ?? null,
                'secondary_map_url' => $mapUrls[1] ?? null,
                'social_links' => [],
            ]
        );
    }
}
