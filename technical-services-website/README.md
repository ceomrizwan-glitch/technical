# Technical Services Dubai website

## Deployment
1. Upload the contents of this folder to the PHP site's document root.
2. Keep the existing `/panel/config.php`, `/panel/site_head.php`, `/panel/site_body.php`, and `/panel/site_conversion.php` files in place.
3. Confirm the existing `panel/config.php` starts a session, provides `e()`, `csrf_field()`, `csrf_check()`, and `db()`, and that the `leads` table exists with the requested columns.
4. Update the business name and tagline in `includes/config.php`; add verified social profile URLs there if available.
5. Configure the site's HTTPS URL and test the form on the live server.

## Important integration notes
- This project intentionally does not include or replace the existing `/panel` admin files.
- The SQL insert follows the exact table/column contract provided in the brief.
- The `contact.php` handler expects `csrf_check()` to return a truthy value on a valid token.
- The supplied phone and WhatsApp details use Pakistan's +92 country code, despite the Dubai service location. Confirm the numbers before launch.
- The reviews are clearly marked sample content and should be replaced with genuine permissioned testimonials.
- Social profile URLs were not supplied, so no social icons or placeholder social links are displayed.
- All artwork is lightweight, editable SVG placeholder artwork. Replace with final WebP photographs if available.

## Files
- index.php, about.php, services.php, contact.php, thank-you.php
- includes/config.php, includes/header.php, includes/footer.php
- assets/css/style.css, assets/js/main.js
- assets/images/*.svg
