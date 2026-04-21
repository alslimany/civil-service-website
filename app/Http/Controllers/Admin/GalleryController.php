<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\UpsertGalleryItemRequest;
use App\Models\GalleryItem;
use Inertia\Inertia;
use Inertia\Response;

class GalleryController extends Controller
{
    public function index(): Response
    {
        return Inertia::render('Admin/Gallery/Index', [
            'items' => GalleryItem::query()->orderBy('sort_order')->paginate(15)->through(fn (GalleryItem $item) => [
                'id' => $item->id,
                'title' => $item->title,
                'caption' => $item->caption,
                'sort_order' => $item->sort_order,
                'is_published' => $item->is_published,
                'image_url' => $item->image_url,
            ]),
        ]);
    }

    public function create(): Response
    {
        return Inertia::render('Admin/Gallery/Form', ['item' => null]);
    }

    public function store(UpsertGalleryItemRequest $request)
    {
        $item = GalleryItem::query()->create($this->payload($request));
        $item->addMediaFromRequest('image')->toMediaCollection('gallery');

        return redirect()->route('admin.gallery.index')->with('success', 'Gallery item created successfully.');
    }

    public function edit(GalleryItem $galleryItem): Response
    {
        return Inertia::render('Admin/Gallery/Form', [
            'item' => [
                'id' => $galleryItem->id,
                'title' => $galleryItem->title,
                'caption' => $galleryItem->caption,
                'sort_order' => $galleryItem->sort_order,
                'is_published' => $galleryItem->is_published,
                'image_url' => $galleryItem->image_url,
            ],
        ]);
    }

    public function update(UpsertGalleryItemRequest $request, GalleryItem $galleryItem)
    {
        $galleryItem->update($this->payload($request));

        if ($request->hasFile('image')) {
            $galleryItem->clearMediaCollection('gallery');
            $galleryItem->addMediaFromRequest('image')->toMediaCollection('gallery');
        }

        return redirect()->route('admin.gallery.index')->with('success', 'Gallery item updated successfully.');
    }

    public function destroy(GalleryItem $galleryItem)
    {
        $galleryItem->delete();

        return redirect()->route('admin.gallery.index')->with('success', 'Gallery item deleted successfully.');
    }

    private function payload(UpsertGalleryItemRequest $request): array
    {
        return [
            'title' => $request->input('title'),
            'caption' => $request->input('caption'),
            'sort_order' => $request->integer('sort_order'),
            'is_published' => $request->boolean('is_published'),
        ];
    }
}
