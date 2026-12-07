<?php
declare(strict_types=1);
$app = require dirname(__DIR__) . '/config/app.php';
session_name($app['session_name']);
session_start();
if (!isset($_SESSION['user'])) {
    header('Location: login.php');
    exit;
}
$pageTitle = 'Page ' . substr(basename($_SERVER['SCRIPT_NAME']), 5, 2);
require dirname(__DIR__) . '/includes/header.php';
?>
<section class="page-heading"><h1><?= htmlspecialchars($pageTitle, ENT_QUOTES, 'UTF-8') ?></h1></section>
<section class="card"><p>This page is ready for your application content.</p></section>
<?php require dirname(__DIR__) . '/includes/footer.php'; ?>
