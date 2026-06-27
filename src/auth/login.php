<?php
require_once __DIR__ . '/../../config/db.php';

$page_title = 'Login';
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email    = trim($_POST['email']    ?? '');
    $password = trim($_POST['password'] ?? '');

    if (empty($email) || empty($password)) {
        $errors[] = 'Email and password are required.';
    } else {
        $pdo  = getAppDB();
        $stmt = $pdo->prepare("SELECT id, first_name, password_hash FROM customers WHERE email = ? LIMIT 1");
        $stmt->execute([$email]);
        $customer = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$customer || !password_verify($password, $customer['password_hash'])) {
            $errors[] = 'Invalid email or password.';
        } else {
            $customer_id = $customer['id'];
            $db_name     = 'cust_' . $customer_id . '_db';

            $_SESSION['customer_id'] = $customer_id;
            $_SESSION['first_name']  = $customer['first_name'];
            $_SESSION['db_name']     = $db_name;

            // Check if website exists to decide redirect
            $ws = $pdo->prepare("SELECT status FROM websites WHERE customer_id = ? LIMIT 1");
            $ws->execute([$customer_id]);
            $website = $ws->fetch(PDO::FETCH_ASSOC);

            if ($website) {
                header('Location: /index.php?page=dashboard/index');
            } else {
                header('Location: /index.php?page=onboarding/step1_pages');
            }
            exit;
        }
    }
}
?>
<div class="auth-container">
    <h2>Login to Your Account</h2>

    <?php if (!empty($errors)): ?>
        <div class="alert alert-error">
            <?php foreach ($errors as $e): ?>
                <p><?= htmlspecialchars($e) ?></p>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <form method="POST" action="/index.php?page=auth/login" class="form-card">
        <div class="form-group">
            <label for="email">Email Address</label>
            <input type="email" id="email" name="email" required autofocus>
        </div>
        <div class="form-group">
            <label for="password">Password</label>
            <input type="password" id="password" name="password" required>
        </div>
        <button type="submit" class="btn btn-primary btn-block">Login</button>
        <p class="auth-link">Don't have an account? <a href="/index.php?page=auth/register">Register</a></p>
    </form>
</div>
