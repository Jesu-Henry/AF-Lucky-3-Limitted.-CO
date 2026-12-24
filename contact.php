<?php
$pageTitle = 'Contact Us | AF Lucky 3 Limited Co. - Tema, Ghana';
$currentPage = 'contact';
include __DIR__ . '/includes/header.php';
include __DIR__ . '/includes/navbar.php';
?>

<!-- Page Header -->
<section class="page-header">
  <div class="page-header-bg" style="background-image: url('https://images.unsplash.com/photo-1578575437130-527eed3abbec?auto=format&fit=crop&w=1600&q=80');"></div>
  <div class="container page-header-content">
    <span class="badge-gold">Operational Base in Tema</span>
    <h1>Contact AF Lucky 3 Limited Co.</h1>
    <p>
      Reach our Tema operations desk for shipping coordination, customs clearance assessments, freight transit, or goods delivery inquiries.
    </p>
  </div>
</section>

<!-- Contact Form & Info Grid -->
<section class="section">
  <div class="container grid-2" style="align-items: flex-start;">
    <!-- Left Column: Details -->
    <div>
      <span class="badge-navy">Direct Operational Liaison</span>
      <h2 style="font-size: 2.1rem; margin: 0.5rem 0 1rem;">Visit or Reach Our Desk</h2>
      <p style="color: var(--text-muted); font-size: 0.95rem; line-height: 1.6; margin-bottom: 2rem;">
        Our office and operational coordination team is located directly in the port city of <strong>Tema, Ghana</strong>, providing direct proximity to vessel berths, customs inspection yards, and container terminals.
      </p>

      <div style="display: flex; flex-direction: column; gap: 1.25rem;">
        <div style="background: #FFFFFF; border: 1px solid #E2E8F0; padding: 1.25rem; border-radius: var(--radius-lg); display: flex; gap: 1rem; align-items: flex-start;">
          <div style="width: 44px; height: 44px; border-radius: 10px; background: #EBF3FF; color: var(--primary-navy); display: flex; align-items: center; justify-content: center; font-size: 1.2rem; flex-shrink: 0;">
            <i class="fa fa-map-marker-alt text-gold"></i>
          </div>
          <div>
            <strong style="color: var(--primary-navy); font-size: 0.95rem;">Company Location</strong>
            <div class="company-address-val" style="color: var(--text-muted); font-size: 0.85rem; margin-top: 0.2rem;">
              <?php echo htmlspecialchars($settings['exact_office_address']); ?>
            </div>
            <span class="badge-gold" style="margin-top: 0.5rem; font-size: 0.7rem;">Tema Port Logistics Zone</span>
          </div>
        </div>

        <div style="background: #FFFFFF; border: 1px solid #E2E8F0; padding: 1.25rem; border-radius: var(--radius-lg); display: flex; gap: 1rem; align-items: flex-start;">
          <div style="width: 44px; height: 44px; border-radius: 10px; background: #EBF3FF; color: var(--primary-navy); display: flex; align-items: center; justify-content: center; font-size: 1.2rem; flex-shrink: 0;">
            <i class="fa fa-phone text-gold"></i>
          </div>
          <div>
            <strong style="color: var(--primary-navy); font-size: 0.95rem;">Official Telephone</strong>
            <div class="company-phone-val" style="color: var(--text-muted); font-size: 0.85rem; margin-top: 0.2rem; font-family: monospace;">
              <?php echo htmlspecialchars($settings['official_phone']); ?>
            </div>
            <small style="color: var(--text-light); font-size: 0.75rem;">Direct phone line for operations & cargo dispatch</small>
          </div>
        </div>

        <div style="background: #FFFFFF; border: 1px solid #E2E8F0; padding: 1.25rem; border-radius: var(--radius-lg); display: flex; gap: 1rem; align-items: flex-start;">
          <div style="width: 44px; height: 44px; border-radius: 10px; background: #EBF3FF; color: var(--primary-navy); display: flex; align-items: center; justify-content: center; font-size: 1.2rem; flex-shrink: 0;">
            <i class="fa fa-envelope text-gold"></i>
          </div>
          <div>
            <strong style="color: var(--primary-navy); font-size: 0.95rem;">Official Email</strong>
            <div class="company-email-val" style="color: var(--text-muted); font-size: 0.85rem; margin-top: 0.2rem; font-family: monospace;">
              <?php echo htmlspecialchars($settings['official_email']); ?>
            </div>
            <small style="color: var(--text-light); font-size: 0.75rem;">Send manifests, B/L copies, and commercial requests</small>
          </div>
        </div>

        <div style="background: #FFFFFF; border: 1px solid #E2E8F0; padding: 1.25rem; border-radius: var(--radius-lg); display: flex; gap: 1rem; align-items: flex-start;">
          <div style="width: 44px; height: 44px; border-radius: 10px; background: #EBF3FF; color: var(--primary-navy); display: flex; align-items: center; justify-content: center; font-size: 1.2rem; flex-shrink: 0;">
            <i class="fa fa-clock text-gold"></i>
          </div>
          <div>
            <strong style="color: var(--primary-navy); font-size: 0.95rem;">Business Hours</strong>
            <div class="company-hours-val" style="color: var(--text-muted); font-size: 0.85rem; margin-top: 0.2rem;">
              <?php echo htmlspecialchars($settings['business_hours']); ?>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Right Column: Form -->
    <div class="form-card">
      <h3 style="font-size: 1.5rem; margin-bottom: 0.35rem;">Send a Customer Enquiry</h3>
      <p style="color: var(--text-muted); font-size: 0.88rem; margin-bottom: 1.5rem;">
        Complete this form to submit questions about your cargo, duty estimations, or delivery timelines.
      </p>

      <form id="contactForm" action="https://formspree.io/f/mgoqrdal"
        method="POST"
        class="contact-form reveal reveal-delay-2">
        <div class="form-row">
          <div class="form-group">
            <label>Full Name *</label>
            <input type="text" name="full_name" class="form-control" placeholder="e.g. Samuel Osei" required>
          </div>
          <div class="form-group">
            <label>Phone Number *</label>
            <input type="tel" name="phone" class="form-control" placeholder="+233 24 000 0000" required>
          </div>
        </div>

        <div class="form-group">
          <label>Email Address *</label>
          <input type="email" name="email" class="form-control" placeholder="client@example.com" required>
        </div>

        <div class="form-group">
          <label>Subject *</label>
          <input type="text" name="subject" class="form-control" placeholder="e.g. Port Clearance & Duty Calculation for 40ft Container" required>
        </div>

        <div class="form-group">
          <label>Message *</label>
          <textarea name="message" class="form-control" rows="4" placeholder="Detail your cargo, questions, or logistics requirements..." required></textarea>
        </div>

        <div id="contactFormError" role="alert" style="display: none; color: #991B1B; background: #FEF2F2; padding: 0.85rem; border-radius: 8px; margin-bottom: 1rem;"></div>

        <button type="submit" class="btn btn-primary" style="width: 100%;">
          <i class="fa fa-paper-plane"></i> Submit Customer Enquiry
        </button>
      </form>

      <div id="contactReceipt" role="status" aria-live="polite" style="display: none; text-align: center; padding: 2rem 0;">
        <i class="fa fa-check-circle" style="font-size: 3.5rem; color: #10B981; margin-bottom: 1rem;"></i>
        <h4 style="font-size: 1.4rem;">Enquiry Submitted!</h4>
        <p style="color: var(--text-muted); font-size: 0.9rem; margin-bottom: 1rem;">
          Your message regarding <strong class="ref-subject"></strong> has been sent. Our team will be in touch.
        </p>
        <button type="button" class="btn btn-navy" onclick="location.reload()">Send Another</button>
      </div>
    </div>
  </div>
</section>

<!-- Map Section: Tema Port -->
<section class="section section-bg-slate" style="padding-top: 0;">
  <div class="container">
    <div style="background: #FFFFFF; border-radius: var(--radius-xl); padding: 1.5rem; border: 1px solid #E2E8F0; box-shadow: var(--shadow-sm);">
      <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1rem; flex-wrap: wrap; gap: 0.5rem;">
        <div>
          <span class="badge-gold">Geographic Location</span>
          <h3 style="font-size: 1.35rem; margin-top: 0.25rem;">Tema Harbour Maritime Logistics Zone &bull; Tema, Ghana</h3>
        </div>
        <div style="font-size: 0.8rem; color: var(--text-muted);">
          Coordinates: 5.6698&deg; N, 0.0166&deg; W (Tema Port)
        </div>
      </div>

      <div style="width: 100%; height: 350px; border-radius: var(--radius-lg); overflow: hidden; border: 1px solid #E2E8F0;">
        <iframe
          title="AF Lucky 3 Limited Co. Tema Map"
          width="100%"
          height="100%"
          frameborder="0"
          scrolling="no"
          src="https://www.openstreetmap.org/export/embed.html?bbox=-0.0400%2C5.6200%2C0.0300%2C5.6900&amp;layer=mapnik&amp;marker=5.6550%2C-0.0050"
          style="border: 0;"
        ></iframe>
      </div>
    </div>
  </div>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>
