<?php
$pageTitle = 'Admin Dashboard';
require_once __DIR__ . '/_admin_header.php';

$pdo = db();
$tabsCount = (int)$pdo->query("SELECT COUNT(*) AS c FROM tabs")->fetch()['c'];
$slidesCount = (int)$pdo->query("SELECT COUNT(*) AS c FROM slides")->fetch()['c'];
?>

<div class="row g-3">
    <div class="col-md-6">
        <div class="app-card p-4">
            <div class="fw-semibold mb-1">Tabs</div>
            <div class="display-6"><?php echo $tabsCount; ?></div>
            <div class="text-muted small mb-3">Left column items (desktop) / Accordion items (mobile)</div>
            <a href="tabs.php" class="btn btn-outline-primary btn-sm">Manage Tabs</a>
        </div>
    </div>
    <div class="col-md-6">
        <div class="app-card p-4">
            <div class="fw-semibold mb-1">Slides</div>
            <div class="display-6"><?php echo $slidesCount; ?></div>
            <div class="text-muted small mb-3">Middle slider + linked image</div>
            <a href="slides.php" class="btn btn-outline-primary btn-sm">Manage Slides</a>
        </div>
    </div>
</div>

<div class="mt-4 app-card p-4">
    <div class="fw-semibold mb-2">Quick Start</div>
    <ol class="mb-0">
        <li>Create a few Tabs</li>
        <li>Add Slides under each Tab (upload an image or use placeholders)</li>
        <li>Open the Frontend and test Desktop and Mobile views</li>
    </ol>
</div>

<?php require_once __DIR__ . '/_admin_footer.php'; ?>
