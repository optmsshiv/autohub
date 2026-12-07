<?php
declare(strict_types=1);

require_once dirname(__DIR__) . '/core/Database.php';
require_once dirname(__DIR__) . '/core/Auth.php';
require_once dirname(__DIR__) . '/core/Response.php';
require_once dirname(__DIR__) . '/core/Validator.php';
require_once dirname(__DIR__) . '/core/Middleware.php';
require_once dirname(__DIR__) . '/core/AuditLogger.php';
require_once dirname(__DIR__) . '/repositories/StockAuditRepository.php';
require_once dirname(__DIR__) . '/services/StockAuditService.php';

$app = require dirname(__DIR__, 2) . '/config/app.php';
session_name($app['session_name']);
session_start();
$user = Middleware::requireAuth();
$service = new StockAuditService(new StockAuditRepository());

if (($_SERVER['REQUEST_METHOD'] ?? '') === 'GET') {
    Response::json(['data' => $service->all()]);
}

Middleware::requireMethod('POST');
$id = $service->create(Middleware::jsonInput(), (int) $user['id']);
if ($id === null) {
    Response::json(['error' => 'A positive product ID and non-negative counted quantity are required'], 422);
}

AuditLogger::record((int) $user['id'], 'created', 'stock_audit', $id);
Response::json(['id' => $id], 201);
