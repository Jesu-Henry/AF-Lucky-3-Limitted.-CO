<?php
require_once __DIR__ . '/../models/index.php';
$settings = SettingModel::get();
$pageTitle = $pageTitle ?? 'AF Lucky 3 Limited Co. | Shipping, Freight Forwarding & Logistics - Tema, Ghana';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?php echo htmlspecialchars($pageTitle); ?></title>
  <meta name="description" content="AF Lucky 3 Limited Co. is an established shipping, customs clearing, freight forwarding, and goods delivery company in Tema, Ghana.">
  <!-- Favicon -->
  <link rel="icon" type="image/svg+xml" href="assets/images/logo.svg">
  <!-- Stylesheet -->
  <link rel="stylesheet" href="assets/css/style.css">
  <!-- Font Awesome CDN -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
</head>
<body>

<!-- Pre-launch Status Indicator -->
<div class="prelaunch-bar">
  <div class="container prelaunch-bar-content">
    <div>
      <span class="pulse-dot"></span>
      <strong style="color: var(--accent-gold-light); margin-left: 0.35rem;">Preview:</strong>
      <span>AF Lucky 3 Limited Co. Corporate Web Platform &bull; Operations Hub: Tema, Ghana</span>
    </div>
    <div>
      <a href="admin.php" style="color: #FFFFFF; font-weight: 700; text-decoration: underline;">Staff Admin Portal</a>
    </div>
  </div>
</div>

<!-- Top Information Bar -->
<div class="top-bar">
  <div class="container top-bar-inner">
    <div>
      <i class="fa fa-map-marker-alt text-gold"></i> Tema Port Corridor, Ghana &nbsp;|&nbsp;
      <i class="fa fa-phone text-gold"></i> <span class="company-phone-val"><?php echo htmlspecialchars($settings['official_phone']); ?></span> &nbsp;|&nbsp;
      <i class="fa fa-envelope text-gold"></i> <span class="company-email-val"><?php echo htmlspecialchars($settings['official_email']); ?></span>
    </div>
    <div>
      <a href="javascript:void(0)" onclick="openStatusModal()" style="color: var(--accent-gold-light); font-weight: 700;">
        <i class="fa fa-search"></i> Check Request Status
      </a>
    </div>
  </div>
</div>
