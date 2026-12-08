<?php
require_once __DIR__ . '/../core/Response.php';
require_once __DIR__ . '/../core/Auth.php';
require_once __DIR__ . '/../core/Database.php';
require_once __DIR__ . '/../core/AuditLogger.php';
require_once __DIR__ . '/../repositories/UserRepository.php';
header('Content-Type: application/json');
$action = $_GET['action'] ?? '';
if ($action === 'login' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $in = Response::input();
    $u = UserRepository::findByEmail(trim($in['email'] ?? ''));
    if (!$u || !$u['is_active'] || !password_verify($in['password'] ?? '', $u['password_hash'])) Response::error('INVALID_CREDENTIALS', 'Invalid email or password', 401);
    $t = Database::selectOne("SELECT * FROM tenants WHERE id=?", [$u['tenant_id']]);
    if ($t && $t['status'] !== 'ACTIVE') Response::error('TENANT_SUSPENDED', 'Your shop is suspended. Contact admin.', 403);
    UserRepository::touchLogin($u['id']);
    AuditLogger::log($u['tenant_id'], $u, 'USER_LOGIN', 'auth', $u['id'], null, ['email' => $u['email']]);
    Response::ok(['token' => Auth::makeToken($u), 'user' => ['id' => $u['id'], 'name' => $u['name'], 'email' => $u['email'], 'role' => $u['role'], 'tenant_id' => $u['tenant_id'], 'tenant_name' => $t['name'] ?? '']]);
}
if ($action === 'me') {
    $u = Auth::user();
    if (!$u) Response::error('UNAUTHORIZED', 'Please login', 401);
    Response::ok(['user' => $u]);
}
Response::error('NOT_FOUND', 'Invalid action', 404);
