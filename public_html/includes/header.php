<?php
/**
 * Shared HTML Head, SEO Metadata, Meta Pixel Base & 3-Zone Header
 */
if (basename($_SERVER['PHP_SELF']) === basename(__FILE__)) {
    http_response_code(403);
    exit('Direct access forbidden.');
}

$pageTitle = $pageTitle ?? 'Vastu Clarity Call – ₹499 | Health Wealth Vaastu';
$pageDescription = $pageDescription ?? 'Book a ₹499 Vastu Clarity Call with Dr. Aneel Kummar Barjatiyaa, based in Udaipur. Discuss home, plot, office and commercial property Vastu concerns across India.';
$hasOfficialLogo = file_exists(__DIR__ . '/../assets/images/logo.png');
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?php echo e($pageTitle); ?></title>
  <meta name="description" content="<?php echo e($pageDescription); ?>">
  <meta property="og:title" content="<?php echo e($pageTitle); ?>">
  <meta property="og:description" content="<?php echo e($pageDescription); ?>">
  <meta property="og:type" content="website">
  <meta name="twitter:card" content="summary_large_image">

  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=DM+Sans:ital,opsz,wght@0,9..40,400..600;1,9..40,400&family=Plus+Jakarta+Sans:wght@500;600;700&display=swap" rel="stylesheet">

  <link rel="stylesheet" href="assets/css/style.css">
  <link rel="stylesheet" href="assets/css/responsive.css">

  <script type="application/ld+json">
  {
    "@context": "https://schema.org",
    "@type": "ProfessionalService",
    "name": "Health Wealth Vaastu",
    "description": "<?php echo e($pageDescription); ?>",
    "founder": {
      "@type": "Person",
      "name": "Dr. Aneel Kummar Barjatiyaa"
    },
    "address": {
      "@type": "PostalAddress",
      "addressLocality": "Udaipur",
      "addressRegion": "Rajasthan",
      "addressCountry": "IN"
    },
    "areaServed": {
      "@type": "Country",
      "name": "India"
    },
    "priceRange": "₹499 Introductory Clarity Call"
  }
  </script>

  <?php if (isMetaPixelConfigured()): ?>
  <script>
    !function(f,b,e,v,n,t,s)
    {if(f.fbq)return;n=f.fbq=function(){n.callMethod?
    n.callMethod.apply(n,arguments):n.queue.push(arguments)};
    if(!f._fbq)f._fbq=n;n.push=n;n.loaded=!0;n.version='2.0';
    n.queue=[];t=b.createElement(e);t.async=!0;
    t.src=v;s=b.getElementsByTagName(e)[0];
    s.parentNode.insertBefore(t,s)}(window, document,'script',
    'https://connect.facebook.net/en_US/fbevents.js');
    fbq('init', '<?php echo e(META_PIXEL_ID); ?>');
    fbq('track', 'PageView');
  </script>
  <?php endif; ?>
</head>
<body>
  <?php if (isMetaPixelConfigured()): ?>
  <noscript><img height="1" width="1" style="display:none" src="https://www.facebook.com/tr?id=<?php echo e(META_PIXEL_ID); ?>&ev=PageView&noscript=1" alt=""></noscript>
  <?php endif; ?>

  <header class="site-header">
    <div class="container header-inner">
      <a href="index.php#top" class="brand-link" aria-label="Health Wealth Vaastu Home">
        <?php if ($hasOfficialLogo): ?>
          <img src="assets/images/logo.png" alt="Health Wealth Vaastu" class="brand-logo-img">
        <?php else: ?>
          <span class="brand-fallback-mark" aria-hidden="true">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
              <rect x="3" y="3" width="18" height="18" rx="1"></rect>
              <path d="M12 3v18M3 12h18"></path>
              <polygon points="12,7 16,12 12,17 8,12" stroke="currentColor" fill="none"></polygon>
            </svg>
          </span>
          <span class="brand-wordmark">Health Wealth Vaastu</span>
        <?php endif; ?>
      </a>

      <nav class="header-nav" aria-label="Primary navigation">
        <a href="index.php#top" class="nav-link">Home</a>
        <a href="index.php#our-services" class="nav-link">Our Services</a>
        <a href="index.php#about-consultant" class="nav-link">About Consultant</a>
        <a href="index.php#how-it-works" class="nav-link">Process</a>
        <a href="index.php#faqs" class="nav-link">FAQs</a>
      </nav>

      <div class="header-actions">
        <a href="index.php#book-clarity-call" class="btn btn-primary btn-sm header-cta-desktop" data-open-booking-modal>
          Book My ₹499 Clarity Call
        </a>
        <a href="index.php#book-clarity-call" class="btn btn-primary btn-sm header-cta-mobile" data-open-booking-modal>
          Book Now – ₹499
        </a>
      </div>
    </div>
  </header>
