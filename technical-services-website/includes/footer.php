<footer class="site-footer">
    <div class="container footer-grid">
        <div class="footer-brand">
            <a href="/index.php"><img src="<?= e(LOGO_PATH) ?>" width="200" height="60" loading="lazy" decoding="async" alt="<?= e(BUSINESS_NAME) ?> logo"></a>
            <p>Practical AC installation and ducting services for residential and commercial spaces in Dubai.</p>
        </div>
        <div>
            <h2 class="footer-heading">Quick Links</h2>
            <ul class="footer-links">
                <li><a href="/index.php">Home</a></li><li><a href="/about.php">About</a></li>
                <li><a href="/services.php">Services</a></li><li><a href="/contact.php">Contact</a></li>
            </ul>
        </div>
        <div>
            <h2 class="footer-heading">Our Services</h2>
            <ul class="footer-links">
                <?php foreach ($services as $service): ?>
                    <li><a href="/services.php"><?= e($service['name']) ?></a></li>
                <?php endforeach; ?>
            </ul>
        </div>
        <div>
            <h2 class="footer-heading">Contact Details</h2>
            <ul class="footer-links contact-list">
                <li><a href="tel:<?= e(PHONE_PRIMARY) ?>"><?= e(PHONE_PRIMARY) ?></a></li>
                <li><a href="tel:<?= e(PHONE_SECONDARY) ?>"><?= e(PHONE_SECONDARY) ?></a></li>
                <li><a href="https://wa.me/<?= e(WHATSAPP_NUMBER) ?>" target="_blank" rel="noopener">WhatsApp us</a></li>
                <li><a href="mailto:<?= e(BUSINESS_EMAIL) ?>"><?= e(BUSINESS_EMAIL) ?></a></li>
                <li><?= e(BUSINESS_ADDRESS) ?></li><li><?= e(WORKING_HOURS) ?></li>
            </ul>
        </div>
    </div>
    <div class="footer-bottom"><div class="container">© <?= date('Y') ?> <?= e(BUSINESS_NAME) ?>. All rights reserved.</div></div>
</footer>
<a class="floating-whatsapp" href="https://wa.me/<?= e(WHATSAPP_NUMBER) ?>" target="_blank" rel="noopener" aria-label="Chat with us on WhatsApp">
    <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M20.5 11.7a8.5 8.5 0 0 1-12.6 7.4L3 20.5l1.4-4.7a8.5 8.5 0 1 1 16.1-4.1ZM8.3 7.8c-.2-.5-.5-.5-.7-.5h-.6c-.2 0-.5.1-.8.4-.3.3-1 1-1 2.3s1 2.7 1.1 2.9c.1.2 1.9 3 4.6 4.1 2.3.9 2.7.7 3.2.7.5-.1 1.6-.7 1.8-1.3.2-.6.2-1.1.1-1.2-.1-.1-.3-.2-.6-.4l-1.8-.9c-.2-.1-.4-.1-.6.2l-.8 1c-.1.2-.3.2-.6.1a7.2 7.2 0 0 1-2.1-1.3 8 8 0 0 1-1.5-1.9c-.2-.3 0-.4.1-.6l.4-.5.3-.5c.1-.2 0-.4 0-.5l-.8-1.9Z"/></svg>
</a>
<button class="to-top" type="button" aria-label="Scroll to top">↑</button>
</body>
</html>
