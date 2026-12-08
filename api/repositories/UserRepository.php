<?php
require_once __DIR__ . '/../core/Database.php';
class UserRepository
{
    public static function all($tid, $search = '')
    {
        if ($search) return Database::select("SELECT id,tenant_id,name,email,phone,role,is_active,last_login_at,created_at FROM users WHERE tenant_id=? AND (name LIKE ? OR email LIKE ?) ORDER BY created_at DESC", [$tid, "%$search%", "%$search%"]);
        return Database::select("SELECT id,tenant_id,name,email,phone,role,is_active,last_login_at,created_at FROM users WHERE tenant_id=? ORDER BY created_at DESC", [$tid]);
    }
    public static function allForSuper($search = '')
    {
        if ($search) return Database::select("SELECT u.id,u.tenant_id,u.name,u.email,u.phone,u.role,u.is_active,u.created_at,t.name as tenant_name FROM users u LEFT JOIN tenants t ON t.id=u.tenant_id WHERE u.name LIKE ? OR u.email LIKE ? ORDER BY u.created_at DESC", ["%$search%", "%$search%"]);
        return Database::select("SELECT u.id,u.tenant_id,u.name,u.email,u.phone,u.role,u.is_active,u.created_at,t.name as tenant_name FROM users u LEFT JOIN tenants t ON t.id=u.tenant_id ORDER BY u.created_at DESC");
    }
    public static function find($id)
    {
        return Database::selectOne("SELECT * FROM users WHERE id=?", [$id]);
    }
    public static function findByEmail($e)
    {
        return Database::selectOne("SELECT * FROM users WHERE email=?", [$e]);
    }
    public static function create($d)
    {
        Database::query("INSERT INTO users (id,tenant_id,name,email,phone,password_hash,role,is_active,created_at) VALUES (?,?,?,?,?,?,?,?,NOW())", [$d['id'], $d['tenant_id'], $d['name'], $d['email'], $d['phone'] ?? '', $d['password_hash'], $d['role'], $d['is_active'] ?? 1]);
        return $d['id'];
    }
    public static function update($id, $d)
    {
        Database::query("UPDATE users SET name=?,phone=?,role=?,is_active=? WHERE id=?", [$d['name'], $d['phone'] ?? '', $d['role'], $d['is_active'] ?? 1, $id]);
    }
    public static function setPassword($id, $h)
    {
        Database::query("UPDATE users SET password_hash=? WHERE id=?", [$h, $id]);
    }
    public static function setActive($id, $v)
    {
        Database::query("UPDATE users SET is_active=? WHERE id=?", [$v, $id]);
    }
    public static function touchLogin($id)
    {
        Database::query("UPDATE users SET last_login_at=NOW() WHERE id=?", [$id]);
    }
}
