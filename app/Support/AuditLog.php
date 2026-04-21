<?php

namespace App\Support;

use Illuminate\Contracts\Auth\Authenticatable;
use Illuminate\Database\Eloquent\Model;

class AuditLog
{
    public static function context(array $extra = []): array
    {
        $request = request();

        return array_filter([
            'ip_address' => $request?->ip(),
            'user_agent' => $request?->userAgent(),
            'method' => $request?->method(),
            'url' => $request?->fullUrl(),
            'route_name' => $request?->route()?->getName(),
            ...$extra,
        ], fn ($value) => ! is_null($value) && $value !== '');
    }

    public static function record(
        string $description,
        Model|Authenticatable|null $subject = null,
        array $properties = [],
        string $logName = 'audit',
        ?string $event = null,
        Model|Authenticatable|null $causer = null,
    ): void {
        $activity = activity($logName)
            ->withProperties(self::context($properties));

        if ($causer instanceof Model) {
            $activity->causedBy($causer);
        }

        if ($subject instanceof Model) {
            $activity->performedOn($subject);
        }

        if ($event) {
            $activity->event($event);
        }

        $activity->log($description);
    }
}
