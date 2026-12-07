<?php
declare(strict_types=1);

final class AuditLogger
{
    public static function record(int $userId, string $action, string $entity, ?int $entityId, array $details = []): void
    {
        $statement = Database::connection()->prepare(
            'INSERT INTO audit_logs (user_id, action, entity, entity_id, details, created_at)
             VALUES (:user_id, :action, :entity, :entity_id, :details, CURRENT_TIMESTAMP)'
        );
        $statement->execute([
            'user_id' => $userId,
            'action' => $action,
            'entity' => $entity,
            'entity_id' => $entityId,
            'details' => json_encode($details, JSON_UNESCAPED_SLASHES | JSON_INVALID_UTF8_SUBSTITUTE),
        ]);
    }
}
