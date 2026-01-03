<?php
$pageTitle = 'Tabs';
require_once __DIR__ . '/_admin_header.php';
$pdo = db();

$action = $_GET['action'] ?? 'list';
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $sortOrder = (int)($_POST['sort_order'] ?? 0);

    if ($name === '') {
        flash_set('error', 'Tab name is required.');
        redirect('tabs.php' . ($id ? '?action=edit&id=' . $id : '?action=create'));
    }

    if (isset($_POST['save']) && $action === 'edit' && $id) {
        $stmt = $pdo->prepare("UPDATE tabs SET name = ?, sort_order = ? WHERE id = ?");
        $stmt->execute([$name, $sortOrder, $id]);
        flash_set('success', 'Tab updated.');
        redirect('tabs.php');
    }

    if (isset($_POST['save']) && $action === 'create') {
        $stmt = $pdo->prepare("INSERT INTO tabs (name, sort_order) VALUES (?, ?)");
        $stmt->execute([$name, $sortOrder]);
        flash_set('success', 'Tab created.');
        redirect('tabs.php');
    }
}

if ($action === 'delete' && $id) {
    $stmt = $pdo->prepare("DELETE FROM tabs WHERE id = ?");
    $stmt->execute([$id]);
    flash_set('success', 'Tab deleted (and its slides).');
    redirect('tabs.php');
}

$tabs = $pdo->query("SELECT id, name, sort_order, created_at FROM tabs ORDER BY sort_order ASC, id ASC")->fetchAll();

$tabEdit = null;
if ($action === 'edit' && $id) {
    $stmt = $pdo->prepare("SELECT * FROM tabs WHERE id = ?");
    $stmt->execute([$id]);
    $tabEdit = $stmt->fetch();
    if (!$tabEdit) {
        flash_set('error', 'Tab not found.');
        redirect('tabs.php');
    }
}
?>

<div class="row g-3">
    <div class="col-lg-7">
        <div class="app-card p-3">
            <div class="d-flex align-items-center justify-content-between mb-2">
                <div class="fw-semibold">All Tabs</div>
                <a class="btn btn-sm btn-outline-primary" href="tabs.php?action=create">Create Tab</a>
            </div>

            <div class="table-responsive">
                <table class="table table-sm align-middle admin-table mb-0">
                    <thead>
                        <tr>
                            <th style="width:80px;">ID</th>
                            <th>Name</th>
                            <th style="width:120px;">Sort</th>
                            <th style="width:160px;">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!$tabs): ?>
                            <tr><td colspan="4" class="text-muted">No tabs found.</td></tr>
                        <?php endif; ?>
                        <?php foreach ($tabs as $t): ?>
                            <tr>
                                <td><?php echo (int)$t['id']; ?></td>
                                <td><?php echo e($t['name']); ?></td>
                                <td><?php echo (int)$t['sort_order']; ?></td>
                                <td>
                                    <a class="btn btn-sm btn-outline-secondary" href="tabs.php?action=edit&id=<?php echo (int)$t['id']; ?>">Edit</a>
                                    <a class="btn btn-sm btn-outline-danger"
                                       href="tabs.php?action=delete&id=<?php echo (int)$t['id']; ?>"
                                       onclick="return confirm('Delete this tab? Slides under it will also be deleted.');">
                                        Delete
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

        </div>
    </div>

    <div class="col-lg-5">
        <div class="app-card p-3">
            <div class="fw-semibold mb-2">
                <?php echo $action === 'edit' ? 'Edit Tab' : 'Create Tab'; ?>
            </div>

            <form method="post" action="tabs.php<?php
                echo $action === 'edit' && $id ? '?action=edit&id=' . $id : '?action=create';
            ?>">
                <div class="mb-3">
                    <label class="form-label">Tab Name</label>
                    <input type="text" class="form-control" name="name"
                           value="<?php echo e($tabEdit['name'] ?? ''); ?>"
                           placeholder="e.g., Overview" required />
                </div>

                <div class="mb-3">
                    <label class="form-label">Sort Order</label>
                    <input type="number" class="form-control" name="sort_order"
                           value="<?php echo e((string)($tabEdit['sort_order'] ?? 0)); ?>"
                           min="0" />
                    <div class="form-text">Lower number comes first.</div>
                </div>

                <button class="btn btn-primary" type="submit" name="save">Save</button>
                <a class="btn btn-outline-secondary" href="tabs.php">Cancel</a>
            </form>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/_admin_footer.php'; ?>
