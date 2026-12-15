(function () {
  'use strict';

  function getOptionLabel(value, list) {
    if (!value || !Array.isArray(list)) return '';
    var match = list.find(function (item) {
      return item.value === value;
    });
    return match ? match.label : value;
  }

  function addSummaryItem(container, label, value) {
    if (!value) return;
    var box = document.createElement('div');
    var span = document.createElement('span');
    var strong = document.createElement('strong');
    span.textContent = label;
    strong.textContent = value;
    box.appendChild(span);
    box.appendChild(strong);
    container.appendChild(box);
  }

  function initEnquiryForms() {
    var cfg = window.tgaEnquiryConfig || {};
    var wraps = document.querySelectorAll('[data-tga-enquiry-wrap]');
    if (!wraps.length) return;

    wraps.forEach(function (wrap) {
      var form = wrap.querySelector('[data-tga-enquiry-form]');
      var confirmPanel = wrap.querySelector('[data-tga-enquiry-confirmation]');
      var errorEl = wrap.querySelector('[data-tga-enquiry-error]');
      var submitBtn = wrap.querySelector('[data-tga-submit-btn]');
      var submitText = wrap.querySelector('[data-tga-submit-text]');
      var resetBtn = wrap.querySelector('[data-tga-enquiry-reset]');
      var confirmTitle = wrap.querySelector('[data-tga-confirm-title]');
      var confirmCopy = wrap.querySelector('[data-tga-confirm-copy]');
      var confirmSummary = wrap.querySelector('[data-tga-confirm-summary]');

      if (!form || !submitBtn) return;

      var initialBtnLabel = submitText ? submitText.textContent : 'Submit Private Inquiry';

      function showError(msg) {
        if (!errorEl) return;
        errorEl.textContent = msg || cfg.errorMessage || 'Please review your enquiry details.';
        errorEl.style.display = '';
      }

      function clearError() {
        if (!errorEl) return;
        errorEl.textContent = '';
        errorEl.style.display = 'none';
      }

      form.addEventListener('submit', function (event) {
        event.preventDefault();
        if (submitBtn.disabled) return;
        clearError();

        if (!form.checkValidity()) {
          form.reportValidity();
          return;
        }

        submitBtn.disabled = true;
        form.setAttribute('aria-busy', 'true');
        if (submitText) submitText.textContent = 'Submitting...';

        var payload = new FormData(form);
        payload.append('action', 'tga_submit_enquiry');
        payload.append('nonce', cfg.nonce || '');

        fetch(cfg.ajaxUrl || '/wp-admin/admin-ajax.php', {
          method: 'POST',
          credentials: 'same-origin',
          body: payload,
        })
          .then(function (response) {
            return response
              .json()
              .catch(function () {
                return null;
              })
              .then(function (data) {
                return { ok: response.ok, body: data };
              });
          })
          .then(function (result) {
            if (!result.ok || !result.body || !result.body.success) {
              var msg =
                result.body && result.body.data && result.body.data.message
                  ? result.body.data.message
                  : cfg.errorMessage;
              showError(msg);
              return;
            }

            var enq = (result.body.data && result.body.data.enquiry) || {};
            var refCode = (result.body.data && result.body.data.reference) || '';

            if (confirmTitle) {
              var headingTpl = cfg.successHeading || 'Thank you, {name}.';
              var clientName = enq.full_name || 'dear guest';
              var parts = headingTpl.split('{name}');
              confirmTitle.textContent = '';
              confirmTitle.appendChild(document.createTextNode(parts[0]));
              var em = document.createElement('em');
              em.textContent = clientName;
              confirmTitle.appendChild(em);
              if (parts.length > 1) {
                confirmTitle.appendChild(document.createTextNode(parts.slice(1).join('{name}')));
              }
            }

            if (confirmCopy) {
              confirmCopy.textContent = cfg.successMessage || '';
            }

            if (confirmSummary) {
              confirmSummary.innerHTML = '';
              addSummaryItem(confirmSummary, 'Reference Dossier', refCode);
              addSummaryItem(confirmSummary, 'Celebration Type', enq.event_type);
              addSummaryItem(confirmSummary, 'Package Interest', enq.selected_package);
              addSummaryItem(confirmSummary, 'Preferred Aesthetic', enq.preferred_theme);
              if (cfg.customOptions) {
                addSummaryItem(
                  confirmSummary,
                  'Flower Palette',
                  getOptionLabel(enq.flower_color, cfg.customOptions.flowerColors)
                );
                addSummaryItem(
                  confirmSummary,
                  'Lighting Direction',
                  getOptionLabel(enq.lighting, cfg.customOptions.lighting)
                );
                addSummaryItem(
                  confirmSummary,
                  'Decor Focus',
                  getOptionLabel(enq.decor, cfg.customOptions.decor)
                );
              }
              addSummaryItem(confirmSummary, 'Target Date', enq.event_date);
              addSummaryItem(confirmSummary, 'Destination / Venue', enq.location);
            }

            form.style.display = 'none';
            if (confirmPanel) confirmPanel.style.display = '';
          })
          .catch(function () {
            showError('A network error prevented us from submitting your inquiry. Please try again.');
          })
          .finally(function () {
            submitBtn.disabled = false;
            form.removeAttribute('aria-busy');
            if (submitText) submitText.textContent = initialBtnLabel;
          });
      });

      if (resetBtn) {
        resetBtn.addEventListener('click', function () {
          form.reset();
          clearError();
          if (confirmPanel) confirmPanel.style.display = 'none';
          form.style.display = '';
        });
      }
    });
  }

  document.addEventListener('DOMContentLoaded', initEnquiryForms);
})();
