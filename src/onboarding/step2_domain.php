<?php
if (empty($_SESSION['customer_id'])) {
    header('Location: /index.php?page=auth/login');
    exit;
}

$page_title = 'Step 2 — Domain';
$errors     = [];
$domain_search_result = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $domain_type = $_POST['domain_type'] ?? 'own';
    $domain      = trim($_POST['domain'] ?? '');

    if (isset($_POST['check_domain'])) {
        // Placeholder for domain search
        $domain_search_result = 'Domain search coming soon. Please try again later.';
    } else {
        if (empty($domain)) {
            $errors[] = 'Please enter a domain name.';
        }

        if (empty($errors)) {
            $_SESSION['domain']      = $domain;
            $_SESSION['domain_type'] = $domain_type;
            header('Location: /index.php?page=onboarding/step3_colors');
            exit;
        }
    }
}
?>
<div class="onboarding-container">
    <div class="onboarding-progress">
        <span class="step done">1. Pages</span>
        <span class="step active">2. Domain</span>
        <span class="step">3. Colours</span>
        <span class="step">4. Preview</span>
    </div>

    <h2>Your Domain Name</h2>
    <p class="subtitle">Tell us about the domain you want to use for your website.</p>

    <?php if (!empty($errors)): ?>
        <div class="alert alert-error">
            <?php foreach ($errors as $e): ?><p><?= htmlspecialchars($e) ?></p><?php endforeach; ?>
        </div>
    <?php endif; ?>

    <?php if ($domain_search_result): ?>
        <div class="alert alert-info"><?= htmlspecialchars($domain_search_result) ?></div>
    <?php endif; ?>

    <form method="POST" action="/index.php?page=onboarding/step2_domain" class="form-card">
        <div class="radio-group">
            <label class="radio-card">
                <input type="radio" name="domain_type" value="own" id="own"
                    <?= ($_POST['domain_type'] ?? 'own') === 'own' ? 'checked' : '' ?>>
                <div>
                    <strong>I already have a domain</strong>
                    <p>Enter your existing domain name below.</p>
                </div>
            </label>
            <label class="radio-card">
                <input type="radio" name="domain_type" value="search" id="search"
                    <?= ($_POST['domain_type'] ?? '') === 'search' ? 'checked' : '' ?>>
                <div>
                    <strong>Search for a new domain</strong>
                    <p>We'll help you find an available domain.</p>
                </div>
            </label>
        </div>

        <div class="form-group" id="domain-input-group">
            <label for="domain">Domain Name</label>
            <input type="text" id="domain" name="domain"
                   placeholder="e.g. mybusiness.co.za"
                   value="<?= htmlspecialchars($_POST['domain'] ?? $_SESSION['domain'] ?? '') ?>">
        </div>

        <div class="form-group domain-search-group" id="domain-search-group" style="display:none;">
            <button type="submit" name="check_domain" value="1" class="btn btn-outline">Check Availability</button>
        </div>

        <button type="submit" class="btn btn-primary btn-block">Next: Choose Colours &rarr;</button>
        <a href="/index.php?page=onboarding/step1_pages" class="btn btn-ghost btn-block">Back</a>
    </form>
</div>

<script>
    const radios = document.querySelectorAll('input[name="domain_type"]');
    const searchGroup = document.getElementById('domain-search-group');
    function toggleSearch() {
        const isSearch = document.querySelector('input[name="domain_type"]:checked').value === 'search';
        searchGroup.style.display = isSearch ? 'block' : 'none';
    }
    radios.forEach(r => r.addEventListener('change', toggleSearch));
    toggleSearch();
</script>
