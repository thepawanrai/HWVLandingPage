/**
 * Health Wealth Vaastu - Meta Pixel & UTM Attribution Tracker
 */
(function () {
  'use strict';

  var UTM_KEYS = ['utm_source', 'utm_medium', 'utm_campaign', 'utm_content', 'utm_term', 'fbclid'];
  var STORAGE_KEY = 'hwv_attribution';

  function captureAttribution() {
    var params = new URLSearchParams(window.location.search);
    var existing = {};
    try {
      existing = JSON.parse(sessionStorage.getItem(STORAGE_KEY) || '{}');
    } catch (e) {
      existing = {};
    }

    var updated = false;
    UTM_KEYS.forEach(function (key) {
      var val = params.get(key);
      if (val) {
        existing[key] = val.slice(0, 250);
        updated = true;
      }
    });

    if (updated) {
      try {
        sessionStorage.setItem(STORAGE_KEY, JSON.stringify(existing));
      } catch (e) {
        // Ignore storage errors
      }
    }

    UTM_KEYS.forEach(function (key) {
      if (existing[key]) {
        document.querySelectorAll('[data-utm-field="' + key + '"]').forEach(function (input) {
          input.value = existing[key];
        });
      }
    });

    return existing;
  }

  function trackPixel(eventName, payload, eventId) {
    if (typeof window.fbq !== 'function') {
      return;
    }
    var options = eventId ? { eventID: eventId } : undefined;
    if (payload) {
      window.fbq('track', eventName, payload, options);
    } else {
      window.fbq('track', eventName);
    }
  }

  document.addEventListener('DOMContentLoaded', function () {
    captureAttribution();

    // Fire ViewContent when the ₹499 offer section enters viewport once
    var offerSection = document.getElementById('clarity-call-offer');
    if (offerSection && 'IntersectionObserver' in window) {
      var viewFired = false;
      var observer = new IntersectionObserver(function (entries) {
        entries.forEach(function (entry) {
          if (entry.isIntersecting && !viewFired) {
            viewFired = true;
            trackPixel('ViewContent', {
              content_name: 'Vastu Clarity Call',
              content_category: 'Vastu Consultation',
              value: 499,
              currency: 'INR'
            });
            observer.disconnect();
          }
        });
      }, { threshold: 0.35 });
      observer.observe(offerSection);
    }
  });

  window.HWVTracking = {
    getAttribution: captureAttribution,
    trackPixel: trackPixel
  };
})();
