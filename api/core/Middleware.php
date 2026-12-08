<?php
require_once __DIR__ . '/Auth.php';
require_once __DIR__ . '/Response.php';
class Middleware
{
    public static function auth()
    {
        $u = Auth::user();
        if (!$u) Response::error('UNAUTHORIZED', 'Please login', 401);
        return $u;
    }
    public static function perm($user, ...$perms)
    {
        $all = require __DIR__ . '/../../config/permissions.php';
        if (in_array($user['role'], ['SUPER_ADMIN', 'TENANT_ADMIN'])) return true;
        $allowed = $all[$user['role']] ?? [];
        foreach ($perms as $p) {
            if (in_array($p, $allowed) || in_array(explode(':', $p)[0] . ':*', $allowed)) return true;
        }
        Response::error('FORBIDDEN', 'Permission denied: ' . implode(', ', $perms), 403);
    }
}
