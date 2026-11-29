<?php
/**
 * Failed Payment Screen with Server-Authenticated Retry Flow
 */
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/database.php';
require_once __DIR__ . '/includes/functions.php';

$bookingCode = cleanString($_GET['booking'] ?? '', 32);
$accessToken = cleanString($_GET['token'] ?? '', 64);
$booking = null;

$pdo = getDbConnection();
if ($pdo && $bookingCode !== '' && $accessToken !== '') {
    $stmt = $pdo->prepare('SELECT * FROM bookings WHERE booking_code = :code AND access_token = :token LIMIT 1');
    $stmt->execute([
        ':code'  => $bookingCode,
        ':token' => $accessToken,
    ]);
    $row = $stmt->fetch();
    if ($row) {
        if ($row['payment_status'] === 'paid') {
            header('Location: thank-you.php?booking=' . urlencode($bookingCode) . '&token=' . urlencode($accessToken));
            exit;
        }
        $booking = $row;
    }
}

$pageTitle = 'Payment Not Completed | Health Wealth Vaastu';
$showStickyCta = false;
$loadRazorpay = true;
include __DIR__ . '/includes/header.php';
?>

<main class="status-page-wrap">
  <div class="container">
    <div class="status-card">
      <span class="status-label status-label-failed">Payment Incomplete</span>
      <h1 class="section-title">Your ₹499 Payment Could Not Be Completed</h1>
      <p class="section-lead" style="margin-bottom: 24px;">
        No booking has been confirmed yet. Your details have been saved safely so you can retry the ₹499 payment without re-entering the form.
      </p>

      <?php if ($booking): ?>
        <div class="status-details-grid">
          <div class="status-detail-row">
            <span>Booking ID</span>
            <strong class="tabular-nums"><?php echo e($booking['booking_code']); ?></strong>
          </div>
          <div class="status-detail-row">
            <span>Name</span>
            <strong><?php echo e($booking['full_name']); ?></strong>
          </div>
          <div class="status-detail-row">
            <span>Fee</span>
            <strong class="tabular-nums">₹499 INR</strong>
          </div>
        </div>

        <div id="retry-alert" class="form-alert form-alert-error" hidden></div>

        <div class="hero-actions" style="margin-bottom: 0;">
          <button type="button" id="retry-payment-btn" class="btn btn-primary">
            RETRY ₹499 PAYMENT NOW
          </button>
          <a href="index.php#book-clarity-call" class="btn btn-secondary">Edit Booking Details</a>
        </div>

        <script>
          document.addEventListener('DOMContentLoaded', function () {
            var retryBtn = document.getElementById('retry-payment-btn');
            var alertBox = document.getElementById('retry-alert');
            var csrfToken = <?php echo json_encode(getCsrfToken()); ?>;
            var bookingCode = <?php echo json_encode($booking['booking_code']); ?>;
            var accessToken = <?php echo json_encode($booking['access_token']); ?>;

            if (!retryBtn) return;

            retryBtn.addEventListener('click', function () {
              retryBtn.disabled = true;
              retryBtn.textContent = 'INITIALISING PAYMENT...';
              alertBox.hidden = true;

              fetch('api/create-order.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({
                  csrf_token: csrfToken,
                  booking_code: bookingCode,
                  access_token: accessToken
                })
              })
              .then(function (r) { return r.json(); })
              .then(function (orderData) {
                if (orderData.redirect) {
                  window.location.href = orderData.redirect;
                  return;
                }
                if (!orderData.success || typeof window.Razorpay !== 'function') {
                  alertBox.textContent = orderData.message || 'Payment gateway is not ready. Please try again.';
                  alertBox.hidden = false;
                  retryBtn.disabled = false;
                  retryBtn.textContent = 'RETRY ₹499 PAYMENT NOW';
                  return;
                }

                var rzp = new window.Razorpay({
                  key: orderData.key_id,
                  amount: orderData.amount,
                  currency: orderData.currency,
                  name: 'Health Wealth Vaastu',
                  description: 'Vastu Clarity Call – Dr. Aneel Kummar Barjatiyaa',
                  order_id: orderData.order_id,
                  prefill: orderData.prefill || {},
                  theme: { color: '#096739' },
                  handler: function (response) {
                    fetch('api/verify-payment.php', {
                      method: 'POST',
                      headers: { 'Content-Type': 'application/json' },
                      body: JSON.stringify({
                        csrf_token: csrfToken,
                        booking_code: bookingCode,
                        access_token: accessToken,
                        action: 'verify',
                        razorpay_order_id: response.razorpay_order_id,
                        razorpay_payment_id: response.razorpay_payment_id,
                        razorpay_signature: response.razorpay_signature
                      })
                    })
                    .then(function (res) { return res.json(); })
                    .then(function (data) {
                      if (data.success && data.redirect) {
                        window.location.href = data.redirect;
                      } else {
                        alertBox.textContent = data.message || 'Verification failed.';
                        alertBox.hidden = false;
                        retryBtn.disabled = false;
                        retryBtn.textContent = 'RETRY ₹499 PAYMENT NOW';
                      }
                    });
                  }
                });
                rzp.open();
                retryBtn.disabled = false;
                retryBtn.textContent = 'RETRY ₹499 PAYMENT NOW';
              })
              .catch(function () {
                alertBox.textContent = 'Network error. Please retry.';
                alertBox.hidden = false;
                retryBtn.disabled = false;
                retryBtn.textContent = 'RETRY ₹499 PAYMENT NOW';
              });
            });
          });
        </script>
      <?php else: ?>
        <a href="index.php#book-clarity-call" class="btn btn-primary">Book Your ₹499 Clarity Call</a>
      <?php endif; ?>
    </div>
  </div>
</main>

<?php include __DIR__ . '/includes/footer.php'; ?>
