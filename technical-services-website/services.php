<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/panel/config.php';
$page_title = 'Our Services';
$page_description = 'Explore AC installation, ducting, PI duct installation and GI duct installation services in Dubai.';
include __DIR__ . '/includes/header.php';
?>
<main id="main-content">
<section class="page-hero"><div class="container"><p class="eyebrow">What we offer</p><h1>Our Services</h1><p>Installation and ducting services for residential and commercial spaces in Dubai.</p></div></section>
<section class="section"><div class="container detail-services">
<?php foreach ($services as $i => $service): ?>
<article class="detail-service reveal" id="service-<?= $i + 1 ?>">
    <img src="<?= e($service['image']) ?>" width="800" height="600" loading="lazy" decoding="async" alt="<?= e($service['name']) ?> illustration">
    <div><p class="eyebrow">Service <?= $i + 1 ?></p><h2><?= e($service['name']) ?></h2><p class="lead"><?= e($service['description']) ?></p><p><?= e($service['detail']) ?></p>
    <a class="button" href="/contact.php?service=<?= rawurlencode($service['name']) ?>">Enquire About <?= e($service['name']) ?></a></div>
</article>
<?php endforeach; ?>
</div></section>
<section class="section section-soft"><div class="container cta-strip"><div><h2>Have a project in mind?</h2><p>Tell us what you need and we’ll help you take the next step.</p></div><a class="button" href="/contact.php">Request an Enquiry</a></div></section>
</main>
<?php include __DIR__ . '/includes/footer.php'; ?>
