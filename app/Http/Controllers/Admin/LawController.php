<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\UpsertLawRequest;
use App\Models\Law;
use Inertia\Inertia;
use Inertia\Response;

class LawController extends Controller
{
    public function index(): Response
    {
        return Inertia::render('Admin/Laws/Index', [
            'items' => Law::query()->latestFirst()->paginate(10)->through(fn (Law $law) => [
                'id' => $law->id,
                'slug' => $law->slug,
                'title' => $law->title,
                'issue_date' => optional($law->issue_date)->toDateString(),
                'issue_year' => $law->issue_year,
                'pdf_url' => $law->pdf_url,
            ]),
        ]);
    }

    public function create(): Response
    {
        return Inertia::render('Admin/Laws/Form', ['item' => null]);
    }

    public function store(UpsertLawRequest $request)
    {
        $law = Law::query()->create($this->payload($request));

        if ($request->hasFile('document')) {
            $law->addMediaFromRequest('document')->toMediaCollection('document');
        }

        return redirect()->route('admin.laws.index')->with('success', 'Law created successfully.');
    }

    public function edit(Law $law): Response
    {
        return Inertia::render('Admin/Laws/Form', [
            'item' => [
                'id' => $law->id,
                'slug' => $law->slug,
                'title' => $law->title,
                'summary' => $law->summary,
                'category' => $law->category,
                'issue_date' => optional($law->issue_date)->toDateString(),
                'is_featured' => $law->is_featured,
                'pdf_url' => $law->pdf_url,
            ],
        ]);
    }

    public function update(UpsertLawRequest $request, Law $law)
    {
        $law->update($this->payload($request));

        if ($request->hasFile('document')) {
            $law->clearMediaCollection('document');
            $law->addMediaFromRequest('document')->toMediaCollection('document');
        }

        return redirect()->route('admin.laws.index')->with('success', 'Law updated successfully.');
    }

    public function destroy(Law $law)
    {
        $law->delete();

        return redirect()->route('admin.laws.index')->with('success', 'Law deleted successfully.');
    }

    private function payload(UpsertLawRequest $request): array
    {
        $issueDate = $request->date('issue_date');

        return [
            'slug' => $request->string('slug')->toString(),
            'title' => $request->input('title'),
            'summary' => $request->input('summary'),
            'category' => $request->input('category'),
            'issue_date' => $issueDate,
            'issue_year' => $issueDate?->year,
            'is_featured' => $request->boolean('is_featured'),
        ];
    }
}
