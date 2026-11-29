<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/functions.php';

$pageTitle = 'Refund Policy | Health Wealth Vaastu';
$pageDescription = 'Cancellation, rescheduling, and Refund Policy for ₹499 Vastu Clarity Call bookings at Health Wealth Vaastu.';
$showStickyCta = false;
include __DIR__ . '/includes/header.php';
?>

<main class="policy-page-wrap">
  <div class="container">
    <article class="policy-card">
      <p class="section-kicker">Legal &amp; Compliance</p>
      <h1 class="section-title">Refund &amp; Cancellation Policy</h1>
      <p class="policy-updated">Effective Date: <?php echo date('F Y'); ?> · Health Wealth Vaastu</p>

      <div class="policy-prose">
        <p>
          Health Wealth Vaastu aims to maintain a fair and transparent booking process for every client scheduling a ₹499 Vastu Clarity Call (<?php echo e(SESSION_DURATION); ?>) with Dr. Aneel Kummar Barjatiyaa.
        </p>

        <h2>1. Completed Consultations</h2>
        <p>
          Once the introductory Vastu Clarity Call session has been conducted and delivered, the ₹499 consultation fee is non-refundable, as the consultant&apos;s dedicated time and guidance have been provided.
        </p>

        <h2>2. Duplicate Payments or Technical Deductions</h2>
        <p>
          If an amount of ₹499 is debited more than once for the same booking due to a banking or payment gateway interruption, or if a payment is deducted without generating a confirmed booking, the extra amount will be refunded in full to your original payment method after verification.
        </p>

        <h2>3. Rescheduling &amp; Cancellations Before Session</h2>
        <ul>
          <li>You may request a one-time free reschedule by contacting our team at least 4 hours before your confirmed session window.</li>
          <li>If Health Wealth Vaastu is unable to conduct the scheduled session and a mutually convenient reschedule cannot be arranged, a full ₹499 refund will be issued.</li>
        </ul>

        <h2>4. Refund Processing Timeline</h2>
        <p>
          Approved refunds are initiated within 3–5 business days via Razorpay to the original UPI account, card, or bank account used during checkout, and typically reflect within 5–7 working days depending on your bank.
        </p>

        <h2>5. How to Request Support or Refund</h2>
        <p>
          Please share your Booking ID and payment reference on WhatsApp at <a href="https://wa.me/<?php echo e(WHATSAPP_NUMBER ?: '918690571683'); ?>" target="_blank" rel="noopener noreferrer">+91 8690571683</a> for prompt assistance.
        </p>
      </div>

      <div class="policy-actions">
        <a href="index.php" class="btn btn-primary">Back to Home Page</a>
      </div>
    </article>
  </div>
</main>

<?php include __DIR__ . '/includes/footer.php'; ?>
