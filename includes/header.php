<?php
declare(strict_types=1);
$appConfig = require dirname(__DIR__) . '/config/app.php';
$pageTitle = isset($pageTitle) ? $pageTitle . ' | ' . $appConfig['name'] : $appConfig['name'];
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= htmlspecialchars($pageTitle, ENT_QUOTES, 'UTF-8') ?></title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
<div class="app-shell">
    <?php require __DIR__ . '/sidebar.php'; ?>
    <main class="main-content">
        <header class="topbar"><a href="dashboard.php"><?= htmlspecialchars($appConfig['name'], ENT_QUOTES, 'UTF-8') ?></a></header>
        <div id="toast" class="toast" role="status" aria-live="polite"></div>
