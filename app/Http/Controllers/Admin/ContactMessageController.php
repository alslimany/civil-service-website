<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ContactMessage;
use App\Support\AuditLog;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class ContactMessageController extends Controller
{
    public function index(Request $request): Response
    {
        $search = trim((string) $request->query('search', ''));

        $items = ContactMessage::query()
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($inner) use ($search) {
                    $inner->where('name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%")
                        ->orWhere('subject', 'like', "%{$search}%")
                        ->orWhere('message', 'like', "%{$search}%");
                });
            })
            ->latest()
            ->paginate(15)
            ->withQueryString()
            ->through(fn (ContactMessage $message) => [
                'id' => $message->id,
                'name' => $message->name,
                'email' => $message->email,
                'phone' => $message->phone,
                'subject' => $message->subject,
                'message' => $message->message,
                'locale' => $message->locale,
                'created_at' => $message->created_at->toDateTimeString(),
            ]);

        return Inertia::render('Admin/Messages/Index', [
            'items' => $items,
            'filters' => [
                'search' => $search,
            ],
        ]);
    }

    public function show(ContactMessage $contactMessage): Response
    {
        return Inertia::render('Admin/Messages/Show', [
            'item' => $this->payload($contactMessage),
        ]);
    }

    public function print(ContactMessage $contactMessage): Response
    {
        AuditLog::record(
            'Printed contact message',
            $contactMessage,
            ['contact_message_id' => $contactMessage->id],
            'messages',
            'printed',
            request()->user(),
        );

        return Inertia::render('Admin/Messages/Print', [
            'item' => $this->payload($contactMessage),
        ]);
    }

    private function payload(ContactMessage $message): array
    {
        return [
            'id' => $message->id,
            'name' => $message->name,
            'email' => $message->email,
            'phone' => $message->phone,
            'subject' => $message->subject,
            'message' => $message->message,
            'locale' => $message->locale,
            'ip_address' => $message->ip_address,
            'user_agent' => $message->user_agent,
            'created_at' => $message->created_at->toDateTimeString(),
        ];
    }
}
