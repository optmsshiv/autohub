<?php
declare(strict_types=1);
$app = require dirname(__DIR__) . '/config/app.php';
session_name($app['session_name']);
session_start();
if (isset($_SESSION['user'])) {
    header('Location: dashboard.php');
    exit;
}
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Sign in | <?= htmlspecialchars($app['name'], ENT_QUOTES, 'UTF-8') ?></title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body class="login-page">
<main class="login-card">
    <h1>Sign in</h1>
    <form id="login-form">
        <label>Email <input type="email" name="email" autocomplete="username" required></label>
        <label>Password <input type="password" name="password" autocomplete="current-password" required></label>
        <button type="submit">Sign in</button>
        <p id="login-error" class="error" role="alert"></p>
    </form>
</main>
<script src="../assets/js/api.js"></script>
<script src="../assets/js/app.js"></script>
</body>
</html>
