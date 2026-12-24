<?php
require_once __DIR__ . '/../models/index.php';
$settings = SettingModel::get();
?>
<!-- Footer -->
<footer class="site-footer">
  <div class="footer-top">
    <div class="container footer-cta">
      <div>
        <span class="badge-gold" style="margin-bottom: 0.5rem;">Tema Port Logistics</span>
        <h3>Ready to Coordinate Your Shipping, Clearance, or Delivery?</h3>
        <p>Get computerized duty assessments and driver dispatch from our operational desk in Tema, Ghana.</p>
      </div>
      <div style="display: flex; gap: 0.75rem; flex-wrap: wrap;">
        <a href="contact.php" class="btn btn-primary">
          <i class="fa fa-envelope"></i> Contact Us
        </a>
      </div>
    </div>
  </div>

  <div class="container footer-main">
    <div class="footer-grid">
      <div class="footer-col">
        <div style="margin-bottom: 1.25rem;">
          <img src="assets/images/logo.svg" alt="AF Lucky 3 Logo" style="filter: brightness(0) invert(1); height: 42px;">
        </div>
        <p>
          AF Lucky 3 Limited Co. is an established shipping and logistics enterprise in Tema, Ghana. We coordinate the movement of goods through ports and shipping lines, manage customs clearance and computerized duty calculations, and arrange dependable nationwide deliveries through experienced commercial drivers.
        </p>
      </div>

      <div class="footer-col">
        <h4>Navigation</h4>
        <ul class="footer-links">
          <li><a href="index.php">Home</a></li>
          <li><a href="about.php">About Us</a></li>
          <li><a href="services.php">Logistics Services</a></li>
          <li><a href="process.php">5-Stage Process</a></li>
          <li><a href="contact.php">Contact Office</a></li>
        </ul>
      </div>

      <div class="footer-col">
        <h4>Core Services</h4>
        <ul class="footer-links">
          <li><a href="services.php">Shipping Services</a></li>
          <li><a href="services.php">Freight Forwarding</a></li>
          <li><a href="services.php">Clearing and Forwarding</a></li>
          <li><a href="services.php">Logistics Services</a></li>
          <li><a href="services.php">Goods Delivery</a></li>
        </ul>
      </div>

      <div class="footer-col">
        <h4>Operational Base</h4>
        <ul class="footer-contact-list">
          <li>
            <i class="fa fa-map-marker-alt"></i>
            <span class="company-address-val"><?php echo htmlspecialchars($settings['exact_office_address']); ?></span>
          </li>
          <li>
            <i class="fa fa-phone"></i>
            <span class="company-phone-val"><?php echo htmlspecialchars($settings['official_phone']); ?></span>
          </li>
          <li>
            <i class="fa fa-envelope"></i>
            <span class="company-email-val"><?php echo htmlspecialchars($settings['official_email']); ?></span>
          </li>
          <li>
            <i class="fa fa-clock"></i>
            <span class="company-hours-val"><?php echo htmlspecialchars($settings['business_hours']); ?></span>
          </li>
        </ul>
      </div>
    </div>
  </div>

  <div class="footer-bottom">
    <div class="container footer-bottom-inner">
      <div>
        &copy; <?php echo date('Y'); ?> AF Lucky 3 Limited Co. All rights reserved. Tema, Ghana.
      </div>
      <div>
        <a href="admin.php" style="color: #94A3B8; font-weight: 700;">
          <i class="fa fa-shield-alt text-gold"></i> Staff Portal
        </a>
      </div>
    </div>
  </div>
</footer>

<?php include __DIR__ . '/modals.php'; ?>

<!-- Scripts -->
<script src="assets/js/api.js"></script>
<script src="assets/js/main.js"></script>
</body>
</html>
