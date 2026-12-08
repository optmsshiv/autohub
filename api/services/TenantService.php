<?php
require_once __DIR__ . '/../repositories/TenantRepository.php';
require_once __DIR__ . '/../core/AuditLogger.php';
require_once __DIR__ . '/../core/Validator.php';
class TenantService
{
    public static function list($s = '')
    {
        return TenantRepository::all($s);
    }
    public static function create($user, $in)
    {
        Validator::required($in, ['name', 'slug']);
        Validator::slug($in['slug']);
        if (!empty($in['email'])) Validator::email($in['email']);
        if (TenantRepository::findBySlug($in['slug'])) throw new Exception('Slug already exists');
        $in['id'] = 'tnt_' . bin2hex(random_bytes(6));
        $in['plan'] = $in['plan'] ?? 'BASIC';
        $in['status'] = $in['status'] ?? 'ACTIVE';
        TenantRepository::create($in);
        AuditLogger::log($in['id'], $user, 'TENANT_CREATED', 'tenants', $in['id'], null, $in);
        return TenantRepository::find($in['id']);
    }
    public static function update($user, $id, $in)
    {
        $old = TenantRepository::find($id);
        if (!$old) throw new Exception('Tenant not found');
        Validator::required($in, ['name']);
        $m = array_merge($old, $in);
        TenantRepository::update($id, $m);
        AuditLogger::log($id, $user, 'TENANT_UPDATED', 'tenants', $id, $old, $m);
        return TenantRepository::find($id);
    }
    public static function toggleStatus($user, $id)
    {
        $old = TenantRepository::find($id);
        if (!$old) throw new Exception('Tenant not found');
        $new = $old['status'] === 'ACTIVE' ? 'SUSPENDED' : 'ACTIVE';
        TenantRepository::setStatus($id, $new);
        AuditLogger::log($id, $user, 'TENANT_STATUS_CHANGED', 'tenants', $id, ['status' => $old['status']], ['status' => $new]);
        return TenantRepository::find($id);
    }
}
