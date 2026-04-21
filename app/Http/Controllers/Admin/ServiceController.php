<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\UpsertServiceRequest;
use App\Models\Service;
use Inertia\Inertia;
use Inertia\Response;

class ServiceController extends Controller
{
    public function index(): Response
    {
        return Inertia::render('Admin/Services/Index', [
            'items' => Service::query()->orderBy('sort_order')->paginate(15)->through(fn (Service $service) => [
                'id' => $service->id,
                'title' => $service->title,
                'description' => $service->description,
                'url' => $service->url,
                'icon' => $service->icon,
                'sort_order' => $service->sort_order,
                'is_active' => $service->is_active,
            ]),
        ]);
    }

    public function create(): Response
    {
        return Inertia::render('Admin/Services/Form', ['item' => null]);
    }

    public function store(UpsertServiceRequest $request)
    {
        Service::query()->create($this->payload($request));

        return redirect()->route('admin.services.index')->with('success', 'Service created successfully.');
    }

    public function edit(Service $service): Response
    {
        return Inertia::render('Admin/Services/Form', [
            'item' => [
                'id' => $service->id,
                'title' => $service->title,
                'description' => $service->description,
                'url' => $service->url,
                'icon' => $service->icon,
                'sort_order' => $service->sort_order,
                'is_active' => $service->is_active,
            ],
        ]);
    }

    public function update(UpsertServiceRequest $request, Service $service)
    {
        $service->update($this->payload($request));

        return redirect()->route('admin.services.index')->with('success', 'Service updated successfully.');
    }

    public function destroy(Service $service)
    {
        $service->delete();

        return redirect()->route('admin.services.index')->with('success', 'Service deleted successfully.');
    }

    private function payload(UpsertServiceRequest $request): array
    {
        return [
            'title' => $request->input('title'),
            'description' => $request->input('description'),
            'url' => $request->string('url')->toString(),
            'icon' => $request->string('icon')->toString() ?: null,
            'sort_order' => $request->integer('sort_order'),
            'is_active' => $request->boolean('is_active'),
        ];
    }
}
