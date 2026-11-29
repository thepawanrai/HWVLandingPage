<?php
/**
 * Health Wealth Vaastu - Application Configuration
 *
 * SECURITY NOTICE:
 * Protect this file via .htaccess (already configured in /public_html/.htaccess)
 * and ideally store sensitive credentials in Hostinger environment variables
 * or a config file outside public_html in production.
 */

if (basename($_SERVER['PHP_SELF']) === basename(__FILE__)) {
    http_response_code(403);
    exit('Direct access forbidden.');
}

// Application & Brand Settings
define('BRAND_NAME', 'Health Wealth Vaastu');
define('CONSULTANT_NAME', 'Dr. Aneel Kummar Barjatiyaa');
define('BASE_CITY', 'Udaipur, Rajasthan');
define('OFFER_NAME', 'Vastu Clarity Call');
define('OFFER_PRICE_INR', 499);
define('OFFER_PRICE_PAISE', 49900);
define('OFFER_CURRENCY', 'INR');

// Online Session Duration
define('SESSION_DURATION', '15 to 25 Minutes');

// Site Base URL (Update with your live HTTPS domain on Hostinger, no trailing slash)
define('SITE_URL', getenv('HWV_SITE_URL') ?: 'https://yourdomain.com');

// MySQL Database Configuration (Hostinger hPanel -> Databases -> MySQL Databases)
define('DB_HOST', getenv('HWV_DB_HOST') ?: 'localhost');
define('DB_NAME', getenv('HWV_DB_NAME') ?: 'REPLACE_WITH_MYSQL_DB_NAME');
define('DB_USER', getenv('HWV_DB_USER') ?: 'REPLACE_WITH_MYSQL_USER');
define('DB_PASS', getenv('HWV_DB_PASS') ?: 'REPLACE_WITH_MYSQL_PASSWORD');
define('DB_CHARSET', 'utf8mb4');

// Razorpay Payment Gateway Credentials (Keep Key Secret strictly server-side)
define('RAZORPAY_KEY_ID', getenv('HWV_RAZORPAY_KEY_ID') ?: 'REPLACE_WITH_RAZORPAY_KEY_ID');
define('RAZORPAY_KEY_SECRET', getenv('HWV_RAZORPAY_KEY_SECRET') ?: 'REPLACE_WITH_RAZORPAY_KEY_SECRET');

// Meta Pixel & Conversions API Configuration
define('META_PIXEL_ID', getenv('HWV_META_PIXEL_ID') ?: '');
define('META_CAPI_ACCESS_TOKEN', getenv('HWV_META_CAPI_ACCESS_TOKEN') ?: '');
define('META_TEST_EVENT_CODE', getenv('HWV_META_TEST_EVENT_CODE') ?: '');

// WhatsApp Business / Manual Enquiry Number (Include country code without +, e.g., 9198XXXXXXXX)
define('WHATSAPP_NUMBER', getenv('HWV_WHATSAPP_NUMBER') ?: '918690571683');
define('WHATSAPP_API_ENABLED', false); // Set true only after configuring WhatsApp Cloud API below
define('WHATSAPP_API_TOKEN', getenv('HWV_WHATSAPP_API_TOKEN') ?: '');
define('WHATSAPP_PHONE_NUMBER_ID', getenv('HWV_WHATSAPP_PHONE_ID') ?: '');

// SMTP / Email Notification Configuration
define('SMTP_ENABLED', false); // Set true after configuring Hostinger SMTP details
define('ADMIN_NOTIFICATION_EMAIL', getenv('HWV_ADMIN_EMAIL') ?: '');
define('SMTP_FROM_EMAIL', getenv('HWV_SMTP_FROM') ?: 'noreply@yourdomain.com');
define('SMTP_FROM_NAME', 'Health Wealth Vaastu');

// Admin Panel Credentials
// Generate a secure hash on PHP CLI or one-time setup: password_hash('YourStrongPass', PASSWORD_DEFAULT)
define('ADMIN_USERNAME', getenv('HWV_ADMIN_USER') ?: 'admin');
define('ADMIN_PASSWORD_HASH', getenv('HWV_ADMIN_PASS_HASH') ?: '');

// Session Security
if (session_status() === PHP_SESSION_NONE) {
    $isHttps = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
        || (isset($_SERVER['HTTP_X_FORWARDED_PROTO']) && $_SERVER['HTTP_X_FORWARDED_PROTO'] === 'https');

    session_set_cookie_params([
        'lifetime' => 0,
        'path' => '/',
        'secure' => $isHttps,
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
    session_start();
}
