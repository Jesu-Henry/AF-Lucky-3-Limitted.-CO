<?php
$currentPage = $currentPage ?? 'home';
?>
<!-- Navigation Header -->
<header class="site-header">
  <div class="container nav-container">
    <a href="<?php echo (basename($_SERVER['PHP_SELF'] ?? '') ? 'index.php' : 'index.html'); ?>" class="brand-logo">
      <img src="assets/images/logo.svg" alt="AF Lucky 3 Limited Co. Logo">
    </a>

    <ul class="nav-links">
      <li><a href="index.php" class="<?php echo $currentPage === 'home' ? 'active' : ''; ?>">Home</a></li>
      <li><a href="about.php" class="<?php echo $currentPage === 'about' ? 'active' : ''; ?>">About Us</a></li>
      <li><a href="services.php" class="<?php echo $currentPage === 'services' ? 'active' : ''; ?>">Services</a></li>
      <li><a href="process.php" class="<?php echo $currentPage === 'process' ? 'active' : ''; ?>">Our Process</a></li>
      <li><a href="contact.php" class="<?php echo $currentPage === 'contact' ? 'active' : ''; ?>">Contact Us</a></li>
    </ul>

    <div class="nav-actions">
      <a href="contact.php" class="btn btn-primary btn-sm">
        <i class="fa fa-envelope"></i> Contact Us
      </a>
    </div>

    <button type="button" class="mobile-toggle" id="mobileToggle" aria-label="Toggle navigation">
      <i class="fa fa-bars"></i>
    </button>
  </div>

  <!-- Mobile Drawer -->
  <div id="mobileNav" style="display: none; background: #FFFFFF; padding: 1rem 1.5rem; border-top: 1px solid #E2E8F0;">
    <ul style="list-style: none; display: flex; flex-direction: column; gap: 0.75rem; font-weight: 700;">
      <li><a href="index.php">Home</a></li>
      <li><a href="about.php">About Us</a></li>
      <li><a href="services.php">Services</a></li>
      <li><a href="process.php">Our Process</a></li>
      <li><a href="contact.php">Contact Us</a></li>
      <li style="padding-top: 0.5rem; display: flex; flex-direction: column; gap: 0.5rem;">
        <a href="contact.php" class="btn btn-primary" style="width: 100%; text-align: center;">Contact Us</a>
      </li>
    </ul>
  </div>
</header>
