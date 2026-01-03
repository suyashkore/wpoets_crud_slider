<?php
$pageTitle = 'Slides';
require_once __DIR__ . '/_admin_header.php';
$pdo = db();

$action = $_GET['action'] ?? 'list';
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

$tabs = $pdo->query("SELECT id, name FROM tabs ORDER BY sort_order ASC, id ASC")->fetchAll();

$uploadDirAbs = realpath(__DIR__ . '/../uploads');
if ($uploadDirAbs === false) {
    $uploadDirAbs = __DIR__ . '/../uploads';
}
ensure_upload_dir($uploadDirAbs);

function save_uploaded_image(string $uploadDirAbs, string $fieldName = 'image'): ?string
{
    if (!isset($_FILES[$fieldName]) || !is_array($_FILES[$fieldName])) return null;
    if ($_FILES[$fieldName]['error'] === UPLOAD_ERR_NO_FILE) return null;
    if ($_FILES[$fieldName]['error'] !== UPLOAD_ERR_OK) {
        throw new RuntimeException('Upload error code: ' . $_FILES[$fieldName]['error']);
    }

    $tmp = $_FILES[$fieldName]['tmp_name'];
    $origName = $_FILES[$fieldName]['name'] ?? '';
    $ext = strtolower(pathinfo($origName, PATHINFO_EXTENSION));

    $allowed = ['jpg','jpeg','png','webp','gif','svg'];
    if (!in_array($ext, $allowed, true)) {
        throw new RuntimeException('Invalid image type. Allowed: ' . implode(', ', $allowed));
    }

    if ($ext !== 'svg') {
        $info = @getimagesize($tmp);
        if ($info === false) {
            throw new RuntimeException('Uploaded file is not a valid image.');
        }
    }

    $safeName = bin2hex(random_bytes(8)) . '.' . $ext;

    // FIX: correct rtrim + directory separator
    $destAbs = rtrim($uploadDirAbs, "/\\") . DIRECTORY_SEPARATOR . $safeName;

    if (!move_uploaded_file($tmp, $destAbs)) {
        throw new RuntimeException('Failed to move uploaded file.');
    }

    return '/uploads/' . $safeName;
}


if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $tabId = (int)($_POST['tab_id'] ?? 0);
    $title = trim($_POST['title'] ?? '');
    $subtitle = trim($_POST['subtitle'] ?? '');
    $body = trim($_POST['body'] ?? '');
    $sortOrder = (int)($_POST['sort_order'] ?? 0);
    $imagePath = trim($_POST['image_path'] ?? '');

    if (!$tabId) {
        flash_set('error', 'Tab is required.');
        redirect('slides.php' . ($id ? '?action=edit&id=' . $id : '?action=create'));
    }
    if ($title === '') {
        flash_set('error', 'Title is required.');
        redirect('slides.php' . ($id ? '?action=edit&id=' . $id : '?action=create'));
    }

    try {
        $uploaded = save_uploaded_image($uploadDirAbs, 'image');
        if ($uploaded) {
            $imagePath = $uploaded;
        }
    } catch (Throwable $e) {
        flash_set('error', $e->getMessage());
        redirect('slides.php' . ($id ? '?action=edit&id=' . $id : '?action=create'));
    }

    if ($imagePath === '') {
        $imagePath = '/assets/img/placeholder-1.svg';
    }

    if (isset($_POST['save']) && $action === 'edit' && $id) {
        $stmt = $pdo->prepare("
            UPDATE slides
            SET tab_id = ?, title = ?, subtitle = ?, body = ?, image_path = ?, sort_order = ?
            WHERE id = ?
        ");
        $stmt->execute([$tabId, $title, $subtitle, $body, $imagePath, $sortOrder, $id]);
        flash_set('success', 'Slide updated.');
        redirect('slides.php');
    }

    if (isset($_POST['save']) && $action === 'create') {
        $stmt = $pdo->prepare("
            INSERT INTO slides (tab_id, title, subtitle, body, image_path, sort_order)
            VALUES (?, ?, ?, ?, ?, ?)
        ");
        $stmt->execute([$tabId, $title, $subtitle, $body, $imagePath, $sortOrder]);
        flash_set('success', 'Slide created.');
        redirect('slides.php');
    }
}

if ($action === 'delete' && $id) {
    $stmt = $pdo->prepare("DELETE FROM slides WHERE id = ?");
    $stmt->execute([$id]);
    flash_set('success', 'Slide deleted.');
    redirect('slides.php');
}

$slideEdit = null;
if ($action === 'edit' && $id) {
    $stmt = $pdo->prepare("SELECT * FROM slides WHERE id = ?");
    $stmt->execute([$id]);
    $slideEdit = $stmt->fetch();
    if (!$slideEdit) {
        flash_set('error', 'Slide not found.');
        redirect('slides.php');
    }
}

$slides = $pdo->query("
    SELECT s.*, t.name AS tab_name
    FROM slides s
    JOIN tabs t ON t.id = s.tab_id
    ORDER BY t.sort_order ASC, s.sort_order ASC, s.id ASC
")->fetchAll();
?>

<?php if (!$tabs): ?>
    <div class="alert alert-warning">
        You must create at least one Tab before adding Slides.
        <a href="tabs.php" class="alert-link">Create Tabs</a>
    </div>
<?php endif; ?>

<div class="row g-3">
    <div class="col-lg-7">
        <div class="app-card p-3">
            <div class="d-flex align-items-center justify-content-between mb-2">
                <div class="fw-semibold">All Slides</div>
                <a class="btn btn-sm btn-outline-primary <?php echo !$tabs ? 'disabled' : ''; ?>" href="slides.php?action=create">Create Slide</a>
            </div>

            <div class="table-responsive">
                <table class="table table-sm align-middle admin-table mb-0">
                    <thead>
                        <tr>
                            <th style="width:80px;">ID</th>
                            <th>Title</th>
                            <th style="width:160px;">Tab</th>
                            <th style="width:80px;">Sort</th>
                            <th style="width:170px;">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!$slides): ?>
                            <tr><td colspan="5" class="text-muted">No slides found.</td></tr>
                        <?php endif; ?>
                        <?php foreach ($slides as $s): ?>
                            <tr>
                                <td><?php echo (int)$s['id']; ?></td>
                                <td>
                                    <div class="fw-semibold"><?php echo e($s['title']); ?></div>
                                    <div class="small text-muted text-truncate" style="max-width: 360px;">
                                        <?php echo e($s['subtitle'] ?? ''); ?>
                                    </div>
                                </td>
                                <td><?php echo e($s['tab_name']); ?></td>
                                <td><?php echo (int)$s['sort_order']; ?></td>
                                <td>
                                    <a class="btn btn-sm btn-outline-secondary" href="slides.php?action=edit&id=<?php echo (int)$s['id']; ?>">Edit</a>
                                    <a class="btn btn-sm btn-outline-danger"
                                       href="slides.php?action=delete&id=<?php echo (int)$s['id']; ?>"
                                       onclick="return confirm('Delete this slide?');">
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
                <?php echo $action === 'edit' ? 'Edit Slide' : 'Create Slide'; ?>
            </div>

            <form method="post" enctype="multipart/form-data" action="slides.php<?php
                echo $action === 'edit' && $id ? '?action=edit&id=' . $id : '?action=create';
            ?>">
                <div class="mb-3">
                    <label class="form-label">Tab</label>
                    <select class="form-select" name="tab_id" required <?php echo !$tabs ? 'disabled' : ''; ?>>
                        <option value="">Select Tab</option>
                        <?php foreach ($tabs as $t): ?>
                            <?php $selected = ($slideEdit && (int)$slideEdit['tab_id'] === (int)$t['id']) ? 'selected' : ''; ?>
                            <option value="<?php echo (int)$t['id']; ?>" <?php echo $selected; ?>>
                                <?php echo e($t['name']); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Title</label>
                    <input class="form-control" type="text" name="title" required
                           value="<?php echo e($slideEdit['title'] ?? ''); ?>"
                           placeholder="e.g., Slide headline" />
                </div>

                <div class="mb-3">
                    <label class="form-label">Subtitle</label>
                    <input class="form-control" type="text" name="subtitle"
                           value="<?php echo e($slideEdit['subtitle'] ?? ''); ?>"
                           placeholder="Optional short line" />
                </div>

                <div class="mb-3">
                    <label class="form-label">Body</label>
                    <textarea class="form-control" name="body" rows="4" placeholder="Optional details"><?php
                        echo e($slideEdit['body'] ?? '');
                    ?></textarea>
                </div>

                <div class="mb-3">
                    <label class="form-label">Sort Order</label>
                    <input type="number" class="form-control" name="sort_order"
                           value="<?php echo e((string)($slideEdit['sort_order'] ?? 0)); ?>"
                           min="0" />
                </div>

                <div class="mb-3">
                    <label class="form-label">Image Upload (optional)</label>
                    <input class="form-control" type="file" name="image" accept=".jpg,.jpeg,.png,.webp,.gif,.svg" />
                    <div class="form-text">If uploaded, it will be stored under /uploads/.</div>
                </div>

                <div class="mb-3">
                    <label class="form-label">Or Image Path / URL</label>
                    <input class="form-control" type="text" name="image_path"
                           value="<?php echo e($slideEdit['image_path'] ?? ''); ?>"
                           placeholder="/assets/img/placeholder-2.svg or https://..." />
                    <div class="form-text">If both upload and path are provided, upload wins.</div>
                </div>

                <button class="btn btn-primary <?php echo !$tabs ? 'disabled' : ''; ?>" type="submit" name="save">Save</button>
                <a class="btn btn-outline-secondary" href="slides.php">Cancel</a>
            </form>

            <?php if ($slideEdit): ?>
                <hr>
                <div class="small text-muted mb-1">Current Image Preview</div>
                <div class="image-square" style="max-width: 220px;">
                    <?php
                    $previewPath = $slideEdit['image_path'] ?: '/assets/img/placeholder-1.svg';
                    // Fix for localhost subdirectory: if path starts with /, prepend .. to go up from admin/
                    if (strpos($previewPath, '/') === 0 && substr($previewPath, 0, 2) !== '//') {
                        $previewPath = '..' . $previewPath;
                    }
                    ?>
                    <img src="<?php echo e($previewPath); ?>" alt="Current image">
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/_admin_footer.php'; ?>
