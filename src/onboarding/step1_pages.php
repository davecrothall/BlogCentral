<?php
if (empty($_SESSION['customer_id'])) {
    header('Location: /index.php?page=auth/login');
    exit;
}

$page_title = 'Step 1 — Choose Your Pages';

$available_pages = [
    'home'      => 'Home',
    'about'     => 'About',
    'shop'      => 'Shop',
    'partners'  => 'Partners',
    'donations' => 'Donations',
    'blog'      => 'Blog',
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $selected = $_POST['pages'] ?? [];
    $selected = array_intersect(array_keys($available_pages), $selected);
    if (empty($selected)) {
        $selected = ['home'];
    }
    $_SESSION['selected_pages'] = $selected;
    header('Location: /index.php?page=onboarding/step2_domain');
    exit;
}

$current_selection = $_SESSION['selected_pages'] ?? ['home'];
?>
<div class="onboarding-container">
    <div class="onboarding-progress">
        <span class="step active">1. Pages</span>
        <span class="step">2. Domain</span>
        <span class="step">3. Colours</span>
        <span class="step">4. Preview</span>
    </div>

    <h2>Which pages do you need?</h2>
    <p class="subtitle">Select all the pages you want on your website. You can always add more later.</p>

    <form method="POST" action="/index.php?page=onboarding/step1_pages" class="form-card">
        <div class="checkbox-grid">
            <?php foreach ($available_pages as $key => $label): ?>
                <label class="checkbox-card <?= in_array($key, $current_selection) ? 'checked' : '' ?>">
                    <input type="checkbox" name="pages[]" value="<?= $key ?>"
                        <?= in_array($key, $current_selection) ? 'checked' : '' ?>>
                    <span class="checkbox-label"><?= $label ?></span>
                </label>
            <?php endforeach; ?>
        </div>
        <button type="submit" class="btn btn-primary btn-block">Next: Choose Domain &rarr;</button>
    </form>
</div>
