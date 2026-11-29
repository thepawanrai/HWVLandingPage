<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/functions.php';

$pageTitle = 'Terms and Conditions | Health Wealth Vaastu';
$pageDescription = 'Terms and Conditions governing Vastu Clarity Call bookings and consultations with Health Wealth Vaastu and Dr. Aneel Kummar Barjatiyaa.';
$showStickyCta = false;
include __DIR__ . '/includes/header.php';
?>

<main class="policy-page-wrap">
  <div class="container">
    <article class="policy-card">
      <p class="section-kicker">Legal &amp; Compliance</p>
      <h1 class="section-title">Terms and Conditions</h1>
      <p class="policy-updated">Effective Date: <?php echo date('F Y'); ?> · Health Wealth Vaastu</p>

      <div class="policy-prose">
        <p>
          By accessing this website and booking a Vastu Clarity Call with Health Wealth Vaastu (led by Dr. Aneel Kummar Barjatiyaa), you agree to the following Terms and Conditions.
        </p>

        <h2>1. Scope of the ₹499 Vastu Clarity Call</h2>
        <p>
          The Vastu Clarity Call is an introductory one-to-one consultation lasting <?php echo e(SESSION_DURATION); ?> designed to discuss your primary Vastu-related question regarding a home, plot, office, shop, commercial, or industrial property. It does not automatically include a full property audit, floor-plan drawing, site visit, written Vastu report, or Pyramid Vastu product installation.
        </p>

        <h2>2. Appointment Scheduling &amp; Participation</h2>
        <ul>
          <li>Please ensure you provide an accurate 10-digit Indian mobile number at the time of booking.</li>
          <li>Following verified ₹499 payment completion, our coordination team will reach out to confirm your consultation slot.</li>
          <li>If you need to reschedule your confirmed slot, please inform our coordination team at least 4 hours prior to the scheduled time.</li>
        </ul>

        <h2>3. Advisory Nature of Vastu Guidance</h2>
        <p>
          Vastu Shastra and Pyramid Vastu recommendations are traditional architectural and spatial guidance practices. Consultation insights are advisory in nature and do not substitute licensed structural engineering, architectural safety, legal, financial, or medical advice.
        </p>

        <h2>4. Separate Engagements</h2>
        <p>
          If you wish to proceed with a comprehensive property evaluation, on-site inspection, or Pyramid Vastu solution after your Clarity Call, the scope, timelines, and applicable fees will be explained separately prior to any further engagement.
        </p>

        <h2>5. Governing Law &amp; Jurisdiction</h2>
        <p>
          These terms are governed by the laws of India, with jurisdiction in Udaipur, Rajasthan. For support queries, contact <a href="https://wa.me/<?php echo e(WHATSAPP_NUMBER ?: '918690571683'); ?>" target="_blank" rel="noopener noreferrer">+91 8690571683</a>.
        </p>
      </div>

      <div class="policy-actions">
        <a href="index.php" class="btn btn-primary">Back to Home Page</a>
      </div>
    </article>
  </div>
</main>

<?php include __DIR__ . '/includes/footer.php'; ?>
