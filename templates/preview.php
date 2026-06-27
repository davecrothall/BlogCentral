<?php
$primary   = htmlspecialchars($colors['primary']   ?? '#2563eb');
$secondary = htmlspecialchars($colors['secondary'] ?? '#1e40af');
$accent    = htmlspecialchars($colors['accent']    ?? '#f59e0b');
$site_name = htmlspecialchars($site_name ?? 'Your Business');
?>
<style>
    :root {
        --primary:   <?= $primary ?>;
        --secondary: <?= $secondary ?>;
        --accent:    <?= $accent ?>;
    }
    .preview-wrapper { font-family: 'Segoe UI', sans-serif; color: #1f2937; }
    .preview-header  { background: var(--primary); color: #fff; padding: 1rem 2rem; display: flex; justify-content: space-between; align-items: center; }
    .preview-header a { color: #fff; text-decoration: none; margin-left: 1.5rem; font-size: 0.95rem; }
    .preview-hero    { background: linear-gradient(135deg, var(--primary), var(--secondary)); color: #fff; text-align: center; padding: 6rem 2rem; }
    .preview-hero h1 { font-size: 2.8rem; margin-bottom: 1rem; }
    .preview-hero p  { font-size: 1.2rem; opacity: 0.9; max-width: 600px; margin: 0 auto 2rem; }
    .preview-hero .btn-accent { background: var(--accent); color: #fff; padding: 0.8rem 2rem; border-radius: 6px; text-decoration: none; font-weight: 600; display: inline-block; }
    .preview-about   { padding: 4rem 2rem; max-width: 900px; margin: 0 auto; text-align: center; }
    .preview-about h2 { color: var(--primary); font-size: 2rem; margin-bottom: 1rem; }
    .preview-about p  { color: #4b5563; line-height: 1.8; }
    .preview-cards   { display: flex; gap: 1.5rem; justify-content: center; flex-wrap: wrap; padding: 2rem; }
    .preview-card    { background: #fff; border-radius: 10px; box-shadow: 0 2px 12px rgba(0,0,0,0.08); padding: 2rem; width: 260px; text-align: center; }
    .preview-card h3 { color: var(--secondary); margin-bottom: 0.5rem; }
    .preview-footer  { background: var(--secondary); color: #fff; text-align: center; padding: 2rem; }
    .preview-footer a { color: var(--accent); text-decoration: none; margin: 0 0.5rem; }
</style>

<div class="preview-wrapper">
    <header class="preview-header">
        <span style="font-size:1.3rem;font-weight:700;"><?= $site_name ?></span>
        <nav>
            <a href="#">Home</a>
            <a href="#">About</a>
            <a href="#">Services</a>
            <a href="#">Contact</a>
        </nav>
    </header>

    <section class="preview-hero">
        <h1>Welcome to <?= $site_name ?></h1>
        <p>We deliver outstanding results for your business. Discover what makes us different.</p>
        <a href="#" class="btn-accent">Get Started</a>
    </section>

    <section class="preview-about">
        <h2>About Us</h2>
        <p>We are a passionate team dedicated to helping businesses grow online. Our solutions are tailored to your unique needs, combining modern technology with thoughtful design.</p>
    </section>

    <div class="preview-cards">
        <div class="preview-card">
            <h3>Our Mission</h3>
            <p>Empowering businesses with the digital tools they need to thrive in a connected world.</p>
        </div>
        <div class="preview-card">
            <h3>Our Vision</h3>
            <p>A future where every business, large or small, has a powerful online presence.</p>
        </div>
        <div class="preview-card">
            <h3>Our Values</h3>
            <p>Integrity, innovation, and a relentless focus on customer success guide everything we do.</p>
        </div>
    </div>

    <footer class="preview-footer">
        <p>&copy; <?= date('Y') ?> <?= $site_name ?>. All rights reserved.</p>
        <p><a href="#">Privacy Policy</a> &bull; <a href="#">Terms of Service</a> &bull; <a href="#">Contact</a></p>
    </footer>
</div>
