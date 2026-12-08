<?php
require_once __DIR__ . '/../core/Database.php';
class TenantRepository
{
    public static function all($search = '')
    {
        if ($search) return Database::select("SELECT *,(SELECT COUNT(*) FROM users WHERE tenant_id=tenants.id) as user_count FROM tenants WHERE name LIKE ? OR slug LIKE ? OR email LIKE ? ORDER BY created_at DESC", ["%$search%", "%$search%", "%$search%"]);
        return Database::select("SELECT *,(SELECT COUNT(*) FROM users WHERE tenant_id=tenants.id) as user_count FROM tenants ORDER BY created_at DESC");
    }
    public static function find($id)
    {
        return Database::selectOne("SELECT * FROM tenants WHERE id=?", [$id]);
    }
    public static function findBySlug($slug)
    {
        return Database::selectOne("SELECT * FROM tenants WHERE slug=?", [$slug]);
    }
    public static function create($d)
    {
        Database::query("INSERT INTO tenants (id,name,slug,email,phone,address,plan,status,created_at) VALUES (?,?,?,?,?,?,?,?,NOW())", [$d['id'], $d['name'], $d['slug'], $d['email'] ?? '', $d['phone'] ?? '', $d['address'] ?? '', $d['plan'] ?? 'BASIC', $d['status'] ?? 'ACTIVE']);
        return $d['id'];
    }
    public static function update($id, $d)
    {
        Database::query("UPDATE tenants SET name=?,email=?,phone=?,address=?,plan=?,status=? WHERE id=?", [$d['name'], $d['email'] ?? '', $d['phone'] ?? '', $d['address'] ?? '', $d['plan'] ?? 'BASIC', $d['status'] ?? 'ACTIVE', $id]);
    }
    public static function setStatus($id, $s)
    {
        Database::query("UPDATE tenants SET status=? WHERE id=?", [$s, $id]);
    }
}
