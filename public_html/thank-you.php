<?php
/**
 * Server-Verified Booking Confirmation Screen
 * Meta Pixel Purchase event (₹499 INR) fires ONLY if database payment_status === 'paid'
 * and has not been fired previously for this booking.
 */
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/database.php';
require_once __DIR__ . '/includes/functions.php';

$bookingCode = cleanString($_GET['booking'] ?? '', 32);
$accessToken = cleanString($_GET['token'] ?? '', 64);
$booking = null;
$shouldFirePixelPurchase = false;

$pdo = getDbConnection();
if ($pdo && $bookingCode !== '' && $accessToken !== '') {
    $stmt = $pdo->prepare('SELECT * FROM bookings WHERE booking_code = :code AND access_token = :token LIMIT 1');
    $stmt->execute([
        ':code'  => $bookingCode,
        ':token' => $accessToken,
    ]);
    $row = $stmt->fetch();

    if ($row && $row['payment_status'] === 'paid') {
        $booking = $row;
        if (empty($row['pixel_purchase_fired'])) {
            $shouldFirePixelPurchase = true;
            $pdo->prepare('UPDATE bookings SET pixel_purchase_fired = 1 WHERE id = :id')->execute([':id' => $row['id']]);
        }
    }
}

$pageTitle = 'Booking Confirmation | Health Wealth Vaastu';
$showStickyCta = false;
include __DIR__ . '/includes/header.php';
?>

<main class="status-page-wrap">
  <div class="container">
    <?php if ($booking): ?>
      <div class="status-card">
        <span class="status-label status-label-paid">Verified Paid Booking</span>
        <h1 class="section-title">Your Vastu Clarity Call Booking Has Been Received!</h1>
        <p class="section-lead">
          Thank you for choosing Health Wealth Vaastu. Your payment of ₹499 has been successfully received. Our team will contact you with the next consultation details.
        </p>

        <div class="status-details-grid">
          <div class="status-detail-row">
            <span>Customer Name</span>
            <strong><?php echo e($booking['full_name']); ?></strong>
          </div>
          <div class="status-detail-row">
            <span>Booking ID</span>
            <strong class="tabular-nums"><?php echo e($booking['booking_code']); ?></strong>
          </div>
          <div class="status-detail-row">
            <span>Payment Amount</span>
            <strong class="tabular-nums">₹<?php echo (int) $booking['amount_inr']; ?> INR</strong>
          </div>
          <div class="status-detail-row">
            <span>Payment Status</span>
            <strong>Verified Paid (Ref: <?php echo e($booking['razorpay_payment_id']); ?>)</strong>
          </div>
          <div class="status-detail-row">
            <span>Property Type</span>
            <strong><?php echo e($booking['property_type']); ?></strong>
          </div>
          <div class="status-detail-row">
            <span>Primary Concern</span>
            <strong><?php echo e($booking['main_concern']); ?></strong>
          </div>
          <div class="status-detail-row">
            <span>City &amp; Mode</span>
            <strong><?php echo e($booking['city']); ?> · <?php echo e($booking['consultation_mode']); ?></strong>
          </div>
        </div>

        <h2 style="font-size: 1.12rem; margin-bottom: 10px;">Next Steps</h2>
        <p style="color: var(--ink-secondary); margin-bottom: 24px;">
          Our Udaipur coordination team will reach out on <strong><?php echo e($booking['mobile']); ?></strong> to confirm your session timing with Dr. Aneel Kummar Barjatiyaa. Please keep your Booking ID handy.
        </p>

        <div class="hero-actions" style="margin-bottom: 0;">
          <?php if (WHATSAPP_NUMBER !== ''): ?>
            <?php
              $waMsg = rawurlencode("Hello Health Wealth Vaastu team, I have completed my ₹499 Vastu Clarity Call payment. Booking ID: {$booking['booking_code']}, Name: {$booking['full_name']}.");
            ?>
            <a href="https://wa.me/<?php echo e(WHATSAPP_NUMBER); ?>?text=<?php echo $waMsg; ?>" class="btn btn-primary" rel="noopener">
              Share Booking ID on WhatsApp
            </a>
          <?php endif; ?>
          <a href="index.php" class="btn btn-secondary">Return to Home Page</a>
        </div>
      </div>

      <?php if ($shouldFirePixelPurchase && isMetaPixelConfigured()): ?>
      <script>
        window.addEventListener('DOMContentLoaded', function () {
          if (typeof window.fbq === 'function') {
            window.fbq('track', 'Purchase', {
              value: 499,
              currency: 'INR',
              content_name: 'Vastu Clarity Call',
              content_category: '<?php echo e($booking['property_type']); ?>'
            }, {
              eventID: 'purchase_<?php echo e($booking['booking_code']); ?>'
            });
          }
        });
      </script>
      <?php endif; ?>

    <?php else: ?>
      <div class="status-card">
        <span class="status-label status-label-failed">Verification Required</span>
        <h1 class="section-title">Booking Confirmation Pending Verification</h1>
        <p class="section-lead" style="margin-bottom: 24px;">
          We could not verify a paid booking for this link. If an amount was debited, please contact our team with your booking reference or retry from the booking section.
        </p>
        <a href="index.php#book-clarity-call" class="btn btn-primary">Return to Booking Form</a>
      </div>
    <?php endif; ?>
  </div>
</main>

<?php include __DIR__ . '/includes/footer.php'; ?>
