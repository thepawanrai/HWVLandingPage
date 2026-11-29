<?php
/**
 * API: Safe Booking Status Lookup
 */
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/database.php';
require_once __DIR__ . '/../includes/functions.php';

$bookingCode = cleanString($_GET['booking'] ?? '', 32);
$accessToken = cleanString($_GET['token'] ?? '', 64);

if ($bookingCode === '' || $accessToken === '') {
    jsonResponse(['success' => false, 'message' => 'Missing booking reference.'], 400);
}

$pdo = getDbConnection();
if (!$pdo) {
    jsonResponse(['success' => false, 'message' => 'Database unavailable.'], 503);
}

$stmt = $pdo->prepare('SELECT booking_code, full_name, city, property_type, main_concern, consultation_mode, amount_inr, currency, payment_status, razorpay_payment_id, paid_at, created_at FROM bookings WHERE booking_code = :code AND access_token = :token LIMIT 1');
$stmt->execute([
    ':code'  => $bookingCode,
    ':token' => $accessToken,
]);
$booking = $stmt->fetch();

if (!$booking) {
    jsonResponse(['success' => false, 'message' => 'Booking not found.'], 404);
}

jsonResponse(['success' => true, 'booking' => $booking]);
