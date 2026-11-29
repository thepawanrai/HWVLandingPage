<?php
/**
 * API: Server-Side Payment Signature & Gateway Status Verification
 */
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/database.php';
require_once __DIR__ . '/../includes/functions.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    jsonResponse(['success' => false, 'message' => 'Method not allowed.'], 405);
}

$input = json_decode(file_get_contents('php://input'), true) ?: $_POST;

if (!verifyCsrfToken($input['csrf_token'] ?? '')) {
    jsonResponse(['success' => false, 'message' => 'Invalid security session.'], 403);
}

$bookingCode = cleanString($input['booking_code'] ?? '', 32);
$accessToken = cleanString($input['access_token'] ?? '', 64);
$action      = cleanString($input['action'] ?? 'verify', 20);

$pdo = getDbConnection();
if (!$pdo) {
    jsonResponse(['success' => false, 'message' => 'Database unavailable.'], 503);
}

$stmt = $pdo->prepare('SELECT * FROM bookings WHERE booking_code = :code LIMIT 1');
$stmt->execute([':code' => $bookingCode]);
$booking = $stmt->fetch();

if (!$booking || !hash_equals($booking['access_token'], $accessToken)) {
    jsonResponse(['success' => false, 'message' => 'Invalid booking reference.'], 404);
}

// Explicit failure logging from gateway error callback
if ($action === 'failed') {
    if ($booking['payment_status'] !== 'paid') {
        $upd = $pdo->prepare('UPDATE bookings SET payment_status = "failed" WHERE id = :id');
        $upd->execute([':id' => $booking['id']]);
    }

    $reason = cleanString($input['reason'] ?? 'Payment was cancelled or declined.', 250);
    $logStmt = $pdo->prepare('INSERT INTO payment_logs (booking_id, event_type, gateway_order_id, gateway_payment_id, status, message) VALUES (:bid, :evt, :oid, :pid, :st, :msg)');
    $logStmt->execute([
        ':bid' => $booking['id'],
        ':evt' => 'payment_failed',
        ':oid' => $booking['razorpay_order_id'],
        ':pid' => cleanString($input['razorpay_payment_id'] ?? '', 80),
        ':st'  => 'failed',
        ':msg' => $reason,
    ]);

    jsonResponse([
        'success'  => false,
        'redirect' => 'payment-failed.php?booking=' . urlencode($bookingCode) . '&token=' . urlencode($accessToken),
    ]);
}

if (!isRazorpayConfigured()) {
    jsonResponse(['success' => false, 'message' => 'Payment gateway is not configured.'], 503);
}

// Idempotent return if already verified as paid
if ($booking['payment_status'] === 'paid') {
    jsonResponse([
        'success'  => true,
        'redirect' => 'thank-you.php?booking=' . urlencode($bookingCode) . '&token=' . urlencode($accessToken),
    ]);
}

$razorpayOrderId   = cleanString($input['razorpay_order_id'] ?? '', 80);
$razorpayPaymentId = cleanString($input['razorpay_payment_id'] ?? '', 80);
$razorpaySignature = cleanString($input['razorpay_signature'] ?? '', 160);

if ($razorpayOrderId === '' || $razorpayPaymentId === '' || $razorpaySignature === '') {
    jsonResponse(['success' => false, 'message' => 'Missing payment verification parameters.'], 400);
}

if ($booking['razorpay_order_id'] !== $razorpayOrderId) {
    jsonResponse(['success' => false, 'message' => 'Order mismatch detected.'], 400);
}

// Step 1: HMAC-SHA256 Signature Check
if (!verifyRazorpaySignature($razorpayOrderId, $razorpayPaymentId, $razorpaySignature)) {
    $upd = $pdo->prepare('UPDATE bookings SET payment_status = "failed" WHERE id = :id');
    $upd->execute([':id' => $booking['id']]);

    $logStmt = $pdo->prepare('INSERT INTO payment_logs (booking_id, event_type, gateway_order_id, gateway_payment_id, status, message) VALUES (:bid, "signature_mismatch", :oid, :pid, "failed", "Invalid Razorpay signature")');
    $logStmt->execute([
        ':bid' => $booking['id'],
        ':oid' => $razorpayOrderId,
        ':pid' => $razorpayPaymentId,
    ]);

    jsonResponse(['success' => false, 'message' => 'Payment signature verification failed.'], 400);
}

// Step 2: Server-to-Server Razorpay Payment Status Verification
$paymentCheck = razorpayApiRequest('payments/' . urlencode($razorpayPaymentId), 'GET');
if (!$paymentCheck['ok']) {
    jsonResponse(['success' => false, 'message' => 'Could not verify payment with gateway. Please contact support with Booking ID ' . $bookingCode], 502);
}

$paymentData = $paymentCheck['data'];
$gatewayStatus = $paymentData['status'] ?? '';
$gatewayAmount = (int) ($paymentData['amount'] ?? 0);
$gatewayCurrency = $paymentData['currency'] ?? '';
$gatewayOrderId = $paymentData['order_id'] ?? '';

if (
    !in_array($gatewayStatus, ['captured', 'authorized'], true)
    || $gatewayAmount !== OFFER_PRICE_PAISE
    || $gatewayCurrency !== OFFER_CURRENCY
    || $gatewayOrderId !== $razorpayOrderId
) {
    $upd = $pdo->prepare('UPDATE bookings SET payment_status = "failed" WHERE id = :id');
    $upd->execute([':id' => $booking['id']]);

    jsonResponse(['success' => false, 'message' => 'Payment capture verification failed.'], 400);
}

// Step 3: Atomically mark booking as paid
$upd = $pdo->prepare('UPDATE bookings SET
    payment_status = "paid",
    razorpay_payment_id = :pid,
    razorpay_signature = :sig,
    paid_at = NOW()
WHERE id = :id AND payment_status != "paid"');

$upd->execute([
    ':pid' => $razorpayPaymentId,
    ':sig' => $razorpaySignature,
    ':id'  => $booking['id'],
]);

$logStmt = $pdo->prepare('INSERT INTO payment_logs (booking_id, event_type, gateway_order_id, gateway_payment_id, status, message) VALUES (:bid, "payment_verified", :oid, :pid, "paid", "Signature and Razorpay status verified")');
$logStmt->execute([
    ':bid' => $booking['id'],
    ':oid' => $razorpayOrderId,
    ':pid' => $razorpayPaymentId,
]);

// Reload booking for notifications and CAPI
$stmt->execute([':code' => $bookingCode]);
$verifiedBooking = $stmt->fetch();

if ($verifiedBooking && empty($verifiedBooking['capi_purchase_sent'])) {
    if (sendMetaCapiPurchase($verifiedBooking)) {
        $pdo->prepare('UPDATE bookings SET capi_purchase_sent = 1 WHERE id = :id')->execute([':id' => $verifiedBooking['id']]);
    }
}

if ($verifiedBooking) {
    sendAdminBookingEmail($verifiedBooking);
}

jsonResponse([
    'success'  => true,
    'message'  => 'Payment verified successfully.',
    'redirect' => 'thank-you.php?booking=' . urlencode($bookingCode) . '&token=' . urlencode($accessToken),
]);
