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

class Law extends Model implements HasMedia
{
    use InteractsWithMedia;
    use InteractsWithTranslations;
    use LogsModelActivity;

    protected array $activitylogAttributes = [
        'slug',
        'title',
        'category',
        'issue_date',
        'issue_year',
        'is_featured',
    ];

    protected $fillable = [
        'slug',
        'title',
        'summary',
        'category',
        'meta',
        'issue_date',
        'issue_year',
        'is_featured',
    ];

    protected function casts(): array
    {
        return [
            'title' => 'array',
            'summary' => 'array',
            'category' => 'array',
            'meta' => 'array',
            'issue_date' => 'date',
            'is_featured' => 'boolean',
        ];
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function scopeLatestFirst(Builder $query): Builder
    {
        return $query->orderByDesc('issue_date')->orderByDesc('created_at');
    }

    protected function pdfUrl(): Attribute
    {
        return Attribute::get(fn () => PublicAssetUrl::normalize(
            $this->getFirstMediaUrl('document') ?: data_get($this->meta, 'pdf_url')
        ));
    }
}
