<?php
require_once __DIR__ . '/../../config/db.php';

$page_title = 'Register';
$errors = [];
$input  = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fields = ['first_name', 'last_name', 'email', 'password', 'phone', 'company_name'];
    foreach ($fields as $f) {
        $input[$f] = trim($_POST[$f] ?? '');
    }

    if (empty($input['first_name']))    $errors[] = 'First name is required.';
    if (empty($input['last_name']))     $errors[] = 'Last name is required.';
    if (!filter_var($input['email'], FILTER_VALIDATE_EMAIL)) $errors[] = 'A valid email is required.';
    if (strlen($input['password']) < 8) $errors[] = 'Password must be at least 8 characters.';
    if (empty($input['company_name']))  $errors[] = 'Company name is required.';

    if (empty($errors)) {
        $pdo = getAppDB();
        $check = $pdo->prepare("SELECT id FROM customers WHERE email = ?");
        $check->execute([$input['email']]);
        if ($check->fetch()) {
            $errors[] = 'An account with that email already exists.';
        }
    }

    if (empty($errors)) {
        $pdo    = getAppDB();
        $uuid   = sprintf('%04x%04x-%04x-%04x-%04x-%04x%04x%04x',
            mt_rand(0,0xffff), mt_rand(0,0xffff), mt_rand(0,0xffff),
            mt_rand(0,0x0fff)|0x4000, mt_rand(0,0x3fff)|0x8000,
            mt_rand(0,0xffff), mt_rand(0,0xffff), mt_rand(0,0xffff));
        $hashed = password_hash($input['password'], PASSWORD_BCRYPT);

        $stmt = $pdo->prepare(
            "INSERT INTO customers (uuid, first_name, last_name, email, password_hash, phone, company_name, created_at)
             VALUES (?, ?, ?, ?, ?, ?, ?, NOW())"
        );
        $stmt->execute([
            $uuid,
            $input['first_name'],
            $input['last_name'],
            $input['email'],
            $hashed,
            $input['phone'],
            $input['company_name'],
        ]);

        $customer_id = $pdo->lastInsertId();
        $_SESSION['customer_id']  = $customer_id;
        $_SESSION['first_name']   = $input['first_name'];
        $_SESSION['db_name']      = 'cust_' . $customer_id . '_db';

        header('Location: /index.php?page=onboarding/step1_pages');
        exit;
    }
}
?>
<div class="auth-container">
    <h2>Create Your Account</h2>

    <?php if (!empty($errors)): ?>
        <div class="alert alert-error">
            <ul>
                <?php foreach ($errors as $e): ?>
                    <li><?= htmlspecialchars($e) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <form method="POST" action="/index.php?page=auth/register" class="form-card">
        <div class="form-row">
            <div class="form-group">
                <label for="first_name">First Name</label>
                <input type="text" id="first_name" name="first_name" value="<?= htmlspecialchars($input['first_name'] ?? '') ?>" required>
            </div>
            <div class="form-group">
                <label for="last_name">Last Name</label>
                <input type="text" id="last_name" name="last_name" value="<?= htmlspecialchars($input['last_name'] ?? '') ?>" required>
            </div>
        </div>
        <div class="form-group">
            <label for="email">Email Address</label>
            <input type="email" id="email" name="email" value="<?= htmlspecialchars($input['email'] ?? '') ?>" required>
        </div>
        <div class="form-group">
            <label for="password">Password <small>(min 8 characters)</small></label>
            <input type="password" id="password" name="password" required>
        </div>
        <div class="form-group">
            <label for="phone">Phone Number</label>
            <input type="tel" id="phone" name="phone" value="<?= htmlspecialchars($input['phone'] ?? '') ?>">
        </div>
        <div class="form-group">
            <label for="company_name">Company Name</label>
            <input type="text" id="company_name" name="company_name" value="<?= htmlspecialchars($input['company_name'] ?? '') ?>" required>
        </div>
        <button type="submit" class="btn btn-primary btn-block">Create Account</button>
        <p class="auth-link">Already have an account? <a href="/index.php?page=auth/login">Login</a></p>
    </form>
</div>
