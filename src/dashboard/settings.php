<?php
if (empty($_SESSION['customer_id'])) {
    header('Location: /index.php?page=auth/login');
    exit;
}

require_once __DIR__ . '/../../config/db.php';

$page_title  = 'Site Settings';
$customer_id = $_SESSION['customer_id'];
$db_name     = $_SESSION['db_name'];
$pdo         = getCustomerDB($db_name);
$errors      = [];
$success     = '';

// Load current settings
$settings_row = $pdo->query("SELECT * FROM settings LIMIT 1")->fetch(PDO::FETCH_ASSOC);
$current = [
    'site_name'    => $settings_row['site_name']    ?? '',
    'tagline'      => $settings_row['tagline']      ?? '',
    'primary'      => $settings_row['color_primary']   ?? '#2563eb',
    'secondary'    => $settings_row['color_secondary'] ?? '#1e40af',
    'accent'       => $settings_row['color_accent']    ?? '#f59e0b',
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $site_name = trim($_POST['site_name'] ?? '');
    $tagline   = trim($_POST['tagline']   ?? '');
    $colors    = [
        'primary'   => trim($_POST['primary']   ?? '#2563eb'),
        'secondary' => trim($_POST['secondary'] ?? '#1e40af'),
        'accent'    => trim($_POST['accent']    ?? '#f59e0b'),
    ];

    if (empty($site_name)) $errors[] = 'Site name is required.';
    foreach ($colors as $key => $val) {
        if (!preg_match('/^#[0-9a-fA-F]{6}$/', $val)) {
            $errors[] = ucfirst($key) . ' colour must be a valid hex code.';
        }
    }

    if (empty($errors)) {
        if ($settings_row) {
            $stmt = $pdo->prepare(
                "UPDATE settings SET site_name = ?, tagline = ?, color_primary = ?, color_secondary = ?, color_accent = ?, updated_at = NOW()
                 WHERE id = ?"
            );
            $stmt->execute([$site_name, $tagline, $colors['primary'], $colors['secondary'], $colors['accent'], $settings_row['id']]);
        } else {
            $stmt = $pdo->prepare(
                "INSERT INTO settings (site_name, tagline, color_primary, color_secondary, color_accent, created_at)
                 VALUES (?, ?, ?, ?, ?, NOW())"
            );
            $stmt->execute([$site_name, $tagline, $colors['primary'], $colors['secondary'], $colors['accent']]);
        }
        $success = 'Settings saved successfully.';
        $current = array_merge($current, [
            'site_name' => $site_name,
            'tagline'   => $tagline,
        ], $colors);
    }
}
?>
<div class="dashboard-container">
    <div class="dashboard-header">
        <h1>Site Settings</h1>
        <a href="/index.php?page=dashboard/index" class="btn btn-ghost btn-sm">&larr; Dashboard</a>
    </div>

    <?php if ($success): ?>
        <div class="alert alert-success"><?= htmlspecialchars($success) ?></div>
    <?php endif; ?>
    <?php if (!empty($errors)): ?>
        <div class="alert alert-error">
            <?php foreach ($errors as $e): ?><p><?= htmlspecialchars($e) ?></p><?php endforeach; ?>
        </div>
    <?php endif; ?>

    <form method="POST" action="/index.php?page=dashboard/settings" class="form-card settings-form">
        <h3>General</h3>
        <div class="form-group">
            <label for="site_name">Site Name</label>
            <input type="text" id="site_name" name="site_name" value="<?= htmlspecialchars($current['site_name']) ?>" required>
        </div>
        <div class="form-group">
            <label for="tagline">Tagline</label>
            <input type="text" id="tagline" name="tagline" value="<?= htmlspecialchars($current['tagline']) ?>" placeholder="Your business tagline">
        </div>

        <h3 style="margin-top:2rem;">Brand Colours</h3>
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

        <button type="submit" class="btn btn-primary btn-block" style="margin-top:1.5rem;">Save Settings</button>
    </form>
</div>
