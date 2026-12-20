<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/panel/config.php';

$errors = [];
$values = ['full_name' => '', 'phone' => '', 'service' => '', 'message' => ''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $values['full_name'] = trim((string)($_POST['full_name'] ?? ''));
    $values['phone'] = trim((string)($_POST['phone'] ?? ''));
    $values['service'] = trim((string)($_POST['service'] ?? ''));
    $values['message'] = trim((string)($_POST['message'] ?? ''));

    if (!csrf_check()) {
        $errors[] = 'Your form session could not be verified. Please refresh the page and try again.';
    }
    if (trim((string)($_POST['hp_trap_field'] ?? '')) !== '') {
        $errors[] = 'Your enquiry could not be submitted. Please try again.';
    }
    if (mb_strlen($values['full_name']) < 2 || mb_strlen($values['full_name']) > 100) {
        $errors[] = 'Please enter a name between 2 and 100 characters.';
    }
    if (!preg_match('/^[0-9+\-\s]{7,20}$/', $values['phone'])) {
        $errors[] = 'Please enter a valid phone number using 7–20 digits, plus signs, hyphens or spaces.';
    }
    $valid_service_names = array_column($services, 'name');
    if (!in_array($values['service'], $valid_service_names, true)) {
        $errors[] = 'Please select one of the listed services.';
    }
    if (mb_strlen($values['message']) > 3000) {
        $errors[] = 'Please keep your message under 3,000 characters.';
    }

    if (!$errors) {
        try {
            $stmt = db()->prepare(
                "INSERT INTO leads (name, phone, service, message, status, created_at)
                 VALUES (:name, :phone, :service, :message, 'new', :t)"
            );
            $stmt->execute([
                ':name' => $values['full_name'],
                ':phone' => $values['phone'],
                ':service' => $values['service'],
                ':message' => $values['message'],
                ':t' => date('Y-m-d H:i:s'),
            ]);
            $_SESSION['lead_thanks'] = ['name' => $values['full_name']];
            header('Location: /thank-you.php');
            exit;
        } catch (Throwable $exception) {
            error_log('Lead submission failed: ' . $exception->getMessage());
            $errors[] = 'We could not save your enquiry right now. Please call or email us instead.';
        }
    }
}

$selected_service = $values['service'] !== '' ? $values['service'] : trim((string)($_GET['service'] ?? ''));
$page_title = 'Contact Us';
$page_description = 'Contact our Dubai team about AC installation, ducting, PI duct installation or GI duct installation.';
include __DIR__ . '/includes/header.php';
?>
<main id="main-content">
<section class="page-hero"><div class="container"><p class="eyebrow">Get in touch</p><h1>Contact Our Team</h1><p>Tell us about your requirements and we’ll get back to you.</p></div></section>
<section class="section"><div class="container contact-layout">
    <div class="contact-panel reveal"><p class="eyebrow">Contact details</p><h2>We’re ready to hear about your project</h2><p>Reach out by phone, WhatsApp or email, or send an enquiry using the form.</p>
    <ul class="contact-details"><li><strong>Phone</strong><a href="tel:<?= e(PHONE_PRIMARY) ?>"><?= e(PHONE_PRIMARY) ?></a></li><li><strong>Phone</strong><a href="tel:<?= e(PHONE_SECONDARY) ?>"><?= e(PHONE_SECONDARY) ?></a></li><li><strong>WhatsApp</strong><a href="https://wa.me/<?= e(WHATSAPP_NUMBER) ?>" target="_blank" rel="noopener">Start a WhatsApp chat</a></li><li><strong>Email</strong><a href="mailto:<?= e(BUSINESS_EMAIL) ?>"><?= e(BUSINESS_EMAIL) ?></a></li><li><strong>Location</strong><?= e(BUSINESS_ADDRESS) ?></li><li><strong>Hours</strong><?= e(WORKING_HOURS) ?></li></ul>
    </div>
    <form class="inquiry-form reveal" action="/contact.php" method="post" novalidate>
        <h2>Send an Enquiry</h2>
        <?php if ($errors): ?><div class="form-errors" role="alert"><strong>Please check the following:</strong><ul><?php foreach ($errors as $error): ?><li><?= e($error) ?></li><?php endforeach; ?></ul></div><?php endif; ?>
        <?= csrf_field() ?>
        <label>Full name<input name="full_name" type="text" minlength="2" maxlength="100" autocomplete="name" value="<?= e($values['full_name']) ?>" required></label>
        <label>Phone number<input name="phone" type="tel" minlength="7" maxlength="20" autocomplete="tel" value="<?= e($values['phone']) ?>" required></label>
        <label>Service required<select name="service" required><option value="">Select a service</option><?php foreach ($services as $service): ?><option value="<?= e($service['name']) ?>" <?= $selected_service === $service['name'] ? 'selected' : '' ?>><?= e($service['name']) ?></option><?php endforeach; ?></select></label>
        <label>Message<textarea name="message" rows="5" maxlength="3000"><?= e($values['message']) ?></textarea></label>
        <div class="hp-field" aria-hidden="true"><label>Leave this field empty<input type="text" name="hp_trap_field" tabindex="-1" autocomplete="off"></label></div>
        <button class="button" type="submit">Submit Enquiry</button>
        <p class="form-note">Fields marked by the browser as required must be completed before submission.</p>
    </form>
</div></section>
</main>
<?php include __DIR__ . '/includes/footer.php'; ?>
