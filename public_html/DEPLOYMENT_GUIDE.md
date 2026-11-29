# Health Wealth Vaastu – Hostinger Deployment & Configuration Guide

## 1. Upload Files to Hostinger
1. Upload the entire contents of `/public_html/` into your domain's `public_html` directory in Hostinger File Manager (or via FTP/SFTP).
2. Ensure the following brand image files are placed in `public_html/assets/images/`:
   - `logo.png` — Official Health Wealth Vaastu logo.
   - `consultant-photo.jpg` — Authentic photograph of Dr. Aneel Kummar Barjatiyaa.
   - `hero-image.jpg`, `pyramid-vastu.jpg`, `commercial-property.jpg` (included).

## 2. Create MySQL Database on Hostinger
1. Go to Hostinger hPanel -> **Databases** -> **MySQL Databases**.
2. Create a database and user, and note the Database Name, Username, Password, and Host (`localhost`).
3. Open **phpMyAdmin** for the created database and import `public_html/database/schema.sql`.

## 3. Configure `includes/config.php`
Update the following constants (or set matching environment variables):
- `SITE_URL` — Your live HTTPS URL (e.g. `https://healthwealthvaastu.com`).
- `SESSION_DURATION` — Confirmed call duration (e.g. `'20 Minutes'`).
- `DB_HOST`, `DB_NAME`, `DB_USER`, `DB_PASS` — Hostinger MySQL credentials.
- `RAZORPAY_KEY_ID` & `RAZORPAY_KEY_SECRET` — From Razorpay Dashboard -> Settings -> API Keys.
- `META_PIXEL_ID` — Your 15–16 digit Meta Pixel ID (optional: `META_CAPI_ACCESS_TOKEN` for server-side Purchase CAPI).
- `WHATSAPP_NUMBER` — Business WhatsApp number with country code (`91XXXXXXXXXX`) for secondary enquiry & manual confirmation links.
- `SMTP_ENABLED` & `ADMIN_NOTIFICATION_EMAIL` — Set `SMTP_ENABLED` to `true` after verifying Hostinger email delivery.
- `ADMIN_USERNAME` & `ADMIN_PASSWORD_HASH` — Generate a hash via `php -r "echo password_hash('YourStrongPassword', PASSWORD_DEFAULT);"` and paste it into `ADMIN_PASSWORD_HASH`.

## 4. Meta Pixel & Conversions API Events
- `PageView`: Fires on page load when `META_PIXEL_ID` is set.
- `ViewContent`: Fires once when the ₹499 Vastu Clarity Call section enters viewport.
- `Lead`: Fires when the validated booking form is saved to MySQL.
- `InitiateCheckout`: Fires when Razorpay Checkout is launched.
- `Purchase` (`value: 499`, `currency: 'INR'`): Fires **only** on `thank-you.php` after server-side HMAC signature + Razorpay capture verification, with database deduplication (`pixel_purchase_fired` and `capi_purchase_sent`).

## 5. Feature Readiness Checklist
- **Ready Immediately**: Full responsive landing page (360px–1440px+), accessible FAQ accordion, mobile sticky CTA, form validation, UTM & `fbclid` capture, CSRF protection, `.htaccess` security rules, MySQL schema, server-side Razorpay order & verification architecture, Admin lead dashboard & CSV export.
- **Awaiting Your Credentials / Assets**: Official `logo.png` & `consultant-photo.jpg`, live `SESSION_DURATION`, Hostinger MySQL credentials, Razorpay Key ID & Secret, Meta Pixel ID (and optional CAPI token), Admin password hash, and verified client testimonials.
