/**
 * Health Wealth Vaastu - Booking Validation & Server-Verified Payment Flow
 * Supports both the CTA popup modal form and the inline booking form.
 */
(function () {
  'use strict';

  function normalizePhone(raw) {
    var digits = (raw || '').replace(/\D+/g, '');
    if (digits.length === 12 && digits.indexOf('91') === 0) {
      digits = digits.slice(2);
    } else if (digits.length === 11 && digits.indexOf('0') === 0) {
      digits = digits.slice(1);
    }
    return digits;
  }

  function isValidMobile(digits) {
    return /^[6-9]\d{9}$/.test(digits);
  }

  function bindBookingForm(form) {
    if (!form) return;

    var submitBtn = form.querySelector('[data-submit-btn]');
    var alertBox = form.parentElement ? form.parentElement.querySelector('[data-form-alert]') : null;
    var defaultBtnText = submitBtn ? submitBtn.textContent : 'PROCEED TO SECURE PAYMENT';
    var activeBooking = null;

    function setFieldError(fieldName, message) {
      var errEl = form.querySelector('[data-error-for="' + fieldName + '"]');
      if (errEl) {
        errEl.textContent = message || '';
      }
    }

    function clearErrors() {
      form.querySelectorAll('.form-error').forEach(function (el) {
        el.textContent = '';
      });
      if (alertBox) {
        alertBox.hidden = true;
        alertBox.textContent = '';
        alertBox.className = 'form-alert';
      }
    }

    function showAlert(message, type) {
      if (!alertBox) return;
      alertBox.hidden = false;
      alertBox.className = 'form-alert ' + (type === 'info' ? 'form-alert-info' : 'form-alert-error');
      alertBox.textContent = message;
    }

    function setLoading(isLoading, label) {
      if (!submitBtn) return;
      submitBtn.disabled = isLoading;
      submitBtn.textContent = isLoading ? (label || 'PROCESSING...') : defaultBtnText;
    }

    function validateForm() {
      clearErrors();
      var valid = true;

      var fullName = (form.full_name.value || '').trim();
      var mobile = normalizePhone(form.mobile.value);
      var city = (form.city.value || '').trim();
      var propertyType = form.property_type.value;
      var mainConcern = form.main_concern.value;

      if (fullName.length < 2) {
        setFieldError('full_name', 'Please enter your full name.');
        valid = false;
      }
      if (!isValidMobile(mobile)) {
        setFieldError('mobile', 'Enter a valid 10-digit Indian mobile number.');
        valid = false;
      }
      if (city.length < 2) {
        setFieldError('city', 'Please enter your city or town.');
        valid = false;
      }
      if (!propertyType) {
        setFieldError('property_type', 'Please select your property type.');
        valid = false;
      }
      if (!mainConcern) {
        setFieldError('main_concern', 'Please select your primary Vastu concern.');
        valid = false;
      }

      return valid;
    }

    function initiateRazorpayCheckout(orderPayload, csrfToken) {
      if (typeof window.Razorpay !== 'function') {
        showAlert('Payment gateway script could not load. Please check your connection and try again.', 'error');
        setLoading(false);
        return;
      }

      if (window.HWVTracking) {
        window.HWVTracking.trackPixel('InitiateCheckout', {
          content_name: 'Vastu Clarity Call',
          value: 499,
          currency: 'INR'
        });
      }

      var rzpOptions = {
        key: orderPayload.key_id,
        amount: orderPayload.amount,
        currency: orderPayload.currency,
        name: 'Health Wealth Vaastu',
        description: 'Vastu Clarity Call – Dr. Aneel Kummar Barjatiyaa',
        order_id: orderPayload.order_id,
        prefill: orderPayload.prefill || {},
        notes: {
          booking_code: orderPayload.booking_code
        },
        theme: {
          color: '#096739'
        },
        handler: function (response) {
          setLoading(true, 'VERIFYING PAYMENT...');
          fetch('api/verify-payment.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({
              csrf_token: csrfToken,
              booking_code: activeBooking.booking_code,
              access_token: activeBooking.access_token,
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
                showAlert(data.message || 'Payment verification failed. Contact support with Booking ID ' + activeBooking.booking_code, 'error');
                setLoading(false);
              }
            })
            .catch(function () {
              showAlert('Network error while verifying payment. Please keep Booking ID ' + activeBooking.booking_code, 'error');
              setLoading(false);
            });
        },
        modal: {
          ondismiss: function () {
            setLoading(false);
            showAlert('Payment window closed before completion. You can click "Proceed to Secure Payment" to retry.', 'error');
          }
        }
      };

      var rzp = new window.Razorpay(rzpOptions);
      rzp.on('payment.failed', function (response) {
        var reason = (response && response.error && response.error.description) || 'Payment failed';
        var paymentId = (response && response.error && response.error.metadata && response.error.metadata.payment_id) || '';

        fetch('api/verify-payment.php', {
          method: 'POST',
          headers: { 'Content-Type': 'application/json' },
          body: JSON.stringify({
            csrf_token: csrfToken,
            booking_code: activeBooking.booking_code,
            access_token: activeBooking.access_token,
            action: 'failed',
            razorpay_payment_id: paymentId,
            reason: reason
          })
        })
          .then(function (res) { return res.json(); })
          .then(function (data) {
            if (data.redirect) {
              window.location.href = data.redirect;
            } else {
              showAlert(reason, 'error');
              setLoading(false);
            }
          })
          .catch(function () {
            showAlert(reason, 'error');
            setLoading(false);
          });
      });

      rzp.open();
    }

    form.addEventListener('submit', function (e) {
      e.preventDefault();
      if (!validateForm()) return;

      setLoading(true, 'SAVING DETAILS...');

      var csrfToken = form.csrf_token.value;
      var attribution = window.HWVTracking ? window.HWVTracking.getAttribution() : {};

      var leadPayload = {
        csrf_token: csrfToken,
        full_name: form.full_name.value.trim(),
        mobile: form.mobile.value.trim(),
        whatsapp: form.whatsapp ? form.whatsapp.value.trim() : '',
        city: form.city.value.trim(),
        property_type: form.property_type.value,
        main_concern: form.main_concern.value,
        consultation_mode: form.consultation_mode ? form.consultation_mode.value : 'Online',
        preferred_schedule: form.preferred_schedule ? form.preferred_schedule.value.trim() : '',
        concern_notes: form.concern_notes ? form.concern_notes.value.trim() : '',
        utm_source: attribution.utm_source || (form.utm_source ? form.utm_source.value : ''),
        utm_medium: attribution.utm_medium || (form.utm_medium ? form.utm_medium.value : ''),
        utm_campaign: attribution.utm_campaign || (form.utm_campaign ? form.utm_campaign.value : ''),
        utm_content: attribution.utm_content || (form.utm_content ? form.utm_content.value : ''),
        utm_term: attribution.utm_term || (form.utm_term ? form.utm_term.value : ''),
        fbclid: attribution.fbclid || (form.fbclid ? form.fbclid.value : '')
      };

      var submitPromise = activeBooking
        ? Promise.resolve({ success: true, booking_code: activeBooking.booking_code, access_token: activeBooking.access_token })
        : fetch('api/submit-lead.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify(leadPayload)
          }).then(function (res) { return res.json(); });

      submitPromise
        .then(function (leadData) {
          if (!leadData.success) {
            if (leadData.errors) {
              Object.keys(leadData.errors).forEach(function (field) {
                setFieldError(field, leadData.errors[field]);
              });
            }
            showAlert(leadData.message || 'Unable to submit booking details.', 'error');
            setLoading(false);
            return null;
          }

          if (!activeBooking) {
            activeBooking = {
              booking_code: leadData.booking_code,
              access_token: leadData.access_token
            };
            if (window.HWVTracking) {
              window.HWVTracking.trackPixel('Lead', {
                content_name: 'Vastu Clarity Call',
                content_category: leadPayload.property_type
              });
            }
          }

          setLoading(true, 'OPENING SECURE PAYMENT...');
          return fetch('api/create-order.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({
              csrf_token: csrfToken,
              booking_code: activeBooking.booking_code,
              access_token: activeBooking.access_token
            })
          }).then(function (res) { return res.json(); });
        })
        .then(function (orderData) {
          if (!orderData) return;

          if (orderData.code === 'ALREADY_PAID' && orderData.redirect) {
            window.location.href = orderData.redirect;
            return;
          }

          if (!orderData.success) {
            var alertType = orderData.code === 'GATEWAY_NOT_CONFIGURED' ? 'info' : 'error';
            showAlert(orderData.message || 'Unable to create payment order.', alertType);
            setLoading(false);
            return;
          }

          initiateRazorpayCheckout(orderData, csrfToken);
        })
        .catch(function () {
          showAlert('Unable to reach server. Please try again in a moment.', 'error');
          setLoading(false);
        });
    });
  }

  document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('[data-booking-form]').forEach(bindBookingForm);
  });
})();
