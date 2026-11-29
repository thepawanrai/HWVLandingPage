<?php
/**
 * API: Server-Side Razorpay Order Creation (₹499 INR)
 */
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/database.php';
require_once __DIR__ . '/../includes/functions.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    jsonResponse(['success' => false, 'message' => 'Method not allowed.'], 405);
}

$input = json_decode(file_get_contents('php://input'), true) ?: $_POST;

if (!verifyCsrfToken($input['csrf_token'] ?? '')) {
    jsonResponse(['success' => false, 'message' => 'Invalid security token. Please refresh the page.'], 403);
}

$bookingCode = cleanString($input['booking_code'] ?? '', 32);
$accessToken = cleanString($input['access_token'] ?? '', 64);

if ($bookingCode === '' || $accessToken === '') {
    jsonResponse(['success' => false, 'message' => 'Missing booking reference.'], 400);
}

$pdo = getDbConnection();
if (!$pdo) {
    jsonResponse(['success' => false, 'code' => 'DB_NOT_CONFIGURED', 'message' => 'Database is not configured.'], 503);
}

$stmt = $pdo->prepare('SELECT * FROM bookings WHERE booking_code = :code LIMIT 1');
$stmt->execute([':code' => $bookingCode]);
$booking = $stmt->fetch();

if (!$booking || !hash_equals($booking['access_token'], $accessToken)) {
    jsonResponse(['success' => false, 'message' => 'Booking record not found.'], 404);
}

// Duplicate payment protection
if ($booking['payment_status'] === 'paid') {
    jsonResponse([
        'success' => false,
        'code' => 'ALREADY_PAID',
        'message' => 'Payment for this booking has already been verified.',
        'redirect' => 'thank-you.php?booking=' . urlencode($bookingCode) . '&token=' . urlencode($accessToken),
    ], 409);
}

if (!isRazorpayConfigured()) {
    jsonResponse([
        'success' => false,
        'code' => 'GATEWAY_NOT_CONFIGURED',
        'message' => 'Your booking enquiry (' . $bookingCode . ') has been saved. Live online payment is awaiting Razorpay API key configuration in includes/config.php.',
        'booking_code' => $bookingCode,
    ], 503);
}

// Reuse active initiated order if already created, or create a fresh order
$orderResponse = razorpayApiRequest('orders', 'POST', [
    'amount'          => OFFER_PRICE_PAISE,
    'currency'        => OFFER_CURRENCY,
    'receipt'         => $bookingCode,
    'payment_capture' => 1,
    'notes'           => [
        'booking_code'  => $bookingCode,
        'customer_name' => $booking['full_name'],
        'city'          => $booking['city'],
        'property_type' => $booking['property_type'],
    ],
]);

if (!$orderResponse['ok']) {
    $logStmt = $pdo->prepare('INSERT INTO payment_logs (booking_id, event_type, status, message, raw_payload) VALUES (:bid, :evt, :st, :msg, :raw)');
    $logStmt->execute([
        ':bid' => $booking['id'],
        ':evt' => 'order_create_failed',
        ':st'  => 'error',
        ':msg' => $orderResponse['error'],
        ':raw' => json_encode($orderResponse['data'] ?? null),
    ]);

    jsonResponse(['success' => false, 'message' => 'Unable to initiate payment order. Please try again.'], 502);
}

$orderData = $orderResponse['data'];
$orderId = $orderData['id'];

$updateStmt = $pdo->prepare('UPDATE bookings SET razorpay_order_id = :oid, payment_status = :st WHERE id = :id AND payment_status != "paid"');
$updateStmt->execute([
    ':oid' => $orderId,
    ':st'  => 'initiated',
    ':id'  => $booking['id'],
]);

$logStmt = $pdo->prepare('INSERT INTO payment_logs (booking_id, event_type, gateway_order_id, status, message) VALUES (:bid, :evt, :oid, :st, :msg)');
$logStmt->execute([
    ':bid' => $booking['id'],
    ':evt' => 'order_created',
    ':oid' => $orderId,
    ':st'  => 'initiated',
    ':msg' => 'Razorpay order created for INR 499',
]);

jsonResponse([
    'success'      => true,
    'key_id'       => RAZORPAY_KEY_ID,
    'order_id'     => $orderId,
    'amount'       => OFFER_PRICE_PAISE,
    'currency'     => OFFER_CURRENCY,
    'booking_code' => $bookingCode,
    'prefill'      => [
        'name'    => $booking['full_name'],
        'contact' => '+91' . $booking['mobile'],
    ],
]);
