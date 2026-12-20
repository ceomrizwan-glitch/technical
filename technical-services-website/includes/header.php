<?php
$page_title = $page_title ?? BUSINESS_NAME;
$page_description = $page_description ?? BUSINESS_TAGLINE . ' in Dubai. Contact our team for AC installation and ducting enquiries.';
$current_page = basename($_SERVER['PHP_SELF'] ?? 'index.php', '.php');
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($page_title) ?> | <?= e(BUSINESS_NAME) ?></title>
    <meta name="description" content="<?= e($page_description) ?>">
    <meta name="theme-color" content="#3E8E7E">
    <link rel="icon" href="/assets/images/favicon.svg" type="image/svg+xml">
    <link rel="preload" href="/assets/css/style.css" as="style">
    <link rel="stylesheet" href="/assets/css/style.css">
    <script src="/assets/js/main.js" defer></script>
    <?php include dirname(__DIR__) . '/panel/site_head.php'; ?>
</head>
<body>
<?php include dirname(__DIR__) . '/panel/site_body.php'; ?>
<a class="skip-link" href="#main-content">Skip to content</a>
<div class="announcement">
    <div class="container announcement-inner">
        <span><?= e(BUSINESS_TAGLINE) ?> · Dubai</span>
        <div class="announcement-phones">
            <a href="tel:<?= e(preg_replace('/\s+/', '', PHONE_PRIMARY)) ?>"><?= e(PHONE_PRIMARY) ?></a>
            <a href="tel:<?= e(preg_replace('/\s+/', '', PHONE_SECONDARY)) ?>"><?= e(PHONE_SECONDARY) ?></a>
        </div>
    </div>
</div>
<header class="site-header" id="site-header">
    <div class="container header-inner">
        <a class="brand" href="/index.php" aria-label="<?= e(BUSINESS_NAME) ?> home">
            <img src="<?= e(LOGO_PATH) ?>" width="200" height="60" alt="<?= e(BUSINESS_NAME) ?> logo">
        </a>
        <button class="menu-toggle" type="button" aria-label="Open navigation" aria-expanded="false" aria-controls="primary-navigation">
            <span></span><span></span><span></span>
        </button>
        <nav class="primary-nav" id="primary-navigation" aria-label="Main navigation">
            <a class="<?= $current_page === 'index' ? 'active' : '' ?>" href="/index.php">Home</a>
            <a class="<?= $current_page === 'about' ? 'active' : '' ?>" href="/about.php">About</a>
            <a class="<?= $current_page === 'services' ? 'active' : '' ?>" href="/services.php">Services</a>
            <a class="<?= $current_page === 'contact' ? 'active' : '' ?>" href="/contact.php">Contact</a>
        </nav>
        <a class="button button-small header-cta" href="https://wa.me/<?= e(WHATSAPP_NUMBER) ?>" target="_blank" rel="noopener">WhatsApp</a>
    </div>
</header>
