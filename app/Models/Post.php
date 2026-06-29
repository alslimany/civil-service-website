<?php

namespace App\Models;

use App\Models\Concerns\LogsModelActivity;
use App\Support\InteractsWithTranslations;
use App\Support\PublicAssetUrl;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;

class Post extends Model implements HasMedia
{
    use InteractsWithMedia;
    use InteractsWithTranslations;
    use LogsModelActivity;

    protected array $activitylogAttributes = [
        'slug',
        'slug_ar',
        'slug_en',
        'title',
        'published_at',
        'is_published',
        'is_featured',
    ];

    protected $fillable = [
        'slug',
        'slug_ar',
        'slug_en',
        'title',
        'excerpt',
        'content',
        'meta',
        'published_at',
        'is_published',
        'is_featured',
    ];

    protected function casts(): array
    {
        return [
            'title' => 'array',
            'excerpt' => 'array',
            'content' => 'array',
            'meta' => 'array',
            'published_at' => 'datetime',
            'is_published' => 'boolean',
            'is_featured' => 'boolean',
        ];
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('is_published', true)->whereNotNull('published_at');
    }

    public function localizedSlug(string $locale): ?string
    {
        if ($locale === 'ar') {
            return $this->slug_ar ?: $this->slug_en ?: $this->slug;
        }

        return $this->slug_en ?: $this->slug_ar ?: $this->slug;
    }

    protected function imageUrl(): Attribute
    {
        return Attribute::get(fn () => PublicAssetUrl::normalize(
            $this->getFirstMediaUrl('featured_image') ?: data_get($this->meta, 'image_url')
        ));
    }
}
