<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/panel/config.php';
$page_title = 'AC Installation & Ducting Services in Dubai';
$page_description = 'Explore AC installation, ducting, PI duct and GI duct installation services in Dubai. Request a service enquiry today.';
include __DIR__ . '/includes/header.php';
?>
<main id="main-content">
<section class="hero">
    <div class="hero-shade"></div>
    <div class="container hero-content reveal">
        <p class="eyebrow">Reliable technical services in Dubai</p>
        <h1>Comfortable Spaces. <span>Expert AC & Ducting.</span></h1>
        <p>Professional AC installation and ducting solutions designed around your space, your requirements and your schedule.</p>
        <div class="button-row">
            <a class="button" href="#inquiry">Inquire Now</a>
            <a class="button button-outline-light" href="tel:<?= e(PHONE_PRIMARY) ?>">Call Us</a>
        </div>
    </div>
</section>

<section class="section" id="services">
    <div class="container">
        <div class="section-heading reveal"><p class="eyebrow">What we do</p><h2>Our Services</h2><p>Focused installation services for cooling and air distribution.</p></div>
        <div class="service-grid">
            <?php foreach ($services as $index => $service): ?>
            <article class="service-card reveal">
                <img src="<?= e($service['image']) ?>" width="800" height="600" loading="lazy" decoding="async" alt="<?= e($service['name']) ?> service illustration">
                <div class="service-card-body"><h3><?= e($service['name']) ?></h3><p><?= e($service['description']) ?></p>
                <a class="text-link" href="/contact.php?service=<?= rawurlencode($service['name']) ?>">Enquire about this service <span aria-hidden="true">→</span></a></div>
            </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section class="section section-soft">
    <div class="container feature-grid">
        <div class="feature-image reveal"><img src="/assets/images/about-1.svg" width="900" height="700" loading="lazy" decoding="async" alt="Air conditioning equipment serving a modern building"></div>
        <div class="feature-copy reveal"><p class="eyebrow">About our work</p><h2>Technical solutions built around your space</h2>
            <p>We provide AC installation and ducting services in Dubai, helping homes and businesses create comfortable, well-served indoor environments. We value clear communication, careful planning and quality workmanship.</p>
            <a class="button" href="/about.php">Discover Our Approach</a></div>
    </div>
</section>
<section class="section">
    <div class="container feature-grid feature-reverse">
        <div class="feature-copy reveal"><p class="eyebrow">Why work with us</p><h2>Service you can feel confident about</h2>
            <p>Every space has different cooling and airflow needs. We take time to understand the job and aim to deliver a straightforward, professional service from enquiry to completion.</p>
            <ul class="check-list"><li>Experienced and service-focused team</li><li>Quality-conscious workmanship</li><li>Timely communication and service</li><li>Practical solutions for your requirements</li></ul>
            <a class="button" href="/contact.php">Talk to Our Team</a></div>
        <div class="feature-image reveal"><img src="/assets/images/about-2.svg" width="900" height="700" loading="lazy" decoding="async" alt="Neatly installed ventilation ductwork"></div>
    </div>
</section>

<section class="section section-soft">
    <div class="container"><div class="section-heading reveal"><p class="eyebrow">Customer feedback</p><h2>What Clients Say</h2><p>Sample review content for layout preview. Replace with verified customer testimonials before publishing.</p></div>
        <div class="review-grid">
            <article class="review-card reveal"><div class="stars" aria-label="5 out of 5 stars">★★★★★</div><h3>Ahmed K.</h3><p>“The team was professional and explained the installation process clearly. A smooth experience from start to finish.”</p><span class="sample-label">Sample review</span></article>
            <article class="review-card reveal"><div class="stars" aria-label="5 out of 5 stars">★★★★★</div><h3>Sarah M.</h3><p>“Good communication and careful attention to the ducting work. The space was left tidy.”</p><span class="sample-label">Sample review</span></article>
            <article class="review-card reveal"><div class="stars" aria-label="5 out of 5 stars">★★★★★</div><h3>Muhammad A.</h3><p>“Responsive service and a practical solution for our requirements. Would recommend getting in touch.”</p><span class="sample-label">Sample review</span></article>
        </div>
    </div>
</section>

<section class="section">
    <div class="container faq-layout">
        <div class="section-heading align-left reveal"><p class="eyebrow">Helpful information</p><h2>Frequently Asked Questions</h2><p>Answers to common questions about our AC and ducting services.</p></div>
        <div class="faq-list reveal">
            <?php
            $faqs = [
                ['Do you provide services across Dubai?', 'We serve customers in Dubai. Contact us with your location and project details to confirm availability.'],
                ['Which services can I enquire about?', 'You can enquire about AC installation, ducting, PI duct installation and GI duct installation.'],
                ['Can I request a site visit or quotation?', 'Yes. Send your contact details and a short description of the work through the enquiry form.'],
                ['What information should I provide?', 'Your name, phone number, required service and a brief description of the space or project will help us respond.'],
                ['What are your working hours?', 'Our listed working hours are 9:00 AM to 5:00 PM. Contact us to discuss your enquiry.'],
                ['How can I contact your team directly?', 'Call either listed phone number, email us or use the WhatsApp button on the website.'],
            ];
            foreach ($faqs as $i => $faq): ?>
            <details class="faq-item"><summary><?= e($faq[0]) ?></summary><p><?= e($faq[1]) ?></p></details>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section class="section inquiry-section" id="inquiry">
    <div class="container inquiry-grid">
        <div class="inquiry-copy reveal"><p class="eyebrow">Start a conversation</p><h2>Tell us what you need</h2><p>Share a few details about your project. Our team can follow up to discuss the next steps.</p>
            <p><strong>Call:</strong> <a href="tel:<?= e(PHONE_PRIMARY) ?>"><?= e(PHONE_PRIMARY) ?></a><br><strong>Email:</strong> <a href="mailto:<?= e(BUSINESS_EMAIL) ?>"><?= e(BUSINESS_EMAIL) ?></a></p></div>
        <form class="inquiry-form reveal" action="/contact.php" method="post">
            <?= csrf_field() ?>
            <div class="form-row"><label>Full name<input name="full_name" type="text" minlength="2" maxlength="100" autocomplete="name" required></label>
            <label>Phone number<input name="phone" type="tel" minlength="7" maxlength="20" autocomplete="tel" required></label></div>
            <label>Service required<select name="service" required><option value="">Select a service</option><?php foreach ($services as $service): ?><option value="<?= e($service['name']) ?>"><?= e($service['name']) ?></option><?php endforeach; ?></select></label>
            <label>How can we help?<textarea name="message" rows="4" maxlength="3000" placeholder="Tell us a little about your project..."></textarea></label>
            <div class="hp-field" aria-hidden="true"><label>Leave this field empty<input type="text" name="hp_trap_field" tabindex="-1" autocomplete="off"></label></div>
            <button class="button" type="submit">Send Enquiry <span aria-hidden="true">→</span></button>
            <p class="form-note">Your details will be used to respond to your enquiry.</p>
        </form>
    </div>
</section>
</main>
<?php include __DIR__ . '/includes/footer.php'; ?>
