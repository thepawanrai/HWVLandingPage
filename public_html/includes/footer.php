<?php
/**
 * Shared Multi-Column Structured Footer & Mobile Sticky CTA
 */
if (basename($_SERVER['PHP_SELF']) === basename(__FILE__)) {
    http_response_code(403);
    exit('Direct access forbidden.');
}
$showStickyCta = $showStickyCta ?? true;
$loadRazorpay = $loadRazorpay ?? false;
?>
  <footer class="site-footer">
    <div class="container">
      <div class="footer-grid">
        <div>
          <?php if (file_exists(__DIR__ . '/../assets/images/logo.png')): ?>
            <div class="footer-logo-plate">
              <img src="assets/images/logo.png" alt="Health Wealth Vaastu">
            </div>
          <?php else: ?>
            <div class="footer-brand">Health Wealth Vaastu</div>
          <?php endif; ?>
          <p style="margin-bottom: 10px;">
            Practical Vastu Guidance for Your Home, Property &amp; Business.
          </p>
          <p>Led by Dr. Aneel Kummar Barjatiyaa · Udaipur, India</p>
        </div>

        <div>
          <div class="footer-col-title">Consultation Areas</div>
          <ul class="footer-col-list">
            <li><a href="index.php#our-services">Residential &amp; Home Vastu</a></li>
            <li><a href="index.php#our-services">Office &amp; Business Vastu</a></li>
            <li><a href="index.php#our-services">Industrial &amp; Commercial Vastu</a></li>
            <li><a href="index.php#pyramid-vastu">Pyramid Vastu Guidance</a></li>
          </ul>
        </div>

        <div>
          <div class="footer-col-title">Quick Links</div>
          <ul class="footer-col-list">
            <li><a href="index.php#clarity-call-offer">₹499 Vastu Clarity Call</a></li>
            <li><a href="index.php#about-consultant">About Dr. Aneel Ji</a></li>
            <li><a href="index.php#how-it-works">Consultation Process</a></li>
            <li><a href="index.php#faqs">FAQs</a></li>
          </ul>
        </div>

        <div>
          <div class="footer-col-title">Consultation Reach</div>
          <ul class="footer-col-list">
            <li>Udaipur (Base) · Jaipur</li>
            <li>Delhi NCR · Mumbai · Pune</li>
            <li>Ahmedabad · Bengaluru · Across India</li>
            <li><a href="index.php#book-clarity-call" data-open-booking-modal style="color: var(--brand-emerald); font-weight: 600;">Book ₹499 Clarity Call</a></li>
          </ul>
        </div>
      </div>

      <div class="footer-legal-strip">
        <nav class="footer-legal-links" aria-label="Legal pages">
          <a href="privacy-policy.php">Privacy Policy</a>
          <a href="terms-and-conditions.php">Terms and Conditions</a>
          <a href="refund-policy.php">Refund Policy</a>
        </nav>
        <p class="footer-disclaimer-line">
          Introductory Vastu Clarity Call (₹499) is a preliminary consultation, not a complete property audit or written report.
        </p>
      </div>

      <div class="footer-bottom">
        <div class="footer-bottom-meta">
          <span>&copy; <?php echo date('Y'); ?> Health Wealth Vaastu. All rights reserved.</span>
          <span class="footer-credit">Developed by <a href="https://www.astroexperts.online" target="_blank" rel="noopener noreferrer" class="footer-credit-link">Astro Experts</a></span>
        </div>
      </div>
    </div>
  </footer>

  <?php if ($showStickyCta): ?>
  <div id="mobile-sticky-cta" class="mobile-sticky-cta">
    <a href="#book-clarity-call" class="btn btn-primary" data-open-booking-modal>
      BOOK VASTU CLARITY CALL – ₹499
    </a>
  </div>
  <?php endif; ?>

  <?php if ($showStickyCta): ?>
  <aside id="social-proof-toast" class="social-proof-toast" aria-live="polite" aria-label="Client consultation activity">
    <img id="sp-avatar" class="social-proof-avatar" src="data:image/gif;base64,R0lGODlhAQABAIAAAAAAAP///yH5BAEAAAAALAAAAAABAAEAAAIBRAA7" alt="Anita Devi" width="44" height="44" loading="lazy" decoding="async" fetchpriority="low">
    <div class="social-proof-body">
      <div id="sp-title" class="social-proof-title">Anita Devi · Udaipur</div>
      <div id="sp-meta" class="social-proof-meta">Completed Home Vastu Clarity Call · 5.0 ★</div>
      <button type="button" class="social-proof-action" data-open-booking-modal>Book ₹499 Clarity Call &rarr;</button>
    </div>
    <button type="button" id="sp-close" class="social-proof-close" aria-label="Dismiss notification">&times;</button>
  </aside>
  <?php endif; ?>

  <?php $waHref = 'https://wa.me/' . rawurlencode(WHATSAPP_NUMBER ?: '918690571683') . '?text=' . rawurlencode('Hello Health Wealth Vaastu, I have a query regarding a Vastu consultation.'); ?>
  <a
    href="<?php echo e($waHref); ?>"
    class="whatsapp-float-btn"
    target="_blank"
    rel="noopener noreferrer"
    aria-label="Chat on WhatsApp (+91 8690571683)"
    title="WhatsApp Query: +91 8690571683"
  >
    <svg viewBox="0 0 32 32" fill="currentColor" aria-hidden="true">
      <path d="M16.004 3C8.832 3 3 8.832 3 16.004c0 2.57.752 5.08 2.172 7.224L3.75 29l5.932-1.396A12.95 12.95 0 0 0 16.004 29C23.176 29 29 23.176 29 16.004S23.176 3 16.004 3Zm7.54 18.43c-.316.89-1.844 1.704-2.548 1.81-.654.098-1.48.14-2.388-.15-.55-.176-1.258-.41-2.164-.802-3.806-1.644-6.29-5.48-6.48-5.734-.19-.254-1.546-2.058-1.546-3.924 0-1.866.978-2.784 1.326-3.164.348-.38.758-.474 1.01-.474.254 0 .506.002.728.014.234.012.548-.088.856.652.316.758 1.076 2.626 1.17 2.816.094.19.158.412.032.664-.126.254-.19.412-.38.634-.19.222-.4.494-.57.664-.19.19-.388.396-.166.776.222.38.988 1.63 2.122 2.64 1.458 1.3 2.688 1.704 3.068 1.894.38.19.602.158.824-.094.222-.254.95-1.108 1.204-1.488.254-.38.506-.316.854-.19.348.126 2.212 1.044 2.592 1.234.38.19.634.284.728.442.094.158.094.918-.222 1.808Z"/>
    </svg>
  </a>

  <?php if ($loadRazorpay): ?>
  <script src="https://checkout.razorpay.com/v1/checkout.js" defer></script>
  <?php endif; ?>
  <script src="assets/js/tracking.js" defer></script>
  <script src="assets/js/main.js" defer></script>
  <?php if (!empty($loadBookingScript)): ?>
  <script src="assets/js/booking.js" defer></script>
  <?php endif; ?>
</body>
</html>
