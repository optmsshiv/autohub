<?php
require_once __DIR__ . '/../repositories/UserRepository.php';
require_once __DIR__ . '/../repositories/TenantRepository.php';
require_once __DIR__ . '/../core/AuditLogger.php';
require_once __DIR__ . '/../core/Validator.php';
class UserService
{
    public static function list($user, $reqTenant = null)
    {
        if ($user['role'] === 'SUPER_ADMIN' && !$reqTenant) return UserRepository::allForSuper($_GET['search'] ?? '');
        $tid = $user['role'] === 'SUPER_ADMIN' ? $reqTenant : $user['tenant_id'];
        return UserRepository::all($tid, $_GET['search'] ?? '');
    }
    public static function create($actor, $in)
    {
        Validator::required($in, ['name', 'email', 'password', 'role']);
        Validator::email($in['email']);
        Validator::role($in['role']);
        if (strlen($in['password']) < 6) throw new Exception('Password must be at least 6 characters');
        if ($in['role'] === 'SUPER_ADMIN' && $actor['role'] !== 'SUPER_ADMIN') throw new Exception('Only SUPER_ADMIN can create SUPER_ADMIN');
        $tid = $actor['role'] === 'SUPER_ADMIN' ? ($in['tenant_id'] ?? $actor['tenant_id']) : $actor['tenant_id'];
        if (!$tid) throw new Exception('Tenant is required');
        if (!TenantRepository::find($tid)) throw new Exception('Tenant not found');
        if (UserRepository::findByEmail(trim($in['email']))) throw new Exception('Email already registered');
        $d = ['id' => 'usr_' . bin2hex(random_bytes(6)), 'tenant_id' => $tid, 'name' => trim($in['name']), 'email' => trim($in['email']), 'phone' => $in['phone'] ?? '', 'password_hash' => password_hash($in['password'], PASSWORD_DEFAULT), 'role' => $in['role'], 'is_active' => 1];
        UserRepository::create($d);
        AuditLogger::log($tid, $actor, 'USER_CREATED', 'users', $d['id'], null, ['name' => $d['name'], 'email' => $d['email'], 'role' => $d['role']]);
        return UserRepository::find($d['id']);
    }
    public static function update($actor, $id, $in)
    {
        $old = UserRepository::find($id);
        if (!$old) throw new Exception('User not found');
        if ($actor['role'] !== 'SUPER_ADMIN' && $old['tenant_id'] !== $actor['tenant_id']) throw new Exception('Cannot edit user of another shop');
        if (!empty($in['role'])) Validator::role($in['role']);
        $m = array_merge($old, $in);
        UserRepository::update($id, $m);
        AuditLogger::log($old['tenant_id'], $actor, 'USER_UPDATED', 'users', $id, ['name' => $old['name'], 'role' => $old['role']], ['name' => $m['name'], 'role' => $m['role']]);
        return UserRepository::find($id);
    }
    public static function resetPassword($actor, $id, $np)
    {
        $u = UserRepository::find($id);
        if (!$u) throw new Exception('User not found');
        if ($actor['role'] !== 'SUPER_ADMIN' && $u['tenant_id'] !== $actor['tenant_id']) throw new Exception('Cannot reset user of another shop');
        if (strlen($np) < 6) throw new Exception('Password must be at least 6 characters');
        UserRepository::setPassword($id, password_hash($np, PASSWORD_DEFAULT));
        AuditLogger::log($u['tenant_id'], $actor, 'USER_PASSWORD_RESET', 'users', $id, null, ['email' => $u['email']]);
        return true;
    }
    public static function toggleActive($actor, $id)
    {
        $u = UserRepository::find($id);
        if (!$u) throw new Exception('User not found');
        if ($actor['role'] !== 'SUPER_ADMIN' && $u['tenant_id'] !== $actor['tenant_id']) throw new Exception('Cannot change user of another shop');
        $new = $u['is_active'] ? 0 : 1;
        UserRepository::setActive($id, $new);
        AuditLogger::log($u['tenant_id'], $actor, 'USER_STATUS_CHANGED', 'users', $id, ['is_active' => $u['is_active']], ['is_active' => $new]);
        return UserRepository::find($id);
    }
}
