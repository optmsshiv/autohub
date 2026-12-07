<?php
declare(strict_types=1);
$app = require dirname(__DIR__) . '/config/app.php';
session_name($app['session_name']);
session_start();
if (!isset($_SESSION['user'])) {
    header('Location: login.php');
    exit;
}
$pageTitle = 'Dashboard';
require dirname(__DIR__) . '/includes/header.php';
?>
<section class="page-heading"><h1>Dashboard</h1><p>Welcome to your Autohub workspace.</p></section>
<section class="card"><h2>Getting started</h2><p>Configure your database, create a user, and use the navigation to explore the starter pages.</p></section>
<?php require dirname(__DIR__) . '/includes/footer.php'; ?>
