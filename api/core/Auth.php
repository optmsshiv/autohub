<?php
require_once __DIR__ . '/Database.php';
class Auth
{
    public static function makeToken($u)
    {
        $cfg = require __DIR__ . '/../../config/app.php';
        $p = base64_encode(json_encode(['id' => $u['id'], 'tenant_id' => $u['tenant_id'], 'role' => $u['role'], 'email' => $u['email'], 'name' => $u['name'], 'exp' => time() + $cfg['jwt_expires_days'] * 86400]));
        return $p . '.' . hash_hmac('sha256', $p, $cfg['jwt_secret']);
    }
    public static function user()
    {
        $h = $_SERVER['HTTP_AUTHORIZATION'] ?? '';
        if (strpos($h, 'Bearer ') !== 0) return null;
        $cfg = require __DIR__ . '/../../config/app.php';
        $parts = explode('.', substr($h, 7));
        if (count($parts) !== 2) return null;
        if (hash_hmac('sha256', $parts[0], $cfg['jwt_secret']) !== $parts[1]) return null;
        $d = json_decode(base64_decode($parts[0]), true);
        if (!$d || $d['exp'] < time()) return null;
        return $d;
    }
}
