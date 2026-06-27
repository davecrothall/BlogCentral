<?php
if (empty($_SESSION['customer_id'])) {
    header('Location: /index.php?page=auth/login');
    exit;
}

require_once __DIR__ . '/../../config/db.php';

$page_title  = 'Partners';
$customer_id = $_SESSION['customer_id'];
$db_name     = $_SESSION['db_name'];
$pdo         = getCustomerDB($db_name);
$errors      = [];
$edit_item   = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action    = $_POST['action']    ?? '';
    $item_id   = (int)($_POST['item_id'] ?? 0);
    $name      = trim($_POST['name']      ?? '');
    $website   = trim($_POST['website']   ?? '');
    $logo_url  = trim($_POST['logo_url']  ?? '');
    $description = trim($_POST['description'] ?? '');

    if (in_array($action, ['add', 'update'])) {
        if (empty($name)) $errors[] = 'Partner name is required.';

        if (empty($errors)) {
            if ($action === 'add') {
                $stmt = $pdo->prepare(
                    "INSERT INTO partners (name, website, logo_url, description, active, created_at)
                     VALUES (?, ?, ?, ?, 1, NOW())"
                );
                $stmt->execute([$name, $website, $logo_url, $description]);
            } else {
                $stmt = $pdo->prepare(
                    "UPDATE partners SET name = ?, website = ?, logo_url = ?, description = ?, updated_at = NOW()
                     WHERE id = ?"
                );
                $stmt->execute([$name, $website, $logo_url, $description, $item_id]);
            }
            header('Location: /index.php?page=dashboard/partners');
            exit;
        }
    }

    if ($action === 'delete') {
        $stmt = $pdo->prepare("UPDATE partners SET active = 0, updated_at = NOW() WHERE id = ?");
        $stmt->execute([$item_id]);
        header('Location: /index.php?page=dashboard/partners');
        exit;
    }
}

if (isset($_GET['edit'])) {
    $stmt     = $pdo->prepare("SELECT * FROM partners WHERE id = ? AND active = 1");
    $stmt->execute([(int)$_GET['edit']]);
    $edit_item = $stmt->fetch(PDO::FETCH_ASSOC);
}

$items_stmt = $pdo->query("SELECT id, name, website, logo_url, created_at FROM partners WHERE active = 1 ORDER BY name ASC");
$items      = $items_stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<div class="dashboard-container">
    <div class="dashboard-header">
        <h1>Partners</h1>
        <a href="/index.php?page=dashboard/index" class="btn btn-ghost btn-sm">&larr; Dashboard</a>
    </div>

    <?php if (!empty($errors)): ?>
        <div class="alert alert-error">
            <?php foreach ($errors as $e): ?><p><?= htmlspecialchars($e) ?></p><?php endforeach; ?>
        </div>
    <?php endif; ?>

    <div class="crud-layout">
        <div class="crud-form-panel">
            <h3><?= $edit_item ? 'Edit Partner' : 'Add Partner' ?></h3>
            <form method="POST" action="/index.php?page=dashboard/partners" class="form-card">
                <input type="hidden" name="action" value="<?= $edit_item ? 'update' : 'add' ?>">
                <?php if ($edit_item): ?>
                    <input type="hidden" name="item_id" value="<?= $edit_item['id'] ?>">
                <?php endif; ?>
                <div class="form-group">
                    <label for="name">Partner Name</label>
                    <input type="text" id="name" name="name" value="<?= htmlspecialchars($edit_item['name'] ?? '') ?>" required>
                </div>
                <div class="form-group">
                    <label for="website">Website URL</label>
                    <input type="url" id="website" name="website" value="<?= htmlspecialchars($edit_item['website'] ?? '') ?>" placeholder="https://example.com">
                </div>
                <div class="form-group">
                    <label for="logo_url">Logo URL</label>
                    <input type="url" id="logo_url" name="logo_url" value="<?= htmlspecialchars($edit_item['logo_url'] ?? '') ?>" placeholder="https://example.com/logo.png">
                </div>
                <div class="form-group">
                    <label for="description">Description</label>
                    <textarea id="description" name="description" rows="3"><?= htmlspecialchars($edit_item['description'] ?? '') ?></textarea>
                </div>
                <button type="submit" class="btn btn-primary btn-block"><?= $edit_item ? 'Update Partner' : 'Add Partner' ?></button>
                <?php if ($edit_item): ?>
                    <a href="/index.php?page=dashboard/partners" class="btn btn-ghost btn-block">Cancel</a>
                <?php endif; ?>
            </form>
        </div>

        <div class="crud-list-panel">
            <h3>Active Partners (<?= count($items) ?>)</h3>
            <?php if (empty($items)): ?>
                <p class="empty-state">No partners yet. Add your first partner!</p>
            <?php else: ?>
                <div class="item-list">
                    <?php foreach ($items as $item): ?>
                    <div class="item-card">
                        <div class="item-info">
                            <strong><?= htmlspecialchars($item['name']) ?></strong>
                            <?php if ($item['website']): ?>
                                <small><a href="<?= htmlspecialchars($item['website']) ?>" target="_blank"><?= htmlspecialchars($item['website']) ?></a></small>
                            <?php endif; ?>
                        </div>
                        <div class="item-actions">
                            <a href="/index.php?page=dashboard/partners&edit=<?= $item['id'] ?>" class="btn btn-outline btn-xs">Edit</a>
                            <form method="POST" action="/index.php?page=dashboard/partners" style="display:inline;">
                                <input type="hidden" name="action" value="delete">
                                <input type="hidden" name="item_id" value="<?= $item['id'] ?>">
                                <button type="submit" class="btn btn-danger btn-xs"
                                    onclick="return confirm('Remove this partner?')">Remove</button>
                            </form>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>
