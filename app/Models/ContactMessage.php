<?php

namespace App\Models;

use App\Models\Concerns\LogsModelActivity;
use Illuminate\Database\Eloquent\Model;

class ContactMessage extends Model
{
    use LogsModelActivity;

    protected array $activitylogAttributes = [
        'name',
        'phone',
        'email',
        'subject',
        'locale',
        'ip_address',
    ];

    protected $fillable = [
        'name',
        'phone',
        'email',
        'subject',
        'message',
        'locale',
        'ip_address',
        'user_agent',
    ];
}
