<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;
use Spatie\Activitylog\Models\Activity;

class ActivityLogController extends Controller
{
    public function index(Request $request): Response
    {
        $search = trim((string) $request->query('search', ''));
        $logName = trim((string) $request->query('log', ''));
        $event = trim((string) $request->query('event', ''));

        $items = Activity::query()
            ->with('causer:id,name,email')
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($inner) use ($search) {
                    $inner->where('description', 'like', "%{$search}%")
                        ->orWhere('subject_type', 'like', "%{$search}%")
                        ->orWhere('causer_type', 'like', "%{$search}%")
                        ->orWhere('properties', 'like', "%{$search}%");
                });
            })
            ->when($logName !== '', fn ($query) => $query->where('log_name', $logName))
            ->when($event !== '', fn ($query) => $query->where('event', $event))
            ->latest()
            ->paginate(20)
            ->withQueryString()
            ->through(function (Activity $activity) {
                return [
                    'id' => $activity->id,
                    'log_name' => $activity->log_name,
                    'event' => $activity->event,
                    'description' => $activity->description,
                    'subject_type' => $activity->subject_type,
                    'subject_id' => $activity->subject_id,
                    'causer_name' => $activity->causer?->name,
                    'causer_email' => $activity->causer?->email,
                    'properties' => $activity->properties?->toArray() ?? [],
                    'created_at' => $activity->created_at?->toDateTimeString(),
                ];
            });

        return Inertia::render('Admin/Activity/Index', [
            'items' => $items,
            'filters' => [
                'search' => $search,
                'log' => $logName,
                'event' => $event,
            ],
        ]);
    }
}
