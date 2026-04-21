<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\UpsertMagazineRequest;
use App\Models\Magazine;
use Inertia\Inertia;
use Inertia\Response;

class MagazineController extends Controller
{
    public function index(): Response
    {
        return Inertia::render('Admin/Magazines/Index', [
            'items' => Magazine::query()->latest('issue_date')->paginate(10)->through(fn (Magazine $magazine) => [
                'id' => $magazine->id,
                'slug' => $magazine->slug,
                'title' => $magazine->title,
                'issue_date' => optional($magazine->issue_date)->toDateString(),
                'is_published' => $magazine->is_published,
                'cover_image_url' => $magazine->cover_image_url,
                'pdf_url' => $magazine->pdf_url,
            ]),
        ]);
    }

    public function create(): Response
    {
        return Inertia::render('Admin/Magazines/Form', ['item' => null]);
    }

    public function store(UpsertMagazineRequest $request)
    {
        $magazine = Magazine::query()->create($this->payload($request));

        if ($request->hasFile('cover_image')) {
            $magazine->addMediaFromRequest('cover_image')->toMediaCollection('cover');
        }

        $magazine->addMediaFromRequest('document')->toMediaCollection('document');

        return redirect()->route('admin.magazines.index')->with('success', 'Magazine created successfully.');
    }

    public function edit(Magazine $magazine): Response
    {
        return Inertia::render('Admin/Magazines/Form', [
            'item' => [
                'id' => $magazine->id,
                'slug' => $magazine->slug,
                'title' => $magazine->title,
                'description' => $magazine->description,
                'issue_date' => optional($magazine->issue_date)->toDateString(),
                'is_published' => $magazine->is_published,
                'cover_image_url' => $magazine->cover_image_url,
                'pdf_url' => $magazine->pdf_url,
            ],
        ]);
    }

    public function update(UpsertMagazineRequest $request, Magazine $magazine)
    {
        $magazine->update($this->payload($request));

        if ($request->hasFile('cover_image')) {
            $magazine->clearMediaCollection('cover');
            $magazine->addMediaFromRequest('cover_image')->toMediaCollection('cover');
        }

        if ($request->hasFile('document')) {
            $magazine->clearMediaCollection('document');
            $magazine->addMediaFromRequest('document')->toMediaCollection('document');
        }

        return redirect()->route('admin.magazines.index')->with('success', 'Magazine updated successfully.');
    }

    public function destroy(Magazine $magazine)
    {
        $magazine->delete();

        return redirect()->route('admin.magazines.index')->with('success', 'Magazine deleted successfully.');
    }

    private function payload(UpsertMagazineRequest $request): array
    {
        return [
            'slug' => $request->string('slug')->toString(),
            'title' => $request->input('title'),
            'description' => $request->input('description'),
            'issue_date' => $request->date('issue_date'),
            'is_published' => $request->boolean('is_published'),
        ];
    }
}
