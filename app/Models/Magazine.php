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

class Magazine extends Model implements HasMedia
{
    use InteractsWithMedia;
    use InteractsWithTranslations;
    use LogsModelActivity;

    protected array $activitylogAttributes = [
        'slug',
        'title',
        'issue_date',
        'is_published',
    ];

    protected $fillable = [
        'slug',
        'title',
        'description',
        'meta',
        'issue_date',
        'is_published',
    ];

    protected function casts(): array
    {
        return [
            'title' => 'array',
            'description' => 'array',
            'meta' => 'array',
            'issue_date' => 'date',
            'is_published' => 'boolean',
        ];
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('is_published', true)->orderByDesc('issue_date');
    }

    protected function coverImageUrl(): Attribute
    {
        return Attribute::get(fn () => PublicAssetUrl::normalize(
            $this->getFirstMediaUrl('cover') ?: data_get($this->meta, 'cover_image_url')
        ));
    }

    protected function pdfUrl(): Attribute
    {
        return Attribute::get(fn () => PublicAssetUrl::normalize(
            $this->getFirstMediaUrl('document') ?: data_get($this->meta, 'pdf_url')
        ));
    }
}
