<?php
$pageTitle = 'AF Lucky 3 Limited Co. | Shipping, Freight Forwarding & Logistics - Tema, Ghana';
$currentPage = 'home';
include __DIR__ . '/includes/header.php';
include __DIR__ . '/includes/navbar.php';
?>

<!-- Hero Section -->
<section class="hero-section">
  <div class="hero-backdrop"></div>
  <div class="hero-overlay"></div>

  <div class="container hero-grid">
    <div class="hero-content">
      <span class="badge-gold">
        <i class="fa fa-anchor"></i> Maritime & Logistics Hub &bull; Tema, Ghana
      </span>

      <h1>
        Moving Goods. <br>
        <span>Connecting Businesses.</span> <br>
        Delivering Solutions.
      </h1>

      <p class="hero-lead">
        <strong>AF Lucky 3 Limited Co.</strong> is a logistics company providing specialized services in shipping, freight forwarding, customs clearing and forwarding, and reliable goods delivery to customers across Ghana.
      </p>

      <div class="hero-ctas">
        <a href="contact.php" class="btn btn-primary">
          <i class="fa fa-envelope"></i> Contact Us
        </a>
        <a href="services.php" class="btn btn-outline-white">
          Explore Our Services <i class="fa fa-arrow-right"></i>
        </a>
      </div>

      <div class="hero-stats">
        <div class="stat-item">
          <h4>Tema Port</h4>
          <p>Ghana Maritime Hub</p>
        </div>
        <div class="stat-item">
          <h4>100%</h4>
          <p>Computerized Records</p>
        </div>
        <div class="stat-item">
          <h4>Dedicated</h4>
          <p>Driver Delivery Network</p>
        </div>
      </div>
    </div>

    <!-- Right Column: Quick Action Card -->
    <div class="hero-card">
      <div class="hero-card-header">
        <span class="badge-navy" style="margin-bottom: 0.4rem;">Operations Desk</span>
        <h3>Direct Logistics Assistance</h3>
        <p style="font-size: 0.85rem; color: var(--text-muted); margin: 0;">
          Need cargo cleared from Tema Port or delivered safely across Ghana?
        </p>
      </div>

      <div class="feature-pill-list">
        <div class="feature-pill">
          <i class="fa fa-calculator"></i>
          <div>
            <strong>Computerized Duty & Port Expenses</strong>
            <div style="color: var(--text-muted);">Accurate tariff and statutory fee computation before cargo release.</div>
          </div>
        </div>

        <div class="feature-pill">
          <i class="fa fa-truck-moving"></i>
          <div>
            <strong>Supervised Driver Goods Delivery</strong>
            <div style="color: var(--text-muted);">Coordinated road haulage from Tema Port directly to customer premises.</div>
          </div>
        </div>

        <div class="feature-pill">
          <i class="fa fa-shield-alt"></i>
          <div>
            <strong>Official Status Lookup</strong>
            <div style="color: var(--text-muted);">Check verified quotation and enquiry review progress with a reference code.</div>
          </div>
        </div>
      </div>

      <div style="display: flex; flex-direction: column; gap: 0.65rem;">
        <a href="contact.php" class="btn btn-primary" style="width: 100%; text-align: center;">
          <i class="fa fa-envelope"></i> Contact Us for Clearance
        </a>
        <button type="button" onclick="openStatusModal()" class="btn btn-secondary" style="width: 100%;">
          <i class="fa fa-search"></i> Check Existing Request Status
        </button>
      </div>
    </div>
  </div>
</section>

<!-- Section: Company Overview -->
<section class="section">
  <div class="container grid-2" style="align-items: center;">
    <div>
      <div style="position: relative; border-radius: var(--radius-xl); overflow: hidden; box-shadow: var(--shadow-lg);">
        <img src="https://images.unsplash.com/photo-1549465220-1a8b9238cd48?auto=format&fit=crop&w=1000&q=80" alt="Tema Port Operations">
        <div style="position: absolute; bottom: 0; left: 0; right: 0; padding: 1.5rem; background: linear-gradient(0deg, rgba(10,25,47,0.9) 0%, transparent 100%); color: #FFFFFF;">
          <span class="badge-gold" style="margin-bottom: 0.4rem;">Tema, Ghana Base</span>
          <h4 style="color: #FFFFFF; font-size: 1.25rem;">Coordinating Cargo at Ghana's Premier Maritime Gateway</h4>
        </div>
      </div>
    </div>

    <div>
      <span class="badge-gold">About AF Lucky 3 Limited Co.</span>
      <h2 style="font-size: 2.25rem; margin: 0.65rem 0 1rem;">
        Reliable Shipping, Clearing, & Cargo Delivery in Ghana
      </h2>
      <p style="color: var(--text-muted); margin-bottom: 1.25rem; font-size: 0.95rem;">
        <strong>AF Lucky 3 Limited Co.</strong> is a shipping and logistics company operating from the port city of <strong>Tema, Ghana</strong>. We coordinate the movement of goods from shipping lines and seaports to their final commercial, industrial, or retail destinations.
      </p>

      <div style="display: flex; flex-direction: column; gap: 0.85rem; margin-bottom: 1.5rem; font-size: 0.9rem;">
        <div style="display: flex; gap: 0.75rem;">
          <i class="fa fa-check-circle text-gold" style="font-size: 1.1rem; margin-top: 0.2rem;"></i>
          <div>
            <strong>Port & Shipping Line Coordination:</strong> Liaising with vessel agents and terminal operators to ensure swift cargo discharge.
          </div>
        </div>
        <div style="display: flex; gap: 0.75rem;">
          <i class="fa fa-check-circle text-gold" style="font-size: 1.1rem; margin-top: 0.2rem;"></i>
          <div>
            <strong>Computer-Based Systems:</strong> Managing customs documentation, recording goods information, and calculating accurate port duties and expenses.
          </div>
        </div>
        <div style="display: flex; gap: 0.75rem;">
          <i class="fa fa-check-circle text-gold" style="font-size: 1.1rem; margin-top: 0.2rem;"></i>
          <div>
            <strong>Dedicated Driver Delivery Network:</strong> Working directly with experienced truck drivers to transport goods safely from port gates to final customer locations.
          </div>
        </div>
      </div>

      <div style="display: flex; gap: 1rem; align-items: center;">
        <a href="about.php" class="btn btn-navy">
          Learn More About Us <i class="fa fa-arrow-right"></i>
        </a>
        <a href="process.php" style="font-weight: 700; color: var(--accent-gold); font-size: 0.9rem;">
          See How We Work &rarr;
        </a>
      </div>
    </div>
  </div>
</section>

<!-- Section: Core Services -->
<section class="section section-bg-slate">
  <div class="container">
    <div class="section-title">
      <span class="badge-navy">Core Capabilities</span>
      <h2>Our Shipping & Logistics Services</h2>
      <p>Comprehensive logistics coordination from port arrival to doorstep delivery.</p>
    </div>

    <div class="grid-3">
      <!-- Service 1 -->
      <div class="card-service">
        <div class="card-service-img">
          <img src="https://images.unsplash.com/photo-1518709268805-4e9042af9f23?auto=format&fit=crop&w=800&q=80" alt="Shipping Services">
          <span class="badge">Maritime Coordination</span>
        </div>
        <div class="card-service-body">
          <h3>Shipping Services</h3>
          <p>Helping coordinate the movement of goods through shipping lines and ports with precision vessel monitoring and terminal operations.</p>
          <div class="card-service-footer">
            <a href="contact.php" class="service-link">
              Contact Us <i class="fa fa-arrow-right"></i>
            </a>
            <a href="services.php" style="font-size: 0.8rem; color: var(--text-muted); font-weight: 600;">Details</a>
          </div>
        </div>
      </div>

      <!-- Service 2 -->
      <div class="card-service">
        <div class="card-service-img">
          <img src="https://images.unsplash.com/photo-1586528116311-ad8dd3c8310d?auto=format&fit=crop&w=800&q=80" alt="Clearing and Forwarding">
          <span class="badge">Tema Port Clearance</span>
        </div>
        <div class="card-service-body">
          <h3>Clearing and Forwarding</h3>
          <p>Assisting with all required administrative and physical processes involved in clearing goods smoothly from port terminals and customs authorities.</p>
          <div class="card-service-footer">
            <a href="contact.php" class="service-link">
              Contact Us <i class="fa fa-arrow-right"></i>
            </a>
            <a href="services.php" style="font-size: 0.8rem; color: var(--text-muted); font-weight: 600;">Details</a>
          </div>
        </div>
      </div>

      <!-- Service 3 -->
      <div class="card-service">
        <div class="card-service-img">
          <img src="https://images.unsplash.com/photo-1549465220-1a8b9238cd48?auto=format&fit=crop&w=800&q=80" alt="Freight Forwarding">
          <span class="badge">Freight Transport</span>
        </div>
        <div class="card-service-body">
          <h3>Freight Forwarding</h3>
          <p>Supporting the secure transportation and multimodal movement of commercial goods across local and regional transport routes.</p>
          <div class="card-service-footer">
            <a href="contact.php" class="service-link">
              Contact Us <i class="fa fa-arrow-right"></i>
            </a>
            <a href="services.php" style="font-size: 0.8rem; color: var(--text-muted); font-weight: 600;">Details</a>
          </div>
        </div>
      </div>

      <!-- Service 4 -->
      <div class="card-service">
        <div class="card-service-img">
          <img src="https://images.unsplash.com/photo-1601584115197-04ecc0da31d7?auto=format&fit=crop&w=800&q=80" alt="Goods Delivery">
          <span class="badge">Nationwide Drivers</span>
        </div>
        <div class="card-service-body">
          <h3>Goods Delivery</h3>
          <p>Arranging the safe transportation and delivery of goods to customers through experienced, vetted commercial truck drivers.</p>
          <div class="card-service-footer">
            <a href="contact.php" class="service-link">
              Contact Us <i class="fa fa-arrow-right"></i>
            </a>
            <a href="services.php" style="font-size: 0.8rem; color: var(--text-muted); font-weight: 600;">Details</a>
          </div>
        </div>
      </div>

      <!-- Service 5 -->
      <div class="card-service">
        <div class="card-service-img">
          <img src="https://images.unsplash.com/photo-1587293852726-70cdb56c2866?auto=format&fit=crop&w=800&q=80" alt="Logistics Services">
          <span class="badge">Computerized Systems</span>
        </div>
        <div class="card-service-body">
          <h3>Logistics Services</h3>
          <p>Coordinating the movement, handling, and recording of goods using computer-based systems to calculate duties and port expenses.</p>
          <div class="card-service-footer">
            <a href="contact.php" class="service-link">
              Contact Us <i class="fa fa-arrow-right"></i>
            </a>
            <a href="services.php" style="font-size: 0.8rem; color: var(--text-muted); font-weight: 600;">Details</a>
          </div>
        </div>
      </div>

      <!-- Card 6: Custom Cargo Consultation -->
      <div style="background: linear-gradient(135deg, var(--primary-navy) 0%, var(--navy-medium) 100%); border-radius: var(--radius-lg); padding: 2rem; color: #FFFFFF; display: flex; flex-direction: column; justify-content: space-between;">
        <div>
          <span class="badge-gold" style="margin-bottom: 0.85rem;">Tema Desk</span>
          <h3 style="color: #FFFFFF; font-size: 1.45rem; margin-bottom: 0.75rem;">Custom Cargo Requirements?</h3>
          <p style="color: #CBD5E1; font-size: 0.9rem; line-height: 1.6;">
            Whether importing containerized goods, breakbulk, or scheduling continuous road transport, our Tema team is ready to assist.
          </p>
        </div>
        <div style="display: flex; flex-direction: column; gap: 0.65rem; margin-top: 1.5rem;">
          <a href="contact.php" class="btn btn-primary" style="width: 100%; text-align: center;">
            <i class="fa fa-envelope"></i> Contact Us
          </a>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Section: 5-Step Process -->
<section class="section">
  <div class="container">
    <div class="section-title">
      <span class="badge-gold">Operational Flow</span>
      <h2>How Our Logistics Process Works</h2>
      <p>A transparent 5-stage workflow from port arrival to customer delivery handover.</p>
    </div>

    <div class="process-flow">
      <div class="process-card">
        <div>
          <div class="process-header">
            <span class="step-num">01</span>
            <div class="step-icon"><i class="fa fa-ship"></i></div>
          </div>
          <h4>Port Arrival</h4>
          <p>Goods arrive through the port or shipping line at Tema Harbour.</p>
        </div>
        <div class="process-footer">
          <span>Stage 1</span>
          <span>&rarr;</span>
        </div>
      </div>

      <div class="process-card">
        <div>
          <div class="process-header">
            <span class="step-num">02</span>
            <div class="step-icon"><i class="fa fa-calculator"></i></div>
          </div>
          <h4>Office Documentation</h4>
          <p>Documentation handled, duty and port expenses calculated using computer systems.</p>
        </div>
        <div class="process-footer">
          <span>Stage 2</span>
          <span>&rarr;</span>
        </div>
      </div>

      <div class="process-card">
        <div>
          <div class="process-header">
            <span class="step-num">03</span>
            <div class="step-icon"><i class="fa fa-file-check"></i></div>
          </div>
          <h4>Port Clearance</h4>
          <p>Clearing and forwarding activities coordinated with customs and terminal operators.</p>
        </div>
        <div class="process-footer">
          <span>Stage 3</span>
          <span>&rarr;</span>
        </div>
      </div>

      <div class="process-card">
        <div>
          <div class="process-header">
            <span class="step-num">04</span>
            <div class="step-icon"><i class="fa fa-truck"></i></div>
          </div>
          <h4>Driver Transport</h4>
          <p>Experienced commercial drivers load and transport the cargo safely on the road.</p>
        </div>
        <div class="process-footer">
          <span>Stage 4</span>
          <span>&rarr;</span>
        </div>
      </div>

      <div class="process-card">
        <div>
          <div class="process-header">
            <span class="step-num">05</span>
            <div class="step-icon"><i class="fa fa-box-check"></i></div>
          </div>
          <h4>Customer Delivery</h4>
          <p>Goods are delivered safely to customer premises with delivery sign-off.</p>
        </div>
        <div class="process-footer">
          <span>Stage 5</span>
          <span><i class="fa fa-check text-gold"></i></span>
        </div>
      </div>
    </div>

    <div style="text-align: center; margin-top: 2.5rem;">
      <a href="process.php" style="font-weight: 700; color: var(--primary-navy); font-size: 0.95rem;">
        Explore the Full 5-Step Process & Customs Details &rarr;
      </a>
    </div>
  </div>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>
