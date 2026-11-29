<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/functions.php';

$pageTitle = 'Privacy Policy | Health Wealth Vaastu';
$pageDescription = 'Privacy Policy for Health Wealth Vaastu explaining how booking, contact, and Razorpay payment information is collected and protected.';
$showStickyCta = false;
include __DIR__ . '/includes/header.php';
?>

<main class="policy-page-wrap">
  <div class="container">
    <article class="policy-card">
      <p class="section-kicker">Legal &amp; Compliance</p>
      <h1 class="section-title">Privacy Policy</h1>
      <p class="policy-updated">Effective Date: <?php echo date('F Y'); ?> · Health Wealth Vaastu</p>

      <div class="policy-prose">
        <p>
          Health Wealth Vaastu, led by Dr. Aneel Kummar Barjatiyaa (Udaipur, Rajasthan, India), respects your privacy and is committed to protecting the personal information you share when booking a Vastu Clarity Call or submitting an enquiry on our website.
        </p>

        <h2>1. Information We Collect</h2>
        <p>When you submit our consultation booking form, we collect only the details required to coordinate your session and process your booking:</p>
        <ul>
          <li>Full Name</li>
          <li>Mobile Number</li>
          <li>City / Location</li>
          <li>Property Type and Main Vastu Concern</li>
          <li>Preferred Consultation Mode</li>
          <li>Campaign attribution parameters (such as UTM source/campaign) when arriving via advertisements</li>
        </ul>

        <h2>2. Payment Processing &amp; Security</h2>
        <p>
          Online payments of ₹499 for the Vastu Clarity Call are processed securely through Razorpay. Health Wealth Vaastu does not store your debit/credit card numbers, UPI PINs, or net banking credentials on our servers. Only payment transaction references and verification statuses are recorded to confirm your appointment.
        </p>

        <h2>3. How We Use Your Information</h2>
        <ul>
          <li>To schedule and coordinate your 15 to 25 minute Vastu Clarity Call with Dr. Aneel Kummar Barjatiyaa</li>
          <li>To send booking confirmations and session coordination instructions via call, SMS, email, or WhatsApp</li>
          <li>To maintain internal consultation records and prevent duplicate or fraudulent transactions</li>
        </ul>

        <h2>4. Data Sharing &amp; Confidentiality</h2>
        <p>
          We do not sell, rent, or trade your personal contact information or property concerns to third parties. Information is shared strictly with essential service providers (such as our payment gateway and hosting infrastructure) solely to complete your consultation booking.
        </p>

        <h2>5. Contact for Privacy Enquiries</h2>
        <p>
          For questions, corrections, or deletion requests regarding your booking data, please contact Health Wealth Vaastu via WhatsApp at <a href="https://wa.me/<?php echo e(WHATSAPP_NUMBER ?: '918690571683'); ?>" target="_blank" rel="noopener noreferrer">+91 8690571683</a>.
        </p>
      </div>

      <div class="policy-actions">
        <a href="index.php" class="btn btn-primary">Back to Home Page</a>
      </div>
    </article>
  </div>
</main>

<?php include __DIR__ . '/includes/footer.php'; ?>
