<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Http\Requests\ContactMessageRequest;
use App\Mail\ContactMessageSubmitted;
use App\Models\ContactMessage;
use App\Models\ContactSetting;
use Illuminate\Support\Facades\Mail;
use Inertia\Inertia;
use Inertia\Response;

class ContactController extends Controller
{
    public function create(): Response
    {
        $locale = app()->getLocale();
        $contact = ContactSetting::query()->first();

        return Inertia::render('Public/Contact', [
            'contact' => [
                'address' => $contact?->translate($contact?->address, $locale),
                'phone' => $contact?->phone,
                'email' => $contact?->email,
                'map_url' => $contact?->map_url,
                'secondary_map_url' => $contact?->secondary_map_url,
                'social_links' => $contact?->social_links ?? [],
            ],
            'seo' => [
                'title' => $locale === 'ar' ? 'اتصل بنا' : 'Contact Us',
                'description' => $locale === 'ar' ? 'أرسل رسالة مباشرة إلى الوزارة' : 'Send a message directly to the ministry',
            ],
        ]);
    }

    public function store(ContactMessageRequest $request)
    {
        $contactMessage = ContactMessage::query()->create([
            ...$request->safe()->except('website'),
            'locale' => app()->getLocale(),
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
        ]);

        $recipient = ContactSetting::query()->value('email') ?: config('government.contact.email');

        if ($recipient) {
            Mail::to($recipient)->send(new ContactMessageSubmitted($contactMessage));
        }

        return back()->with('success', app()->getLocale() === 'ar'
            ? 'تم إرسال رسالتك بنجاح.'
            : 'Your message has been sent successfully.');
    }
}
