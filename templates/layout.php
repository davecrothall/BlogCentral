<?php
$page_title = $page_title ?? 'ByteFusionWeb';
$is_logged_in = !empty($_SESSION['customer_id']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($page_title) ?> | ByteFusionWeb</title>
    <link rel="stylesheet" href="/assets/css/style.css">
</head>
<body>
    <nav class="navbar">
        <div class="nav-brand">
            <a href="/index.php?page=dashboard/index"><img src="/assets/bytefusion-icon.svg" alt="ByteFusionWeb" style="height:36px;vertical-align:middle;margin-right:8px;">ByteFusionWeb</a>
        </div>
        <ul class="nav-links">
            <?php if ($is_logged_in): ?>
                <li><a href="/index.php?page=dashboard/index">Dashboard</a></li>
                <li><a href="/index.php?page=dashboard/blog">Blog</a></li>
                <li><a href="/index.php?page=dashboard/partners">Partners</a></li>
                <li><a href="/index.php?page=dashboard/settings">Settings</a></li>
                <li><a href="/index.php?page=auth/logout" class="btn btn-outline">Logout</a></li>
            <?php else: ?>
                <li><a href="/index.php?page=auth/login">Login</a></li>
                <li><a href="/index.php?page=auth/register" class="btn btn-primary">Register</a></li>
            <?php endif; ?>
        </ul>
    </nav>

    <main class="main-content">
        <?php if (!empty($_SESSION['flash_message'])): ?>
            <div class="alert alert-<?= htmlspecialchars($_SESSION['flash_type'] ?? 'info') ?>">
                <?= htmlspecialchars($_SESSION['flash_message']) ?>
            </div>
            <?php unset($_SESSION['flash_message'], $_SESSION['flash_type']); ?>
        <?php endif; ?>

        <?= $content ?>
    </main>

    <footer class="footer">
        <p>&copy; <?= date('Y') ?> ByteFusionWeb. All rights reserved.</p>
    </footer>

    <script src="/assets/js/colorpicker.js"></script>
</body>
</html>
