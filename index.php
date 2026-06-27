<?php
declare(strict_types=1);
ini_set('display_errors', '0');
ini_set('log_errors', '1');
error_reporting(E_ALL);
date_default_timezone_set('Africa/Johannesburg');

require __DIR__ . '/config/tenant.php';   // sets $tenant
require __DIR__ . '/db.php';              // uses $tenant for DB connection

$error        = null;
$posts        = [];
$totalPosts   = 0;
$postsPerPage = 8;
$currentPage  = isset($_GET['page']) ? max(1, (int)$_GET['page']) : 1;
$offset       = ($currentPage - 1) * $postsPerPage;

try {
    $pdo = get_db_connection();

    $countStmt = $pdo->query(
        "SELECT COUNT(*) AS total FROM posts WHERE status = 'published' AND deleted_at IS NULL"
    );
    $totalPosts = (int)$countStmt->fetch()['total'];

    $stmt = $pdo->prepare(
        "SELECT id, title, slug, excerpt, image_url, published_at
         FROM posts
         WHERE status = 'published' AND deleted_at IS NULL
         ORDER BY published_at DESC, created_at DESC
         LIMIT :limit OFFSET :offset"
    );
    $stmt->bindValue(':limit',  $postsPerPage, PDO::PARAM_INT);
    $stmt->bindValue(':offset', $offset,       PDO::PARAM_INT);
    $stmt->execute();
    $posts = $stmt->fetchAll();

    $totalPages = (int)ceil($totalPosts / $postsPerPage);
} catch (PDOException $e) {
    error_log('Blog index DB error: ' . $e->getMessage());
    $error = 'user-friendly';
}

// Tenant branding
$siteName     = htmlspecialchars($tenant['site_name'],  ENT_QUOTES, 'UTF-8');
$parentUrl    = htmlspecialchars($tenant['parent_url'], ENT_QUOTES, 'UTF-8');
$canonicalUrl = 'https://' . htmlspecialchars($tenant['domain'], ENT_QUOTES, 'UTF-8') . '/';
$stylesheetUrl = $tenant['stylesheet_url'] ?? null;
$logoUrl      = $tenant['logo_url'] ?? null;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $siteName ?> | Insights</title>
    <meta name="description" content="Read the latest <?= $siteName ?> articles on managed IT, automation, AI, and cloud solutions.">
    <link rel="canonical" href="<?= $canonicalUrl ?>">

    <!-- Base blog styles -->
    <link rel="stylesheet" href="./styles.css">

    <?php if ($stylesheetUrl): ?>
    <!-- Tenant stylesheet — overrides brand colours/fonts -->
    <link rel="stylesheet" href="<?= htmlspecialchars($stylesheetUrl, ENT_QUOTES, 'UTF-8') ?>">
    <?php endif; ?>
</head>
<body>

<?php /* ---- NAVBAR ---- */ ?>
<nav class="navbar">
    <a href="<?= $parentUrl ?>" class="nav-logo">
        <?php if ($logoUrl): ?>
            <img src="<?= htmlspecialchars($logoUrl, ENT_QUOTES, 'UTF-8') ?>" alt="<?= $siteName ?> logo" height="36">
        <?php else: ?>
            <?= $siteName ?>
        <?php endif; ?>
    </a>
    <a href="<?= $canonicalUrl ?>" class="nav-blog-link">Blog</a>
</nav>

<?php /* ---- HERO ---- */ ?>
<header class="hero">
    <h1><?= $siteName ?></h1>
    <p>Insights, guides and news from the <?= $siteName ?> team.</p>
</header>

<?php /* ---- POSTS GRID ---- */ ?>
<main class="container">
<?php if ($error): ?>
    <p class="error-message">Could not load posts right now. Please try again shortly.</p>
<?php elseif (empty($posts)): ?>
    <p class="no-posts">No posts published yet. Check back soon!</p>
<?php else: ?>
    <div class="posts-grid">
    <?php foreach ($posts as $post): ?>
        <article class="post-card">
            <?php if ($post['image_url']): ?>
                <a href="/post.php?slug=<?= urlencode($post['slug']) ?>">
                    <img src="<?= htmlspecialchars($post['image_url'], ENT_QUOTES, 'UTF-8') ?>"
                         alt="<?= htmlspecialchars($post['title'], ENT_QUOTES, 'UTF-8') ?>"
                         class="post-card__image" loading="lazy">
                </a>
            <?php endif; ?>
            <div class="post-card__body">
                <h2 class="post-card__title">
                    <a href="/post.php?slug=<?= urlencode($post['slug']) ?>">
                        <?= htmlspecialchars($post['title'], ENT_QUOTES, 'UTF-8') ?>
                    </a>
                </h2>
                <?php if ($post['excerpt']): ?>
                    <p class="post-card__excerpt"><?= htmlspecialchars($post['excerpt'], ENT_QUOTES, 'UTF-8') ?></p>
                <?php endif; ?>
                <time class="post-card__date" datetime="<?= $post['published_at'] ?>">
                    <?= date('j F Y', strtotime($post['published_at'])) ?>
                </time>
            </div>
        </article>
    <?php endforeach; ?>
    </div>

    <?php /* ---- PAGINATION ---- */ ?>
    <?php if (isset($totalPages) && $totalPages > 1): ?>
    <nav class="pagination" aria-label="Page navigation">
        <?php if ($currentPage > 1): ?>
            <a href="?page=<?= $currentPage - 1 ?>" class="pagination__link">&laquo; Previous</a>
        <?php endif; ?>
        <?php for ($i = 1; $i <= $totalPages; $i++): ?>
            <a href="?page=<?= $i ?>"
               class="pagination__link <?= $i === $currentPage ? 'pagination__link--active' : '' ?>">
                <?= $i ?>
            </a>
        <?php endfor; ?>
        <?php if ($currentPage < $totalPages): ?>
            <a href="?page=<?= $currentPage + 1 ?>" class="pagination__link">Next &raquo;</a>
        <?php endif; ?>
    </nav>
    <?php endif; ?>
<?php endif; ?>
</main>

<footer class="site-footer">
    <p>&copy; <?= date('Y') ?> <?= $siteName ?>. All rights reserved.
       &nbsp;|&nbsp; <a href="<?= $parentUrl ?>">Back to main site</a>
    </p>
</footer>

</body>
</html>
