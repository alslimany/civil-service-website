<?php

namespace App\Models;

use App\Models\Concerns\LogsModelActivity;
use App\Support\InteractsWithTranslations;
use App\Support\PublicAssetUrl;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;

class MobileApp extends Model implements HasMedia
{
    use HasFactory;
    use InteractsWithMedia;
    use InteractsWithTranslations;
    use LogsModelActivity;

    protected array $activitylogAttributes = [
        'name',
        'title',
        'website_url',
        'app_store_url',
        'play_store_url',
        'sort_order',
        'is_active',
    ];

    protected $fillable = [
        'name',
        'title',
        'website_url',
        'app_store_url',
        'play_store_url',
        'sort_order',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'name' => 'array',
            'title' => 'array',
            'is_active' => 'boolean',
        ];
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true)->orderBy('sort_order');
    }

    protected function iconUrl(): Attribute
    {
        return Attribute::get(fn () => PublicAssetUrl::normalize($this->getFirstMediaUrl('icon')));
    }
}
