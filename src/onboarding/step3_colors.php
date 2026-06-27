<?php
if (empty($_SESSION['customer_id'])) {
    header('Location: /index.php?page=auth/login');
    exit;
}

$page_title = 'Step 3 — Brand Colours';
$errors     = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $colors = [
        'primary'   => trim($_POST['primary']   ?? '#2563eb'),
        'secondary' => trim($_POST['secondary'] ?? '#1e40af'),
        'accent'    => trim($_POST['accent']    ?? '#f59e0b'),
    ];

    foreach ($colors as $key => $val) {
        if (!preg_match('/^#[0-9a-fA-F]{6}$/', $val)) {
            $errors[] = ucfirst($key) . ' colour must be a valid hex code (e.g. #2563eb).';
        }
    }

    if (empty($errors)) {
        $_SESSION['colors'] = $colors;
        header('Location: /index.php?page=onboarding/step4_preview');
        exit;
    }
}

$current = $_SESSION['colors'] ?? [
    'primary'   => '#2563eb',
    'secondary' => '#1e40af',
    'accent'    => '#f59e0b',
];
?>
<div class="onboarding-container">
    <div class="onboarding-progress">
        <span class="step done">1. Pages</span>
        <span class="step done">2. Domain</span>
        <span class="step active">3. Colours</span>
        <span class="step">4. Preview</span>
    </div>

    <h2>Choose Your Brand Colours</h2>
    <p class="subtitle">Pick the colours that represent your brand. These will be applied to your website.</p>

    <?php if (!empty($errors)): ?>
        <div class="alert alert-error">
            <?php foreach ($errors as $e): ?><p><?= htmlspecialchars($e) ?></p><?php endforeach; ?>
        </div>
    <?php endif; ?>

    <form method="POST" action="/index.php?page=onboarding/step3_colors" class="form-card">
        <?php
        $color_fields = [
            'primary'   => 'Primary Colour',
            'secondary' => 'Secondary Colour',
            'accent'    => 'Accent Colour',
        ];
        foreach ($color_fields as $key => $label):
            $val = htmlspecialchars($current[$key]);
        ?>
        <div class="form-group color-field-group">
            <label><?= $label ?></label>
            <div class="color-input-row">
                <input type="color"
                       id="color_picker_<?= $key ?>"
                       class="color-picker"
                       data-target="<?= $key ?>"
                       value="<?= $val ?>">
                <input type="text"
                       id="<?= $key ?>"
                       name="<?= $key ?>"
                       class="color-hex-input"
                       data-source="<?= $key ?>"
                       value="<?= $val ?>"
                       maxlength="7"
                       placeholder="#000000">
            </div>
        </div>
        <?php endforeach; ?>

        <button type="submit" class="btn btn-primary btn-block">Next: Preview Your Site &rarr;</button>
        <a href="/index.php?page=onboarding/step2_domain" class="btn btn-ghost btn-block">Back</a>
    </form>
</div>
