<?php
require_once __DIR__ . '/config.php';

if (!isset($base_path)) {
    $base_path = file_exists('includes/header.php') ? './' : '../';
}

if (!isset($page_title)) {
    $page_title = 'Ashwini Logistics Solutions | Reliability, Delivered.';
}

if (!isset($page_description)) {
    $page_description = 'Move your business forward with Ashwini Logistics Solutions. 500+ owned vehicles, 18+ branches across India, 3+ decades of experience and global warehousing.';
}

if (!isset($current_page)) {
    $current_page = 'home';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="theme-color" content="#102a38">
<title><?php echo htmlspecialchars($page_title, ENT_QUOTES, 'UTF-8'); ?></title>
<meta name="description" content="<?php echo htmlspecialchars($page_description, ENT_QUOTES, 'UTF-8'); ?>">
<link rel="icon" href="<?php echo $base_path; ?>assets/images/favicon.svg" type="image/svg+xml">
<link rel="stylesheet" href="<?php echo $base_path; ?>assets/css/fonts.css?v=20261204b">
<link rel="stylesheet" href="<?php echo $base_path; ?>assets/css/style.css?v=20261204b">
<link rel="stylesheet" href="<?php echo $base_path; ?>assets/css/pages.css?v=20261204b">
<link rel="stylesheet" href="<?php echo $base_path; ?>assets/css/solutions.css?v=20261204b">
<link rel="stylesheet" href="<?php echo $base_path; ?>assets/css/animations.css?v=20261204b">
<?php if (!empty($extra_css)): ?>
<?php echo $extra_css; ?>
<?php endif; ?>
<script src="<?php echo $base_path; ?>assets/js/vendor/gsap.min.js?v=20261204b" defer></script>
<script src="<?php echo $base_path; ?>assets/js/vendor/ScrollTrigger.min.js?v=20261204b" defer></script>
<script src="<?php echo $base_path; ?>assets/js/vendor/Flip.min.js?v=20261204b" defer></script>
<script src="<?php echo $base_path; ?>assets/js/vendor/lenis.min.js?v=20261204b" defer></script>
<script src="<?php echo $base_path; ?>assets/js/script.js?v=20261204b" defer></script>
<?php if (!empty($extra_js)): ?>
<?php echo $extra_js; ?>
<?php endif; ?>
</head>
<body class="<?php echo ($current_page === 'home') ? 'is-home-page' : ''; ?>">
<?php if ($current_page === 'home'): ?>
<div class="als-loader" id="als-loader" aria-hidden="true">
  <div class="als-loader-inner">
    <div class="als-loader-welcome">WELCOME TO</div>
    <svg class="als-loader-logo" viewBox="30 4 166 58" width="270" height="94" xmlns="http://www.w3.org/2000/svg" role="img" aria-label="ALS Logo">
      <path d="M36.32 58.76 L66.9 7.34 L46.91 58.76 Z" fill="#ffffff"/>
      <path d="M66.99 52.22 L70.24 52.22 L70.24 58.75 L66.99 58.75 Z" fill="#f36c3c"/>
      <path d="M67.19 43.84 L70.04 43.84 L70.04 49.17 L67.19 49.17 Z" fill="#f36c3c"/>
      <path d="M67.78 36.14 L69.44 36.14 L69.44 40.52 L67.78 40.52 Z" fill="#f36c3c"/>
      <path d="M67.98 28 L69.25 28 L69.25 32.31 L67.98 32.31 Z" fill="#f36c3c"/>
      <path d="M68.18 21.36 L69.05 21.36 L69.05 24.64 L68.18 24.64 Z" fill="#f36c3c"/>
      <path d="M68.22 9.35 L69.01 9.35 L69.01 10.81 L68.22 10.81 Z" fill="#f36c3c"/>
      <path d="M68.22 17.26 L69.01 17.26 L69.01 18.72 L68.22 18.72 Z" fill="#f36c3c"/>
      <path d="M68.22 13.31 L69.01 13.31 L69.01 14.77 L68.22 14.77 Z" fill="#f36c3c"/>
      <path d="M110.97 7.34 L118.93 7.34 L118.94 50.75 L142.78 50.75 L142.78 58.67 L110.97 58.67 Z" fill="#ffffff"/>
      <path d="M153.55 50.81 L158.4 44.52 C162.79 48.67 167.18 51.03 172.89 51.03 C177.87 51.03 181.02 48.53 181.02 44.74 L181.02 44.6 C181.02 41.02 179.18 39.09 170.66 36.95 C160.89 34.38 155.39 31.23 155.39 22.01 L155.39 21.87 C155.39 13.29 161.94 7.36 171.06 7.36 C177.75 7.36 183.05 9.58 187.71 13.65 L183.38 20.3 C179.25 16.94 175.12 15.15 170.93 15.15 C166.21 15.15 163.46 17.8 163.46 21.08 L163.46 21.22 C163.46 25.08 165.56 26.8 174.34 29.09 C184.04 31.66 189.09 35.45 189.09 43.75 L189.09 43.89 C189.09 53.26 182.34 58.83 172.7 58.83 C165.69 58.83 159.07 56.18 153.56 50.82" fill="#ffffff"/>
      <path d="M100.78 58.76 L70.2 7.34 L90.2 58.76 Z" fill="#ffffff"/>
    </svg>
    <div class="als-loader-company">ASHWINI LOGISTICS SOLUTIONS PVT.LTD</div>
    <div class="als-loader-progress-wrap"><div class="als-loader-progress"></div></div>
  </div>
</div>
<script>
(function(){
  try {
    var rm = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    var navEntries = window.performance && performance.getEntriesByType ? performance.getEntriesByType('navigation') : [];
    var navType = navEntries.length ? navEntries[0].type : '';
    var internalNav = document.referrer && document.referrer.indexOf(window.location.origin) === 0 && navType !== 'reload';
    if (rm || internalNav) {
      var el = document.getElementById('als-loader');
      if (el) el.style.display = 'none';
    }
  } catch (e) {}
})();
</script>
<?php endif; ?>
<a class="skip-link" href="#main">Skip to content</a>

<!-- Inline SVG Sprites Library -->
<svg class="svg-library" xmlns="http://www.w3.org/2000/svg" aria-hidden="true"><defs>
<symbol id="i-ne" viewBox="0 0 24 24"><path d="M6 18 18 6M6 6h12v12"/></symbol>
<symbol id="i-pin" viewBox="0 0 24 24"><path d="M20 10c0 6-8 12-8 12S4 16 4 10a8 8 0 1 1 16 0Z"/><circle cx="12" cy="10" r="2.5"/></symbol>
<symbol id="i-phone" viewBox="0 0 24 24"><path d="m7 3 3 5-3 3a15 15 0 0 0 6 6l3-3 5 3c0 3-2 5-5 4C8 19 3 14 2 7c0-3 2-5 5-4Z"/></symbol>
<symbol id="i-check" viewBox="0 0 24 24"><path d="m5 12 4 4L19 6"/></symbol>
<symbol id="i-shield" viewBox="0 0 24 24"><path d="m12 2 9 4v6c0 5-9 10-9 10S3 17 3 12V6l9-4Z"/><path d="m7 12 3 3 6-6"/></symbol>
<symbol id="i-box" viewBox="0 0 24 24"><path d="m12 2 10 5v10l-10 5-10-5V7l10-5Zm0 10v10M2 7l10 5 10-5M7 4.5l10 5V15"/></symbol>
<symbol id="i-globe" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><ellipse cx="12" cy="12" rx="4" ry="10"/><path d="M2 12h20"/></symbol>
<symbol id="i-truck" viewBox="0 0 24 24"><path d="M1 5h14v12H1V5Zm14 4h4l4 5v3h-8M16 9v5h7"/><circle cx="5" cy="18" r="2"/><circle cx="19" cy="18" r="2"/></symbol>
<symbol id="i-mail" viewBox="0 0 24 24"><rect x="2" y="4" width="20" height="16" rx="1"/><path d="m2 5 10 8L22 5"/></symbol>
<symbol id="i-plus" viewBox="0 0 24 24"><path d="M12 5v14M5 12h14"/></symbol>
<symbol id="i-anchor" viewBox="0 0 24 24"><circle cx="12" cy="5" r="2.5"/><path d="M12 7.5V22M12 22a8 8 0 0 1-8-8h3.5M12 22a8 8 0 0 0 8-8h-3.5M5 11h14"/></symbol>
<symbol id="i-warehouse" viewBox="0 0 24 24"><path d="m3 9 9-6 9 6v12H3V9Z"/><path d="M7 21v-8h10v8M7 17h10M10 13v4M14 13v4"/></symbol>
</defs></svg>

<!-- Utility Top Bar -->
<div class="utility"><div class="wrap"><span><span class="status-dot"></span> <?php echo htmlspecialchars(SITE_ANNOUNCEMENT, ENT_QUOTES, 'UTF-8'); ?></span><a href="tel:<?php echo CONTACT_PHONE_RAW; ?>"><?php echo htmlspecialchars(TOP_CTA_TEXT, ENT_QUOTES, 'UTF-8'); ?> <b><?php echo CONTACT_PHONE; ?></b> <svg class="icon"><use href="#i-ne"/></svg></a></div></div>

<!-- Main Site Header -->
<header class="header">
<div class="wrap nav-wrap">
<a class="brand" href="<?php echo $base_path; ?>index.php" aria-label="Ashwini Logistics Solutions home"><img class="brand-logo" src="<?php echo $base_path; ?>assets/images/logo.svg" alt="Ashwini Logistics Solutions" width="150" height="56"></a>
<button class="menu-toggle" type="button" aria-label="Open menu" aria-expanded="false" aria-controls="navigation"><span></span><span></span></button>
<nav id="navigation" aria-label="Main navigation">
<a href="<?php echo $base_path; ?>index.php" class="<?php echo ($current_page === 'home') ? 'active' : ''; ?>" <?php echo ($current_page === 'home') ? 'aria-current="page"' : ''; ?>>Home</a>

<div class="nav-drop">
<button class="nav-drop-btn <?php echo (strpos($current_page, 'solutions') !== false || $current_page === 'services') ? 'active' : ''; ?>" type="button" aria-expanded="false" aria-controls="solutions-menu">Our solutions <svg class="icon nav-drop-chev" aria-hidden="true"><use href="#i-plus"/></svg></button>
<div class="nav-drop-menu" id="solutions-menu">
<a class="drop-all <?php echo ($current_page === 'services') ? 'active' : ''; ?>" href="<?php echo $base_path; ?>services.php">All solutions</a>
<a class="<?php echo ($current_page === 'pan-india-transport') ? 'active' : ''; ?>" href="<?php echo $base_path; ?>solutions/pan-india-transport.php">Pan-India Transport</a>
<a class="<?php echo ($current_page === 'global-warehousing') ? 'active' : ''; ?>" href="<?php echo $base_path; ?>solutions/global-warehousing.php">Global Warehousing</a>
<a class="<?php echo ($current_page === 'freight-forwarding-customs') ? 'active' : ''; ?>" href="<?php echo $base_path; ?>solutions/freight-forwarding-customs.php">Freight Forwarding &amp; Customs</a>
<a class="<?php echo ($current_page === 'odc-project-cargo') ? 'active' : ''; ?>" href="<?php echo $base_path; ?>solutions/odc-project-cargo.php">ODC &amp; Project Cargo</a>
<a class="<?php echo ($current_page === 'containerised-cargo') ? 'active' : ''; ?>" href="<?php echo $base_path; ?>solutions/containerised-cargo.php">Containerised Cargo</a>
<a class="<?php echo ($current_page === 'tanker-transport') ? 'active' : ''; ?>" href="<?php echo $base_path; ?>solutions/tanker-transport.php">Tanker Transport</a>
</div>
</div>

<div class="nav-drop">
<button class="nav-drop-btn <?php echo (in_array($current_page, ['about', 'fleet', 'career'])) ? 'active' : ''; ?>" type="button" aria-expanded="false" aria-controls="about-menu">About us <svg class="icon nav-drop-chev" aria-hidden="true"><use href="#i-plus"/></svg></button>
<div class="nav-drop-menu" id="about-menu">
<a class="drop-all <?php echo ($current_page === 'about') ? 'active' : ''; ?>" href="<?php echo $base_path; ?>about.php">About Us (Overview)</a>
<a class="<?php echo ($current_page === 'fleet') ? 'active' : ''; ?>" href="<?php echo $base_path; ?>fleet.php">Fleet &amp; Infrastructure</a>
<a class="<?php echo ($current_page === 'career') ? 'active' : ''; ?>" href="<?php echo $base_path; ?>career.php">Careers &amp; Opportunities</a>
</div>
</div>

<a href="<?php echo $base_path; ?>network.php" class="<?php echo ($current_page === 'network') ? 'active' : ''; ?>">Our network</a>
<a href="<?php echo $base_path; ?>clients.php" class="<?php echo ($current_page === 'clients') ? 'active' : ''; ?>">Our clients</a>
<a class="nav-track <?php echo ($current_page === 'tracking') ? 'active' : ''; ?>" href="<?php echo $base_path; ?>tracking.php"><svg class="icon"><use href="#i-pin"/></svg> Track shipment</a>
<a class="nav-quote <?php echo ($current_page === 'contact') ? 'active' : ''; ?>" href="<?php echo $base_path; ?>contact.php">Get a quote <svg class="icon"><use href="#i-ne"/></svg></a>
</nav>
</div>
</header>
