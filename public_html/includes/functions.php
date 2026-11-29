<?php
/**
 * Core Security, Payment, Attribution, and Notification Helpers
 */

if (basename($_SERVER['PHP_SELF']) === basename(__FILE__)) {
    http_response_code(403);
    exit('Direct access forbidden.');
}

function e(?string $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function getCsrfToken(): string
{
    if (empty($_SESSION['hwv_csrf_token'])) {
        $_SESSION['hwv_csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['hwv_csrf_token'];
}

function verifyCsrfToken(?string $token): bool
{
    if (empty($_SESSION['hwv_csrf_token']) || empty($token)) {
        return false;
    }
    return hash_equals($_SESSION['hwv_csrf_token'], $token);
}

function cleanString(?string $value, int $maxLength = 255): string
{
    $cleaned = trim(strip_tags((string) $value));
    if (mb_strlen($cleaned) > $maxLength) {
        $cleaned = mb_substr($cleaned, 0, $maxLength);
    }
    return $cleaned;
}

function normalizeIndianPhone(?string $phone): string
{
    $digits = preg_replace('/\D+/', '', (string) $phone);
    if (strlen($digits) === 12 && strpos($digits, '91') === 0) {
        $digits = substr($digits, 2);
    } elseif (strlen($digits) === 11 && strpos($digits, '0') === 0) {
        $digits = substr($digits, 1);
    }
    return $digits;
}

function isValidIndianMobile(string $digits): bool
{
    return (bool) preg_match('/^[6-9]\d{9}$/', $digits);
}

function generateBookingCode(): string
{
    $datePart = date('Ymd');
    $randPart = strtoupper(bin2hex(random_bytes(2)));
    return "HWV-{$datePart}-{$randPart}";
}

function generateAccessToken(): string
{
    return bin2hex(random_bytes(16));
}

function isRazorpayConfigured(): bool
{
    return RAZORPAY_KEY_ID !== ''
        && RAZORPAY_KEY_ID !== 'REPLACE_WITH_RAZORPAY_KEY_ID'
        && RAZORPAY_KEY_SECRET !== ''
        && RAZORPAY_KEY_SECRET !== 'REPLACE_WITH_RAZORPAY_KEY_SECRET';
}

function isMetaPixelConfigured(): bool
{
    return META_PIXEL_ID !== '' && preg_match('/^\d{10,20}$/', META_PIXEL_ID);
}

function razorpayApiRequest(string $endpoint, string $method = 'GET', array $payload = []): array
{
    $url = 'https://api.razorpay.com/v1/' . ltrim($endpoint, '/');
    $ch = curl_init($url);

    $headers = ['Content-Type: application/json'];
    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_USERPWD        => RAZORPAY_KEY_ID . ':' . RAZORPAY_KEY_SECRET,
        CURLOPT_HTTPHEADER     => $headers,
        CURLOPT_TIMEOUT        => 20,
        CURLOPT_SSL_VERIFYPEER => true,
    ]);

    if (strtoupper($method) === 'POST') {
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($payload));
    }

    $responseBody = curl_exec($ch);
    $httpCode = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $curlErr = curl_error($ch);
    curl_close($ch);

    if ($responseBody === false) {
        return ['ok' => false, 'http_code' => 0, 'error' => $curlErr ?: 'Gateway network failure'];
    }

    $decoded = json_decode($responseBody, true);
    if ($httpCode >= 200 && $httpCode < 300 && is_array($decoded)) {
        return ['ok' => true, 'http_code' => $httpCode, 'data' => $decoded];
    }

    $errMsg = $decoded['error']['description'] ?? 'Payment gateway error';
    return ['ok' => false, 'http_code' => $httpCode, 'error' => $errMsg, 'data' => $decoded];
}

function verifyRazorpaySignature(string $orderId, string $paymentId, string $signature): bool
{
    $expected = hash_hmac('sha256', $orderId . '|' . $paymentId, RAZORPAY_KEY_SECRET);
    return hash_equals($expected, $signature);
}

/**
 * Send Server-Side Meta Conversions API (CAPI) Event
 */
function sendMetaCapiPurchase(array $booking): bool
{
    if (!isMetaPixelConfigured() || META_CAPI_ACCESS_TOKEN === '') {
        return false;
    }

    $phone = normalizeIndianPhone($booking['mobile'] ?? '');
    $hashedPhone = $phone ? hash('sha256', '91' . $phone) : null;
    $hashedCity = !empty($booking['city']) ? hash('sha256', strtolower(trim($booking['city']))) : null;

    $userData = array_filter([
        'ph' => $hashedPhone ? [$hashedPhone] : null,
        'ct' => $hashedCity ? [$hashedCity] : null,
        'country' => [hash('sha256', 'in')],
        'client_ip_address' => $_SERVER['REMOTE_ADDR'] ?? null,
        'client_user_agent' => $_SERVER['HTTP_USER_AGENT'] ?? null,
        'fbc' => !empty($booking['fbclid']) ? 'fb.1.' . time() . '.' . $booking['fbclid'] : null,
    ]);

    $eventPayload = [
        'data' => [[
            'event_name' => 'Purchase',
            'event_time' => time(),
            'event_id'   => 'purchase_' . $booking['booking_code'],
            'action_source' => 'website',
            'event_source_url' => SITE_URL . '/thank-you.php',
            'user_data' => $userData,
            'custom_data' => [
                'currency' => OFFER_CURRENCY,
                'value'    => OFFER_PRICE_INR,
                'content_name' => OFFER_NAME,
                'content_category' => $booking['property_type'] ?? 'Vastu Consultation',
            ],
        ]],
    ];

    if (META_TEST_EVENT_CODE !== '') {
        $eventPayload['test_event_code'] = META_TEST_EVENT_CODE;
    }

    $url = sprintf(
        'https://graph.facebook.com/v21.0/%s/events?access_token=%s',
        urlencode(META_PIXEL_ID),
        urlencode(META_CAPI_ACCESS_TOKEN)
    );

    $ch = curl_init($url);
    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_POST => true,
        CURLOPT_HTTPHEADER => ['Content-Type: application/json'],
        CURLOPT_POSTFIELDS => json_encode($eventPayload),
        CURLOPT_TIMEOUT => 10,
    ]);
    $res = curl_exec($ch);
    $code = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);

    return $res !== false && $code >= 200 && $code < 300;
}

/**
 * Send Booking Confirmation Notification Email (Hostinger PHP mail / SMTP)
 */
function sendAdminBookingEmail(array $booking): bool
{
    if (!SMTP_ENABLED || ADMIN_NOTIFICATION_EMAIL === '') {
        return false;
    }

    $subject = sprintf(
        'Paid Clarity Call Booking: %s (%s) - ₹%d',
        $booking['booking_code'],
        $booking['full_name'],
        OFFER_PRICE_INR
    );

    $body = implode("\r\n", [
        'New Vastu Clarity Call Booking (Paid)',
        '----------------------------------------',
        'Booking ID: ' . $booking['booking_code'],
        'Name: ' . $booking['full_name'],
        'Mobile: ' . $booking['mobile'],
        'WhatsApp: ' . ($booking['whatsapp'] ?: $booking['mobile']),
        'City: ' . $booking['city'],
        'Property Type: ' . $booking['property_type'],
        'Main Concern: ' . $booking['main_concern'],
        'Mode: ' . $booking['consultation_mode'],
        'Payment Ref: ' . ($booking['razorpay_payment_id'] ?? 'N/A'),
        'Amount: INR ' . OFFER_PRICE_INR,
        'UTM Source: ' . ($booking['utm_source'] ?: 'Direct'),
        'Notes: ' . ($booking['concern_notes'] ?: '-'),
    ]);

    $headers = [
        'From: ' . SMTP_FROM_NAME . ' <' . SMTP_FROM_EMAIL . '>',
        'Content-Type: text/plain; charset=UTF-8',
    ];

    return @mail(ADMIN_NOTIFICATION_EMAIL, $subject, $body, implode("\r\n", $headers));
}

function jsonResponse(array $data, int $status = 200): void
{
    http_response_code($status);
    header('Content-Type: application/json; charset=UTF-8');
    echo json_encode($data);
    exit;
}
