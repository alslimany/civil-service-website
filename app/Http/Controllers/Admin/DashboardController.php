<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ContactMessage;
use App\Models\GalleryItem;
use App\Models\Law;
use App\Models\Magazine;
use App\Models\Post;
use App\Models\Service;
use Inertia\Inertia;
use Inertia\Response;

class DashboardController extends Controller
{
    public function __invoke(): Response
    {
        return Inertia::render('Admin/Dashboard', [
            'stats' => [
                'posts' => Post::query()->count(),
                'laws' => Law::query()->count(),
                'gallery' => GalleryItem::query()->count(),
                'magazines' => Magazine::query()->count(),
                'services' => Service::query()->count(),
                'messages' => ContactMessage::query()->count(),
            ],
            'recentMessages' => ContactMessage::query()
                ->where('created_at', '>=', now()->subWeek())
                ->latest()
                ->take(5)
                ->get(['id', 'name', 'email', 'subject', 'created_at'])
                ->map(fn (ContactMessage $message) => [
                    'id' => $message->id,
                    'name' => $message->name,
                    'email' => $message->email,
                    'subject' => $message->subject,
                    'created_at' => $message->created_at->toDateTimeString(),
                ]),
        ]);
    }
}
