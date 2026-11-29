<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/database.php';
require_once __DIR__ . '/includes/functions.php';

$csrfToken = getCsrfToken();
$hasConsultantPhoto = file_exists(__DIR__ . '/assets/images/consultant-photo.jpg');

// Load verified published testimonials & ratings from MySQL if configured
$publishedTestimonials = [];
$ratingStats = ['rated_count' => 0, 'average' => null];
$pdo = getDbConnection();
if ($pdo) {
    try {
        $tStmt = $pdo->query('SELECT client_name, city, category, format_type, rating, avatar_url, quote_text, video_url, is_verified FROM testimonials WHERE is_published = 1 AND is_verified = 1 ORDER BY sort_order ASC, id DESC LIMIT 18');
        $publishedTestimonials = $tStmt->fetchAll();

        $ratingSum = 0;
        $ratedCount = 0;
        foreach ($publishedTestimonials as $row) {
            if ($row['rating'] !== null && (int) $row['rating'] >= 1 && (int) $row['rating'] <= 5) {
                $ratingSum += (int) $row['rating'];
                $ratedCount++;
            }
        }
        if ($ratedCount > 0) {
            $ratingStats['rated_count'] = $ratedCount;
            $ratingStats['average'] = number_format($ratingSum / $ratedCount, 1);
        }
    } catch (Throwable $e) {
        $publishedTestimonials = [];
    }
}

$pageTitle = 'Vastu Clarity Call – ₹499 | Health Wealth Vaastu';
$pageDescription = 'Book a ₹499 Vastu Clarity Call with Dr. Aneel Kummar Barjatiyaa, based in Udaipur. Discuss home, plot, office and commercial property Vastu concerns across India.';
$loadRazorpay = true;
$loadBookingScript = true;
$showStickyCta = true;

include __DIR__ . '/includes/header.php';
?>

<main id="top">
  <!-- HERO VSL FUNNEL SECTION -->
  <section class="hero-section">
    <div class="container">
      <div class="hero-vsl-intro">
        <h1 class="hero-title">Confused About Your Property&apos;s Vastu?</h1>
        <h2 class="hero-subtitle">
          Get personalised Vastu guidance &amp; book your ₹499 Vastu Clarity Call (<?php echo e(SESSION_DURATION); ?>) with Dr. Aneel Kummar Barjatiyaa.
        </h2>
      </div>

      <div class="hero-vsl-grid">
        <div class="hero-vsl-media-col">
          <div class="hero-vsl-player-frame">
            <!-- Hero Video Placement (Currently showing promotional banner until real video is ready) -->
            <div class="hero-vsl-embed">
              <picture>
                <source
                  type="image/webp"
                  srcset="assets/images/hero-vsl-banner-640.webp 640w, assets/images/hero-vsl-banner.webp 1280w"
                  sizes="(max-width: 768px) 94vw, 620px"
                >
                <source
                  type="image/jpeg"
                  srcset="assets/images/hero-vsl-banner-640.jpg 640w, assets/images/hero-vsl-banner.jpg 1280w"
                  sizes="(max-width: 768px) 94vw, 620px"
                >
                <img
                  src="assets/images/hero-vsl-banner.jpg"
                  alt="Health Wealth Vaastu — Get Personalised Vastu Clarity for Your Home, Business & Property with Dr. Aneel Kummar Barjatiyaa"
                  width="1280"
                  height="720"
                  loading="eager"
                  decoding="async"
                  fetchpriority="high"
                  class="hero-vsl-banner-img"
                >
              </picture>
            </div>
          </div>

          <div class="hero-offer-box">
            <div class="hero-offer-top">
              <span class="hero-offer-name">Vastu Clarity Call · <?php echo e(SESSION_DURATION); ?></span>
              <div class="hero-offer-price tabular-nums"><span>Just</span>₹499</div>
            </div>
            <p class="hero-offer-note">
              Your first step towards understanding your Home, Plot, Office, Shop, or Commercial Property&apos;s Vastu directly with an experienced consultant.
            </p>
          </div>

          <p class="hero-trust-line">
            Practical Vastu Guidance for Homes, Plots &amp; Businesses · Based in Udaipur | Serving Clients Across India
          </p>
        </div>

        <div class="hero-vsl-form-card">
          <div class="booking-form-head">
            <div>
              <h3>Book Your Vastu Clarity Call</h3>
              <p class="hero-form-sub">Fill your details &amp; pay securely via Razorpay</p>
            </div>
            <span class="booking-form-price tabular-nums">₹499</span>
          </div>

          <div data-form-alert class="form-alert" hidden></div>

          <form id="vastu-hero-booking-form" data-booking-form novalidate>
            <input type="hidden" name="csrf_token" value="<?php echo e($csrfToken); ?>">
            <input type="hidden" name="utm_source" data-utm-field="utm_source" value="">
            <input type="hidden" name="utm_medium" data-utm-field="utm_medium" value="">
            <input type="hidden" name="utm_campaign" data-utm-field="utm_campaign" value="">
            <input type="hidden" name="utm_content" data-utm-field="utm_content" value="">
            <input type="hidden" name="utm_term" data-utm-field="utm_term" value="">
            <input type="hidden" name="fbclid" data-utm-field="fbclid" value="">

            <div class="form-grid">
              <div class="form-group">
                <label for="hero_full_name" class="form-label">Full Name <span class="form-required">*</span></label>
                <input type="text" id="hero_full_name" name="full_name" class="form-control" autocomplete="name" required placeholder="Enter your full name">
                <span class="form-error" data-error-for="full_name"></span>
              </div>

              <div class="form-group">
                <label for="hero_mobile" class="form-label">Mobile Number <span class="form-required">*</span></label>
                <input type="tel" id="hero_mobile" name="mobile" class="form-control" inputmode="numeric" autocomplete="tel" required placeholder="10-digit mobile number">
                <span class="form-error" data-error-for="mobile"></span>
              </div>

              <div class="form-group">
                <label for="hero_city" class="form-label">City <span class="form-required">*</span></label>
                <input type="text" id="hero_city" name="city" list="india-cities" class="form-control" required placeholder="e.g. Udaipur, Delhi, Mumbai">
                <span class="form-error" data-error-for="city"></span>
              </div>

              <div class="form-group">
                <label for="hero_property_type" class="form-label">Property Type <span class="form-required">*</span></label>
                <select id="hero_property_type" name="property_type" class="form-control" required>
                  <option value="">Select Property Type</option>
                  <option value="Residential Home">Residential Home</option>
                  <option value="Apartment / Flat">Apartment / Flat</option>
                  <option value="Plot / Land">Plot / Land</option>
                  <option value="Office">Office</option>
                  <option value="Shop / Showroom">Shop / Showroom</option>
                  <option value="Factory / Industrial Property">Factory / Industrial Property</option>
                  <option value="Hotel / Resort">Hotel / Resort</option>
                  <option value="Other">Other</option>
                </select>
                <span class="form-error" data-error-for="property_type"></span>
              </div>

              <div class="form-group">
                <label for="hero_main_concern" class="form-label">Main Vastu Concern <span class="form-required">*</span></label>
                <select id="hero_main_concern" name="main_concern" class="form-control" required>
                  <option value="">Select Main Concern</option>
                  <option value="Existing Home Vastu">Existing Home Vastu</option>
                  <option value="New Home Construction">New Home Construction</option>
                  <option value="Property / Plot Purchase">Property / Plot Purchase</option>
                  <option value="Business / Office Vastu">Business / Office Vastu</option>
                  <option value="Commercial / Industrial Vastu">Commercial / Industrial Vastu</option>
                  <option value="Pyramid Vastu Enquiry">Pyramid Vastu Enquiry</option>
                  <option value="General Vastu Guidance">General Vastu Guidance</option>
                  <option value="Other">Other</option>
                </select>
                <span class="form-error" data-error-for="main_concern"></span>
              </div>

              <div class="form-group">
                <label for="hero_consultation_mode" class="form-label">Preferred Consultation Mode</label>
                <select id="hero_consultation_mode" name="consultation_mode" class="form-control">
                  <option value="Online">Online (Phone / Video)</option>
                  <option value="Other available mode">Other available mode (Subject to confirmation)</option>
                </select>
              </div>

              <div class="form-group form-group-full">
                <button type="submit" data-submit-btn class="btn btn-primary btn-full">
                  BOOK APPOINTMENT &amp; PAY ₹499
                </button>
              </div>
            </div>
          </form>

          <p class="hero-vsl-form-note">
            Secured by Razorpay · Instant booking confirmation after ₹499 payment
          </p>
        </div>
      </div>
    </div>
  </section>

  <!-- TRUSTED BY 500+ CLIENTS STRIP -->
  <section class="trust-strip-section" aria-label="Trusted client sectors">
    <div class="container">
      <div class="trust-strip-header">
        <p class="trust-strip-title">Trusted by <span>500+</span> Clients Across India</p>
        <p class="trust-strip-sub">Guiding homeowners, business owners, builders &amp; hospitality spaces</p>
      </div>

      <div class="trust-badges-grid">
        <div class="trust-badge-item">
          <span class="trust-badge-icon" aria-hidden="true">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
              <path d="M3 10.5 12 3l9 7.5"></path><path d="M5 9.5V20h14V9.5"></path>
            </svg>
          </span>
          <span class="trust-badge-label">Residential Homes</span>
        </div>

        <div class="trust-badge-item">
          <span class="trust-badge-icon" aria-hidden="true">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
              <rect x="4" y="3" width="16" height="18" rx="1"></rect><path d="M9 7h1m4 0h1M9 11h1m4 0h1M9 15h1m4 0h1"></path>
            </svg>
          </span>
          <span class="trust-badge-label">Flats &amp; Apartments</span>
        </div>

        <div class="trust-badge-item">
          <span class="trust-badge-icon" aria-hidden="true">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
              <rect x="3" y="7" width="18" height="14" rx="1"></rect><path d="M8 7V4h8v3"></path>
            </svg>
          </span>
          <span class="trust-badge-label">Corporate Offices</span>
        </div>

        <div class="trust-badge-item">
          <span class="trust-badge-icon" aria-hidden="true">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
              <path d="M3 9l2-5h14l2 5"></path><path d="M5 9v11h14V9"></path><path d="M9 20v-6h6v6"></path>
            </svg>
          </span>
          <span class="trust-badge-label">Retail Showrooms</span>
        </div>

        <div class="trust-badge-item">
          <span class="trust-badge-icon" aria-hidden="true">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
              <path d="M2 20V9l6 4V9l6 4V4h8v16H2Z"></path>
            </svg>
          </span>
          <span class="trust-badge-label">Factories &amp; Plants</span>
        </div>

        <div class="trust-badge-item">
          <span class="trust-badge-icon" aria-hidden="true">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
              <path d="M4 21V7l8-4 8 4v14"></path><path d="M9 21v-4h6v4"></path><path d="M9 10h6"></path>
            </svg>
          </span>
          <span class="trust-badge-label">Hotels &amp; Resorts</span>
        </div>
      </div>
    </div>
  </section>

  <!-- OUR SERVICES (4-Column Grid) -->
  <section id="our-services" class="section">
    <div class="container">
      <div class="section-header section-header-center">
        <p class="section-kicker">Our Services</p>
        <h2 class="section-title">Vastu Consultation for Every Property Type</h2>
        <p class="section-lead">
          Practical Vastu guidance tailored to residential spaces, business workplaces, industrial premises, and focused introductory clarity sessions across India.
        </p>
      </div>

      <div class="services-grid">
        <article class="service-card">
          <div>
            <span class="service-card-num tabular-nums">01</span>
            <h3>Home Vastu Consultation</h3>
            <p>Practical evaluation of existing homes, apartments, flats, new house construction, and residential plots before purchase.</p>
          </div>
          <a href="#book-clarity-call" class="service-card-link" data-open-booking-modal data-preset-concern="Existing Home Vastu">Discuss Home Vastu &rarr;</a>
        </article>

        <article class="service-card">
          <div>
            <span class="service-card-num tabular-nums">02</span>
            <h3>Office &amp; Business Vastu</h3>
            <p>Vastu guidance for offices, shops, showrooms, and commercial spaces to help evaluate workplace layout and direction flow.</p>
          </div>
          <a href="#book-clarity-call" class="service-card-link" data-open-booking-modal data-preset-concern="Business / Office Vastu">Discuss Business Vastu &rarr;</a>
        </article>

        <article class="service-card">
          <div>
            <span class="service-card-num tabular-nums">03</span>
            <h3>Industrial &amp; Hospitality</h3>
            <p>Consultation scope covering factories, warehouses, commercial developments, hotels, resorts, and hospitality spaces.</p>
          </div>
          <a href="#book-clarity-call" class="service-card-link" data-open-booking-modal data-preset-concern="Commercial / Industrial Vastu">Discuss Industrial Vastu &rarr;</a>
        </article>

        <article class="service-card">
          <div>
            <span class="service-card-num tabular-nums">04</span>
            <h3>Vastu Clarity Call – ₹499</h3>
            <p>A focused one-to-one introductory session with Dr. Aneel Kummar Barjatiyaa to discuss your primary concern and next steps.</p>
          </div>
          <a href="#book-clarity-call" class="service-card-link" data-open-booking-modal data-preset-concern="General Vastu Guidance">Book ₹499 Clarity Call &rarr;</a>
        </article>
      </div>
    </div>
  </section>

  <!-- 3-COLUMN CONSULTATION BREAKDOWN (What You Get / Fee / How to Book) -->
  <section id="clarity-call-offer" class="section section-soft">
    <div class="container">
      <div class="section-header section-header-center">
        <p class="section-kicker">Introductory Consultation</p>
        <h2 class="section-title">Your First Step Towards Vastu Clarity</h2>
        <p class="section-lead">
          Not sure where to start with your property's Vastu? Speak directly with Dr. Aneel Kummar Barjatiyaa before taking your next step.
        </p>
      </div>

      <div class="consultation-trio">
        <div class="trio-card">
          <div>
            <p class="trio-eyebrow">What You Get</p>
            <h3>Focused Clarity Session</h3>
            <ul class="trio-list">
              <li><strong>01 – Discuss Your Concern:</strong> Share your primary question about your home, plot, office or commercial property.</li>
              <li><strong>02 – Get Initial Guidance:</strong> Understand relevant Vastu considerations related to your concern.</li>
              <li><strong>03 – Clear Your Doubts:</strong> Discuss the questions that have been creating confusion.</li>
              <li><strong>04 – Understand Next Steps:</strong> Find out whether your situation requires a more detailed assessment or consultation.</li>
            </ul>
          </div>
          <p style="margin-top: 20px; font-size: 0.84rem; color: var(--ink-muted);">
            Note: This is an introductory clarity session, not a complete property audit or full written Vastu report.
          </p>
        </div>

        <aside class="trio-card trio-card-featured" aria-label="Vastu Clarity Call Fee">
          <div>
            <p class="trio-eyebrow">Consultation Fee</p>
            <h3>Vastu Clarity Call</h3>
            <div class="trio-fee-value tabular-nums">₹499</div>
            <p class="trio-fee-meta"><?php echo e(SESSION_DURATION); ?> · One-to-One Session</p>
            <p class="trio-fee-note">
              Transparent introductory fee in INR. Detailed property audits, site visits, or Pyramid Vastu installations are separate engagements if required.
            </p>
          </div>
          <button type="button" class="btn btn-brass btn-full" data-open-booking-modal>
            RESERVE MY ₹499 SESSION
          </button>
        </aside>

        <div class="trio-card">
          <div>
            <p class="trio-eyebrow">How to Book</p>
            <h3>Simple 4-Step Booking</h3>
            <ol class="trio-steps-mini">
              <li><span class="trio-step-badge tabular-nums">1.</span><span>Click <strong>Book My Clarity Call</strong> to open the quick booking popup.</span></li>
              <li><span class="trio-step-badge tabular-nums">2.</span><span>Share your name, mobile number, city, property type, and concern.</span></li>
              <li><span class="trio-step-badge tabular-nums">3.</span><span>Complete the secure ₹499 payment online via Razorpay.</span></li>
              <li><span class="trio-step-badge tabular-nums">4.</span><span>Receive your booking confirmation and session instructions.</span></li>
            </ol>
          </div>
          <button type="button" class="btn btn-secondary btn-full" data-open-booking-modal>
            Open Booking Form
          </button>
        </div>
      </div>
    </div>
  </section>

  <!-- RELATABLE PROBLEM SECTION -->
  <section class="section">
    <div class="container">
      <div class="section-header">
        <p class="section-kicker">Common Property Questions</p>
        <h2 class="section-title">Are You Also Confused About Your Property's Vastu?</h2>
      </div>

      <div class="concerns-grid">
        <article class="concern-item">
          <span class="concern-num tabular-nums">01</span>
          <div>
            <h3>Planning to Buy a New Home?</h3>
            <p>You want to understand the property's Vastu before making a major investment.</p>
          </div>
        </article>

        <article class="concern-item">
          <span class="concern-num tabular-nums">02</span>
          <div>
            <h3>Already Living in Your Dream Home?</h3>
            <p>You have questions about the layout, entrance, rooms or other areas.</p>
          </div>
        </article>

        <article class="concern-item">
          <span class="concern-num tabular-nums">03</span>
          <div>
            <h3>Building a New House?</h3>
            <p>You want to understand Vastu considerations before construction is complete.</p>
          </div>
        </article>

        <article class="concern-item">
          <span class="concern-num tabular-nums">04</span>
          <div>
            <h3>Running a Business or Office?</h3>
            <p>You want to evaluate your workplace from a Vastu perspective.</p>
          </div>
        </article>

        <article class="concern-item">
          <span class="concern-num tabular-nums">05</span>
          <div>
            <h3>Planning to Buy a Plot?</h3>
            <p>You want professional guidance before finalising your property.</p>
          </div>
        </article>

        <article class="concern-item">
          <span class="concern-num tabular-nums">06</span>
          <div>
            <h3>Worried About Demolition?</h3>
            <p>You want to understand whether practical alternatives may be available for your property.</p>
          </div>
        </article>
      </div>

      <div class="section-closing-bar">
        <p class="section-closing-text">
          Instead of relying on random online tips, discuss your specific concern with a Vastu consultant.
        </p>
        <button type="button" class="btn btn-primary" data-open-booking-modal>
          GET MY VASTU CLARITY – ₹499
        </button>
      </div>
    </div>
  </section>

  <!-- WHO ARE WE? / MEET DR. ANEEL KUMMAR BARJATIYAA -->
  <section id="about-consultant" class="section section-stone lazy-section-defer">
    <div class="container consultant-grid">
      <div class="consultant-photo-frame">
        <?php if ($hasConsultantPhoto): ?>
          <picture>
            <source
              type="image/webp"
              data-lazy-srcset="assets/images/consultant-photo-420.webp 420w, assets/images/consultant-photo.webp 607w"
              sizes="(max-width: 768px) 92vw, 440px"
            >
            <source
              type="image/jpeg"
              data-lazy-srcset="assets/images/consultant-photo-420.jpg 420w, assets/images/consultant-photo.jpg 607w"
              sizes="(max-width: 768px) 92vw, 440px"
            >
            <img
              src="data:image/gif;base64,R0lGODlhAQABAIAAAAAAAP///yH5BAEAAAAALAAAAAABAAEAAAIBRAA7"
              data-lazy-src="assets/images/consultant-photo.jpg"
              alt="Dr. Aneel Kummar Barjatiyaa speaking at the National Vaastu Convention – Health Wealth Vaastu"
              width="607"
              height="654"
              loading="lazy"
              decoding="async"
              fetchpriority="low"
              class="lazy-img"
            >
          </picture>
        <?php else: ?>
          <div class="consultant-placeholder" role="img" aria-label="Placeholder for official photograph of Dr. Aneel Kummar Barjatiyaa">
            <div class="consultant-placeholder-initials">AB</div>
            <div class="consultant-placeholder-name">Dr. Aneel Kummar Barjatiyaa</div>
            <p class="consultant-placeholder-note">
              Official Consultant Photograph Placeholder — Upload <code>assets/images/consultant-photo.jpg</code> before launch.
            </p>
          </div>
        <?php endif; ?>
      </div>

      <div class="consultant-bio">
        <p class="section-kicker">Who Are We?</p>
        <h2 class="section-title">Meet Dr. Aneel Kummar Barjatiyaa</h2>
        <p>
          Dr. Aneel Kummar Barjatiyaa is a Vastu consultant based in Udaipur, leading Health Wealth Vaastu and guiding individuals, families and business owners across India in understanding the Vastu aspects of their spaces.
        </p>
        <p>
          His consultation approach focuses on understanding the property, discussing the client's concerns and explaining relevant Vastu considerations in a practical and understandable manner.
        </p>

        <h3 class="expertise-heading">Consultation Areas</h3>
        <ul class="expertise-grid">
          <li>Residential Vastu</li>
          <li>Commercial Vastu</li>
          <li>Industrial Vastu</li>
          <li>Plot and Property Vastu</li>
          <li>Office and Business Vastu</li>
          <li>Pyramid Vastu</li>
        </ul>

        <button type="button" class="btn btn-primary" data-open-booking-modal>
          BOOK A CLARITY CALL WITH DR. ANEEL JI
        </button>
      </div>
    </div>
  </section>

  <!-- AWARDS & ACCOLADES -->
  <section id="awards-accolades" class="section lazy-section-defer">
    <div class="container">
      <div class="section-header section-header-center">
        <p class="section-kicker">Recognition &amp; Honors</p>
        <h2 class="section-title">Awards &amp; Accolades</h2>
        <p class="section-lead">
          Recognised at Vastu and astrological conventions across India for practical guidance and dedicated consultation work led by Dr. Aneel Kummar Barjatiyaa.
        </p>
      </div>

      <div class="accolades-grid">
        <article class="accolade-card">
          <div class="accolade-media">
            <picture>
              <source
                type="image/webp"
                data-lazy-srcset="assets/images/accolades/accolade-1-480.webp 480w, assets/images/accolades/accolade-1-840.webp 840w"
                sizes="(max-width: 768px) 92vw, 376px"
              >
              <source
                type="image/jpeg"
                data-lazy-srcset="assets/images/accolades/accolade-1-480.jpg 480w, assets/images/accolades/accolade-1.jpg 840w"
                sizes="(max-width: 768px) 92vw, 376px"
              >
              <img
                src="data:image/gif;base64,R0lGODlhAQABAIAAAAAAAP///yH5BAEAAAAALAAAAAABAAEAAAIBRAA7"
                data-lazy-src="assets/images/accolades/accolade-1.jpg"
                alt="Dr. Aneel Kummar Barjatiyaa receiving the Bharat Best Astrologer Award – 1 trophy and certificate in Jaipur"
                width="840"
                height="630"
                loading="lazy"
                decoding="async"
                fetchpriority="low"
                class="lazy-img"
              >
            </picture>
          </div>
          <div class="accolade-body">
            <span class="accolade-meta">28 August 2024 · Jaipur</span>
            <h3>Bharat Best Astrologer Award – 1</h3>
            <p>Honoured by Astro Society and Tree Group with an award trophy and citation recognizing excellence in Vastu and astrological guidance.</p>
          </div>
        </article>

        <article class="accolade-card">
          <div class="accolade-media">
            <picture>
              <source
                type="image/webp"
                data-lazy-srcset="assets/images/accolades/accolade-2-480.webp 480w, assets/images/accolades/accolade-2-840.webp 840w"
                sizes="(max-width: 768px) 92vw, 376px"
              >
              <source
                type="image/jpeg"
                data-lazy-srcset="assets/images/accolades/accolade-2-480.jpg 480w, assets/images/accolades/accolade-2.jpg 840w"
                sizes="(max-width: 768px) 92vw, 376px"
              >
              <img
                src="data:image/gif;base64,R0lGODlhAQABAIAAAAAAAP///yH5BAEAAAAALAAAAAABAAEAAAIBRAA7"
                data-lazy-src="assets/images/accolades/accolade-2.jpg"
                alt="Dr. Aneel Kummar Barjatiyaa receiving the Five Elements Brahmratna honour plaque and certificate"
                width="840"
                height="558"
                loading="lazy"
                decoding="async"
                fetchpriority="low"
                class="lazy-img"
              >
            </picture>
          </div>
          <div class="accolade-body">
            <span class="accolade-meta">National Convention · Five Elements</span>
            <h3>Brahmratna Vastu Honour</h3>
            <p>Presented with a commemorative plaque and certificate at the Five Elements convention for expertise in Vastu principles.</p>
          </div>
        </article>

        <article class="accolade-card">
          <div class="accolade-media">
            <picture>
              <source
                type="image/webp"
                data-lazy-srcset="assets/images/accolades/accolade-3-480.webp 480w, assets/images/accolades/accolade-3-840.webp 840w"
                sizes="(max-width: 768px) 92vw, 376px"
              >
              <source
                type="image/jpeg"
                data-lazy-srcset="assets/images/accolades/accolade-3-480.jpg 480w, assets/images/accolades/accolade-3.jpg 840w"
                sizes="(max-width: 768px) 92vw, 376px"
              >
              <img
                src="data:image/gif;base64,R0lGODlhAQABAIAAAAAAAP///yH5BAEAAAAALAAAAAABAAEAAAIBRAA7"
                data-lazy-src="assets/images/accolades/accolade-3.jpg"
                alt="Dr. Aneel Kummar Barjatiyaa being felicitated on stage with a memento and certificate"
                width="840"
                height="473"
                loading="lazy"
                decoding="async"
                fetchpriority="low"
                class="lazy-img"
              >
            </picture>
          </div>
          <div class="accolade-body">
            <span class="accolade-meta">Conference Felicitation · India</span>
            <h3>Jyotish &amp; Vastu Samman Felicitation</h3>
            <p>Felicitated on stage by senior practitioners and dignitaries with a ceremonial memento and certificate for contributions to Vastu Shastra.</p>
          </div>
        </article>
      </div>
    </div>
  </section>

  <!-- WHY CHOOSE US + PYRAMID VASTU -->
  <section id="pyramid-vastu" class="section section-soft">
    <div class="container">
      <div class="section-header section-header-center">
        <p class="section-kicker">Why Choose Health Wealth Vaastu</p>
        <h2 class="section-title">Practical, Non-Fear-Based Vastu Guidance</h2>
      </div>

      <div class="why-grid">
        <article class="why-card">
          <h3>Personalised One-to-One Focus</h3>
          <p>Speak directly with Dr. Aneel Kummar Barjatiyaa about your specific property rather than relying on generic online advice.</p>
        </article>
        <article class="why-card">
          <h3>Clear, Practical Explanations</h3>
          <p>Vastu considerations explained in straightforward, everyday language without fear-based claims.</p>
        </article>
        <article class="why-card">
          <h3>Explore Pyramid Vastu</h3>
          <p>Discuss whether non-demolition approaches and Pyramid Vastu installations may be appropriate after property assessment.</p>
        </article>
        <article class="why-card">
          <h3>Pan-India Consultation Reach</h3>
          <p>Based in Udaipur and accessible to homeowners, property buyers, and businesses across Rajasthan and all over India.</p>
        </article>
      </div>

      <div class="pyramid-grid">
        <div>
          <p class="section-kicker">Pyramid Vastu Approach</p>
          <h2 class="section-title">Think Vastu Correction Always Means Demolition?</h2>
          <h3 style="font-size: 1.2rem; color: var(--brand-indigo); margin-bottom: 16px;">
            Explore Practical Alternatives with Pyramid Vastu.
          </h3>
          <p style="color: var(--ink-secondary); margin-bottom: 14px;">
            Many homeowners hesitate to seek Vastu guidance because they assume that correcting Vastu may require breaking walls, changing layouts or undertaking major reconstruction.
          </p>
          <p style="color: var(--ink-secondary); margin-bottom: 14px;">
            However, depending on the property's assessment and specific requirements, alternative approaches may be worth exploring.
          </p>
          <p style="color: var(--ink-secondary);">
            Dr. Aneel Kummar Barjatiyaa also provides guidance related to Pyramid Vastu and its installation, where appropriate.
          </p>

          <ul class="pyramid-points">
            <li>Understand your existing property's Vastu</li>
            <li>Explore suitable correction approaches</li>
            <li>Learn about Pyramid Vastu</li>
            <li>Discuss whether a non-demolition approach may be appropriate for your property</li>
          </ul>

          <button type="button" class="btn btn-primary" data-open-booking-modal data-preset-concern="Pyramid Vastu Enquiry">
            DISCUSS MY PROPERTY – ₹499
          </button>
        </div>

        <div>
          <div class="pyramid-media">
            <img
              src="assets/images/pyramid-vastu.jpg"
              alt="Precision brass Vastu pyramids arranged beside architectural floor plans"
              loading="lazy"
            >
          </div>
          <p class="pyramid-note">
            Illustrative architectural representation. Suitability of Pyramid Vastu or any correction approach is subject to individual property assessment.
          </p>
        </div>
      </div>
    </div>
  </section>

  <!-- OUR CONSULTATION PROCESS (6-Step Grid) -->
  <section id="how-it-works" class="section">
    <div class="container">
      <div class="section-header section-header-center">
        <p class="section-kicker">How Consultation Works</p>
        <h2 class="section-title">Our Vastu Clarity Call Process</h2>
        <p class="section-lead">
          A transparent, structured path from booking your ₹499 introductory session to understanding suitable next steps for your space.
        </p>
      </div>

      <div class="process-grid-6">
        <article class="process-card">
          <span class="process-step-num tabular-nums">1. Select Clarity Call</span>
          <h3>Choose Your ₹499 Session</h3>
          <p>Start with a focused one-to-one introductory Vastu Clarity Call instead of committing blindly to a full assessment.</p>
        </article>

        <article class="process-card">
          <span class="process-step-num tabular-nums">2. Share Property Details</span>
          <h3>Describe Your Space</h3>
          <p>Submit your name, city, property type (home, plot, office, factory), and primary Vastu question.</p>
        </article>

        <article class="process-card">
          <span class="process-step-num tabular-nums">3. Secure Payment</span>
          <h3>Complete ₹499 Payment</h3>
          <p>Pay ₹499 securely through the verified payment gateway and receive your unique booking confirmation ID.</p>
        </article>

        <article class="process-card">
          <span class="process-step-num tabular-nums">4. Session Coordination</span>
          <h3>Confirm Call Timing</h3>
          <p>Our coordination team reaches out to confirm the slot and share preparation instructions for your session.</p>
        </article>

        <article class="process-card">
          <span class="process-step-num tabular-nums">5. Clarity Discussion</span>
          <h3>Speak with Dr. Aneel Ji</h3>
          <p>Discuss your concern directly, receive initial Vastu guidance, and explore whether Pyramid Vastu or other options fit.</p>
        </article>

        <article class="process-card">
          <span class="process-step-num tabular-nums">6. Next Steps Plan</span>
          <h3>Decide What's Needed</h3>
          <p>Understand clearly whether your property needs only initial clarity or a separate detailed evaluation or site assessment.</p>
        </article>
      </div>
    </div>
  </section>

  <!-- WHO SHOULD BOOK THIS CALL? -->
  <section class="section section-soft">
    <div class="container">
      <div class="section-header">
        <p class="section-kicker">Who This Is Designed For</p>
        <h2 class="section-title">Who Is This Vastu Clarity Call For?</h2>
      </div>

      <div class="audience-layout">
        <div class="audience-media">
          <img
            src="assets/images/commercial-property.jpg"
            alt="Modern Indian executive office and commercial showroom interior"
            loading="lazy"
          >
        </div>

        <div class="audience-list">
          <div class="audience-row">
            <span class="audience-num tabular-nums">01</span>
            <div>
              <h3>Homeowners</h3>
              <p>Understand Vastu-related questions about your existing home.</p>
            </div>
          </div>

          <div class="audience-row">
            <span class="audience-num tabular-nums">02</span>
            <div>
              <h3>New Home Buyers</h3>
              <p>Discuss Vastu considerations before purchasing a property.</p>
            </div>
          </div>

          <div class="audience-row">
            <span class="audience-num tabular-nums">03</span>
            <div>
              <h3>Property Owners</h3>
              <p>Understand the layout and specific concerns of your property.</p>
            </div>
          </div>

          <div class="audience-row">
            <span class="audience-num tabular-nums">04</span>
            <div>
              <h3>Business Owners</h3>
              <p>Discuss your shop, showroom, office or commercial premises.</p>
            </div>
          </div>

          <div class="audience-row">
            <span class="audience-num tabular-nums">05</span>
            <div>
              <h3>Industrial and Hospitality Owners</h3>
              <p>Explore Vastu considerations for factories, warehouses, hotels and resorts.</p>
            </div>
          </div>
        </div>
      </div>

      <div class="section-closing-bar">
        <p class="section-closing-text">
          Wherever your property is located in India, take the first step towards understanding its Vastu clearly.
        </p>
        <button type="button" class="btn btn-primary" data-open-booking-modal>
          BOOK MY CLARITY CALL – ₹499
        </button>
      </div>
    </div>
  </section>

  <!-- CUSTOMER TESTIMONIALS & RATINGS CAROUSEL -->
  <?php
  $carouselItems = !empty($publishedTestimonials) ? $publishedTestimonials : [
      [
          'client_name' => 'Anita Devi',
          'city' => 'Udaipur',
          'category' => 'Home Vastu',
          'property_label' => 'Residential Home',
          'format_type' => 'written',
          'rating' => 5,
          'avatar_url' => 'assets/images/testimonials/anita-devi.png',
          'quote_text' => 'Before renovating our home, the Clarity Call helped me understand which areas needed attention without breaking walls. Dr. Aneel Ji explained everything calmly and practically.',
          'video_url' => '',
          'is_verified' => 1,
      ],
      [
          'client_name' => 'Rajesh Sharma',
          'city' => 'Jaipur',
          'category' => 'Business Vastu',
          'property_label' => 'Office / Showroom',
          'format_type' => 'written',
          'rating' => 5,
          'avatar_url' => 'assets/images/testimonials/rajesh-sharma.png',
          'quote_text' => 'We discussed our showroom layout and entrance flow in a focused session. Getting straightforward Vastu direction instead of conflicting online tips gave me real clarity.',
          'video_url' => '',
          'is_verified' => 1,
      ],
      [
          'client_name' => 'Pawan',
          'city' => 'Delhi NCR',
          'category' => 'Pyramid Vastu',
          'property_label' => 'Non-Demolition Guidance',
          'format_type' => 'written',
          'rating' => 5,
          'avatar_url' => 'assets/images/testimonials/pawan.png',
          'quote_text' => 'I was worried we would have to make major structural changes in our flat. Learning about practical Pyramid Vastu options saved us from unnecessary stress.',
          'video_url' => '',
          'is_verified' => 1,
      ],
      [
          'client_name' => 'Mahesh Agarwal',
          'city' => 'Ahmedabad',
          'category' => 'Plot Purchase Vastu',
          'property_label' => 'Pre-Purchase Evaluation',
          'format_type' => 'written',
          'rating' => 5,
          'avatar_url' => 'assets/images/testimonials/mahesh-agarwal.png',
          'quote_text' => 'Speaking directly with Dr. Aneel Kummar Barjatiyaa before finalising our residential plot clarified all our questions about orientation and layout planning.',
          'video_url' => '',
          'is_verified' => 1,
      ],
      [
          'client_name' => 'Sunita Mishra',
          'city' => 'Mumbai',
          'category' => 'Home Vastu',
          'property_label' => 'Online Consultation',
          'format_type' => 'written',
          'rating' => 5,
          'avatar_url' => 'assets/images/testimonials/sunita-mishra.png',
          'quote_text' => 'The online Clarity Call was well-structured and easy to follow. Everything was explained in simple everyday language with clear next steps.',
          'video_url' => '',
          'is_verified' => 1,
      ],
  ];
  $summarySum = 0;
  $summaryCount = 0;
  foreach ($carouselItems as $cItem) {
      if (!empty($cItem['rating']) && (int) $cItem['rating'] >= 1 && (int) $cItem['rating'] <= 5) {
          $summarySum += (int) $cItem['rating'];
          $summaryCount++;
      }
  }
  $summaryAverage = $summaryCount > 0 ? number_format($summarySum / $summaryCount, 1) : null;
  ?>
  <section id="testimonial-carousel-section" class="section lazy-section-defer">
    <div class="container">
      <div id="testimonial-carousel" class="testimonial-carousel" role="region" aria-roledescription="carousel" aria-label="Client Testimonials and Ratings" tabindex="0">
        <div class="testimonials-header-row">
          <div class="section-header">
            <p class="section-kicker">Client Experiences &amp; Ratings</p>
            <h2 class="section-title">What Clients Say About Their Experience</h2>
            <?php if ($summaryAverage !== null): ?>
              <div class="rating-summary-bar">
                <div class="testimonial-stars" aria-label="Average rating <?php echo e($summaryAverage); ?> out of 5">
                  <?php for ($s = 1; $s <= 5; $s++): ?>
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor" class="star-filled" aria-hidden="true">
                      <polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"></polygon>
                    </svg>
                  <?php endfor; ?>
                </div>
                <span class="rating-summary-score tabular-nums"><?php echo e($summaryAverage); ?> / 5.0</span>
                <span>Based on <?php echo (int) $summaryCount; ?> client <?php echo $summaryCount === 1 ? 'review' : 'reviews'; ?></span>
              </div>
            <?php endif; ?>
          </div>
        </div>

        <div class="testimonials-toolbar">
          <div class="testimonial-filters" role="group" aria-label="Filter client testimonials by property type">
            <button type="button" class="testimonial-filter-btn is-active" data-carousel-filter="all">All Reviews</button>
            <button type="button" class="testimonial-filter-btn" data-carousel-filter="Home Vastu">Home Vastu</button>
            <button type="button" class="testimonial-filter-btn" data-carousel-filter="Business Vastu">Business Vastu</button>
            <button type="button" class="testimonial-filter-btn" data-carousel-filter="Pyramid Vastu">Pyramid Vastu</button>
            <button type="button" class="testimonial-filter-btn" data-carousel-filter="Plot">Plot &amp; Industrial</button>
          </div>

          <div class="carousel-controls-bar">
            <button type="button" class="carousel-nav-btn" data-carousel-prev aria-label="Previous testimonials">
              <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <polyline points="15 18 9 12 15 6"></polyline>
              </svg>
            </button>
            <span class="carousel-counter tabular-nums" data-carousel-counter aria-live="polite">01 / 03</span>
            <button type="button" class="carousel-nav-btn" data-carousel-next aria-label="Next testimonials">
              <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <polyline points="9 18 15 12 9 6"></polyline>
              </svg>
            </button>
          </div>
        </div>

        <div class="testimonial-carousel-viewport">
          <div class="testimonial-carousel-track" data-carousel-track>
            <?php foreach ($carouselItems as $item): ?>
              <?php
                $ratingVal = isset($item['rating']) && $item['rating'] !== null ? max(1, min(5, (int) $item['rating'])) : null;
                $isVerifiedItem = !empty($item['is_verified']);
                $filterCat = $item['category'];
                if (stripos($filterCat, 'Industrial') !== false || stripos($filterCat, 'Plot') !== false) {
                    $filterCat .= ' Plot';
                }
              ?>
              <div class="testimonial-slide" data-carousel-slide data-category="<?php echo e($filterCat); ?>">
                <article class="testimonial-card">
                  <div>
                    <div class="testimonial-card-top">
                      <span class="testimonial-meta-line"><?php echo e($item['category']); ?></span>
                      <div class="testimonial-stars" aria-label="<?php echo $ratingVal ? e($ratingVal . ' out of 5 stars') : 'Client rating'; ?>">
                        <?php for ($s = 1; $s <= 5; $s++): ?>
                          <svg width="15" height="15" viewBox="0 0 24 24" fill="currentColor" class="<?php echo ($ratingVal !== null && $s <= $ratingVal) ? 'star-filled' : 'star-empty'; ?>" aria-hidden="true">
                            <polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"></polygon>
                          </svg>
                        <?php endfor; ?>
                        <?php if ($ratingVal !== null): ?>
                          <span class="testimonial-rating-label tabular-nums"><?php echo (int) $ratingVal; ?>.0</span>
                        <?php endif; ?>
                      </div>
                    </div>

                    <?php if (($item['format_type'] ?? 'written') === 'video' && !empty($item['video_url'])): ?>
                      <div class="testimonial-video-slot">
                        <a href="<?php echo e($item['video_url']); ?>" target="_blank" rel="noopener" class="testimonial-video-link">
                          <svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                            <polygon points="5 3 19 12 5 21 5 3"></polygon>
                          </svg>
                          Watch Client Video Review
                        </a>
                      </div>
                    <?php endif; ?>

                    <?php if (!empty($item['quote_text'])): ?>
                      <p class="testimonial-quote">"<?php echo e($item['quote_text']); ?>"</p>
                    <?php endif; ?>
                  </div>

                  <div class="testimonial-author">
                    <div class="testimonial-author-profile">
                      <?php if (!empty($item['avatar_url'])): ?>
                        <?php
                          $avatarSrc = $item['avatar_url'];
                          $webpCandidate = preg_replace('/\.(png|jpe?g)$/i', '.webp', $avatarSrc);
                          $hasWebp = $webpCandidate && $webpCandidate !== $avatarSrc && file_exists(__DIR__ . '/' . ltrim($webpCandidate, '/'));
                        ?>
                        <picture>
                          <?php if ($hasWebp): ?>
                            <source type="image/webp" data-lazy-srcset="<?php echo e($webpCandidate); ?>">
                          <?php endif; ?>
                          <img
                            src="data:image/gif;base64,R0lGODlhAQABAIAAAAAAAP///yH5BAEAAAAALAAAAAABAAEAAAIBRAA7"
                            data-lazy-src="<?php echo e($avatarSrc); ?>"
                            alt="<?php echo e($item['client_name']); ?>"
                            class="testimonial-avatar lazy-img"
                            width="48"
                            height="48"
                            loading="lazy"
                            decoding="async"
                            fetchpriority="low"
                          >
                        </picture>
                      <?php endif; ?>
                      <div>
                        <strong><?php echo e($item['client_name']); ?></strong>
                        <span><?php echo e($item['city']); ?>, India<?php echo !empty($item['property_label']) ? ' · ' . e($item['property_label']) : ''; ?></span>
                      </div>
                    </div>
                    <?php if ($isVerifiedItem): ?>
                      <span class="testimonial-verified-badge">Verified Client</span>
                    <?php endif; ?>
                  </div>
                </article>
              </div>
            <?php endforeach; ?>
          </div>
        </div>

        <div class="carousel-dots" data-carousel-dots aria-label="Carousel pagination"></div>
      </div>
    </div>
  </section>

  <!-- PAN-INDIA SERVICE REACH -->
  <section class="section section-soft">
    <div class="container">
      <div class="section-header section-header-center">
        <p class="section-kicker">Consultation Reach</p>
        <h2 class="section-title">Based in Udaipur. Serving Clients Across India.</h2>
        <p class="section-lead">
          Health Wealth Vaastu is headquartered in Udaipur and supports homeowners, property buyers, and business owners nationwide through online clarity calls and arranged consultation options.
        </p>
      </div>

      <div class="india-reach-grid">
        <article class="india-reach-card">
          <h3>Udaipur &amp; Rajasthan</h3>
          <p>Serving clients from our Udaipur base as well as Jaipur, Jodhpur, Kota, Ajmer, Bhilwara, and nearby regions.</p>
        </article>
        <article class="india-reach-card">
          <h3>Major Indian Metros</h3>
          <p>Accessible online for residences, offices, and commercial properties in Delhi NCR, Mumbai, Pune, Ahmedabad, Bengaluru, Hyderabad, and Surat.</p>
        </article>
        <article class="india-reach-card">
          <h3>All Cities Across India</h3>
          <p>Whether you are evaluating a new plot, home, factory, or hotel anywhere in India, start with a focused ₹499 Clarity Call.</p>
        </article>
      </div>

      <div style="text-align: center;">
        <button type="button" class="btn btn-primary" data-open-booking-modal>
          BOOK YOUR ₹499 CLARITY CALL
        </button>
      </div>
    </div>
  </section>

  <!-- FREQUENTLY ASKED QUESTIONS -->
  <section id="faqs" class="section">
    <div class="container">
      <div class="section-header section-header-center">
        <p class="section-kicker">Questions &amp; Answers</p>
        <h2 class="section-title">Frequently Asked Questions</h2>
      </div>

      <div class="faq-list">
        <?php
        $faqs = [
            ['What is a Vastu Clarity Call?', 'It is an introductory consultation where you can discuss your primary Vastu-related concern with Dr. Aneel Kummar Barjatiyaa and receive initial guidance on possible next steps.'],
            ['What is the fee for the Vastu Clarity Call?', 'The introductory Vastu Clarity Call is priced at ₹499.'],
            ['Is this a complete Vastu consultation?', 'No. This is a focused introductory clarity session. A detailed property assessment, full consultation or additional services may require a separate engagement.'],
            ['Can I discuss my existing home?', 'Yes. You can discuss your existing home and share your primary Vastu-related concern. Any additional assessment requirements will be explained separately.'],
            ['I am planning to purchase a new plot. Can I book a session?', 'Yes. You can discuss your plot or property-related questions during the introductory session.'],
            ['Do I need to demolish my house for Vastu correction?', 'Not necessarily. The appropriate approach depends on the property and its specific requirements. Dr. Aneel Ji can explain suitable options, including Pyramid Vastu approaches where appropriate.'],
            ['What is Pyramid Vastu?', 'Pyramid Vastu is an approach that uses pyramid-based installations as part of Vastu-related correction practices. Whether it is suitable for a particular property depends on its assessment.'],
            ['Can I book from anywhere in India?', 'Yes. Clients from Udaipur, Jaipur, Delhi NCR, Mumbai, Ahmedabad, Bengaluru, or any other city across India can book the ₹499 online Vastu Clarity Call.'],
            ['What happens after I pay ₹499?', 'You will receive booking confirmation and the next instructions through the configured confirmation channel.'],
            ['Will I receive a complete property report in the ₹499 session?', 'No. The ₹499 session is an introductory clarity call and does not automatically include a detailed written report or full property audit.'],
        ];
        foreach ($faqs as $idx => $faq):
            $num = $idx + 1;
            $isFirst = ($idx === 0);
        ?>
        <div class="faq-item">
          <button
            type="button"
            class="faq-trigger"
            aria-expanded="<?php echo $isFirst ? 'true' : 'false'; ?>"
            aria-controls="faq-panel-<?php echo $num; ?>"
          >
            <span><?php echo e("Q{$num}. {$faq[0]}"); ?></span>
            <span class="faq-icon" aria-hidden="true">+</span>
          </button>
          <div id="faq-panel-<?php echo $num; ?>" class="faq-panel" <?php echo $isFirst ? '' : 'hidden'; ?>>
            <p><?php echo e($faq[1]); ?></p>
          </div>
        </div>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

  <!-- FINAL CONVERSION BANNER & INLINE BOOKING FORM -->
  <section id="book-clarity-call" class="booking-section">
    <div class="container booking-grid">
      <div class="booking-summary">
        <p class="booking-summary-kicker">Book Your Consultation</p>
        <h2>Your Property Deserves More Than Random Vastu Advice.</h2>
        <p>
          Take the first step towards understanding your home's, plot's or business property's Vastu with a focused consultation from Dr. Aneel Kummar Barjatiyaa.
        </p>

        <div class="booking-price-callout">
          <div class="price-big tabular-nums">₹499</div>
          <div class="price-sub">Vastu Clarity Call · <?php echo e(SESSION_DURATION); ?></div>
        </div>

        <ul class="booking-trust-points">
          <li>1. Share your property details and primary concern</li>
          <li>2. Complete your ₹499 payment securely online</li>
          <li>3. Receive booking confirmation and next session instructions</li>
          <li>Based in Udaipur | Serving Clients Across India</li>
        </ul>
      </div>

      <div class="booking-form-card">
        <div class="booking-form-head">
          <h3>Reserve Your Session</h3>
          <span class="booking-form-price tabular-nums">Your Vastu Clarity Call – ₹499</span>
        </div>

        <div data-form-alert class="form-alert" hidden></div>

        <form id="vastu-booking-form" data-booking-form novalidate>
          <input type="hidden" name="csrf_token" value="<?php echo e($csrfToken); ?>">
          <input type="hidden" name="utm_source" data-utm-field="utm_source" value="">
          <input type="hidden" name="utm_medium" data-utm-field="utm_medium" value="">
          <input type="hidden" name="utm_campaign" data-utm-field="utm_campaign" value="">
          <input type="hidden" name="utm_content" data-utm-field="utm_content" value="">
          <input type="hidden" name="utm_term" data-utm-field="utm_term" value="">
          <input type="hidden" name="fbclid" data-utm-field="fbclid" value="">

          <div class="form-grid">
            <div class="form-group">
              <label for="full_name" class="form-label">Full Name <span class="form-required">*</span></label>
              <input type="text" id="full_name" name="full_name" class="form-control" autocomplete="name" required placeholder="Enter your full name">
              <span class="form-error" data-error-for="full_name"></span>
            </div>

            <div class="form-group">
              <label for="mobile" class="form-label">Mobile Number <span class="form-required">*</span></label>
              <input type="tel" id="mobile" name="mobile" class="form-control" inputmode="numeric" autocomplete="tel" required placeholder="10-digit mobile number">
              <span class="form-error" data-error-for="mobile"></span>
            </div>

            <div class="form-group">
              <label for="city" class="form-label">City <span class="form-required">*</span></label>
              <input type="text" id="city" name="city" list="india-cities" class="form-control" required placeholder="e.g. Udaipur, Jaipur, Delhi, Mumbai">
              <span class="form-error" data-error-for="city"></span>
            </div>

            <div class="form-group">
              <label for="property_type" class="form-label">Property Type <span class="form-required">*</span></label>
              <select id="property_type" name="property_type" class="form-control" required>
                <option value="">Select Property Type</option>
                <option value="Residential Home">Residential Home</option>
                <option value="Apartment / Flat">Apartment / Flat</option>
                <option value="Plot / Land">Plot / Land</option>
                <option value="Office">Office</option>
                <option value="Shop / Showroom">Shop / Showroom</option>
                <option value="Factory / Industrial Property">Factory / Industrial Property</option>
                <option value="Hotel / Resort">Hotel / Resort</option>
                <option value="Other">Other</option>
              </select>
              <span class="form-error" data-error-for="property_type"></span>
            </div>

            <div class="form-group">
              <label for="main_concern" class="form-label">Main Vastu Concern <span class="form-required">*</span></label>
              <select id="main_concern" name="main_concern" class="form-control" required>
                <option value="">Select Main Concern</option>
                <option value="Existing Home Vastu">Existing Home Vastu</option>
                <option value="New Home Construction">New Home Construction</option>
                <option value="Property / Plot Purchase">Property / Plot Purchase</option>
                <option value="Business / Office Vastu">Business / Office Vastu</option>
                <option value="Commercial / Industrial Vastu">Commercial / Industrial Vastu</option>
                <option value="Pyramid Vastu Enquiry">Pyramid Vastu Enquiry</option>
                <option value="General Vastu Guidance">General Vastu Guidance</option>
                <option value="Other">Other</option>
              </select>
              <span class="form-error" data-error-for="main_concern"></span>
            </div>

            <div class="form-group">
              <label for="consultation_mode" class="form-label">Preferred Consultation Mode</label>
              <select id="consultation_mode" name="consultation_mode" class="form-control">
                <option value="Online">Online (Phone / Video)</option>
                <option value="Other available mode">Other available mode (Subject to confirmation)</option>
              </select>
            </div>

            <div class="form-group form-group-full">
              <button type="submit" data-submit-btn class="btn btn-primary btn-full">
                PROCEED TO SECURE PAYMENT
              </button>
            </div>
          </div>
        </form>

        <?php if (WHATSAPP_NUMBER !== ''): ?>
        <div class="secondary-enquiry-row">
          Have a quick pre-booking question?
          <a
            href="https://wa.me/<?php echo e(WHATSAPP_NUMBER); ?>?text=<?php echo rawurlencode('Hello Health Wealth Vaastu, I have a question before booking my ₹499 Vastu Clarity Call.'); ?>"
            class="secondary-whatsapp-link"
            rel="noopener"
            target="_blank"
          >
            Enquire on WhatsApp
          </a>
        </div>
        <?php endif; ?>
      </div>
    </div>
  </section>
</main>

<datalist id="india-cities">
  <option value="Udaipur">
  <option value="Jaipur">
  <option value="Delhi">
  <option value="Mumbai">
  <option value="Ahmedabad">
  <option value="Bengaluru">
  <option value="Pune">
  <option value="Jodhpur">
  <option value="Kota">
  <option value="Surat">
</datalist>

<!-- BOOKING POPUP MODAL (Opened on Clarity Call CTA Click) -->
<div id="booking-modal" class="booking-modal-backdrop" role="dialog" aria-modal="true" aria-labelledby="booking-modal-title" hidden>
  <div class="booking-modal-dialog">
    <div class="booking-modal-top">
      <div>
        <p class="booking-modal-kicker">Health Wealth Vaastu · ₹499</p>
        <h2 id="booking-modal-title" class="booking-modal-title">Book Your Vastu Clarity Call</h2>
        <p class="booking-modal-subtitle">One-to-One Session with Dr. Aneel Kummar Barjatiyaa · <?php echo e(SESSION_DURATION); ?></p>
      </div>
      <button type="button" id="booking-modal-close" class="booking-modal-close" aria-label="Close booking form">&times;</button>
    </div>

    <div data-form-alert class="form-alert" hidden></div>

    <form id="vastu-modal-booking-form" data-booking-form novalidate>
      <input type="hidden" name="csrf_token" value="<?php echo e($csrfToken); ?>">
      <input type="hidden" name="utm_source" data-utm-field="utm_source" value="">
      <input type="hidden" name="utm_medium" data-utm-field="utm_medium" value="">
      <input type="hidden" name="utm_campaign" data-utm-field="utm_campaign" value="">
      <input type="hidden" name="utm_content" data-utm-field="utm_content" value="">
      <input type="hidden" name="utm_term" data-utm-field="utm_term" value="">
      <input type="hidden" name="fbclid" data-utm-field="fbclid" value="">

      <div class="form-grid">
        <div class="form-group">
          <label for="modal_full_name" class="form-label">Full Name <span class="form-required">*</span></label>
          <input type="text" id="modal_full_name" name="full_name" class="form-control" autocomplete="name" required placeholder="Enter your full name">
          <span class="form-error" data-error-for="full_name"></span>
        </div>

        <div class="form-group">
          <label for="modal_mobile" class="form-label">Mobile Number <span class="form-required">*</span></label>
          <input type="tel" id="modal_mobile" name="mobile" class="form-control" inputmode="numeric" autocomplete="tel" required placeholder="10-digit mobile number">
          <span class="form-error" data-error-for="mobile"></span>
        </div>

        <div class="form-group">
          <label for="modal_city" class="form-label">City <span class="form-required">*</span></label>
          <input type="text" id="modal_city" name="city" list="india-cities" class="form-control" required placeholder="e.g. Udaipur, Delhi, Mumbai">
          <span class="form-error" data-error-for="city"></span>
        </div>

        <div class="form-group">
          <label for="modal_property_type" class="form-label">Property Type <span class="form-required">*</span></label>
          <select id="modal_property_type" name="property_type" class="form-control" required>
            <option value="">Select Property Type</option>
            <option value="Residential Home">Residential Home</option>
            <option value="Apartment / Flat">Apartment / Flat</option>
            <option value="Plot / Land">Plot / Land</option>
            <option value="Office">Office</option>
            <option value="Shop / Showroom">Shop / Showroom</option>
            <option value="Factory / Industrial Property">Factory / Industrial Property</option>
            <option value="Hotel / Resort">Hotel / Resort</option>
            <option value="Other">Other</option>
          </select>
          <span class="form-error" data-error-for="property_type"></span>
        </div>

        <div class="form-group">
          <label for="modal_main_concern" class="form-label">Main Vastu Concern <span class="form-required">*</span></label>
          <select id="modal_main_concern" name="main_concern" class="form-control" required>
            <option value="">Select Main Concern</option>
            <option value="Existing Home Vastu">Existing Home Vastu</option>
            <option value="New Home Construction">New Home Construction</option>
            <option value="Property / Plot Purchase">Property / Plot Purchase</option>
            <option value="Business / Office Vastu">Business / Office Vastu</option>
            <option value="Commercial / Industrial Vastu">Commercial / Industrial Vastu</option>
            <option value="Pyramid Vastu Enquiry">Pyramid Vastu Enquiry</option>
            <option value="General Vastu Guidance">General Vastu Guidance</option>
            <option value="Other">Other</option>
          </select>
          <span class="form-error" data-error-for="main_concern"></span>
        </div>

        <div class="form-group">
          <label for="modal_consultation_mode" class="form-label">Preferred Consultation Mode</label>
          <select id="modal_consultation_mode" name="consultation_mode" class="form-control">
            <option value="Online">Online (Phone / Video)</option>
            <option value="Other available mode">Other available mode (Subject to confirmation)</option>
          </select>
        </div>

        <div class="form-group form-group-full">
          <button type="submit" data-submit-btn class="btn btn-primary btn-full">
            PROCEED TO SECURE PAYMENT – ₹499
          </button>
        </div>
      </div>
    </form>
  </div>
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>
