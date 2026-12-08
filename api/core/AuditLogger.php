<?php
require_once __DIR__ . '/Database.php';
class AuditLogger
{
    public static function log($tenant_id, $user, $action, $module, $entity_id = null, $old = null, $new = null)
    {
        try {
            Database::query(
                "INSERT INTO audit_logs (id,tenant_id,user_id,user_name,action,module,entity_id,old_value,new_value,ip_address,created_at) VALUES (?,?,?,?,?,?,?,?,?,?,NOW())",
                ['aud_' . bin2hex(random_bytes(8)), $tenant_id, $user['id'] ?? null, $user['name'] ?? ($user['email'] ?? 'System'), $action, $module, $entity_id, $old ? json_encode($old) : null, $new ? json_encode($new) : null, $_SERVER['REMOTE_ADDR'] ?? '']
            );
        } catch (Exception $e) {
        }
    }
}
