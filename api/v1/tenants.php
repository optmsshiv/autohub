<?php
require_once __DIR__ . '/../core/Response.php';
require_once __DIR__ . '/../core/Middleware.php';
require_once __DIR__ . '/../services/TenantService.php';
header('Content-Type: application/json');
$user = Middleware::auth();
if ($user['role'] !== 'SUPER_ADMIN') Response::error('FORBIDDEN', 'Only SUPER_ADMIN can manage tenants', 403);
try {
    $m = $_SERVER['REQUEST_METHOD'];
    $a = $_GET['action'] ?? '';
    $id = $_GET['id'] ?? '';
    if ($m === 'GET') {
        if ($id) {
            $t = TenantRepository::find($id);
            if (!$t) Response::error('NOT_FOUND', 'Tenant not found', 404);
            Response::ok($t);
        }
        Response::ok(TenantService::list($_GET['search'] ?? ''));
    }
    if ($m === 'POST' && $a === 'toggle-status' && $id) {
        Response::ok(TenantService::toggleStatus($user, $id));
    }
    if ($m === 'POST') {
        Response::ok(TenantService::create($user, Response::input()), ['created' => true]);
    }
    if ($m === 'PUT' && $id) {
        Response::ok(TenantService::update($user, $id, Response::input()));
    }
    Response::error('METHOD_NOT_ALLOWED', 'Method not allowed', 405);
} catch (Exception $e) {
    Response::error('VALIDATION', $e->getMessage(), 422);
}
