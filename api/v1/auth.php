<?php
declare(strict_types=1);

require_once dirname(__DIR__) . '/core/Database.php';
require_once dirname(__DIR__) . '/core/Auth.php';
require_once dirname(__DIR__) . '/core/Response.php';
require_once dirname(__DIR__) . '/core/Middleware.php';
require_once dirname(__DIR__) . '/core/Validator.php';

$app = require dirname(__DIR__, 2) . '/config/app.php';
session_name($app['session_name']);
session_start();

if (($_SERVER['REQUEST_METHOD'] ?? '') === 'GET') {
    $user = Auth::user();
    Response::json(['user' => $user]);
}

Middleware::requireMethod('POST');
$input = Middleware::jsonInput();
$action = $input['action'] ?? 'login';

if ($action === 'logout') {
    Auth::logout();
    Response::json(['message' => 'Logged out']);
}

$email = filter_var($input['email'] ?? null, FILTER_VALIDATE_EMAIL);
$password = $input['password'] ?? null;
if ($email === false || !is_string($password) || $password === '') {
    Response::json(['error' => 'Valid email and password are required'], 422);
}

if (!Auth::attempt($email, $password)) {
    Response::json(['error' => 'Invalid email or password'], 401);
}

Response::json(['user' => Auth::user()]);
