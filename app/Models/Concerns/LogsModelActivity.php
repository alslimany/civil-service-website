<?php

namespace App\Models\Concerns;

use App\Support\AuditLog;
use Spatie\Activitylog\Contracts\Activity;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Traits\LogsActivity;

trait LogsModelActivity
{
    use LogsActivity;

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->useLogName('model')
            ->logOnly($this->activitylogAttributes())
            ->logOnlyDirty()
            ->dontSubmitEmptyLogs();
    }

    public function tapActivity(Activity $activity, string $eventName): void
    {
        $activity->properties = $activity->properties->merge(AuditLog::context([
            'subject_type_label' => class_basename($this),
            'subject_identifier' => $this->getKey(),
        ]));

        $activity->description = trim(sprintf('%s %s', class_basename($this), $eventName));
    }

    protected function activitylogAttributes(): array
    {
        return property_exists($this, 'activitylogAttributes')
            ? $this->activitylogAttributes
            : $this->getFillable();
    }
}
