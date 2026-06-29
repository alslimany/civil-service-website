<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\UpsertMobileAppRequest;
use App\Models\MobileApp;
use Inertia\Inertia;
use Inertia\Response;

class MobileAppController extends Controller
{
    public function index(): Response
    {
        return Inertia::render('Admin/Apps/Index', [
            'items' => MobileApp::query()->orderBy('sort_order')->paginate(15)->through(fn (MobileApp $app) => [
                'id' => $app->id,
                'name' => $app->name,
                'title' => $app->title,
                'website_url' => $app->website_url,
                'app_store_url' => $app->app_store_url,
                'play_store_url' => $app->play_store_url,
                'sort_order' => $app->sort_order,
                'is_active' => $app->is_active,
                'icon_url' => $app->icon_url,
            ]),
        ]);
    }

    public function create(): Response
    {
        return Inertia::render('Admin/Apps/Form', ['item' => null]);
    }

    public function store(UpsertMobileAppRequest $request)
    {
        $app = MobileApp::query()->create($this->payload($request));
        $app->addMediaFromRequest('icon')->toMediaCollection('icon');

        return redirect()->route('admin.apps.index')->with('success', 'App created successfully.');
    }

    public function edit(MobileApp $mobileApp): Response
    {
        return Inertia::render('Admin/Apps/Form', [
            'item' => [
                'id' => $mobileApp->id,
                'name' => $mobileApp->name,
                'title' => $mobileApp->title,
                'website_url' => $mobileApp->website_url,
                'app_store_url' => $mobileApp->app_store_url,
                'play_store_url' => $mobileApp->play_store_url,
                'sort_order' => $mobileApp->sort_order,
                'is_active' => $mobileApp->is_active,
                'icon_url' => $mobileApp->icon_url,
            ],
        ]);
    }

    public function update(UpsertMobileAppRequest $request, MobileApp $mobileApp)
    {
        $mobileApp->update($this->payload($request));

        if ($request->hasFile('icon')) {
            $mobileApp->clearMediaCollection('icon');
            $mobileApp->addMediaFromRequest('icon')->toMediaCollection('icon');
        }

        return redirect()->route('admin.apps.index')->with('success', 'App updated successfully.');
    }

    public function destroy(MobileApp $mobileApp)
    {
        $mobileApp->delete();

        return redirect()->route('admin.apps.index')->with('success', 'App deleted successfully.');
    }

    private function payload(UpsertMobileAppRequest $request): array
    {
        return [
            'name' => $request->input('name'),
            'title' => $request->input('title'),
            'website_url' => $request->string('website_url')->toString() ?: null,
            'app_store_url' => $request->string('app_store_url')->toString() ?: null,
            'play_store_url' => $request->string('play_store_url')->toString() ?: null,
            'sort_order' => $request->integer('sort_order'),
            'is_active' => $request->boolean('is_active'),
        ];
    }
}
