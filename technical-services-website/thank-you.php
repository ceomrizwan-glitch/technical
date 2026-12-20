<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/panel/config.php';
if (empty($_SESSION['lead_thanks']) || !is_array($_SESSION['lead_thanks'])) {
    header('Location: /contact.php');
    exit;
}
$lead_name = (string)($_SESSION['lead_thanks']['name'] ?? 'there');
unset($_SESSION['lead_thanks']);
$page_title = 'Thank You';
$page_description = 'Thank you for contacting our team. We appreciate your enquiry.';
include __DIR__ . '/includes/header.php';
?>
<main id="main-content" class="thankyou-wrap">
    <section class="thankyou-card">
        <svg class="success-icon" viewBox="0 0 100 100" role="img" aria-label="Success">
            <circle class="success-circle" cx="50" cy="50" r="44"></circle>
            <path class="success-check" d="M27 51 L43 66 L74 34"></path>
        </svg>
        <p class="eyebrow">Enquiry received</p>
        <h1>Thank you, <?= e($lead_name) ?>.</h1>
        <p>Your enquiry has been submitted successfully. Our team will review the details and get in touch.</p>
        <div class="button-row centered"><a class="button" href="https://wa.me/<?= e(WHATSAPP_NUMBER) ?>" target="_blank" rel="noopener">Chat on WhatsApp</a><a class="button button-secondary" href="/index.php">Back to Home</a></div>
    </section>
</main>
<?php include __DIR__ . '/panel/site_conversion.php'; ?>
<?php include __DIR__ . '/includes/footer.php'; ?>
