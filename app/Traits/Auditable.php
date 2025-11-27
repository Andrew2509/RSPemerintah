<?php

namespace App\Traits;

use App\Models\AuditLog;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Request;

trait Auditable
{
    protected static function bootAuditable(): void
    {
        foreach (['created', 'updated', 'deleted'] as $event) {
            static::$event(function ($model) use ($event) {
                $model->recordAudit($event);
            });
        }
    }

    public function recordAudit(string $action): void
    {
        $user = Auth::user();

        AuditLog::create([
            'user_id' => $user?->id,
            'auditable_type' => static::class,
            'auditable_id' => $this->getKey(),
            'action' => $action,
            'old_values' => $action === 'updated' ? json_encode($this->getOriginal()) : null,
            'new_values' => json_encode($this->getAttributes()),
            'ip_address' => Request::ip(),
            'url' => Request::fullUrl(),
        ]);
    }
}

