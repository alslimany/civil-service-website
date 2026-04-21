<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\UpdatePageContentRequest;
use App\Models\Page;
use Inertia\Inertia;
use Inertia\Response;

class PageContentController extends Controller
{
    public function edit(string $page): Response
    {
        $pageModel = Page::query()->firstOrCreate(
            ['key' => $page],
            ['title' => ['ar' => '', 'en' => ''], 'summary' => ['ar' => '', 'en' => ''], 'content' => ['ar' => '', 'en' => '']]
        );

        return Inertia::render('Admin/Pages/Form', [
            'page' => [
                'key' => $pageModel->key,
                'title' => $pageModel->title,
                'summary' => $pageModel->summary,
                'content' => $pageModel->content,
            ],
        ]);
    }

    public function update(UpdatePageContentRequest $request, string $page)
    {
        $pageModel = Page::query()->firstOrCreate(
            ['key' => $page],
            ['title' => ['ar' => '', 'en' => ''], 'summary' => ['ar' => '', 'en' => ''], 'content' => ['ar' => '', 'en' => '']]
        );

        $pageModel->update($request->safe()->only(['title', 'summary', 'content']));

        return redirect()->route('admin.pages.edit', ['page' => $pageModel->key])->with('success', 'Page content updated successfully.');
    }
}
