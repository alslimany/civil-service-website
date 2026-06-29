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

class GalleryItem extends Model implements HasMedia
{
    use InteractsWithMedia;
    use InteractsWithTranslations;
    use LogsModelActivity;

    protected array $activitylogAttributes = [
        'title',
        'sort_order',
        'is_published',
    ];

    protected $fillable = [
        'title',
        'caption',
        'meta',
        'sort_order',
        'is_published',
    ];

    protected function casts(): array
    {
        return [
            'title' => 'array',
            'caption' => 'array',
            'meta' => 'array',
            'is_published' => 'boolean',
        ];
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('is_published', true)->orderBy('sort_order');
    }

    protected function imageUrl(): Attribute
    {
        return Attribute::get(fn () => PublicAssetUrl::normalize(
            $this->getFirstMediaUrl('gallery') ?: data_get($this->meta, 'image_url')
        ));
    }
}
