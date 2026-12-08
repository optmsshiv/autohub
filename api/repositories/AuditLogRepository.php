<?php
require_once __DIR__ . '/../core/Database.php';
class AuditLogRepository
{
    public static function all($tid, $f = [], $limit = 100)
    {
        $sql = "SELECT * FROM audit_logs WHERE tenant_id=?";
        $p = [$tid];
        if (!empty($f['module'])) {
            $sql .= " AND module=?";
            $p[] = $f['module'];
        }
        if (!empty($f['search'])) {
            $sql .= " AND (user_name LIKE ? OR action LIKE ?)";
            $p[] = "%{$f['search']}%";
            $p[] = "%{$f['search']}%";
        }
        $sql .= " ORDER BY created_at DESC LIMIT $limit";
        return Database::select($sql, $p);
    }
}
