<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\UpsertPostRequest;
use App\Models\Post;
use App\Support\Permissions;
use App\Support\PublicAssetUrl;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Inertia\Inertia;
use Inertia\Response;

class PostController extends Controller
{
    public function index(): Response
    {
        $search = trim((string) request()->query('search', ''));

        return Inertia::render('Admin/Posts/Index', [
            'items' => Post::query()
                ->when($search !== '', function ($query) use ($search) {
                    $query->where(function ($inner) use ($search) {
                        $inner
                            ->where('title->ar', 'like', "%{$search}%")
                            ->orWhere('title->en', 'like', "%{$search}%")
                            ->orWhere('content->ar', 'like', "%{$search}%")
                            ->orWhere('content->en', 'like', "%{$search}%");
                    });
                })
                ->latest('published_at')
                ->paginate(10)
                ->withQueryString()
                ->through(fn (Post $post) => [
                    'id' => $post->id,
                    'slug' => $post->slug,
                    'slug_ar' => $post->slug_ar,
                    'slug_en' => $post->slug_en,
                    'title' => $post->title,
                    'published_at' => optional($post->published_at)->toDateTimeString(),
                    'is_published' => $post->is_published,
                    'image_url' => $post->image_url,
                ]),
            'filters' => [
                'search' => $search,
            ],
        ]);
    }

    public function create(): Response
    {
        return Inertia::render('Admin/Posts/Form', [
            'item' => null,
        ]);
    }

    public function store(UpsertPostRequest $request)
    {
        $post = Post::query()->create($this->payload($request));

        if ($request->hasFile('image')) {
            $post->addMediaFromRequest('image')->toMediaCollection('featured_image');
        }

        return redirect()->route('admin.posts.index')->with('success', 'Post created successfully.');
    }

    public function edit(Post $post): Response
    {
        return Inertia::render('Admin/Posts/Form', [
            'item' => [
                'id' => $post->id,
                'slug' => $post->slug,
                'slug_ar' => $post->slug_ar,
                'slug_en' => $post->slug_en,
                'title' => $post->title,
                'excerpt' => $post->excerpt,
                'content' => $post->content,
                'published_at' => optional($post->published_at)->format('Y-m-d\TH:i'),
                'is_published' => $post->is_published,
                'is_featured' => $post->is_featured,
                'image_url' => $post->image_url,
            ],
        ]);
    }

    public function update(UpsertPostRequest $request, Post $post)
    {
        $post->update($this->payload($request, $post));

        if ($request->hasFile('image')) {
            $post->clearMediaCollection('featured_image');
            $post->addMediaFromRequest('image')->toMediaCollection('featured_image');
        }

        return redirect()->route('admin.posts.index')->with('success', 'Post updated successfully.');
    }

    public function uploadImage(Request $request): JsonResponse
    {
        abort_unless($request->user()?->can(Permissions::MANAGE_POSTS), 403);

        $request->validate([
            'image' => ['required', 'image', 'max:6144'],
        ]);

        $path = $request->file('image')->store('editor/posts', 'public');

        return response()->json([
            'url' => PublicAssetUrl::forStoragePath($path),
        ]);
    }

    public function destroy(Post $post)
    {
        $post->delete();

        return redirect()->route('admin.posts.index')->with('success', 'Post deleted successfully.');
    }

    private function payload(UpsertPostRequest $request, ?Post $post = null): array
    {
        $titleAr = trim((string) data_get($request->input('title'), 'ar', ''));
        $titleEn = trim((string) data_get($request->input('title'), 'en', ''));

        $slugAr = $this->uniqueSlug(
            $this->makeArabicSlug($titleAr) ?: $this->makeArabicSlug($titleEn) ?: Str::slug($titleEn),
            'slug_ar',
            $post?->id
        );

        $slugEn = $this->uniqueSlug(
            Str::slug($titleEn) ?: Str::slug($titleAr) ?: $slugAr,
            'slug_en',
            $post?->id
        );

        $canPublish = $request->user()?->can(Permissions::PUBLISH_POSTS) ?? false;
        $isPublished = $canPublish ? $request->boolean('is_published') : false;

        return [
            'slug' => $slugEn ?: $slugAr,
            'slug_ar' => $slugAr,
            'slug_en' => $slugEn,
            'title' => $request->input('title'),
            'excerpt' => $request->input('excerpt'),
            'content' => $request->input('content'),
            'published_at' => $isPublished ? $request->date('published_at') : null,
            'is_published' => $isPublished,
            'is_featured' => $request->boolean('is_featured'),
        ];
    }

    private function makeArabicSlug(string $value): string
    {
        $slug = mb_strtolower(trim($value));
        $slug = preg_replace('/[^\p{Arabic}\p{N}\s\-]+/u', '', $slug) ?? '';
        $slug = preg_replace('/[\s\-]+/u', '-', $slug) ?? '';

        return trim($slug, '-');
    }

    private function uniqueSlug(string $base, string $column, ?int $ignoreId = null): string
    {
        $base = trim($base, '-');
        $base = $base !== '' ? $base : 'post';
        $candidate = $base;
        $suffix = 2;

        while (Post::query()
            ->where($column, $candidate)
            ->when($ignoreId, fn ($query) => $query->whereKeyNot($ignoreId))
            ->exists()) {
            $candidate = $base.'-'.$suffix;
            $suffix++;
        }

        return $candidate;
    }
}
