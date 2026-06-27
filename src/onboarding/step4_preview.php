<?php
if (empty($_SESSION['customer_id'])) {
    header('Location: /index.php?page=auth/login');
    exit;
}

$page_title = 'Step 4 — Preview Your Site';

$colors = $_SESSION['colors'] ?? [
    'primary'   => '#2563eb',
    'secondary' => '#1e40af',
    'accent'    => '#f59e0b',
];

$site_name = '';
require_once __DIR__ . '/../../config/db.php';
$pdo  = getAppDB();
$stmt = $pdo->prepare("SELECT company_name FROM customers WHERE id = ?");
$stmt->execute([$_SESSION['customer_id']]);
$cust = $stmt->fetch(PDO::FETCH_ASSOC);
if ($cust) {
    $site_name = $cust['company_name'];
}
?>
<div class="onboarding-container">
    <div class="onboarding-progress">
        <span class="step done">1. Pages</span>
        <span class="step done">2. Domain</span>
        <span class="step done">3. Colours</span>
        <span class="step active">4. Preview</span>
    </div>

    <h2>Preview Your Website</h2>
    <p class="subtitle">This is how your website will look. When you're happy, submit your order.</p>

    <div class="preview-frame">
        <?php require __DIR__ . '/../../templates/preview.php'; ?>
    </div>

    <form method="POST" action="/index.php?page=onboarding/submit" class="form-card" style="margin-top:2rem;">
        <div class="form-group">
            <label for="special_instructions">Special Instructions <small>(optional)</small></label>
            <textarea id="special_instructions" name="special_instructions" rows="4"
                      placeholder="Any specific requests for our team..."></textarea>
        </div>
        <button type="submit" class="btn btn-primary btn-block">Submit My Order</button>
        <a href="/index.php?page=onboarding/step3_colors" class="btn btn-ghost btn-block">Back: Change Colours</a>
    </form>
</div>
