import React, { useEffect, useRef, useState } from 'react';
import '../public_html/assets/css/style.css';
import '../public_html/assets/css/responsive.css';

type PreviewScreen = 'landing' | 'confirmation' | 'failed' | 'privacy' | 'terms' | 'refund';

interface FormState {
  full_name: string;
  mobile: string;
  city: string;
  property_type: string;
  main_concern: string;
  consultation_mode: string;
}

const FAQS = [
  {
    q: 'What is a Vastu Clarity Call?',
    a: 'It is an introductory consultation where you can discuss your primary Vastu-related concern with Dr. Aneel Kummar Barjatiyaa and receive initial guidance on possible next steps.',
  },
  {
    q: 'What is the fee for the Vastu Clarity Call?',
    a: 'The introductory Vastu Clarity Call is priced at ₹499.',
  },
  {
    q: 'Is this a complete Vastu consultation?',
    a: 'No. This is a focused introductory clarity session. A detailed property assessment, full consultation or additional services may require a separate engagement.',
  },
  {
    q: 'Can I discuss my existing home?',
    a: 'Yes. You can discuss your existing home and share your primary Vastu-related concern. Any additional assessment requirements will be explained separately.',
  },
  {
    q: 'I am planning to purchase a new plot. Can I book a session?',
    a: 'Yes. You can discuss your plot or property-related questions during the introductory session.',
  },
  {
    q: 'Do I need to demolish my house for Vastu correction?',
    a: 'Not necessarily. The appropriate approach depends on the property and its specific requirements. Dr. Aneel Ji can explain suitable options, including Pyramid Vastu approaches where appropriate.',
  },
  {
    q: 'What is Pyramid Vastu?',
    a: 'Pyramid Vastu is an approach that uses pyramid-based installations as part of Vastu-related correction practices. Whether it is suitable for a particular property depends on its assessment.',
  },
  {
    q: 'Can I book from anywhere in India?',
    a: 'Yes. Clients from Udaipur, Jaipur, Delhi NCR, Mumbai, Ahmedabad, Bengaluru, or any other city across India can book the ₹499 online Vastu Clarity Call.',
  },
  {
    q: 'What happens after I pay ₹499?',
    a: 'You will receive booking confirmation and the next instructions through the configured confirmation channel.',
  },
  {
    q: 'Will I receive a complete property report in the ₹499 session?',
    a: 'No. The ₹499 session is an introductory clarity call and does not automatically include a detailed written report or full property audit.',
  },
];

interface TestimonialItem {
  id: number;
  client_name: string;
  city: string;
  category: string;
  filterKey: string;
  property_label: string;
  format_type: 'written' | 'video';
  rating: number | null;
  avatar_url: string;
  quote_text: string;
  video_url?: string;
  is_verified: boolean;
}

const TESTIMONIAL_FILTERS = [
  { key: 'all', label: 'All Reviews' },
  { key: 'Home Vastu', label: 'Home Vastu' },
  { key: 'Business Vastu', label: 'Business Vastu' },
  { key: 'Pyramid Vastu', label: 'Pyramid Vastu' },
  { key: 'Plot', label: 'Plot & Industrial' },
];

const TESTIMONIAL_SLIDES: TestimonialItem[] = [
  {
    id: 1,
    client_name: 'Anita Devi',
    city: 'Udaipur',
    category: 'Home Vastu',
    filterKey: 'Home Vastu',
    property_label: 'Residential Home',
    format_type: 'written',
    rating: 5,
    avatar_url: '/assets/images/testimonials/anita-devi.png',
    quote_text: 'Before renovating our home, the Clarity Call helped me understand which areas needed attention without breaking walls. Dr. Aneel Ji explained everything calmly and practically.',
    is_verified: true,
  },
  {
    id: 2,
    client_name: 'Rajesh Sharma',
    city: 'Jaipur',
    category: 'Business Vastu',
    filterKey: 'Business Vastu',
    property_label: 'Office / Showroom',
    format_type: 'written',
    rating: 5,
    avatar_url: '/assets/images/testimonials/rajesh-sharma.png',
    quote_text: 'We discussed our showroom layout and entrance flow in a focused session. Getting straightforward Vastu direction instead of conflicting online tips gave me real clarity.',
    is_verified: true,
  },
  {
    id: 3,
    client_name: 'Pawan',
    city: 'Delhi NCR',
    category: 'Pyramid Vastu',
    filterKey: 'Pyramid Vastu',
    property_label: 'Non-Demolition Guidance',
    format_type: 'written',
    rating: 5,
    avatar_url: '/assets/images/testimonials/pawan.png',
    quote_text: 'I was worried we would have to make major structural changes in our flat. Learning about practical Pyramid Vastu options saved us from unnecessary stress.',
    is_verified: true,
  },
  {
    id: 4,
    client_name: 'Mahesh Agarwal',
    city: 'Ahmedabad',
    category: 'Plot Purchase Vastu',
    filterKey: 'Plot',
    property_label: 'Pre-Purchase Evaluation',
    format_type: 'written',
    rating: 5,
    avatar_url: '/assets/images/testimonials/mahesh-agarwal.png',
    quote_text: 'Speaking directly with Dr. Aneel Kummar Barjatiyaa before finalising our residential plot clarified all our questions about orientation and layout planning.',
    is_verified: true,
  },
  {
    id: 5,
    client_name: 'Sunita Mishra',
    city: 'Mumbai',
    category: 'Home Vastu',
    filterKey: 'Home Vastu',
    property_label: 'Online Consultation',
    format_type: 'written',
    rating: 5,
    avatar_url: '/assets/images/testimonials/sunita-mishra.png',
    quote_text: 'The online Clarity Call was well-structured and easy to follow. Everything was explained in simple everyday language with clear next steps.',
    is_verified: true,
  },
];

const LAZY_PLACEHOLDER_GIF =
  'data:image/gif;base64,R0lGODlhAQABAIAAAAAAAP///yH5BAEAAAAALAAAAAABAAEAAAIBRAA7';

interface LazyPictureProps {
  src: string;
  webpSrc?: string;
  srcSet?: string;
  webpSrcSet?: string;
  sizes?: string;
  alt: string;
  width: number;
  height: number;
  className?: string;
  active: boolean;
  referrerPolicy?: React.HTMLAttributeReferrerPolicy;
}

function LazyPicture({
  src,
  webpSrc,
  srcSet,
  webpSrcSet,
  sizes,
  alt,
  width,
  height,
  className = '',
  active,
  referrerPolicy,
}: LazyPictureProps) {
  const [loaded, setLoaded] = useState(false);

  return (
    <picture>
      {active && (webpSrcSet || webpSrc) && (
        <source type="image/webp" srcSet={webpSrcSet || webpSrc} sizes={sizes} />
      )}
      {active && srcSet && (
        <source type="image/jpeg" srcSet={srcSet} sizes={sizes} />
      )}
      <img
        src={active ? src : LAZY_PLACEHOLDER_GIF}
        alt={alt}
        width={width}
        height={height}
        loading="lazy"
        decoding="async"
        fetchPriority="low"
        referrerPolicy={referrerPolicy}
        className={`${className} lazy-img ${loaded ? 'is-loaded' : ''}`.trim()}
        onLoad={() => {
          if (active) setLoaded(true);
        }}
        onError={() => {
          if (active) setLoaded(true);
        }}
      />
    </picture>
  );
}

const WHATSAPP_QUERY_URL =
  'https://wa.me/918690571683?text=' +
  encodeURIComponent('Hello Health Wealth Vaastu, I have a query regarding a Vastu consultation.');

function normalizePhone(raw: string): string {
  let digits = raw.replace(/\D+/g, '');
  if (digits.length === 12 && digits.startsWith('91')) digits = digits.slice(2);
  else if (digits.length === 11 && digits.startsWith('0')) digits = digits.slice(1);
  return digits;
}

export default function App() {
  const [openFaq, setOpenFaq] = useState<number | null>(0);
  const [stickyHidden, setStickyHidden] = useState(false);
  const [screen, setScreen] = useState<PreviewScreen>('landing');
  const [modalOpen, setModalOpen] = useState(false);
  const [bookingCode, setBookingCode] = useState('');
  const [activeFormSource, setActiveFormSource] = useState<'hero' | 'inline' | 'modal'>('hero');
  const [errors, setErrors] = useState<Record<string, string>>({});
  const [formAlert, setFormAlert] = useState<{ type: 'error' | 'info'; message: string } | null>(null);
  const [submitting, setSubmitting] = useState(false);
  const [attribution, setAttribution] = useState<Record<string, string>>({});

  // Dynamic Testimonial Carousel State
  const [testimonialFilter, setTestimonialFilter] = useState<string>('all');
  const [carouselIndex, setCarouselIndex] = useState<number>(0);
  const [carouselCols, setCarouselCols] = useState<number>(3);
  const [carouselPaused, setCarouselPaused] = useState<boolean>(false);
  const [trackOffsetPx, setTrackOffsetPx] = useState<number>(0);
  const carouselTrackRef = useRef<HTMLDivElement | null>(null);
  const touchStartXRef = useRef<number>(0);

  // Bottom-Left Social Proof Popup State
  const [socialProofIndex, setSocialProofIndex] = useState<number>(0);
  const [socialProofVisible, setSocialProofVisible] = useState<boolean>(false);
  const [socialProofDismissed, setSocialProofDismissed] = useState<boolean>(false);
  const [socialProofActivated, setSocialProofActivated] = useState<boolean>(false);

  // Mobile-First Deferred Media Hydration State
  const [aboutInView, setAboutInView] = useState<boolean>(false);
  const [awardsInView, setAwardsInView] = useState<boolean>(false);
  const [carouselInView, setCarouselInView] = useState<boolean>(false);
  const [testimonialsRevealed, setTestimonialsRevealed] = useState<boolean>(false);
  const [hydratedTestimonialIds, setHydratedTestimonialIds] = useState<Record<number, boolean>>({});
  const aboutSectionRef = useRef<HTMLElement | null>(null);
  const awardsSectionRef = useRef<HTMLElement | null>(null);
  const carouselSectionRef = useRef<HTMLDivElement | null>(null);

  // Masked VSL Player State (unused while promotional banner placeholder is active)
  const bookingRef = useRef<HTMLElement | null>(null);
  const modalNameRef = useRef<HTMLInputElement | null>(null);

  const [form, setForm] = useState<FormState>({
    full_name: '',
    mobile: '',
    city: '',
    property_type: '',
    main_concern: '',
    consultation_mode: 'Online',
  });

  useEffect(() => {
    const params = new URLSearchParams(window.location.search);
    const keys = ['utm_source', 'utm_medium', 'utm_campaign', 'utm_content', 'utm_term', 'fbclid'];
    const captured: Record<string, string> = {};
    keys.forEach((k) => {
      const val = params.get(k);
      if (val) captured[k] = val;
    });
    if (Object.keys(captured).length > 0) {
      setAttribution(captured);
    }
  }, []);

  useEffect(() => {
    const target = bookingRef.current;
    if (!target || typeof IntersectionObserver === 'undefined') return;
    const observer = new IntersectionObserver(
      (entries) => {
        entries.forEach((entry) => {
          setStickyHidden(entry.isIntersecting);
        });
      },
      { threshold: 0.12 }
    );
    observer.observe(target);
    return () => observer.disconnect();
  }, [screen]);

  useEffect(() => {
    if (modalOpen) {
      document.body.classList.add('modal-open');
      setTimeout(() => modalNameRef.current?.focus(), 60);
    } else {
      document.body.classList.remove('modal-open');
    }
    const onKeyDown = (e: KeyboardEvent) => {
      if (e.key === 'Escape' && modalOpen) {
        setModalOpen(false);
      }
    };
    window.addEventListener('keydown', onKeyDown);
    return () => {
      window.removeEventListener('keydown', onKeyDown);
      document.body.classList.remove('modal-open');
    };
  }, [modalOpen]);

  const filteredTestimonials =
    testimonialFilter === 'all'
      ? TESTIMONIAL_SLIDES
      : TESTIMONIAL_SLIDES.filter((item) => item.filterKey === testimonialFilter);

  const maxCarouselIndex = Math.max(0, filteredTestimonials.length - carouselCols);
  const safeCarouselIndex = Math.min(carouselIndex, maxCarouselIndex);

  useEffect(() => {
    const syncColsAndOffset = () => {
      const w = window.innerWidth;
      const cols = w <= 768 ? 1 : w <= 1024 ? 2 : 3;
      setCarouselCols(cols);

      const track = carouselTrackRef.current;
      if (track) {
        const firstSlide = track.querySelector<HTMLElement>('[data-carousel-slide]');
        if (firstSlide) {
          const gap = parseFloat(window.getComputedStyle(track).columnGap || window.getComputedStyle(track).gap || '22') || 22;
          const slideWidth = firstSlide.getBoundingClientRect().width;
          setTrackOffsetPx(Math.min(carouselIndex, Math.max(0, filteredTestimonials.length - cols)) * (slideWidth + gap));
        } else {
          setTrackOffsetPx(0);
        }
      }
    };

    syncColsAndOffset();
    window.addEventListener('resize', syncColsAndOffset);
    return () => window.removeEventListener('resize', syncColsAndOffset);
  }, [carouselIndex, filteredTestimonials.length, screen]);

  useEffect(() => {
    if (carouselPaused || maxCarouselIndex === 0 || screen !== 'landing') return;
    if (window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;
    const id = window.setInterval(() => {
      setCarouselIndex((prev) => (prev >= maxCarouselIndex ? 0 : prev + 1));
    }, 6000);
    return () => window.clearInterval(id);
  }, [carouselPaused, maxCarouselIndex, screen]);

  const handleCarouselPrev = () => {
    if (maxCarouselIndex === 0) return;
    setCarouselIndex((prev) => (prev <= 0 ? maxCarouselIndex : prev - 1));
  };

  const handleCarouselNext = () => {
    if (maxCarouselIndex === 0) return;
    setCarouselIndex((prev) => (prev >= maxCarouselIndex ? 0 : prev + 1));
  };

  useEffect(() => {
    if (screen !== 'landing') return;
    if (typeof IntersectionObserver === 'undefined') {
      setAboutInView(true);
      setAwardsInView(true);
      setCarouselInView(true);
      setTestimonialsRevealed(true);
      return;
    }

    const margin = window.innerWidth <= 768 ? '120px 0px' : '260px 0px';
    const observer = new IntersectionObserver(
      (entries) => {
        entries.forEach((entry) => {
          if (!entry.isIntersecting) return;
          if (entry.target === aboutSectionRef.current) {
            setAboutInView(true);
            observer.unobserve(entry.target);
          } else if (entry.target === awardsSectionRef.current) {
            setAwardsInView(true);
            observer.unobserve(entry.target);
          } else if (entry.target === carouselSectionRef.current) {
            setCarouselInView(true);
            observer.unobserve(entry.target);
          }
        });
      },
      { rootMargin: margin, threshold: 0.01 }
    );

    if (aboutSectionRef.current && !aboutInView) {
      observer.observe(aboutSectionRef.current);
    }
    if (awardsSectionRef.current && !awardsInView) {
      observer.observe(awardsSectionRef.current);
    }
    if (carouselSectionRef.current && !carouselInView) {
      observer.observe(carouselSectionRef.current);
    }

    let revealObserver: IntersectionObserver | null = null;
    if (carouselSectionRef.current && !testimonialsRevealed) {
      revealObserver = new IntersectionObserver(
        (entries) => {
          entries.forEach((entry) => {
            if (entry.isIntersecting) {
              setTestimonialsRevealed(true);
              revealObserver?.unobserve(entry.target);
            }
          });
        },
        { threshold: 0.08 }
      );
      revealObserver.observe(carouselSectionRef.current);
    }

    return () => {
      observer.disconnect();
      revealObserver?.disconnect();
    };
  }, [screen, aboutInView, awardsInView, carouselInView, testimonialsRevealed]);

  useEffect(() => {
    if (!carouselInView || screen !== 'landing') return;
    const endIdx = Math.min(filteredTestimonials.length, safeCarouselIndex + carouselCols + 1);
    const windowSlides = filteredTestimonials.slice(safeCarouselIndex, endIdx);
    setHydratedTestimonialIds((prev) => {
      let changed = false;
      const next = { ...prev };
      windowSlides.forEach((slide) => {
        if (!next[slide.id]) {
          next[slide.id] = true;
          changed = true;
        }
      });
      return changed ? next : prev;
    });
  }, [carouselInView, filteredTestimonials, safeCarouselIndex, carouselCols, screen]);

  useEffect(() => {
    if (socialProofDismissed || screen !== 'landing') return;
    let hideTimeout: number | undefined;
    let cycleInterval: number | undefined;

    const triggerToast = () => {
      setSocialProofActivated(true);
      setSocialProofVisible(true);
      hideTimeout = window.setTimeout(() => {
        setSocialProofVisible(false);
        setSocialProofIndex((prev) => (prev + 1) % TESTIMONIAL_SLIDES.length);
      }, 4800);
    };

    const initialTimer = window.setTimeout(() => {
      triggerToast();
      cycleInterval = window.setInterval(triggerToast, 7500);
    }, 2400);

    return () => {
      window.clearTimeout(initialTimer);
      if (hideTimeout) window.clearTimeout(hideTimeout);
      if (cycleInterval) window.clearInterval(cycleInterval);
    };
  }, [socialProofDismissed, screen]);

  const openBookingModal = (e: React.MouseEvent, presetConcern?: string) => {
    e.preventDefault();
    if (presetConcern) {
      setForm((prev) => ({ ...prev, main_concern: presetConcern }));
    }
    setActiveFormSource('modal');
    setErrors({});
    setFormAlert(null);
    setModalOpen(true);
  };

  const handleSubmit = (e: React.FormEvent, source: 'hero' | 'inline' | 'modal') => {
    e.preventDefault();
    setActiveFormSource(source);
    const nextErrors: Record<string, string> = {};
    const mobileDigits = normalizePhone(form.mobile);

    if (form.full_name.trim().length < 2) {
      nextErrors.full_name = 'Please enter your full name.';
    }
    if (!/^[6-9]\d{9}$/.test(mobileDigits)) {
      nextErrors.mobile = 'Enter a valid 10-digit Indian mobile number.';
    }
    if (form.city.trim().length < 2) {
      nextErrors.city = 'Please enter your city or town.';
    }
    if (!form.property_type) {
      nextErrors.property_type = 'Please select your property type.';
    }
    if (!form.main_concern) {
      nextErrors.main_concern = 'Please select your primary Vastu concern.';
    }

    setErrors(nextErrors);
    if (Object.keys(nextErrors).length > 0) {
      setFormAlert({ type: 'error', message: 'Please review the highlighted fields.' });
      return;
    }

    setSubmitting(true);
    setFormAlert(null);

    const generatedCode =
      'HWV-' +
      new Date().toISOString().slice(0, 10).replace(/-/g, '') +
      '-' +
      Math.random().toString(16).slice(2, 6).toUpperCase();

    setTimeout(() => {
      setBookingCode(generatedCode);
      setSubmitting(false);
      setFormAlert({
        type: 'info',
        message: `Validation passed (Reference: ${generatedCode}). Live ₹499 Razorpay checkout and MySQL booking persistence execute via the Hostinger PHP endpoints in /public_html/api/. Use the preview buttons below to inspect the Confirmation or Failed Payment screens.`,
      });
    }, 300);
  };

  const renderBookingFormFields = (
    idPrefix: string,
    isModal: boolean,
    source: 'hero' | 'inline' | 'modal',
    submitLabel = 'PROCEED TO SECURE PAYMENT – ₹499'
  ) => {
    const showScopedFeedback = activeFormSource === source;
    const activeErrors = showScopedFeedback ? errors : {};
    const activeAlert = showScopedFeedback ? formAlert : null;

    return (
      <>
        {activeAlert && (
          <div className={`form-alert ${activeAlert.type === 'info' ? 'form-alert-info' : 'form-alert-error'}`}>
            <p>{activeAlert.message}</p>
            {activeAlert.type === 'info' && (
              <div style={{ display: 'flex', gap: '10px', marginTop: '12px', flexWrap: 'wrap' }}>
                <button
                  type="button"
                  className="btn btn-primary btn-sm"
                  onClick={() => {
                    setModalOpen(false);
                    setScreen('confirmation');
                    window.scrollTo({ top: 0, behavior: 'smooth' });
                  }}
                >
                  Preview Confirmation Screen
                </button>
                <button
                  type="button"
                  className="btn btn-secondary btn-sm"
                  onClick={() => {
                    setModalOpen(false);
                    setScreen('failed');
                    window.scrollTo({ top: 0, behavior: 'smooth' });
                  }}
                >
                  Preview Payment Failed Screen
                </button>
              </div>
            )}
          </div>
        )}

        <form onSubmit={(e) => handleSubmit(e, source)} noValidate>
          <div className="form-grid">
          <div className="form-group">
            <label htmlFor={`${idPrefix}full_name`} className="form-label">
              Full Name <span className="form-required">*</span>
            </label>
            <input
              ref={isModal ? modalNameRef : undefined}
              type="text"
              id={`${idPrefix}full_name`}
              className="form-control"
              placeholder="Enter your full name"
              value={form.full_name}
              onChange={(e) => setForm({ ...form, full_name: e.target.value })}
            />
            <span className="form-error">{activeErrors.full_name || ''}</span>
          </div>

          <div className="form-group">
            <label htmlFor={`${idPrefix}mobile`} className="form-label">
              Mobile Number <span className="form-required">*</span>
            </label>
            <input
              type="tel"
              id={`${idPrefix}mobile`}
              className="form-control"
              inputMode="numeric"
              placeholder="10-digit mobile number"
              value={form.mobile}
              onChange={(e) => setForm({ ...form, mobile: e.target.value })}
            />
            <span className="form-error">{activeErrors.mobile || ''}</span>
          </div>

          <div className="form-group">
            <label htmlFor={`${idPrefix}city`} className="form-label">
              City <span className="form-required">*</span>
            </label>
            <input
              type="text"
              id={`${idPrefix}city`}
              list="india-cities"
              className="form-control"
              placeholder="e.g. Udaipur, Jaipur, Delhi, Mumbai"
              value={form.city}
              onChange={(e) => setForm({ ...form, city: e.target.value })}
            />
            <span className="form-error">{activeErrors.city || ''}</span>
          </div>

          <div className="form-group">
            <label htmlFor={`${idPrefix}property_type`} className="form-label">
              Property Type <span className="form-required">*</span>
            </label>
            <select
              id={`${idPrefix}property_type`}
              className="form-control"
              value={form.property_type}
              onChange={(e) => setForm({ ...form, property_type: e.target.value })}
            >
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
            <span className="form-error">{activeErrors.property_type || ''}</span>
          </div>

          <div className="form-group">
            <label htmlFor={`${idPrefix}main_concern`} className="form-label">
              Main Vastu Concern <span className="form-required">*</span>
            </label>
            <select
              id={`${idPrefix}main_concern`}
              className="form-control"
              value={form.main_concern}
              onChange={(e) => setForm({ ...form, main_concern: e.target.value })}
            >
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
            <span className="form-error">{activeErrors.main_concern || ''}</span>
          </div>

          <div className="form-group">
            <label htmlFor={`${idPrefix}consultation_mode`} className="form-label">Preferred Consultation Mode</label>
            <select
              id={`${idPrefix}consultation_mode`}
              className="form-control"
              value={form.consultation_mode}
              onChange={(e) => setForm({ ...form, consultation_mode: e.target.value })}
            >
              <option value="Online">Online (Phone / Video)</option>
              <option value="Other available mode">Other available mode (Subject to confirmation)</option>
            </select>
          </div>

          <div className="form-group form-group-full">
            <button type="submit" className="btn btn-primary btn-full" disabled={submitting && activeFormSource === source}>
              {submitting && activeFormSource === source ? 'VALIDATING DETAILS...' : submitLabel}
            </button>
          </div>
        </div>
      </form>
    </>
    );
  };

  return (
    <>
      <header className="site-header">
        <div className="container header-inner">
          <a
            href="#top"
            className="brand-link"
            aria-label="Health Wealth Vaastu Home"
            onClick={(e) => {
              if (screen !== 'landing') {
                e.preventDefault();
                setScreen('landing');
                window.scrollTo({ top: 0, behavior: 'smooth' });
              }
            }}
          >
            <img
              src="/assets/images/logo.png"
              alt="Health Wealth Vaastu"
              className="brand-logo-img"
            />
          </a>

          <nav className="header-nav" aria-label="Primary navigation">
            <a href="#top" className="nav-link" onClick={() => setScreen('landing')}>Home</a>
            <a href="#our-services" className="nav-link" onClick={() => setScreen('landing')}>Our Services</a>
            <a href="#about-consultant" className="nav-link" onClick={() => setScreen('landing')}>About Consultant</a>
            <a href="#how-it-works" className="nav-link" onClick={() => setScreen('landing')}>Process</a>
            <a href="#faqs" className="nav-link" onClick={() => setScreen('landing')}>FAQs</a>
          </nav>

          <div>
            <button
              type="button"
              className="btn btn-primary btn-sm header-cta-desktop"
              onClick={(e) => openBookingModal(e)}
            >
              Book My ₹499 Clarity Call
            </button>
            <button
              type="button"
              className="btn btn-primary btn-sm header-cta-mobile"
              onClick={(e) => openBookingModal(e)}
            >
              Book Now – ₹499
            </button>
          </div>
        </div>
      </header>

      {screen === 'confirmation' && (
        <main className="status-page-wrap">
          <div className="container">
            <div className="status-card">
              <span className="status-label status-label-paid">Confirmation Screen Preview</span>
              <h1 className="section-title">Your Vastu Clarity Call Booking Has Been Received!</h1>
              <p className="section-lead">
                Thank you for choosing Health Wealth Vaastu. Your payment of ₹499 has been successfully received. Our team will contact you with the next consultation details.
              </p>

              <div className="status-details-grid">
                <div className="status-detail-row">
                  <span>Customer Name</span>
                  <strong>{form.full_name || 'Sample Visitor'}</strong>
                </div>
                <div className="status-detail-row">
                  <span>Booking ID</span>
                  <strong className="tabular-nums">{bookingCode || 'HWV-PREVIEW'}</strong>
                </div>
                <div className="status-detail-row">
                  <span>Payment Amount</span>
                  <strong className="tabular-nums">₹499 INR</strong>
                </div>
                <div className="status-detail-row">
                  <span>Payment Status</span>
                  <strong>Verified Paid (In Production via Razorpay HMAC)</strong>
                </div>
                <div className="status-detail-row">
                  <span>Property Type</span>
                  <strong>{form.property_type || 'Residential Home'}</strong>
                </div>
                <div className="status-detail-row">
                  <span>Primary Concern</span>
                  <strong>{form.main_concern || 'Existing Home Vastu'}</strong>
                </div>
                <div className="status-detail-row">
                  <span>City &amp; Mode</span>
                  <strong>{form.city || 'Udaipur'} · {form.consultation_mode}</strong>
                </div>
              </div>

              <div className="hero-actions" style={{ marginBottom: 0 }}>
                <button type="button" className="btn btn-primary" onClick={() => setScreen('landing')}>
                  Return to Landing Page
                </button>
                <button type="button" className="btn btn-secondary" onClick={() => setScreen('failed')}>
                  Preview Payment Failed View
                </button>
              </div>
            </div>
          </div>
        </main>
      )}

      {screen === 'failed' && (
        <main className="status-page-wrap">
          <div className="container">
            <div className="status-card">
              <span className="status-label status-label-failed">Failed Payment Preview</span>
              <h1 className="section-title">Your ₹499 Payment Could Not Be Completed</h1>
              <p className="section-lead" style={{ marginBottom: '24px' }}>
                No booking has been confirmed yet. Your details have been saved safely so you can retry the ₹499 payment without re-entering the form.
              </p>

              <div className="status-details-grid">
                <div className="status-detail-row">
                  <span>Booking ID</span>
                  <strong className="tabular-nums">{bookingCode || 'HWV-PREVIEW'}</strong>
                </div>
                <div className="status-detail-row">
                  <span>Name</span>
                  <strong>{form.full_name || 'Sample Visitor'}</strong>
                </div>
                <div className="status-detail-row">
                  <span>Fee</span>
                  <strong className="tabular-nums">₹499 INR</strong>
                </div>
              </div>

              <div className="hero-actions" style={{ marginBottom: 0 }}>
                <button type="button" className="btn btn-primary" onClick={(e) => openBookingModal(e)}>
                  RETRY ₹499 PAYMENT NOW
                </button>
                <button type="button" className="btn btn-secondary" onClick={() => setScreen('landing')}>
                  Back to Landing Page
                </button>
              </div>
            </div>
          </div>
        </main>
      )}

      {(screen === 'privacy' || screen === 'terms' || screen === 'refund') && (
        <main className="policy-page-wrap">
          <div className="container">
            <article className="policy-card">
              <p className="section-kicker">Legal &amp; Compliance</p>
              <h1 className="section-title">
                {screen === 'privacy'
                  ? 'Privacy Policy'
                  : screen === 'terms'
                  ? 'Terms and Conditions'
                  : 'Refund & Cancellation Policy'}
              </h1>
              <p className="policy-updated">Health Wealth Vaastu · Led by Dr. Aneel Kummar Barjatiyaa</p>

              {screen === 'privacy' && (
                <div className="policy-prose">
                  <p>
                    Health Wealth Vaastu respects your privacy and protects the personal information you provide when booking a ₹499 Vastu Clarity Call.
                  </p>
                  <h2>1. Information We Collect</h2>
                  <ul>
                    <li>Full Name, 10-digit Mobile Number, and City</li>
                    <li>Property Type, Main Vastu Concern, and Preferred Consultation Mode</li>
                  </ul>
                  <h2>2. Payment Processing</h2>
                  <p>
                    Online payments of ₹499 are processed securely via Razorpay. We do not store card numbers, UPI PINs, or banking credentials on our servers.
                  </p>
                  <h2>3. Use of Information</h2>
                  <p>
                    Your contact details are used solely to confirm your booking, coordinate your 15 to 25 minute consultation, and respond to WhatsApp support queries (+91 8690571683). We never sell or rent your data.
                  </p>
                </div>
              )}

              {screen === 'terms' && (
                <div className="policy-prose">
                  <p>
                    By booking a Vastu Clarity Call with Health Wealth Vaastu, you agree to these Terms and Conditions.
                  </p>
                  <h2>1. Scope of the ₹499 Vastu Clarity Call</h2>
                  <p>
                    The Vastu Clarity Call is an introductory one-to-one consultation (15 to 25 Minutes) focused on your primary Vastu question. Detailed property audits, site visits, or Pyramid Vastu installations are separate engagements if requested.
                  </p>
                  <h2>2. Scheduling &amp; Rescheduling</h2>
                  <p>
                    Following verified Razorpay payment, our team coordinates with you to confirm your session slot. Rescheduling requests should be shared at least 4 hours prior to your confirmed slot.
                  </p>
                  <h2>3. Advisory Guidance &amp; Jurisdiction</h2>
                  <p>
                    Vastu guidance is advisory in nature and does not substitute structural engineering, legal, or medical advice. Subject to Indian law with jurisdiction in Udaipur, Rajasthan.
                  </p>
                </div>
              )}

              {screen === 'refund' && (
                <div className="policy-prose">
                  <p>
                    Health Wealth Vaastu follows a transparent refund and rescheduling policy for ₹499 Vastu Clarity Call bookings.
                  </p>
                  <h2>1. Completed Consultations</h2>
                  <p>
                    Once the 15 to 25 minute Clarity Call has been conducted, the ₹499 consultation fee is non-refundable.
                  </p>
                  <h2>2. Duplicate Payments &amp; Unfulfilled Slots</h2>
                  <p>
                    Duplicate deductions or failed-booking debits are refunded in full after verification. If a session cannot be conducted or rescheduled, a full ₹499 refund is issued within 3–5 business days via Razorpay.
                  </p>
                  <h2>3. Support</h2>
                  <p>
                    For rescheduling or refund queries, reach us on WhatsApp at +91 8690571683 with your Booking ID.
                  </p>
                </div>
              )}

              <div className="policy-actions">
                <button
                  type="button"
                  className="btn btn-primary"
                  onClick={() => {
                    setScreen('landing');
                    window.scrollTo({ top: 0, behavior: 'smooth' });
                  }}
                >
                  Back to Home Page
                </button>
              </div>
            </article>
          </div>
        </main>
      )}

      {screen === 'landing' && (
        <main id="top">
          {/* HERO VSL FUNNEL SECTION */}
          <section className="hero-section">
            <div className="container">
              <div className="hero-vsl-intro">
                <h1 className="hero-title">Confused About Your Property&apos;s Vastu?</h1>
                <h2 className="hero-subtitle">
                  Get personalised Vastu guidance &amp; book your ₹499 Vastu Clarity Call (15 to 25 Minutes) with Dr. Aneel Kummar Barjatiyaa.
                </h2>
              </div>

              <div className="hero-vsl-grid">
                <div className="hero-vsl-media-col">
                  <div className="hero-vsl-player-frame">
                    {/* Hero Video Placement (Currently showing promotional banner until real video is ready) */}
                    <div className="hero-vsl-embed">
                      <picture>
                        <source
                          type="image/webp"
                          srcSet="/assets/images/hero-vsl-banner-640.webp 640w, /assets/images/hero-vsl-banner.webp 1280w"
                          sizes="(max-width: 768px) 94vw, 620px"
                        />
                        <source
                          type="image/jpeg"
                          srcSet="/assets/images/hero-vsl-banner-640.jpg 640w, /assets/images/hero-vsl-banner.jpg 1280w"
                          sizes="(max-width: 768px) 94vw, 620px"
                        />
                        <img
                          src="/assets/images/hero-vsl-banner.jpg"
                          alt="Health Wealth Vaastu — Get Personalised Vastu Clarity for Your Home, Business & Property with Dr. Aneel Kummar Barjatiyaa"
                          width={1280}
                          height={720}
                          loading="eager"
                          decoding="async"
                          fetchPriority="high"
                          className="hero-vsl-banner-img"
                        />
                      </picture>
                    </div>
                  </div>

                  <div className="hero-offer-box">
                    <div className="hero-offer-top">
                      <span className="hero-offer-name">Vastu Clarity Call · 15 to 25 Minutes</span>
                      <div className="hero-offer-price tabular-nums"><span>Just</span>₹499</div>
                    </div>
                    <p className="hero-offer-note">
                      Your first step towards understanding your Home, Plot, Office, Shop, or Commercial Property&apos;s Vastu directly with an experienced consultant.
                    </p>
                  </div>

                  <p className="hero-trust-line">
                    Practical Vastu Guidance for Homes, Plots &amp; Businesses · Based in Udaipur | Serving Clients Across India
                  </p>
                </div>

                <div className="hero-vsl-form-card">
                  <div className="booking-form-head">
                    <div>
                      <h3>Book Your Vastu Clarity Call</h3>
                      <p className="hero-form-sub">Fill your details &amp; pay securely via Razorpay</p>
                    </div>
                    <span className="booking-form-price tabular-nums">₹499</span>
                  </div>

                  {renderBookingFormFields('hero_', false, 'hero', 'BOOK APPOINTMENT & PAY ₹499')}

                  <p className="hero-vsl-form-note">
                    Secured by Razorpay · Instant booking confirmation after ₹499 payment
                  </p>
                </div>
              </div>
            </div>
          </section>

          {/* TRUSTED BY 500+ CLIENTS STRIP */}
          <section className="trust-strip-section" aria-label="Trusted client sectors">
            <div className="container">
              <div className="trust-strip-header">
                <p className="trust-strip-title">Trusted by <span>500+</span> Clients Across India</p>
                <p className="trust-strip-sub">Guiding homeowners, business owners, builders &amp; hospitality spaces</p>
              </div>

              <div className="trust-badges-grid">
                <div className="trust-badge-item">
                  <span className="trust-badge-icon" aria-hidden="true">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="2" strokeLinecap="round" strokeLinejoin="round">
                      <path d="M3 10.5 12 3l9 7.5" /><path d="M5 9.5V20h14V9.5" />
                    </svg>
                  </span>
                  <span className="trust-badge-label">Residential Homes</span>
                </div>

                <div className="trust-badge-item">
                  <span className="trust-badge-icon" aria-hidden="true">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="2" strokeLinecap="round" strokeLinejoin="round">
                      <rect x="4" y="3" width="16" height="18" rx="1" /><path d="M9 7h1m4 0h1M9 11h1m4 0h1M9 15h1m4 0h1" />
                    </svg>
                  </span>
                  <span className="trust-badge-label">Flats &amp; Apartments</span>
                </div>

                <div className="trust-badge-item">
                  <span className="trust-badge-icon" aria-hidden="true">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="2" strokeLinecap="round" strokeLinejoin="round">
                      <rect x="3" y="7" width="18" height="14" rx="1" /><path d="M8 7V4h8v3" />
                    </svg>
                  </span>
                  <span className="trust-badge-label">Corporate Offices</span>
                </div>

                <div className="trust-badge-item">
                  <span className="trust-badge-icon" aria-hidden="true">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="2" strokeLinecap="round" strokeLinejoin="round">
                      <path d="M3 9l2-5h14l2 5" /><path d="M5 9v11h14V9" /><path d="M9 20v-6h6v6" />
                    </svg>
                  </span>
                  <span className="trust-badge-label">Retail Showrooms</span>
                </div>

                <div className="trust-badge-item">
                  <span className="trust-badge-icon" aria-hidden="true">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="2" strokeLinecap="round" strokeLinejoin="round">
                      <path d="M2 20V9l6 4V9l6 4V4h8v16H2Z" />
                    </svg>
                  </span>
                  <span className="trust-badge-label">Factories &amp; Plants</span>
                </div>

                <div className="trust-badge-item">
                  <span className="trust-badge-icon" aria-hidden="true">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="2" strokeLinecap="round" strokeLinejoin="round">
                      <path d="M4 21V7l8-4 8 4v14" /><path d="M9 21v-4h6v4" /><path d="M9 10h6" />
                    </svg>
                  </span>
                  <span className="trust-badge-label">Hotels &amp; Resorts</span>
                </div>
              </div>
            </div>
          </section>

          {/* OUR SERVICES (4-Column Grid) */}
          <section id="our-services" className="section">
            <div className="container">
              <div className="section-header section-header-center">
                <p className="section-kicker">Our Services</p>
                <h2 className="section-title">Vastu Consultation for Every Property Type</h2>
                <p className="section-lead">
                  Practical Vastu guidance tailored to residential spaces, business workplaces, industrial premises, and focused introductory clarity sessions across India.
                </p>
              </div>

              <div className="services-grid">
                {[
                  ['01', 'Home Vastu Consultation', 'Practical evaluation of existing homes, apartments, flats, new house construction, and residential plots before purchase.', 'Discuss Home Vastu', 'Existing Home Vastu'],
                  ['02', 'Office & Business Vastu', 'Vastu guidance for offices, shops, showrooms, and commercial spaces to help evaluate workplace layout and direction flow.', 'Discuss Business Vastu', 'Business / Office Vastu'],
                  ['03', 'Industrial & Hospitality', 'Consultation scope covering factories, warehouses, commercial developments, hotels, resorts, and hospitality spaces.', 'Discuss Industrial Vastu', 'Commercial / Industrial Vastu'],
                  ['04', 'Vastu Clarity Call – ₹499', 'A focused one-to-one introductory session with Dr. Aneel Kummar Barjatiyaa to discuss your primary concern and next steps.', 'Book ₹499 Clarity Call', 'General Vastu Guidance'],
                ].map(([num, title, desc, ctaLabel, preset]) => (
                  <article className="service-card" key={num}>
                    <div>
                      <span className="service-card-num tabular-nums">{num}</span>
                      <h3>{title}</h3>
                      <p>{desc}</p>
                    </div>
                    <a
                      href="#book-clarity-call"
                      className="service-card-link"
                      onClick={(e) => openBookingModal(e, preset)}
                    >
                      {ctaLabel} &rarr;
                    </a>
                  </article>
                ))}
              </div>
            </div>
          </section>

          {/* 3-COLUMN CONSULTATION BREAKDOWN */}
          <section id="clarity-call-offer" className="section section-soft">
            <div className="container">
              <div className="section-header section-header-center">
                <p className="section-kicker">Introductory Consultation</p>
                <h2 className="section-title">Your First Step Towards Vastu Clarity</h2>
                <p className="section-lead">
                  Not sure where to start with your property&apos;s Vastu? Speak directly with Dr. Aneel Kummar Barjatiyaa before taking your next step.
                </p>
              </div>

              <div className="consultation-trio">
                <div className="trio-card">
                  <div>
                    <p className="trio-eyebrow">What You Get</p>
                    <h3>Focused Clarity Session</h3>
                    <ul className="trio-list">
                      <li><strong>01 – Discuss Your Concern:</strong> Share your primary question about your home, plot, office or commercial property.</li>
                      <li><strong>02 – Get Initial Guidance:</strong> Understand relevant Vastu considerations related to your concern.</li>
                      <li><strong>03 – Clear Your Doubts:</strong> Discuss the questions that have been creating confusion.</li>
                      <li><strong>04 – Understand Next Steps:</strong> Find out whether your situation requires a more detailed assessment or consultation.</li>
                    </ul>
                  </div>
                  <p style={{ marginTop: '20px', fontSize: '0.84rem', color: 'var(--ink-muted)' }}>
                    Note: This is an introductory clarity session, not a complete property audit or full written Vastu report.
                  </p>
                </div>

                <aside className="trio-card trio-card-featured" aria-label="Vastu Clarity Call Fee">
                  <div>
                    <p className="trio-eyebrow">Consultation Fee</p>
                    <h3>Vastu Clarity Call</h3>
                    <div className="trio-fee-value tabular-nums">₹499</div>
                    <p className="trio-fee-meta">15 to 25 Minutes · One-to-One Session</p>
                    <p className="trio-fee-note">
                      Transparent introductory fee in INR. Detailed property audits, site visits, or Pyramid Vastu installations are separate engagements if required.
                    </p>
                  </div>
                  <button type="button" className="btn btn-brass btn-full" onClick={(e) => openBookingModal(e)}>
                    RESERVE MY ₹499 SESSION
                  </button>
                </aside>

                <div className="trio-card">
                  <div>
                    <p className="trio-eyebrow">How to Book</p>
                    <h3>Simple 4-Step Booking</h3>
                    <ol className="trio-steps-mini">
                      <li><span className="trio-step-badge tabular-nums">1.</span><span>Click <strong>Book My Clarity Call</strong> to open the quick booking popup.</span></li>
                      <li><span className="trio-step-badge tabular-nums">2.</span><span>Share your name, mobile number, city, property type, and concern.</span></li>
                      <li><span className="trio-step-badge tabular-nums">3.</span><span>Complete the secure ₹499 payment online via Razorpay.</span></li>
                      <li><span className="trio-step-badge tabular-nums">4.</span><span>Receive your booking confirmation and session instructions.</span></li>
                    </ol>
                  </div>
                  <button type="button" className="btn btn-secondary btn-full" onClick={(e) => openBookingModal(e)}>
                    Open Booking Form
                  </button>
                </div>
              </div>
            </div>
          </section>

          {/* RELATABLE PROBLEM SECTION */}
          <section className="section">
            <div className="container">
              <div className="section-header">
                <p className="section-kicker">Common Property Questions</p>
                <h2 className="section-title">Are You Also Confused About Your Property&apos;s Vastu?</h2>
              </div>

              <div className="concerns-grid">
                {[
                  ['01', 'Planning to Buy a New Home?', "You want to understand the property's Vastu before making a major investment."],
                  ['02', 'Already Living in Your Dream Home?', 'You have questions about the layout, entrance, rooms or other areas.'],
                  ['03', 'Building a New House?', 'You want to understand Vastu considerations before construction is complete.'],
                  ['04', 'Running a Business or Office?', 'You want to evaluate your workplace from a Vastu perspective.'],
                  ['05', 'Planning to Buy a Plot?', 'You want professional guidance before finalising your property.'],
                  ['06', 'Worried About Demolition?', 'You want to understand whether practical alternatives may be available for your property.'],
                ].map(([num, title, desc]) => (
                  <article className="concern-item" key={num}>
                    <span className="concern-num tabular-nums">{num}</span>
                    <div>
                      <h3>{title}</h3>
                      <p>{desc}</p>
                    </div>
                  </article>
                ))}
              </div>

              <div className="section-closing-bar">
                <p className="section-closing-text">
                  Instead of relying on random online tips, discuss your specific concern with a Vastu consultant.
                </p>
                <button type="button" className="btn btn-primary" onClick={(e) => openBookingModal(e)}>
                  GET MY VASTU CLARITY – ₹499
                </button>
              </div>
            </div>
          </section>

          {/* WHO ARE WE? / MEET DR. ANEEL KUMMAR BARJATIYAA */}
          <section id="about-consultant" ref={aboutSectionRef} className="section section-stone lazy-section-defer">
            <div className="container consultant-grid">
              <div className="consultant-photo-frame">
                <LazyPicture
                  src="/assets/images/consultant-photo.jpg"
                  srcSet="/assets/images/consultant-photo-420.jpg 420w, /assets/images/consultant-photo.jpg 607w"
                  webpSrcSet="/assets/images/consultant-photo-420.webp 420w, /assets/images/consultant-photo.webp 607w"
                  sizes="(max-width: 768px) 92vw, 440px"
                  alt="Dr. Aneel Kummar Barjatiyaa speaking at the National Vaastu Convention – Health Wealth Vaastu"
                  width={607}
                  height={654}
                  active={aboutInView}
                  referrerPolicy="no-referrer"
                />
              </div>

              <div className="consultant-bio">
                <p className="section-kicker">Who Are We?</p>
                <h2 className="section-title">Meet Dr. Aneel Kummar Barjatiyaa</h2>
                <p>
                  Dr. Aneel Kummar Barjatiyaa is a Vastu consultant based in Udaipur, leading Health Wealth Vaastu and guiding individuals, families and business owners across India in understanding the Vastu aspects of their spaces.
                </p>
                <p>
                  His consultation approach focuses on understanding the property, discussing the client&apos;s concerns and explaining relevant Vastu considerations in a practical and understandable manner.
                </p>

                <h3 className="expertise-heading">Consultation Areas</h3>
                <ul className="expertise-grid">
                  <li>Residential Vastu</li>
                  <li>Commercial Vastu</li>
                  <li>Industrial Vastu</li>
                  <li>Plot and Property Vastu</li>
                  <li>Office and Business Vastu</li>
                  <li>Pyramid Vastu</li>
                </ul>

                <button type="button" className="btn btn-primary" onClick={(e) => openBookingModal(e)}>
                  BOOK A CLARITY CALL WITH DR. ANEEL JI
                </button>
              </div>
            </div>
          </section>

          {/* AWARDS & ACCOLADES */}
          <section id="awards-accolades" ref={awardsSectionRef} className="section lazy-section-defer">
            <div className="container">
              <div className="section-header section-header-center">
                <p className="section-kicker">Recognition &amp; Honors</p>
                <h2 className="section-title">Awards &amp; Accolades</h2>
                <p className="section-lead">
                  Recognised at Vastu and astrological conventions across India for practical guidance and dedicated consultation work led by Dr. Aneel Kummar Barjatiyaa.
                </p>
              </div>

              <div className="accolades-grid">
                {[
                  {
                    img: '/assets/images/accolades/accolade-1.jpg',
                    srcSet: '/assets/images/accolades/accolade-1-480.jpg 480w, /assets/images/accolades/accolade-1.jpg 840w',
                    webpSrcSet: '/assets/images/accolades/accolade-1-480.webp 480w, /assets/images/accolades/accolade-1-840.webp 840w',
                    width: 840,
                    height: 630,
                    alt: 'Dr. Aneel Kummar Barjatiyaa receiving the Bharat Best Astrologer Award – 1 trophy and certificate in Jaipur',
                    meta: '28 August 2024 · Jaipur',
                    title: 'Bharat Best Astrologer Award – 1',
                    desc: 'Honoured by Astro Society and Tree Group with an award trophy and citation recognizing excellence in Vastu and astrological guidance.',
                  },
                  {
                    img: '/assets/images/accolades/accolade-2.jpg',
                    srcSet: '/assets/images/accolades/accolade-2-480.jpg 480w, /assets/images/accolades/accolade-2.jpg 840w',
                    webpSrcSet: '/assets/images/accolades/accolade-2-480.webp 480w, /assets/images/accolades/accolade-2-840.webp 840w',
                    width: 840,
                    height: 558,
                    alt: 'Dr. Aneel Kummar Barjatiyaa receiving the Five Elements Brahmratna honour plaque and certificate',
                    meta: 'National Convention · Five Elements',
                    title: 'Brahmratna Vastu Honour',
                    desc: 'Presented with a commemorative plaque and certificate at the Five Elements convention for expertise in Vastu principles.',
                  },
                  {
                    img: '/assets/images/accolades/accolade-3.jpg',
                    srcSet: '/assets/images/accolades/accolade-3-480.jpg 480w, /assets/images/accolades/accolade-3.jpg 840w',
                    webpSrcSet: '/assets/images/accolades/accolade-3-480.webp 480w, /assets/images/accolades/accolade-3-840.webp 840w',
                    width: 840,
                    height: 473,
                    alt: 'Dr. Aneel Kummar Barjatiyaa being felicitated on stage with a memento and certificate',
                    meta: 'Conference Felicitation · India',
                    title: 'Jyotish & Vastu Samman Felicitation',
                    desc: 'Felicitated on stage by senior practitioners and dignitaries with a ceremonial memento and certificate for contributions to Vastu Shastra.',
                  },
                ].map((item) => (
                  <article className="accolade-card" key={item.title}>
                    <div className="accolade-media">
                      <LazyPicture
                        src={item.img}
                        srcSet={item.srcSet}
                        webpSrcSet={item.webpSrcSet}
                        sizes="(max-width: 768px) 92vw, 376px"
                        alt={item.alt}
                        width={item.width}
                        height={item.height}
                        active={awardsInView}
                        referrerPolicy="no-referrer"
                      />
                    </div>
                    <div className="accolade-body">
                      <span className="accolade-meta">{item.meta}</span>
                      <h3>{item.title}</h3>
                      <p>{item.desc}</p>
                    </div>
                  </article>
                ))}
              </div>
            </div>
          </section>

          {/* WHY CHOOSE US + PYRAMID VASTU */}
          <section id="pyramid-vastu" className="section section-soft">
            <div className="container">
              <div className="section-header section-header-center">
                <p className="section-kicker">Why Choose Health Wealth Vaastu</p>
                <h2 className="section-title">Practical, Non-Fear-Based Vastu Guidance</h2>
              </div>

              <div className="why-grid">
                <article className="why-card">
                  <h3>Personalised One-to-One Focus</h3>
                  <p>Speak directly with Dr. Aneel Kummar Barjatiyaa about your specific property rather than relying on generic online advice.</p>
                </article>
                <article className="why-card">
                  <h3>Clear, Practical Explanations</h3>
                  <p>Vastu considerations explained in straightforward, everyday language without fear-based claims.</p>
                </article>
                <article className="why-card">
                  <h3>Explore Pyramid Vastu</h3>
                  <p>Discuss whether non-demolition approaches and Pyramid Vastu installations may be appropriate after property assessment.</p>
                </article>
                <article className="why-card">
                  <h3>Pan-India Consultation Reach</h3>
                  <p>Based in Udaipur and accessible to homeowners, property buyers, and businesses across Rajasthan and all over India.</p>
                </article>
              </div>

              <div className="pyramid-grid">
                <div>
                  <p className="section-kicker">Pyramid Vastu Approach</p>
                  <h2 className="section-title">Think Vastu Correction Always Means Demolition?</h2>
                  <h3 style={{ fontSize: '1.2rem', color: 'var(--brand-indigo)', marginBottom: '16px' }}>
                    Explore Practical Alternatives with Pyramid Vastu.
                  </h3>
                  <p style={{ color: 'var(--ink-secondary)', marginBottom: '14px' }}>
                    Many homeowners hesitate to seek Vastu guidance because they assume that correcting Vastu may require breaking walls, changing layouts or undertaking major reconstruction.
                  </p>
                  <p style={{ color: 'var(--ink-secondary)', marginBottom: '14px' }}>
                    However, depending on the property&apos;s assessment and specific requirements, alternative approaches may be worth exploring.
                  </p>
                  <p style={{ color: 'var(--ink-secondary)' }}>
                    Dr. Aneel Kummar Barjatiyaa also provides guidance related to Pyramid Vastu and its installation, where appropriate.
                  </p>

                  <ul className="pyramid-points">
                    <li>Understand your existing property&apos;s Vastu</li>
                    <li>Explore suitable correction approaches</li>
                    <li>Learn about Pyramid Vastu</li>
                    <li>Discuss whether a non-demolition approach may be appropriate for your property</li>
                  </ul>

                  <button type="button" className="btn btn-primary" onClick={(e) => openBookingModal(e, 'Pyramid Vastu Enquiry')}>
                    DISCUSS MY PROPERTY – ₹499
                  </button>
                </div>

                <div>
                  <div className="pyramid-media">
                    <img
                      src="/assets/images/pyramid-vastu.jpg"
                      alt="Precision brass Vastu pyramids arranged beside architectural floor plans"
                      loading="lazy"
                      referrerPolicy="no-referrer"
                    />
                  </div>
                  <p className="pyramid-note">
                    Illustrative architectural representation. Suitability of Pyramid Vastu or any correction approach is subject to individual property assessment.
                  </p>
                </div>
              </div>
            </div>
          </section>

          {/* OUR CONSULTATION PROCESS (6-Step Grid) */}
          <section id="how-it-works" className="section">
            <div className="container">
              <div className="section-header section-header-center">
                <p className="section-kicker">How Consultation Works</p>
                <h2 className="section-title">Our Vastu Clarity Call Process</h2>
                <p className="section-lead">
                  A transparent, structured path from booking your ₹499 introductory session to understanding suitable next steps for your space.
                </p>
              </div>

              <div className="process-grid-6">
                {[
                  ['1. Select Clarity Call', 'Choose Your ₹499 Session', 'Start with a focused one-to-one introductory Vastu Clarity Call instead of committing blindly to a full assessment.'],
                  ['2. Share Property Details', 'Describe Your Space', 'Submit your name, city, property type (home, plot, office, factory), and primary Vastu question.'],
                  ['3. Secure Payment', 'Complete ₹499 Payment', 'Pay ₹499 securely through the verified payment gateway and receive your unique booking confirmation ID.'],
                  ['4. Session Coordination', 'Confirm Call Timing', 'Our coordination team reaches out to confirm the slot and share preparation instructions for your session.'],
                  ['5. Clarity Discussion', 'Speak with Dr. Aneel Ji', 'Discuss your concern directly, receive initial Vastu guidance, and explore whether Pyramid Vastu or other options fit.'],
                  ['6. Next Steps Plan', "Decide What's Needed", 'Understand clearly whether your property needs only initial clarity or a separate detailed evaluation or site assessment.'],
                ].map(([kicker, title, desc]) => (
                  <article className="process-card" key={kicker}>
                    <span className="process-step-num tabular-nums">{kicker}</span>
                    <h3>{title}</h3>
                    <p>{desc}</p>
                  </article>
                ))}
              </div>
            </div>
          </section>

          {/* WHO SHOULD BOOK THIS CALL? */}
          <section className="section section-soft">
            <div className="container">
              <div className="section-header">
                <p className="section-kicker">Who This Is Designed For</p>
                <h2 className="section-title">Who Is This Vastu Clarity Call For?</h2>
              </div>

              <div className="audience-layout">
                <div className="audience-media">
                  <img
                    src="/assets/images/commercial-property.jpg"
                    alt="Modern Indian executive office and commercial showroom interior"
                    loading="lazy"
                    referrerPolicy="no-referrer"
                  />
                </div>

                <div className="audience-list">
                  {[
                    ['01', 'Homeowners', 'Understand Vastu-related questions about your existing home.'],
                    ['02', 'New Home Buyers', 'Discuss Vastu considerations before purchasing a property.'],
                    ['03', 'Property Owners', 'Understand the layout and specific concerns of your property.'],
                    ['04', 'Business Owners', 'Discuss your shop, showroom, office or commercial premises.'],
                    ['05', 'Industrial and Hospitality Owners', 'Explore Vastu considerations for factories, warehouses, hotels and resorts.'],
                  ].map(([num, title, desc]) => (
                    <div className="audience-row" key={num}>
                      <span className="audience-num tabular-nums">{num}</span>
                      <div>
                        <h3>{title}</h3>
                        <p>{desc}</p>
                      </div>
                    </div>
                  ))}
                </div>
              </div>

              <div className="section-closing-bar">
                <p className="section-closing-text">
                  Wherever your property is located in India, take the first step towards understanding its Vastu clearly.
                </p>
                <button type="button" className="btn btn-primary" onClick={(e) => openBookingModal(e)}>
                  BOOK MY CLARITY CALL – ₹499
                </button>
              </div>
            </div>
          </section>

          {/* CUSTOMER TESTIMONIALS & RATINGS CAROUSEL */}
          <section id="testimonial-carousel-section" className="section lazy-section-defer">
            <div className="container">
              <div
                id="testimonial-carousel"
                ref={carouselSectionRef}
                className={`testimonial-carousel has-reveal-anim ${testimonialsRevealed ? 'is-inview' : ''}`}
                role="region"
                aria-roledescription="carousel"
                aria-label="Client Testimonials and Ratings"
                tabIndex={0}
                onMouseEnter={() => setCarouselPaused(true)}
                onMouseLeave={() => setCarouselPaused(false)}
                onFocus={() => setCarouselPaused(true)}
                onBlur={() => setCarouselPaused(false)}
                onKeyDown={(e) => {
                  if (e.key === 'ArrowRight') handleCarouselNext();
                  else if (e.key === 'ArrowLeft') handleCarouselPrev();
                }}
              >
                <div className="testimonials-header-row">
                  <div className="section-header">
                    <p className="section-kicker">Client Experiences &amp; Ratings</p>
                    <h2 className="section-title">What Clients Say About Their Experience</h2>
                    <div className="rating-summary-bar">
                      <div className="testimonial-stars" aria-label="Average rating 5.0 out of 5">
                        {[1, 2, 3, 4, 5].map((s) => (
                          <svg key={s} width="16" height="16" viewBox="0 0 24 24" fill="currentColor" className="star-filled" aria-hidden="true">
                            <polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2" />
                          </svg>
                        ))}
                      </div>
                      <span className="rating-summary-score tabular-nums">5.0 / 5.0</span>
                      <span>Based on {TESTIMONIAL_SLIDES.length} client reviews</span>
                    </div>
                  </div>
                </div>

                <div className="testimonials-toolbar">
                  <div className="testimonial-filters" role="group" aria-label="Filter client testimonials by property type">
                    {TESTIMONIAL_FILTERS.map((f) => (
                      <button
                        key={f.key}
                        type="button"
                        className={`testimonial-filter-btn ${testimonialFilter === f.key ? 'is-active' : ''}`}
                        onClick={() => {
                          setTestimonialFilter(f.key);
                          setCarouselIndex(0);
                        }}
                      >
                        {f.label}
                      </button>
                    ))}
                  </div>

                  <div className="carousel-controls-bar">
                    <button
                      type="button"
                      className="carousel-nav-btn"
                      aria-label="Previous testimonials"
                      onClick={handleCarouselPrev}
                    >
                      <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="2.2" strokeLinecap="round" strokeLinejoin="round" aria-hidden="true">
                        <polyline points="15 18 9 12 15 6" />
                      </svg>
                    </button>
                    <span className="carousel-counter tabular-nums" aria-live="polite">
                      {`${String(safeCarouselIndex + 1).padStart(2, '0')} / ${String(maxCarouselIndex + 1).padStart(2, '0')}`}
                    </span>
                    <button
                      type="button"
                      className="carousel-nav-btn"
                      aria-label="Next testimonials"
                      onClick={handleCarouselNext}
                    >
                      <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="2.2" strokeLinecap="round" strokeLinejoin="round" aria-hidden="true">
                        <polyline points="9 18 15 12 9 6" />
                      </svg>
                    </button>
                  </div>
                </div>

                <div
                  className="testimonial-carousel-viewport"
                  onTouchStart={(e) => {
                    touchStartXRef.current = e.changedTouches[0].screenX;
                  }}
                  onTouchEnd={(e) => {
                    const diff = touchStartXRef.current - e.changedTouches[0].screenX;
                    if (Math.abs(diff) > 40) {
                      if (diff > 0) handleCarouselNext();
                      else handleCarouselPrev();
                    }
                  }}
                >
                  <div
                    ref={carouselTrackRef}
                    className="testimonial-carousel-track"
                    style={{ transform: `translate3d(-${trackOffsetPx}px, 0, 0)` }}
                  >
                    {filteredTestimonials.map((item) => (
                      <div className="testimonial-slide" data-carousel-slide key={item.id}>
                        <article className="testimonial-card">
                          <div>
                            <div className="testimonial-card-top">
                              <span className="testimonial-meta-line">{item.category}</span>
                              <div
                                className="testimonial-stars"
                                aria-label={item.rating ? `${item.rating} out of 5 stars` : 'Client rating'}
                              >
                                {[1, 2, 3, 4, 5].map((star) => (
                                  <svg
                                    key={star}
                                    width="15"
                                    height="15"
                                    viewBox="0 0 24 24"
                                    fill="currentColor"
                                    className={item.rating !== null && star <= item.rating ? 'star-filled' : 'star-empty'}
                                    aria-hidden="true"
                                  >
                                    <polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2" />
                                  </svg>
                                ))}
                                {item.rating !== null && (
                                  <span className="testimonial-rating-label tabular-nums">{item.rating}.0</span>
                                )}
                              </div>
                            </div>

                            <p className="testimonial-quote">&ldquo;{item.quote_text}&rdquo;</p>
                          </div>

                          <div className="testimonial-author">
                            <div className="testimonial-author-profile">
                              <LazyPicture
                                src={item.avatar_url}
                                webpSrc={item.avatar_url.replace(/\.png$/i, '.webp')}
                                alt={item.client_name}
                                width={48}
                                height={48}
                                className="testimonial-avatar"
                                active={Boolean(hydratedTestimonialIds[item.id])}
                              />
                              <div>
                                <strong>{item.client_name}</strong>
                                <span>{item.city}, India · {item.property_label}</span>
                              </div>
                            </div>
                            <span className="testimonial-verified-badge">Verified Client</span>
                          </div>
                        </article>
                      </div>
                    ))}
                  </div>
                </div>

                <div className="carousel-dots" aria-label="Carousel pagination">
                  {Array.from({ length: maxCarouselIndex + 1 }).map((_, idx) => (
                    <button
                      key={idx}
                      type="button"
                      className={`carousel-dot ${idx === safeCarouselIndex ? 'is-active' : ''}`}
                      aria-label={`Go to review group ${idx + 1}`}
                      aria-current={idx === safeCarouselIndex ? 'true' : undefined}
                      onClick={() => setCarouselIndex(idx)}
                    />
                  ))}
                </div>
              </div>
            </div>
          </section>

          {/* PAN-INDIA CONSULTATION REACH */}
          <section className="section section-soft">
            <div className="container">
              <div className="section-header section-header-center">
                <p className="section-kicker">Consultation Reach</p>
                <h2 className="section-title">Based in Udaipur. Serving Clients Across India.</h2>
                <p className="section-lead">
                  Health Wealth Vaastu is headquartered in Udaipur and supports homeowners, property buyers, and business owners nationwide through online clarity calls and arranged consultation options.
                </p>
              </div>

              <div className="india-reach-grid">
                <article className="india-reach-card">
                  <h3>Udaipur &amp; Rajasthan</h3>
                  <p>Serving clients from our Udaipur base as well as Jaipur, Jodhpur, Kota, Ajmer, Bhilwara, and nearby regions.</p>
                </article>
                <article className="india-reach-card">
                  <h3>Major Indian Metros</h3>
                  <p>Accessible online for residences, offices, and commercial properties in Delhi NCR, Mumbai, Pune, Ahmedabad, Bengaluru, Hyderabad, and Surat.</p>
                </article>
                <article className="india-reach-card">
                  <h3>All Cities Across India</h3>
                  <p>Whether you are evaluating a new plot, home, factory, or hotel anywhere in India, start with a focused ₹499 Clarity Call.</p>
                </article>
              </div>

              <div style={{ textAlign: 'center' }}>
                <button type="button" className="btn btn-primary" onClick={(e) => openBookingModal(e)}>
                  BOOK YOUR ₹499 CLARITY CALL
                </button>
              </div>
            </div>
          </section>

          {/* FREQUENTLY ASKED QUESTIONS */}
          <section id="faqs" className="section">
            <div className="container">
              <div className="section-header section-header-center">
                <p className="section-kicker">Questions &amp; Answers</p>
                <h2 className="section-title">Frequently Asked Questions</h2>
              </div>

              <div className="faq-list">
                {FAQS.map((item, idx) => {
                  const isOpen = openFaq === idx;
                  const num = idx + 1;
                  return (
                    <div className="faq-item" key={item.q}>
                      <button
                        type="button"
                        className="faq-trigger"
                        aria-expanded={isOpen}
                        aria-controls={`faq-panel-${num}`}
                        onClick={() => setOpenFaq(isOpen ? null : idx)}
                      >
                        <span>{`Q${num}. ${item.q}`}</span>
                        <span className="faq-icon" aria-hidden="true">+</span>
                      </button>
                      <div id={`faq-panel-${num}`} className="faq-panel" hidden={!isOpen}>
                        <p>{item.a}</p>
                      </div>
                    </div>
                  );
                })}
              </div>
            </div>
          </section>

          {/* FINAL CONVERSION BANNER & INLINE BOOKING FORM */}
          <section id="book-clarity-call" ref={bookingRef} className="booking-section">
            <div className="container booking-grid">
              <div className="booking-summary">
                <p className="booking-summary-kicker">Book Your Consultation</p>
                <h2>Your Property Deserves More Than Random Vastu Advice.</h2>
                <p>
                  Take the first step towards understanding your home&apos;s, plot&apos;s or business property&apos;s Vastu with a focused consultation from Dr. Aneel Kummar Barjatiyaa.
                </p>

                <div className="booking-price-callout">
                  <div className="price-big tabular-nums">₹499</div>
                  <div className="price-sub">Vastu Clarity Call · 15 to 25 Minutes</div>
                </div>

                <ul className="booking-trust-points">
                  <li>1. Share your property details and primary concern</li>
                  <li>2. Complete your ₹499 payment securely online</li>
                  <li>3. Receive booking confirmation and next session instructions</li>
                  <li>Based in Udaipur | Serving Clients Across India</li>
                </ul>
              </div>

              <div className="booking-form-card">
                <div className="booking-form-head">
                  <h3>Reserve Your Session</h3>
                  <span className="booking-form-price tabular-nums">Your Vastu Clarity Call – ₹499</span>
                </div>

                {renderBookingFormFields('inline_', false, 'inline')}

                {Object.keys(attribution).length > 0 && (
                  <p style={{ marginTop: '12px', fontSize: '0.78rem', color: 'var(--ink-muted)' }}>
                    Attribution captured: {Object.entries(attribution).map(([k, v]) => `${k}=${v}`).join(' · ')}
                  </p>
                )}
              </div>
            </div>
          </section>
        </main>
      )}

      <datalist id="india-cities">
        <option value="Udaipur" />
        <option value="Jaipur" />
        <option value="Delhi" />
        <option value="Mumbai" />
        <option value="Ahmedabad" />
        <option value="Bengaluru" />
        <option value="Pune" />
        <option value="Jodhpur" />
        <option value="Kota" />
        <option value="Surat" />
      </datalist>

      {/* POPUP BOOKING MODAL (Triggered by Clarity Call CTAs) */}
      {modalOpen && (
        <div
          className="booking-modal-backdrop"
          role="dialog"
          aria-modal="true"
          aria-labelledby="booking-modal-title"
          onClick={(e) => {
            if (e.target === e.currentTarget) setModalOpen(false);
          }}
        >
          <div className="booking-modal-dialog">
            <div className="booking-modal-top">
              <div>
                <p className="booking-modal-kicker">Health Wealth Vaastu · ₹499</p>
                <h2 id="booking-modal-title" className="booking-modal-title">Book Your Vastu Clarity Call</h2>
                <p className="booking-modal-subtitle">
                  One-to-One Session with Dr. Aneel Kummar Barjatiyaa · 15 to 25 Minutes
                </p>
              </div>
              <button
                type="button"
                className="booking-modal-close"
                aria-label="Close booking form"
                onClick={() => setModalOpen(false)}
              >
                &times;
              </button>
            </div>

            {renderBookingFormFields('modal_', true, 'modal')}
          </div>
        </div>
      )}

      <footer className="site-footer">
        <div className="container">
          <div className="footer-grid">
            <div>
              <div className="footer-logo-plate">
                <img src="/assets/images/logo.png" alt="Health Wealth Vaastu" />
              </div>
              <p style={{ marginBottom: '10px' }}>
                Practical Vastu Guidance for Your Home, Property &amp; Business.
              </p>
              <p>Led by Dr. Aneel Kummar Barjatiyaa · Udaipur, India</p>
            </div>

            <div>
              <div className="footer-col-title">Consultation Areas</div>
              <ul className="footer-col-list">
                <li><a href="#our-services" onClick={() => setScreen('landing')}>Residential &amp; Home Vastu</a></li>
                <li><a href="#our-services" onClick={() => setScreen('landing')}>Office &amp; Business Vastu</a></li>
                <li><a href="#our-services" onClick={() => setScreen('landing')}>Industrial &amp; Commercial Vastu</a></li>
                <li><a href="#pyramid-vastu" onClick={() => setScreen('landing')}>Pyramid Vastu Guidance</a></li>
              </ul>
            </div>

            <div>
              <div className="footer-col-title">Quick Links</div>
              <ul className="footer-col-list">
                <li><a href="#clarity-call-offer" onClick={() => setScreen('landing')}>₹499 Vastu Clarity Call</a></li>
                <li><a href="#about-consultant" onClick={() => setScreen('landing')}>About Dr. Aneel Ji</a></li>
                <li><a href="#how-it-works" onClick={() => setScreen('landing')}>Consultation Process</a></li>
                <li><a href="#faqs" onClick={() => setScreen('landing')}>FAQs</a></li>
              </ul>
            </div>

            <div>
              <div className="footer-col-title">Consultation Reach</div>
              <ul className="footer-col-list">
                <li>Udaipur (Base) · Jaipur</li>
                <li>Delhi NCR · Mumbai · Pune</li>
                <li>Ahmedabad · Bengaluru · Across India</li>
                <li>
                  <button
                    type="button"
                    onClick={(e) => openBookingModal(e)}
                    style={{
                      background: 'none',
                      border: 0,
                      padding: 0,
                      font: 'inherit',
                      color: 'var(--brand-emerald)',
                      fontWeight: 600,
                      cursor: 'pointer',
                    }}
                  >
                    Book ₹499 Clarity Call
                  </button>
                </li>
              </ul>
            </div>
          </div>

          <div className="footer-legal-strip">
            <nav className="footer-legal-links" aria-label="Legal pages">
              <button
                type="button"
                className="footer-legal-link-btn"
                onClick={() => {
                  setScreen('privacy');
                  window.scrollTo({ top: 0, behavior: 'smooth' });
                }}
              >
                Privacy Policy
              </button>
              <button
                type="button"
                className="footer-legal-link-btn"
                onClick={() => {
                  setScreen('terms');
                  window.scrollTo({ top: 0, behavior: 'smooth' });
                }}
              >
                Terms and Conditions
              </button>
              <button
                type="button"
                className="footer-legal-link-btn"
                onClick={() => {
                  setScreen('refund');
                  window.scrollTo({ top: 0, behavior: 'smooth' });
                }}
              >
                Refund Policy
              </button>
            </nav>
            <p className="footer-disclaimer-line">
              Introductory Vastu Clarity Call (₹499) is a preliminary consultation, not a complete property audit or written report.
            </p>
          </div>

          <div className="footer-bottom">
            <div className="footer-bottom-meta">
              <span>&copy; {new Date().getFullYear()} Health Wealth Vaastu. All rights reserved.</span>
              <span className="footer-credit">
                Developed by{' '}
                <a
                  href="https://www.astroexperts.online"
                  target="_blank"
                  rel="noopener noreferrer"
                  className="footer-credit-link"
                >
                  Astro Experts
                </a>
              </span>
            </div>
          </div>
        </div>
      </footer>

      {screen === 'landing' && (
        <div className={`mobile-sticky-cta ${stickyHidden ? 'is-hidden' : ''}`}>
          <button type="button" className="btn btn-primary" onClick={(e) => openBookingModal(e)}>
            BOOK VASTU CLARITY CALL – ₹499
          </button>
        </div>
      )}

      {screen === 'landing' && !socialProofDismissed && (
        <aside
          id="social-proof-toast"
          className={`social-proof-toast ${socialProofVisible ? 'is-visible' : ''}`}
          aria-live="polite"
          aria-label="Client consultation activity"
        >
          <LazyPicture
            src={TESTIMONIAL_SLIDES[socialProofIndex].avatar_url}
            webpSrc={TESTIMONIAL_SLIDES[socialProofIndex].avatar_url.replace(/\.png$/i, '.webp')}
            alt={TESTIMONIAL_SLIDES[socialProofIndex].client_name}
            className="social-proof-avatar"
            width={44}
            height={44}
            active={socialProofActivated}
          />
          <div className="social-proof-body">
            <div className="social-proof-title">
              {TESTIMONIAL_SLIDES[socialProofIndex].client_name} · {TESTIMONIAL_SLIDES[socialProofIndex].city}
            </div>
            <div className="social-proof-meta">
              {TESTIMONIAL_SLIDES[socialProofIndex].category} Clarity Call · 5.0 ★
            </div>
            <button type="button" className="social-proof-action" onClick={(e) => openBookingModal(e)}>
              Book ₹499 Clarity Call &rarr;
            </button>
          </div>
          <button
            type="button"
            className="social-proof-close"
            aria-label="Dismiss notification"
            onClick={() => {
              setSocialProofDismissed(true);
              setSocialProofVisible(false);
            }}
          >
            &times;
          </button>
        </aside>
      )}

      <a
        href={WHATSAPP_QUERY_URL}
        className="whatsapp-float-btn"
        target="_blank"
        rel="noopener noreferrer"
        aria-label="Chat on WhatsApp (+91 8690571683)"
        title="WhatsApp Query: +91 8690571683"
      >
        <svg viewBox="0 0 32 32" fill="currentColor" aria-hidden="true">
          <path d="M16.004 3C8.832 3 3 8.832 3 16.004c0 2.57.752 5.08 2.172 7.224L3.75 29l5.932-1.396A12.95 12.95 0 0 0 16.004 29C23.176 29 29 23.176 29 16.004S23.176 3 16.004 3Zm7.54 18.43c-.316.89-1.844 1.704-2.548 1.81-.654.098-1.48.14-2.388-.15-.55-.176-1.258-.41-2.164-.802-3.806-1.644-6.29-5.48-6.48-5.734-.19-.254-1.546-2.058-1.546-3.924 0-1.866.978-2.784 1.326-3.164.348-.38.758-.474 1.01-.474.254 0 .506.002.728.014.234.012.548-.088.856.652.316.758 1.076 2.626 1.17 2.816.094.19.158.412.032.664-.126.254-.19.412-.38.634-.19.222-.4.494-.57.664-.19.19-.388.396-.166.776.222.38.988 1.63 2.122 2.64 1.458 1.3 2.688 1.704 3.068 1.894.38.19.602.158.824-.094.222-.254.95-1.108 1.204-1.488.254-.38.506-.316.854-.19.348.126 2.212 1.044 2.592 1.234.38.19.634.284.728.442.094.158.094.918-.222 1.808Z" />
        </svg>
      </a>
    </>
  );
}
