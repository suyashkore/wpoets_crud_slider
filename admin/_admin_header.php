<?php
$pageTitle = isset($pageTitle) ? $pageTitle : 'Admin';
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../config/helpers.php';
require_once __DIR__ . '/../partials/header.php';
?>
<div class="container">
    <div class="d-flex align-items-center justify-content-between mb-3">
        <div>
            <h1 class="h4 mb-0"><?php echo e($pageTitle); ?></h1>
            <div class="small text-muted">Manage Tabs and Slides</div>
        </div>
        <div class="d-flex gap-2">
            <a class="btn btn-outline-secondary btn-sm" href="index.php">Frontend</a>
            <a class="btn btn-primary btn-sm" href="tabs.php">Tabs</a>
            <a class="btn btn-primary btn-sm" href="slides.php">Slides</a>
        </div>
    </div>

    <?php if ($msg = flash_get('success')): ?>
        <div class="alert alert-success"><?php echo e($msg); ?></div>
    <?php endif; ?>
    <?php if ($msg = flash_get('error')): ?>
        <div class="alert alert-danger"><?php echo e($msg); ?></div>
    <?php endif; ?>
