<?php
if (empty($_SESSION['customer_id'])) {
    header('Location: /index.php?page=auth/login');
    exit;
}
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: /index.php?page=onboarding/step4_preview');
    exit;
}

require_once __DIR__ . '/../../config/db.php';

$customer_id          = $_SESSION['customer_id'];
$domain               = $_SESSION['domain']       ?? '';
$domain_type          = $_SESSION['domain_type']  ?? 'own';
$selected_pages       = $_SESSION['selected_pages'] ?? ['home'];
$colors               = $_SESSION['colors'] ?? ['primary'=>'#2563eb','secondary'=>'#1e40af','accent'=>'#f59e0b'];
$special_instructions = trim($_POST['special_instructions'] ?? '');
$db_name              = 'cust_' . $customer_id . '_db';

$pdo = getAppDB();

// 1. INSERT into domains
$stmt = $pdo->prepare(
    "INSERT INTO domains (customer_id, domain_name, domain_type, created_at)
     VALUES (?, ?, ?, NOW())"
);
$stmt->execute([$customer_id, $domain, $domain_type]);

// 2. INSERT into onboarding_requests
$stmt = $pdo->prepare(
    "INSERT INTO onboarding_requests (customer_id, selected_pages, colors, special_instructions, submitted_at)
     VALUES (?, ?, ?, ?, NOW())"
);
$stmt->execute([
    $customer_id,
    json_encode($selected_pages),
    json_encode($colors),
    $special_instructions,
]);

// 3. Create customer database and clone tables from cust_template_db
$pdo->exec("CREATE DATABASE IF NOT EXISTS `{$db_name}` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");

$template_pdo     = getCustomerDB('cust_template_db');
$customer_pdo     = getCustomerDB($db_name);
$tables_stmt      = $template_pdo->query("SHOW TABLES");
$tables           = $tables_stmt->fetchAll(PDO::FETCH_COLUMN);

foreach ($tables as $table) {
    $create_stmt = $template_pdo->query("SHOW CREATE TABLE `{$table}`");
    $create_row  = $create_stmt->fetch(PDO::FETCH_ASSOC);
    $create_sql  = $create_row['Create Table'];
    $customer_pdo->exec($create_sql);
}

// 4. INSERT into websites
$stmt = $pdo->prepare(
    "INSERT INTO websites (customer_id, db_name, domain, status, created_at)
     VALUES (?, ?, ?, 'pending', NOW())"
);
$stmt->execute([$customer_id, $db_name, $domain]);

// 5. Fetch customer details for the email
$cust_stmt = $pdo->prepare("SELECT first_name, last_name, email, company_name, phone FROM customers WHERE id = ?");
$cust_stmt->execute([$customer_id]);
$cust = $cust_stmt->fetch(PDO::FETCH_ASSOC);

// 6. Send notification email via mail()
// TODO: Replace mail() with PHPMailer + Office365 SMTP (see config/mail.php)
$mail_config  = require __DIR__ . '/../../config/mail.php';
$to           = $mail_config['to_admin'];
$cc           = $mail_config['to_builder'];
$subject      = 'New Website Order — ' . ($cust['company_name'] ?? $customer_id);
$pages_list   = implode(', ', $selected_pages);
$colors_text  = "Primary: {$colors['primary']}, Secondary: {$colors['secondary']}, Accent: {$colors['accent']}";

$body = "New website order received.\n\n"
    . "--- CUSTOMER ---\n"
    . "Name:    {$cust['first_name']} {$cust['last_name']}\n"
    . "Email:   {$cust['email']}\n"
    . "Phone:   {$cust['phone']}\n"
    . "Company: {$cust['company_name']}\n\n"
    . "--- ORDER ---\n"
    . "Domain:       {$domain} ({$domain_type})\n"
    . "Pages:        {$pages_list}\n"
    . "Colours:      {$colors_text}\n"
    . "Instructions: {$special_instructions}\n\n"
    . "--- DATABASE ---\n"
    . "Customer DB: {$db_name}\n";

$headers  = "From: {$mail_config['from_name']} <{$mail_config['from']}>\r\n";
$headers .= "Cc: {$cc}\r\n";
$headers .= "Content-Type: text/plain; charset=UTF-8\r\n";
@mail($to, $subject, $body, $headers);

// 7. INSERT into notifications
$stmt = $pdo->prepare(
    "INSERT INTO notifications (customer_id, type, status, sent_at)
     VALUES (?, 'order_received', 'sent', NOW())"
);
$stmt->execute([$customer_id]);

// Clear onboarding session data
unset($_SESSION['selected_pages'], $_SESSION['domain'], $_SESSION['domain_type'], $_SESSION['colors']);

$page_title = 'Order Submitted';
?>
<div class="thankyou-container">
    <div class="thankyou-card">
        <div class="thankyou-icon">&#10003;</div>
        <h1>Thank You!</h1>
        <p class="thankyou-message">Your website order has been received. We'll be in touch within 24 hours to get started.</p>
        <p class="thankyou-sub">A confirmation has been sent to your email address.</p>
        <a href="/index.php?page=dashboard/index" class="btn btn-primary">Go to Your Dashboard</a>
    </div>
</div>
