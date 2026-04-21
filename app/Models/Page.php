<?php

namespace App\Models;

use App\Models\Concerns\LogsModelActivity;
use App\Support\InteractsWithTranslations;
use Illuminate\Database\Eloquent\Model;

class Page extends Model
{
    use InteractsWithTranslations;
    use LogsModelActivity;

    protected array $activitylogAttributes = [
        'key',
        'title',
        'summary',
        'seo',
    ];

    protected $fillable = [
        'key',
        'title',
        'summary',
        'content',
        'seo',
        'sections',
    ];

    protected function casts(): array
    {
        return [
            'title' => 'array',
            'summary' => 'array',
            'content' => 'array',
            'seo' => 'array',
            'sections' => 'array',
        ];
    }

    public function getRouteKeyName(): string
    {
        return 'key';
    }
}
