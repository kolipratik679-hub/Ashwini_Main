<?php
if (!isset($base_path)) {
    $base_path = file_exists('includes/header.php') ? './' : '../';
}
?>
<!-- Main Site Footer -->
<footer>
<div class="wrap footer-top">
<a class="brand footer-brand" href="<?php echo $base_path; ?>index.php" aria-label="Ashwini Logistics Solutions home">
    <img class="brand-logo" src="<?php echo $base_path; ?>assets/images/logo-white.svg" alt="Ashwini Logistics Solutions" width="150" height="56">
</a>
<p>Indian roots. Global horizons.<br><b>Reliability, delivered.</b></p>
<a class="footer-track" href="<?php echo $base_path; ?>tracking.php">
    <svg class="icon"><use href="#i-pin"/></svg> Track your shipment <svg class="icon"><use href="#i-ne"/></svg>
</a>
</div>

<div class="wrap footer-solutions">
<span class="mini-label">SOLUTIONS</span>
<nav aria-label="Solution pages">
<a href="<?php echo $base_path; ?>solutions/pan-india-transport.php">Pan-India Transport</a>
<a href="<?php echo $base_path; ?>solutions/global-warehousing.php">Global Warehousing</a>
<a href="<?php echo $base_path; ?>solutions/freight-forwarding-customs.php">Freight Forwarding &amp; Customs</a>
<a href="<?php echo $base_path; ?>solutions/odc-project-cargo.php">ODC &amp; Project Cargo</a>
<a href="<?php echo $base_path; ?>solutions/containerised-cargo.php">Containerised Cargo</a>
<a href="<?php echo $base_path; ?>solutions/tanker-transport.php">Tanker Transport</a>
</nav>
</div>

<div class="wrap footer-bottom">
<span>© <span id="year"><?php echo date('Y'); ?></span> Ashwini Logistics Solutions. All rights reserved.</span>
<nav aria-label="Footer navigation">
<a href="<?php echo $base_path; ?>about.php">About us</a>
<a href="<?php echo $base_path; ?>services.php">Solutions</a>
<a href="<?php echo $base_path; ?>fleet.php">Fleet &amp; Infrastructure</a>
<a href="<?php echo $base_path; ?>network.php">Network</a>
<a href="<?php echo $base_path; ?>clients.php">Clients</a>
<a href="<?php echo $base_path; ?>career.php">Careers</a>
<a href="<?php echo $base_path; ?>tracking.php">Tracking</a>
<a href="<?php echo $base_path; ?>contact.php">Contact</a>
<a href="<?php echo $base_path; ?>admin/login.php" style="opacity: 0.6;" title="Admin CMS Portal">Admin CMS</a>
</nav>
<a class="back-top" href="#">BACK TO TOP ↑</a>
</div>
</footer>

<?php
$alsTelRaw = defined('CONTACT_PHONE_RAW') ? CONTACT_PHONE_RAW : '+912240312345';
$alsTelClean = preg_replace('/[^\d+]/', '', $alsTelRaw);
if ($alsTelClean === '') { $alsTelClean = '+912240312345'; }
$alsTelDisplay = defined('CONTACT_PHONE') ? CONTACT_PHONE : '+91 22 4031 2345';
?>
<div class="floating-actions" role="region" aria-label="Quick Contact Actions">
  <a href="tel:<?php echo htmlspecialchars($alsTelClean, ENT_QUOTES, 'UTF-8'); ?>"
     class="btn-float-call"
     data-tel="<?php echo htmlspecialchars($alsTelDisplay, ENT_QUOTES, 'UTF-8'); ?>"
     aria-label="Call Ashwini Logistics Helpdesk at <?php echo htmlspecialchars($alsTelDisplay, ENT_QUOTES, 'UTF-8'); ?>"
     title="Call <?php echo htmlspecialchars($alsTelDisplay, ENT_QUOTES, 'UTF-8'); ?>">
    <svg class="icon" style="width: 20px; height: 20px;" aria-hidden="true"><use href="#i-phone"/></svg>
  </a>
  <button type="button" class="btn-float-top" aria-label="Back to top of page" title="Back to top">
    <svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" aria-hidden="true"><path d="M18 15l-6-6-6 6"/></svg>
  </button>
</div>

<script>document.getElementById("year").textContent = new Date().getFullYear();</script>
<script>
if (window.matchMedia("(prefers-reduced-motion: reduce)").matches) {
  document.querySelectorAll(".hero-bg").forEach(function(v){ v.pause(); v.removeAttribute("autoplay"); });
}
</script>
</body>
</html>
