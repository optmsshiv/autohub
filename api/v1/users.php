<?php
require_once __DIR__ . '/../core/Response.php';
require_once __DIR__ . '/../core/Middleware.php';
require_once __DIR__ . '/../services/UserService.php';
header('Content-Type: application/json');
$user = Middleware::auth();
try {
    $m = $_SERVER['REQUEST_METHOD'];
    $a = $_GET['action'] ?? '';
    $id = $_GET['id'] ?? '';
    if ($m === 'GET') {
        Middleware::perm($user, 'users:read');
        if ($id) {
            $u = UserRepository::find($id);
            if (!$u) Response::error('NOT_FOUND', 'User not found', 404);
            unset($u['password_hash']);
            Response::ok($u);
        }
        $list = UserService::list($user, $_GET['tenant_id'] ?? null);
        foreach ($list as &$r) unset($r['password_hash']);
        Response::ok($list);
    }
    if ($m === 'POST' && $a === 'reset-password' && $id) {
        Middleware::perm($user, 'users:write');
        UserService::resetPassword($user, $id, Response::input()['password'] ?? '');
        Response::ok(['reset' => true]);
    }
    if ($m === 'POST' && $a === 'toggle-active' && $id) {
        Middleware::perm($user, 'users:write');
        $u = UserService::toggleActive($user, $id);
        unset($u['password_hash']);
        Response::ok($u);
    }
    if ($m === 'POST') {
        Middleware::perm($user, 'users:write');
        $u = UserService::create($user, Response::input());
        unset($u['password_hash']);
        Response::ok($u, ['created' => true]);
    }
    if ($m === 'PUT' && $id) {
        Middleware::perm($user, 'users:write');
        $u = UserService::update($user, $id, Response::input());
        unset($u['password_hash']);
        Response::ok($u);
    }
    Response::error('METHOD_NOT_ALLOWED', 'Method not allowed', 405);
} catch (Exception $e) {
    Response::error('VALIDATION', $e->getMessage(), 422);
}
