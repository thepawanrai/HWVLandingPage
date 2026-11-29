/**
 * Health Wealth Vaastu - UI Interactions (Modal Popup Form, FAQ Accordion, Sticky CTA)
 */
(function () {
  'use strict';

  document.addEventListener('DOMContentLoaded', function () {
    // 1. Accessible Booking Modal Popup
    var modal = document.getElementById('booking-modal');
    var modalCloseBtn = document.getElementById('booking-modal-close');
    var modalForm = document.getElementById('vastu-modal-booking-form');
    var lastFocusedEl = null;

    function openBookingModal(presetConcern) {
      if (!modal) return;
      lastFocusedEl = document.activeElement;
      if (presetConcern && modalForm && modalForm.main_concern) {
        modalForm.main_concern.value = presetConcern;
      }
      modal.hidden = false;
      document.body.classList.add('modal-open');
      var nameInput = modal.querySelector('input[name="full_name"]');
      if (nameInput) {
        setTimeout(function () { nameInput.focus(); }, 60);
      }
    }

    function closeBookingModal() {
      if (!modal || modal.hidden) return;
      modal.hidden = true;
      document.body.classList.remove('modal-open');
      if (lastFocusedEl && typeof lastFocusedEl.focus === 'function') {
        lastFocusedEl.focus();
      }
    }

    var modalTriggers = document.querySelectorAll('[data-open-booking-modal], [data-scroll-booking]');
    modalTriggers.forEach(function (trigger) {
      trigger.addEventListener('click', function (e) {
        if (!modal) return;
        e.preventDefault();
        var preset = trigger.getAttribute('data-preset-concern') || '';
        openBookingModal(preset);
      });
    });

    if (modalCloseBtn) {
      modalCloseBtn.addEventListener('click', closeBookingModal);
    }

    if (modal) {
      modal.addEventListener('click', function (e) {
        if (e.target === modal) {
          closeBookingModal();
        }
      });
    }

    document.addEventListener('keydown', function (e) {
      if (e.key === 'Escape' && modal && !modal.hidden) {
        closeBookingModal();
      }
    });

    // 2. Accessible FAQ Accordion
    var faqTriggers = document.querySelectorAll('.faq-trigger');
    faqTriggers.forEach(function (trigger) {
      trigger.addEventListener('click', function () {
        var expanded = trigger.getAttribute('aria-expanded') === 'true';
        var panelId = trigger.getAttribute('aria-controls');
        var panel = panelId ? document.getElementById(panelId) : null;

        faqTriggers.forEach(function (other) {
          if (other !== trigger) {
            other.setAttribute('aria-expanded', 'false');
            var otherPanelId = other.getAttribute('aria-controls');
            var otherPanel = otherPanelId ? document.getElementById(otherPanelId) : null;
            if (otherPanel) {
              otherPanel.hidden = true;
            }
          }
        });

        trigger.setAttribute('aria-expanded', expanded ? 'false' : 'true');
        if (panel) {
          panel.hidden = expanded;
        }
      });
    });

    // 3. Hide Sticky Mobile CTA when Inline Booking Form is visible
    var stickyBar = document.getElementById('mobile-sticky-cta');
    var bookingSection = document.getElementById('book-clarity-call');

    if (stickyBar && bookingSection && 'IntersectionObserver' in window) {
      var bookingObserver = new IntersectionObserver(function (entries) {
        entries.forEach(function (entry) {
          if (entry.isIntersecting) {
            stickyBar.classList.add('is-hidden');
          } else {
            stickyBar.classList.remove('is-hidden');
          }
        });
      }, { threshold: 0.12 });
      bookingObserver.observe(bookingSection);
    }

    // 3b. Mobile-First Lazy Image Hydration Helper
    function hydrateLazyImage(img) {
      if (!img || img.getAttribute('data-lazy-loaded') === '1') return;
      var lazySrc = img.getAttribute('data-lazy-src');
      if (!lazySrc) return;

      img.setAttribute('data-lazy-loaded', '1');
      var picture = img.parentElement;
      if (picture && picture.tagName === 'PICTURE') {
        var sources = picture.querySelectorAll('source[data-lazy-srcset]');
        Array.prototype.forEach.call(sources, function (sourceEl) {
          var lazySrcset = sourceEl.getAttribute('data-lazy-srcset');
          if (lazySrcset) {
            sourceEl.setAttribute('srcset', lazySrcset);
            sourceEl.removeAttribute('data-lazy-srcset');
          }
        });
      }

      var markLoaded = function () {
        img.classList.add('is-loaded');
      };
      img.addEventListener('load', markLoaded, { once: true });
      img.addEventListener('error', markLoaded, { once: true });

      img.src = lazySrc;
      img.removeAttribute('data-lazy-src');
      if (img.complete && img.naturalWidth > 1) {
        markLoaded();
      }
    }

    var lazyMargin = window.innerWidth <= 768 ? '120px 0px' : '260px 0px';
    var nonCarouselLazyImages = Array.prototype.slice.call(document.querySelectorAll('img[data-lazy-src]')).filter(function (img) {
      return !img.closest('[data-carousel-slide]');
    });

    if (nonCarouselLazyImages.length > 0) {
      if ('IntersectionObserver' in window) {
        var imgObserver = new IntersectionObserver(function (entries, obs) {
          entries.forEach(function (entry) {
            if (entry.isIntersecting) {
              hydrateLazyImage(entry.target);
              obs.unobserve(entry.target);
            }
          });
        }, { rootMargin: lazyMargin, threshold: 0.01 });

        nonCarouselLazyImages.forEach(function (img) {
          imgObserver.observe(img);
        });
      } else {
        nonCarouselLazyImages.forEach(hydrateLazyImage);
      }
    }

    // 4. Dynamic Testimonial & Rating Carousel
    var carouselRoot = document.getElementById('testimonial-carousel');
    if (carouselRoot) {
      var track = carouselRoot.querySelector('[data-carousel-track]');
      var allSlides = Array.prototype.slice.call(carouselRoot.querySelectorAll('[data-carousel-slide]'));
      var prevBtn = carouselRoot.querySelector('[data-carousel-prev]');
      var nextBtn = carouselRoot.querySelector('[data-carousel-next]');
      var dotsWrap = carouselRoot.querySelector('[data-carousel-dots]');
      var counterEl = carouselRoot.querySelector('[data-carousel-counter]');
      var filterBtns = Array.prototype.slice.call(carouselRoot.querySelectorAll('[data-carousel-filter]'));

      var activeFilter = 'all';
      var currentIndex = 0;
      var autoTimer = null;
      var touchStartX = 0;
      var touchEndX = 0;
      var carouselInView = !('IntersectionObserver' in window);

      function getCols() {
        var w = window.innerWidth;
        if (w <= 768) return 1;
        if (w <= 1024) return 2;
        return 3;
      }

      function getVisibleSlides() {
        return allSlides.filter(function (slide) {
          if (activeFilter === 'all') return true;
          var cat = (slide.getAttribute('data-category') || '').toLowerCase();
          return cat.indexOf(activeFilter.toLowerCase()) !== -1;
        });
      }

      function hydrateCarouselWindow(visibleSlides, cols) {
        if (!carouselInView || !visibleSlides.length) return;
        var endIdx = Math.min(visibleSlides.length - 1, currentIndex + cols);
        for (var idx = currentIndex; idx <= endIdx; idx++) {
          var slideImg = visibleSlides[idx].querySelector('img[data-lazy-src]');
          if (slideImg) hydrateLazyImage(slideImg);
        }
      }

      function renderDots(maxIdx) {
        if (!dotsWrap) return;
        dotsWrap.innerHTML = '';
        for (var i = 0; i <= maxIdx; i++) {
          (function (idx) {
            var dot = document.createElement('button');
            dot.type = 'button';
            dot.className = 'carousel-dot' + (idx === currentIndex ? ' is-active' : '');
            dot.setAttribute('aria-label', 'Go to review group ' + (idx + 1));
            if (idx === currentIndex) {
              dot.setAttribute('aria-current', 'true');
            }
            dot.addEventListener('click', function () {
              currentIndex = idx;
              updateCarousel();
              resetAutoPlay();
            });
            dotsWrap.appendChild(dot);
          })(i);
        }
      }

      function updateCarousel() {
        if (!track) return;
        var cols = getCols();
        var visibleSlides = getVisibleSlides();

        allSlides.forEach(function (slide) {
          var isMatch = visibleSlides.indexOf(slide) !== -1;
          slide.hidden = !isMatch;
        });

        var maxIdx = Math.max(0, visibleSlides.length - cols);
        if (currentIndex > maxIdx) currentIndex = maxIdx;
        if (currentIndex < 0) currentIndex = 0;

        if (visibleSlides.length > 0) {
          var firstSlide = visibleSlides[0];
          var gap = parseFloat(window.getComputedStyle(track).columnGap || window.getComputedStyle(track).gap || '22') || 22;
          var slideWidth = firstSlide.getBoundingClientRect().width;
          var offset = currentIndex * (slideWidth + gap);
          track.style.transform = 'translate3d(-' + offset + 'px, 0, 0)';
        } else {
          track.style.transform = 'translate3d(0, 0, 0)';
        }

        if (counterEl) {
          var totalPages = maxIdx + 1;
          var currentPage = currentIndex + 1;
          counterEl.textContent = (currentPage < 10 ? '0' : '') + currentPage + ' / ' + (totalPages < 10 ? '0' : '') + totalPages;
        }

        hydrateCarouselWindow(visibleSlides, cols);
        renderDots(maxIdx);
      }

      function goNext() {
        var visibleSlides = getVisibleSlides();
        var maxIdx = Math.max(0, visibleSlides.length - getCols());
        if (maxIdx === 0) return;
        currentIndex = currentIndex >= maxIdx ? 0 : currentIndex + 1;
        updateCarousel();
      }

      function goPrev() {
        var visibleSlides = getVisibleSlides();
        var maxIdx = Math.max(0, visibleSlides.length - getCols());
        if (maxIdx === 0) return;
        currentIndex = currentIndex <= 0 ? maxIdx : currentIndex - 1;
        updateCarousel();
      }

      function startAutoPlay() {
        if (window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
          return;
        }
        stopAutoPlay();
        autoTimer = setInterval(goNext, 6000);
      }

      function stopAutoPlay() {
        if (autoTimer) {
          clearInterval(autoTimer);
          autoTimer = null;
        }
      }

      function resetAutoPlay() {
        stopAutoPlay();
        startAutoPlay();
      }

      if (prevBtn) {
        prevBtn.addEventListener('click', function () {
          goPrev();
          resetAutoPlay();
        });
      }

      if (nextBtn) {
        nextBtn.addEventListener('click', function () {
          goNext();
          resetAutoPlay();
        });
      }

      filterBtns.forEach(function (btn) {
        btn.addEventListener('click', function () {
          activeFilter = btn.getAttribute('data-carousel-filter') || 'all';
          currentIndex = 0;
          filterBtns.forEach(function (b) { b.classList.remove('is-active'); });
          btn.classList.add('is-active');
          updateCarousel();
          resetAutoPlay();
        });
      });

      carouselRoot.addEventListener('keydown', function (e) {
        if (e.key === 'ArrowRight') {
          goNext();
          resetAutoPlay();
        } else if (e.key === 'ArrowLeft') {
          goPrev();
          resetAutoPlay();
        }
      });

      carouselRoot.addEventListener('mouseenter', stopAutoPlay);
      carouselRoot.addEventListener('mouseleave', startAutoPlay);
      carouselRoot.addEventListener('focusin', stopAutoPlay);
      carouselRoot.addEventListener('focusout', startAutoPlay);

      if (track) {
        track.addEventListener('touchstart', function (e) {
          touchStartX = e.changedTouches[0].screenX;
        }, { passive: true });
        track.addEventListener('touchend', function (e) {
          touchEndX = e.changedTouches[0].screenX;
          var diff = touchStartX - touchEndX;
          if (Math.abs(diff) > 40) {
            if (diff > 0) goNext(); else goPrev();
            resetAutoPlay();
          }
        }, { passive: true });
      }

      carouselRoot.classList.add('has-reveal-anim');

      if ('IntersectionObserver' in window) {
        var carouselObserver = new IntersectionObserver(function (entries, obs) {
          entries.forEach(function (entry) {
            if (entry.isIntersecting) {
              carouselInView = true;
              hydrateCarouselWindow(getVisibleSlides(), getCols());
              obs.unobserve(entry.target);
            }
          });
        }, { rootMargin: lazyMargin, threshold: 0.01 });
        carouselObserver.observe(carouselRoot);

        var revealObserver = new IntersectionObserver(function (entries, obs) {
          entries.forEach(function (entry) {
            if (entry.isIntersecting) {
              carouselRoot.classList.add('is-inview');
              obs.unobserve(entry.target);
            }
          });
        }, { threshold: 0.08 });
        revealObserver.observe(carouselRoot);
      } else {
        carouselRoot.classList.add('is-inview');
      }

      window.addEventListener('resize', updateCarousel);
      updateCarousel();
      startAutoPlay();
    }

    // 5. Bottom-Left Social Proof Popup Cycling (Deferred WebP load)
    var spToast = document.getElementById('social-proof-toast');
    if (spToast) {
      var spAvatar = document.getElementById('sp-avatar');
      var spTitle = document.getElementById('sp-title');
      var spMeta = document.getElementById('sp-meta');
      var spClose = document.getElementById('sp-close');

      var spItems = [
        { name: 'Anita Devi', city: 'Udaipur', meta: 'Home Vastu Clarity Call · 5.0 ★', img: 'assets/images/testimonials/anita-devi.webp', fallback: 'assets/images/testimonials/anita-devi.png' },
        { name: 'Rajesh Sharma', city: 'Jaipur', meta: 'Business & Showroom Vastu · 5.0 ★', img: 'assets/images/testimonials/rajesh-sharma.webp', fallback: 'assets/images/testimonials/rajesh-sharma.png' },
        { name: 'Pawan', city: 'Delhi NCR', meta: 'Pyramid Vastu Consultation · 5.0 ★', img: 'assets/images/testimonials/pawan.webp', fallback: 'assets/images/testimonials/pawan.png' },
        { name: 'Mahesh Agarwal', city: 'Ahmedabad', meta: 'Plot Purchase Vastu Call · 5.0 ★', img: 'assets/images/testimonials/mahesh-agarwal.webp', fallback: 'assets/images/testimonials/mahesh-agarwal.png' },
        { name: 'Sunita Mishra', city: 'Mumbai', meta: 'Online Home Vastu Session · 5.0 ★', img: 'assets/images/testimonials/sunita-mishra.webp', fallback: 'assets/images/testimonials/sunita-mishra.png' }
      ];

      var spIndex = 0;
      var spDismissed = false;
      var spInterval = null;

      function renderSocialProof(idx) {
        var entry = spItems[idx];
        if (!entry) return;
        if (spAvatar) {
          spAvatar.onerror = function () {
            if (entry.fallback && spAvatar.src.indexOf(entry.fallback) === -1) {
              spAvatar.src = entry.fallback;
            }
          };
          spAvatar.src = entry.img;
          spAvatar.alt = entry.name;
        }
        if (spTitle) spTitle.textContent = entry.name + ' · ' + entry.city;
        if (spMeta) spMeta.textContent = entry.meta;
      }

      function cycleSocialProof() {
        if (spDismissed) return;
        renderSocialProof(spIndex);
        spToast.classList.add('is-visible');
        setTimeout(function () {
          if (!spDismissed) {
            spToast.classList.remove('is-visible');
          }
        }, 4800);
        spIndex = (spIndex + 1) % spItems.length;
      }

      if (spClose) {
        spClose.addEventListener('click', function () {
          spDismissed = true;
          spToast.classList.remove('is-visible');
          if (spInterval) clearInterval(spInterval);
        });
      }

      setTimeout(function () {
        if (!spDismissed) {
          cycleSocialProof();
          spInterval = setInterval(cycleSocialProof, 7500);
        }
      }, 2600);
    }

    // 6. Masked Hero VSL Player (Masks video title, channel logo & YouTube branding)
    var vslContainer = document.querySelector('[data-vsl-player]');
    if (vslContainer) {
      var videoId = vslContainer.getAttribute('data-video-id');
      var startBtn = vslContainer.querySelector('[data-vsl-start]');

      if (startBtn && videoId) {
        startBtn.addEventListener('click', function () {
          var isPlaying = true;
          var isMuted = false;

          var iframe = document.createElement('iframe');
          iframe.className = 'hero-vsl-iframe-masked';
          iframe.src =
            'https://www.youtube.com/embed/' +
            encodeURIComponent(videoId) +
            '?autoplay=1&controls=0&rel=0&modestbranding=1&iv_load_policy=3&playsinline=1&disablekb=1&fs=0&enablejsapi=1';
          iframe.title = 'Vastu Clarity Call Presentation';
          iframe.allow = 'accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share';
          iframe.referrerPolicy = 'strict-origin-when-cross-origin';

          var shield = document.createElement('button');
          shield.type = 'button';
          shield.className = 'hero-vsl-shield';
          shield.setAttribute('aria-label', 'Pause video');

          var pausedOverlay = document.createElement('div');
          pausedOverlay.className = 'hero-vsl-paused-overlay';
          pausedOverlay.hidden = true;
          pausedOverlay.innerHTML =
            '<span class="hero-vsl-play-btn" aria-hidden="true"><svg width="26" height="26" viewBox="0 0 24 24" fill="currentColor"><polygon points="6 4 20 12 6 20 6 4" /></svg></span>';

          var controlsBar = document.createElement('div');
          controlsBar.className = 'hero-vsl-controls';

          var playToggleBtn = document.createElement('button');
          playToggleBtn.type = 'button';
          playToggleBtn.className = 'hero-vsl-ctrl-btn';
          playToggleBtn.textContent = 'Pause';

          var muteToggleBtn = document.createElement('button');
          muteToggleBtn.type = 'button';
          muteToggleBtn.className = 'hero-vsl-ctrl-btn';
          muteToggleBtn.textContent = 'Mute';

          controlsBar.appendChild(playToggleBtn);
          controlsBar.appendChild(muteToggleBtn);

          function sendCmd(func) {
            if (iframe.contentWindow) {
              iframe.contentWindow.postMessage(
                JSON.stringify({ event: 'command', func: func, args: [] }),
                '*'
              );
            }
          }

          function togglePlay() {
            if (isPlaying) {
              sendCmd('pauseVideo');
              isPlaying = false;
              playToggleBtn.textContent = 'Play';
              shield.setAttribute('aria-label', 'Play video');
              pausedOverlay.hidden = false;
            } else {
              sendCmd('playVideo');
              isPlaying = true;
              playToggleBtn.textContent = 'Pause';
              shield.setAttribute('aria-label', 'Pause video');
              pausedOverlay.hidden = true;
            }
          }

          shield.addEventListener('click', togglePlay);
          playToggleBtn.addEventListener('click', togglePlay);
          muteToggleBtn.addEventListener('click', function () {
            if (isMuted) {
              sendCmd('unMute');
              isMuted = false;
              muteToggleBtn.textContent = 'Mute';
            } else {
              sendCmd('mute');
              isMuted = true;
              muteToggleBtn.textContent = 'Unmute';
            }
          });

          vslContainer.innerHTML = '';
          vslContainer.appendChild(iframe);
          vslContainer.appendChild(shield);
          vslContainer.appendChild(pausedOverlay);
          vslContainer.appendChild(controlsBar);
        });
      }
    }
  });
})();
