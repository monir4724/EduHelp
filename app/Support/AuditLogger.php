<?php

namespace App\Support;

use Illuminate\Support\Facades\DB;

class AuditLogger
{
    public static function log(?int $actorId, ?string $actorName, string $action, ?string $targetType = null, ?int $targetId = null, array $meta = []): void
    {
        DB::table('audit_logs')->insert([
            'actor_id' => $actorId,
            'actor_name' => $actorName ?? 'System',
            'action' => $action,
            'target_type' => $targetType,
            'target_id' => $targetId,
            'meta' => $meta ? json_encode($meta, JSON_UNESCAPED_UNICODE) : null,
            'created_at' => now(),
        ]);
    }
}
