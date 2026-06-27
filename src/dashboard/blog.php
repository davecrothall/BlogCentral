<?php
if (empty($_SESSION['customer_id'])) {
    header('Location: /index.php?page=auth/login');
    exit;
}

require_once __DIR__ . '/../../config/db.php';

$page_title  = 'Blog Posts';
$customer_id = $_SESSION['customer_id'];
$db_name     = $_SESSION['db_name'];
$pdo         = getCustomerDB($db_name);
$errors      = [];
$edit_post   = null;

// Handle POST actions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    if ($action === 'add' || $action === 'update') {
        $title   = trim($_POST['title']   ?? '');
        $body    = trim($_POST['body']    ?? '');
        $post_id = (int)($_POST['post_id'] ?? 0);

        if (empty($title)) $errors[] = 'Title is required.';
        if (empty($body))  $errors[] = 'Content is required.';

        if (empty($errors)) {
            if ($action === 'add') {
                $stmt = $pdo->prepare("INSERT INTO blog_posts (title, body, status, created_at) VALUES (?, ?, 'published', NOW())");
                $stmt->execute([$title, $body]);
            } else {
                $stmt = $pdo->prepare("UPDATE blog_posts SET title = ?, body = ?, updated_at = NOW() WHERE id = ?");
                $stmt->execute([$title, $body, $post_id]);
            }
            header('Location: /index.php?page=dashboard/blog');
            exit;
        }
    }

    if ($action === 'delete') {
        $post_id = (int)($_POST['post_id'] ?? 0);
        $stmt    = $pdo->prepare("UPDATE blog_posts SET status = 'draft', updated_at = NOW() WHERE id = ?");
        $stmt->execute([$post_id]);
        header('Location: /index.php?page=dashboard/blog');
        exit;
    }
}

// Load post for editing
if (isset($_GET['edit'])) {
    $stmt     = $pdo->prepare("SELECT * FROM blog_posts WHERE id = ? AND status != 'draft'");
    $stmt->execute([(int)$_GET['edit']]);
    $edit_post = $stmt->fetch(PDO::FETCH_ASSOC);
}

// Fetch all published posts
$posts_stmt = $pdo->query("SELECT id, title, created_at, status FROM blog_posts WHERE status = 'published' ORDER BY created_at DESC");
$posts      = $posts_stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<div class="dashboard-container">
    <div class="dashboard-header">
        <h1>Blog Posts</h1>
        <a href="/index.php?page=dashboard/index" class="btn btn-ghost btn-sm">&larr; Dashboard</a>
    </div>

    <?php if (!empty($errors)): ?>
        <div class="alert alert-error">
            <?php foreach ($errors as $e): ?><p><?= htmlspecialchars($e) ?></p><?php endforeach; ?>
        </div>
    <?php endif; ?>

    <div class="crud-layout">
        <div class="crud-form-panel">
            <h3><?= $edit_post ? 'Edit Post' : 'New Post' ?></h3>
            <form method="POST" action="/index.php?page=dashboard/blog" class="form-card">
                <input type="hidden" name="action" value="<?= $edit_post ? 'update' : 'add' ?>">
                <?php if ($edit_post): ?>
                    <input type="hidden" name="post_id" value="<?= $edit_post['id'] ?>">
                <?php endif; ?>
                <div class="form-group">
                    <label for="title">Post Title</label>
                    <input type="text" id="title" name="title" value="<?= htmlspecialchars($edit_post['title'] ?? '') ?>" required>
                </div>
                <div class="form-group">
                    <label for="body">Content</label>
                    <textarea id="body" name="body" rows="8" required><?= htmlspecialchars($edit_post['body'] ?? '') ?></textarea>
                </div>
                <button type="submit" class="btn btn-primary btn-block"><?= $edit_post ? 'Update Post' : 'Publish Post' ?></button>
                <?php if ($edit_post): ?>
                    <a href="/index.php?page=dashboard/blog" class="btn btn-ghost btn-block">Cancel</a>
                <?php endif; ?>
            </form>
        </div>

        <div class="crud-list-panel">
            <h3>Published Posts (<?= count($posts) ?>)</h3>
            <?php if (empty($posts)): ?>
                <p class="empty-state">No posts yet. Write your first post!</p>
            <?php else: ?>
                <div class="item-list">
                    <?php foreach ($posts as $post): ?>
                    <div class="item-card">
                        <div class="item-info">
                            <strong><?= htmlspecialchars($post['title']) ?></strong>
                            <small><?= date('d M Y', strtotime($post['created_at'])) ?></small>
                        </div>
                        <div class="item-actions">
                            <a href="/index.php?page=dashboard/blog&edit=<?= $post['id'] ?>" class="btn btn-outline btn-xs">Edit</a>
                            <form method="POST" action="/index.php?page=dashboard/blog" style="display:inline;">
                                <input type="hidden" name="action" value="delete">
                                <input type="hidden" name="post_id" value="<?= $post['id'] ?>">
                                <button type="submit" class="btn btn-danger btn-xs"
                                    onclick="return confirm('Move this post to drafts?')">Delete</button>
                            </form>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>
