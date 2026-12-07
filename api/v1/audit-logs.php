<?php
declare(strict_types=1);

require_once dirname(__DIR__) . '/core/Database.php';
require_once dirname(__DIR__) . '/core/Auth.php';
require_once dirname(__DIR__) . '/core/Response.php';
require_once dirname(__DIR__) . '/core/Middleware.php';

$app = require dirname(__DIR__, 2) . '/config/app.php';
session_name($app['session_name']);
session_start();
Middleware::requireAuth();
Middleware::requireMethod('GET');

$logs = Database::connection()->query(
    'SELECT al.id, al.user_id, u.name AS user_name, al.action, al.entity, al.entity_id, al.details, al.created_at
     FROM audit_logs al JOIN users u ON u.id = al.user_id ORDER BY al.created_at DESC LIMIT 500'
)->fetchAll();

foreach ($logs as &$log) {
    $log['details'] = json_decode((string) $log['details'], true);
}
unset($log);

Response::json(['data' => $logs]);
