<?php
if (empty($_SESSION['customer_id'])) {
    header('Location: /index.php?page=auth/login');
    exit;
}

require_once __DIR__ . '/../../config/db.php';

$page_title  = 'Dashboard';
$customer_id = $_SESSION['customer_id'];
$first_name  = $_SESSION['first_name'] ?? '';
$pdo         = getAppDB();

// Fetch website details
$ws_stmt = $pdo->prepare("SELECT w.status, w.domain, w.db_name, w.created_at FROM websites w WHERE w.customer_id = ? LIMIT 1");
$ws_stmt->execute([$customer_id]);
$website = $ws_stmt->fetch(PDO::FETCH_ASSOC);

$status_labels = [
    'pending'     => ['label' => 'Pending Review',  'class' => 'badge-warning'],
    'in_progress' => ['label' => 'In Progress',     'class' => 'badge-info'],
    'live'        => ['label' => 'Live',             'class' => 'badge-success'],
    'on_hold'     => ['label' => 'On Hold',          'class' => 'badge-error'],
];
$current_status = $website['status'] ?? 'pending';
$badge          = $status_labels[$current_status] ?? $status_labels['pending'];
?>
<div class="dashboard-container">
    <div class="dashboard-header">
        <h1>Welcome back, <?= htmlspecialchars($first_name) ?>!</h1>
        <p class="dashboard-sub">Here's an overview of your website project.</p>
    </div>

    <?php if ($website): ?>
    <div class="dashboard-grid">
        <div class="dash-card">
            <h3>Website Status</h3>
            <span class="badge <?= $badge['class'] ?>"><?= $badge['label'] ?></span>
            <p class="dash-meta">Domain: <strong><?= htmlspecialchars($website['domain']) ?></strong></p>
            <p class="dash-meta">Created: <?= date('d M Y', strtotime($website['created_at'])) ?></p>
        </div>

        <div class="dash-card">
            <h3>Manage Content</h3>
            <ul class="dash-links">
                <li><a href="/index.php?page=dashboard/blog" class="btn btn-outline btn-sm">Blog Posts</a></li>
                <li><a href="/index.php?page=dashboard/partners" class="btn btn-outline btn-sm">Partners</a></li>
                <li><a href="/index.php?page=dashboard/settings" class="btn btn-outline btn-sm">Site Settings</a></li>
            </ul>
        </div>

        <div class="dash-card">
            <h3>Need Help?</h3>
            <p>Contact us at <a href="mailto:dev1@bytefusion.co.za">dev1@bytefusion.co.za</a></p>
            <p>We typically respond within 1 business day.</p>
        </div>
    </div>
    <?php else: ?>
    <div class="alert alert-info">
        <p>Your website order has not been submitted yet. <a href="/index.php?page=onboarding/step1_pages">Complete your order &rarr;</a></p>
    </div>
    <?php endif; ?>
</div>
