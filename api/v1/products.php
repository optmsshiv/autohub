<?php
declare(strict_types=1);

require_once dirname(__DIR__) . '/core/Database.php';
require_once dirname(__DIR__) . '/core/Auth.php';
require_once dirname(__DIR__) . '/core/Response.php';
require_once dirname(__DIR__) . '/core/Validator.php';
require_once dirname(__DIR__) . '/core/Middleware.php';
require_once dirname(__DIR__) . '/core/AuditLogger.php';
require_once dirname(__DIR__) . '/repositories/ProductRepository.php';
require_once dirname(__DIR__) . '/services/ProductService.php';

$app = require dirname(__DIR__, 2) . '/config/app.php';
session_name($app['session_name']);
session_start();
$user = Middleware::requireAuth();
$service = new ProductService(new ProductRepository());

if (($_SERVER['REQUEST_METHOD'] ?? '') === 'GET') {
    Response::json(['data' => $service->all()]);
}

Middleware::requireMethod('POST');
$id = $service->create(Middleware::jsonInput());
if ($id === null) {
    Response::json(['error' => 'Name, SKU, non-negative quantity, and non-negative unit price are required'], 422);
}

AuditLogger::record((int) $user['id'], 'created', 'product', $id);
Response::json(['id' => $id], 201);
