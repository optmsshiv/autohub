<?php
require_once __DIR__ . '/../core/Response.php';
require_once __DIR__ . '/../core/Middleware.php';
require_once __DIR__ . '/../repositories/AuditLogRepository.php';
header('Content-Type: application/json');
$user = Middleware::auth();
Middleware::perm($user, 'reports:read');
$tid = $user['role'] === 'SUPER_ADMIN' ? ($_GET['tenant_id'] ?? $user['tenant_id']) : $user['tenant_id'];
Response::ok(AuditLogRepository::all($tid, ['module' => $_GET['module'] ?? '', 'search' => $_GET['search'] ?? '']));
