<?php

namespace App\Models;

use App\Models\Concerns\LogsModelActivity;
use App\Support\InteractsWithTranslations;
use Illuminate\Database\Eloquent\Model;

class ContactSetting extends Model
{
    use InteractsWithTranslations;
    use LogsModelActivity;

    protected array $activitylogAttributes = [
        'address',
        'phone',
        'email',
        'map_url',
        'secondary_map_url',
        'social_links',
    ];

    protected $fillable = [
        'address',
        'phone',
        'email',
        'map_url',
        'secondary_map_url',
        'social_links',
    ];

    protected function casts(): array
    {
        return [
            'address' => 'array',
            'social_links' => 'array',
        ];
    }
}
