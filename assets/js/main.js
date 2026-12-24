/**
 * AF Lucky 3 Limited Co. - Interactive UI Logic
 * Handles modals, navigation, dynamic settings injection, forms, and admin portal
 */

document.addEventListener('DOMContentLoaded', async function () {
  // 1. Sync live company settings into DOM placeholders
  try {
    const settings = await AFLucky3API.getSettings();
    if (settings) {
      document.querySelectorAll('.company-phone-val').forEach(el => {
        el.textContent = settings.official_phone;
      });
      document.querySelectorAll('.company-email-val').forEach(el => {
        el.textContent = settings.official_email;
      });
      document.querySelectorAll('.company-address-val').forEach(el => {
        el.textContent = settings.exact_office_address;
      });
      document.querySelectorAll('.company-hours-val').forEach(el => {
        el.textContent = settings.business_hours;
      });
      document.querySelectorAll('.hero-headline-val').forEach(el => {
        el.textContent = settings.hero_headline;
      });
      document.querySelectorAll('.hero-subtext-val').forEach(el => {
        el.textContent = settings.hero_subtext;
      });
    }
  } catch (err) {
    console.warn('Settings sync error:', err);
  }

  // 2. Mobile Menu Toggle
  const mobileToggle = document.getElementById('mobileToggle');
  const mobileNav = document.getElementById('mobileNav');
  if (mobileToggle && mobileNav) {
    mobileToggle.addEventListener('click', () => {
      const isVisible = mobileNav.style.display === 'block';
      mobileNav.style.display = isVisible ? 'none' : 'block';
    });
  }

  // 3. Modal Controls: Quote Modal
  const quoteModal = document.getElementById('quoteModal');
  const quoteServiceSelect = document.getElementById('modalServiceSelect');

  window.openQuoteModal = function (serviceName = '') {
    if (quoteModal) {
      if (serviceName && quoteServiceSelect) {
        quoteServiceSelect.value = serviceName;
      }
      quoteModal.classList.add('active');
    }
  };

  window.closeQuoteModal = function () {
    if (quoteModal) {
      quoteModal.classList.remove('active');
      const form = document.getElementById('quoteModalForm');
      const receipt = document.getElementById('quoteReceipt');
      if (form) form.style.display = 'block';
      if (receipt) receipt.style.display = 'none';
    }
  };

  // 4. Modal Controls: Status Lookup Modal
  const statusModal = document.getElementById('statusModal');

  window.openStatusModal = function () {
    if (statusModal) {
      statusModal.classList.add('active');
      const input = document.getElementById('statusSearchInput');
      if (input) input.focus();
    }
  };

  window.closeStatusModal = function () {
    if (statusModal) {
      statusModal.classList.remove('active');
      const res = document.getElementById('statusResult');
      if (res) res.style.display = 'none';
      const err = document.getElementById('statusError');
      if (err) err.style.display = 'none';
    }
  };

  // 5. Pre-launch Checklist Drawer Toggle
  window.toggleLaunchDrawer = function () {
    const drawer = document.getElementById('launchDrawer');
    if (drawer) {
      drawer.style.display = drawer.style.display === 'none' ? 'block' : 'none';
    }
  };

  // 6. Handle Quotation Form Submission (Modal + Full Page)
  const handleQuoteForm = async (formElement, receiptElement) => {
    formElement.addEventListener('submit', async function (e) {
      e.preventDefault();
      const submitBtn = formElement.querySelector('button[type="submit"]');
      const originalText = submitBtn ? submitBtn.innerHTML : '';
      if (submitBtn) {
        submitBtn.disabled = true;
        submitBtn.innerHTML = '<i class="fa fa-spinner fa-spin"></i> Submitting...';
      }

      const formData = new FormData(formElement);
      const payload = Object.fromEntries(formData.entries());

      try {
        const response = await AFLucky3API.submitQuote(payload);
        if (response && response.success) {
          formElement.style.display = 'none';
          if (receiptElement) {
            receiptElement.style.display = 'block';
            const refEl = receiptElement.querySelector('.ref-number-badge');
            if (refEl) refEl.textContent = response.quote.reference_no;
            const nameEl = receiptElement.querySelector('.ref-client-name');
            if (nameEl) nameEl.textContent = response.quote.full_name;
            const svcEl = receiptElement.querySelector('.ref-service-name');
            if (svcEl) svcEl.textContent = response.quote.service_type;
          }
          alert(`Quotation submitted successfully!\nReference: ${response.quote.reference_no}`);
        }
      } catch (err) {
        alert('Error submitting quotation: ' + (err.message || 'Please check all required fields.'));
      } finally {
        if (submitBtn) {
          submitBtn.disabled = false;
          submitBtn.innerHTML = originalText;
        }
      }
    });
  };

  const modalQuoteForm = document.getElementById('quoteModalForm');
  const modalReceipt = document.getElementById('quoteReceipt');
  if (modalQuoteForm) handleQuoteForm(modalQuoteForm, modalReceipt);

  const fullQuoteForm = document.getElementById('fullQuoteForm');
  const fullReceipt = document.getElementById('fullQuoteReceipt');
  if (fullQuoteForm) handleQuoteForm(fullQuoteForm, fullReceipt);

  // 7. Handle Customer Enquiry Form Submission
  const contactForm = document.getElementById('contactForm');
  const contactReceipt = document.getElementById('contactReceipt');
  if (contactForm) {
    contactForm.addEventListener('submit', async function (e) {
      e.preventDefault();
      const submitBtn = contactForm.querySelector('button[type="submit"]');
      const errorBox = document.getElementById('contactFormError');
      const originalText = submitBtn ? submitBtn.innerHTML : '';
      if (errorBox) {
        errorBox.textContent = '';
        errorBox.style.display = 'none';
      }
      if (submitBtn) {
        submitBtn.disabled = true;
        submitBtn.innerHTML = '<i class="fa fa-spinner fa-spin"></i> Sending...';
      }

      try {
        const response = await fetch(contactForm.action, {
          method: 'POST',
          body: new FormData(contactForm),
          headers: { Accept: 'application/json' }
        });
        const result = await response.json();
        if (!response.ok) {
          const errors = Array.isArray(result.errors) ? result.errors.map(error => error.message).join(' ') : '';
          throw new Error(errors || 'The enquiry could not be sent. Please try again.');
        }

        contactForm.style.display = 'none';
        if (contactReceipt) {
          contactReceipt.style.display = 'block';
          const subEl = contactReceipt.querySelector('.ref-subject');
          const subject = new FormData(contactForm).get('subject');
          if (subEl) subEl.textContent = subject ? `"${subject}"` : 'your enquiry';
        }
      } catch (err) {
        if (errorBox) {
          errorBox.textContent = err.message || 'The enquiry could not be sent. Please try again.';
          errorBox.style.display = 'block';
        } else {
          alert('Error submitting enquiry: ' + (err.message || 'Please try again.'));
        }
      } finally {
        if (submitBtn) {
          submitBtn.disabled = false;
          submitBtn.innerHTML = originalText;
        }
      }
    });
  }

  // 8. Handle Reference Status Lookup Form
  const statusSearchForm = document.getElementById('statusSearchForm');
  if (statusSearchForm) {
    statusSearchForm.addEventListener('submit', async function (e) {
      e.preventDefault();
      const input = document.getElementById('statusSearchInput');
      const resultBox = document.getElementById('statusResult');
      const errorBox = document.getElementById('statusError');
      if (!input || !input.value.trim()) return;

      const code = input.value.trim().toUpperCase();
      if (errorBox) errorBox.style.display = 'none';
      if (resultBox) resultBox.style.display = 'none';

      try {
        let item = null;
        let isQuote = true;

        if (code.startsWith('AFL-ENQ')) {
          item = await AFLucky3API.lookupEnquiry(code);
          isQuote = false;
        } else {
          try {
            item = await AFLucky3API.lookupQuote(code);
          } catch {
            item = await AFLucky3API.lookupEnquiry(code);
            isQuote = false;
          }
        }

        if (item && resultBox) {
          resultBox.style.display = 'block';
          resultBox.querySelector('.status-ref-no').textContent = item.reference_no;
          resultBox.querySelector('.status-badge').textContent = item.status;
          resultBox.querySelector('.status-client').textContent = item.full_name;
          resultBox.querySelector('.status-service').textContent = isQuote ? item.service_type : item.subject;
          resultBox.querySelector('.status-date').textContent = new Date(item.created_at).toLocaleDateString();

          const costRow = resultBox.querySelector('.status-cost-row');
          if (costRow) {
            if (isQuote && (item.status === 'Quoted' || item.status === 'Completed') && item.estimated_cost) {
              costRow.style.display = 'flex';
              costRow.querySelector('.status-cost').textContent = `${item.currency || 'GHS'} ${item.estimated_cost}`;
            } else {
              costRow.style.display = 'none';
            }
          }
        }
      } catch (err) {
        if (errorBox) {
          errorBox.style.display = 'block';
          errorBox.textContent = err.message || 'No record found with that reference number.';
        }
      }
    });
  }
});
