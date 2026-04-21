<?php

namespace App\Http\Middleware;

use App\Models\ContactSetting;
use App\Support\Locale;
use App\Support\Permissions;
use Illuminate\Http\Request;
use Inertia\Middleware;
use Tighten\Ziggy\Ziggy;

class HandleInertiaRequests extends Middleware
{
    /**
     * The root template that is loaded on the first page visit.
     *
     * @var string
     */
    protected $rootView = 'app';

    /**
     * Determine the current asset version.
     */
    public function version(Request $request): ?string
    {
        return parent::version($request);
    }

    /**
     * Define the props that are shared by default.
     *
     * @return array<string, mixed>
     */
    public function share(Request $request): array
    {
        $contact = ContactSetting::query()->first();
        $socialLinks = collect($contact?->social_links ?? [])
            ->filter(fn ($url) => is_string($url) && trim($url) !== '')
            ->map(fn ($url) => trim($url))
            ->all();

        return [
            ...parent::share($request),
            'auth' => [
                'user' => $request->user() ? [
                    'id' => $request->user()->id,
                    'name' => $request->user()->name,
                    'email' => $request->user()->email,
                    'roles' => $request->user()->getRoleNames()->values()->all(),
                    'permissions' => $request->user()->getAllPermissions()->pluck('name')->values()->all(),
                    'two_factor_enabled' => $request->user()->hasEnabledTwoFactorAuthentication(),
                    'two_factor_confirmed_at' => $request->user()->two_factor_confirmed_at?->toDateTimeString(),
                ] : null,
                'can' => [
                    'viewDashboard' => $request->user()?->can(Permissions::VIEW_ADMIN_DASHBOARD) ?? false,
                    'managePosts' => $request->user()?->can(Permissions::MANAGE_POSTS) ?? false,
                    'publishPosts' => $request->user()?->can(Permissions::PUBLISH_POSTS) ?? false,
                    'manageWebsite' => $request->user()?->can(Permissions::MANAGE_WEBSITE) ?? false,
                    'viewMessages' => $request->user()?->can(Permissions::VIEW_MESSAGES) ?? false,
                    'viewActivityLogs' => $request->user()?->can(Permissions::VIEW_ACTIVITY_LOGS) ?? false,
                    'manageUsers' => $request->user()?->can(Permissions::MANAGE_USERS) ?? false,
                ],
            ],
            'app' => [
                'name' => config('government.site_name'),
                'locale' => app()->getLocale(),
                'localeOptions' => Locale::options(),
                'direction' => Locale::direction(),
                'defaultLocale' => config('government.default_locale', 'ar'),
                'contactEmail' => $contact?->email ?? config('government.contact.email'),
                'socialLinks' => $socialLinks,
            ],
            'flash' => [
                'success' => fn () => $request->session()->get('success'),
                'error' => fn () => $request->session()->get('error'),
                'status' => fn () => $request->session()->get('status'),
            ],
            'ziggy' => fn () => [
                ...(new Ziggy)->toArray(),
                'location' => $request->url(),
            ],
        ];
    }
}
