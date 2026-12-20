<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/panel/config.php';
$page_title = 'About Us';
$page_description = 'Learn about our AC installation and ducting services in Dubai.';
include __DIR__ . '/includes/header.php';
?>
<main id="main-content">
<section class="page-hero"><div class="container"><p class="eyebrow">Who we are</p><h1>About <?= e(BUSINESS_NAME) ?></h1><p>Practical cooling and air distribution services for the spaces where life and work happen.</p></div></section>
<section class="section"><div class="container feature-grid">
    <div class="feature-image reveal"><img src="/assets/images/about-1.svg" width="900" height="700" loading="lazy" decoding="async" alt="Modern building air conditioning equipment"></div>
    <div class="feature-copy reveal"><p class="eyebrow">Our approach</p><h2>Focused on comfort, quality and communication</h2>
    <p>We provide AC installation and ducting services in Dubai for customers looking for practical technical support. Our work includes AC installation, ducting, PI duct installation and GI duct installation.</p>
    <p>We aim to understand each project's requirements, communicate clearly and complete work with care. Get in touch to discuss your space and the service you need.</p><a class="button" href="/contact.php">Contact Our Team</a></div>
</div></section>
<section class="section section-soft"><div class="container"><div class="section-heading"><p class="eyebrow">Our commitments</p><h2>What matters in every project</h2></div><div class="value-grid">
<div class="value-card"><span class="value-number">01</span><h3>Careful workmanship</h3><p>We pay attention to installation details and a professional finish.</p></div>
<div class="value-card"><span class="value-number">02</span><h3>Clear communication</h3><p>We keep the conversation straightforward from the first enquiry.</p></div>
<div class="value-card"><span class="value-number">03</span><h3>Practical solutions</h3><p>We consider the space and service requirements before recommending next steps.</p></div>
</div></div></section>
</main>
<?php include __DIR__ . '/includes/footer.php'; ?>
