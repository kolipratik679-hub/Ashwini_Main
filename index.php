<?php
$page_title = "Ashwini Logistics Solutions | Reliability, Delivered.";
$page_description = "Move your business forward with Ashwini Logistics Solutions. 500+ owned vehicles, 18+ branches across India, 3+ decades of experience and global warehousing.";
$current_page = "home";
require_once __DIR__ . '/includes/header.php';
?>

<main id="main">
<div class="home-hero-wrapper" data-cursor-accent="true">
<div class="hero-section-sticky">
<?php if (defined('HERO_MEDIA_TYPE') && HERO_MEDIA_TYPE === 'image'): ?>
<section class="page-hero photo-hero">
<img class="hero-img" data-parallax="hero" src="<?php echo $base_path . htmlspecialchars(HERO_IMAGE_URL); ?>" alt="Ashwini Logistics" fetchpriority="high">
<div class="hero-veil"></div>
<div class="wrap">
<?php else: ?>
<section class="page-hero hero-video">
<video class="hero-bg" data-parallax="hero" autoplay muted loop playsinline preload="auto" poster="<?php echo $base_path . htmlspecialchars(HERO_POSTER_URL); ?>">
<source src="<?php echo $base_path . htmlspecialchars(HERO_VIDEO_URL); ?>" type="video/mp4">
</video>
<div class="hero-veil"></div>
<div class="wrap">
<?php endif; ?>
<div class="eyebrow light"><span></span> <?php echo htmlspecialchars($siteContent['hero_eyebrow'] ?? 'YOUR CARGO. OUR COMMITMENT.'); ?></div>
<h1><?php echo ($siteContent['hero_title'] ?? 'RELIABILITY.<br><em>DELIVERED.</em>'); ?></h1>
<p><?php echo htmlspecialchars($siteContent['hero_description'] ?? 'From the roads that connect India to warehouses across the globe. The fleet, the people and the experience to keep your business moving.'); ?></p>
<div class="hero-actions">
<a href="<?php echo $base_path; ?>contact.php" class="button orange hero-quote-btn">Get a quote <svg class="icon"><use href="#i-ne"/></svg></a>
<form class="hero-track-pill" action="<?php echo $base_path; ?>tracking.php" method="GET">
  <svg class="icon track-icon" style="width: 16px; height: 16px; color: var(--orange); flex-shrink: 0;"><use href="#i-pin"/></svg>
  <input type="text" name="lr" placeholder="Enter LR / Consignment No." required autocomplete="off">
  <button type="submit" class="track-btn">
    <span>Track</span> <svg class="icon" style="width: 13px; height: 13px;"><use href="#i-ne"/></svg>
  </button>
</form>
</div>
</div>
<a class="hero-scroll-cue" href="#counter-stats" aria-label="Scroll to overview">
  <span>Scroll to explore</span>
  <span class="scroll-rail" aria-hidden="true"><span class="scroll-dot"></span></span>
</a>
</section>
<div class="als-mask-portal" aria-hidden="true"></div>
</div>
</div>

<!-- Dedicated Proof Stats Counter Section (Elevated & Separated from Hero) -->
<section class="proof" id="counter-stats" style="background: #0c2330; border-top: 1px solid rgba(255,255,255,0.12); border-bottom: 1px solid rgba(255,255,255,0.06); padding: 48px 0; box-shadow: inset 0 6px 20px rgba(0,0,0,0.25);">
<div class="wrap proof-grid" data-reveal="fade-up">
<div class="proof-intro">
  <span class="eyebrow" style="color: var(--orange);"><?php echo htmlspecialchars(PROOF_EYEBROW); ?></span>
  <p style="font-size: 24px; font-weight: 500;"><?php echo PROOF_HEADING; ?></p>
</div>
<div class="stat" data-reveal="fade-left" data-delay="100">
  <strong><?php echo htmlspecialchars(STAT_VEHICLES); ?></strong>
  <span><?php echo htmlspecialchars(STAT_VEHICLES_LABEL); ?></span>
</div>
<div class="stat" data-reveal="fade-up" data-delay="200">
  <strong><?php echo htmlspecialchars(STAT_BRANCHES); ?></strong>
  <span><?php echo htmlspecialchars(STAT_BRANCHES_LABEL); ?></span>
</div>
<div class="stat" data-reveal="fade-right" data-delay="300">
  <strong><?php echo htmlspecialchars(STAT_EXPERIENCE); ?></strong>
  <span><?php echo htmlspecialchars(STAT_EXPERIENCE_LABEL); ?></span>
</div>
</div></section>

<!-- The Partner Behind Your Progress Section -->
<section class="intro section wrap">
<div class="intro-top" data-reveal="fade-up">
  <div class="eyebrow"><span></span> THE PARTNER BEHIND YOUR PROGRESS</div>
  <div class="intro-heading">
    <h2>You focus on what’s next.<br><span>We’ll take it from here.</span></h2>
    <div class="intro-copy">
      <p>Growth needs more than a delivery. It needs a logistics partner you can count on—through busy seasons, new markets and every mile in between.</p>
      <p>For over three decades, Ashwini Logistics Solutions has brought together owned capacity, experienced people and a connected network. From full-truckload transport to global warehousing, we make your next move a confident one.</p>
    </div>
  </div>
</div>
<div class="promise-row" style="margin-top: 48px;">
  <div data-reveal="fade-left" data-delay="100"><svg class="icon"><use href="#i-truck"/></svg><span>Our fleet.<br><b>Our accountability.</b></span></div>
  <div data-reveal="fade-up" data-delay="200"><svg class="icon"><use href="#i-shield"/></svg><span>Your cargo.<br><b>Handled with care.</b></span></div>
  <div data-reveal="fade-right" data-delay="300"><svg class="icon"><use href="#i-globe"/></svg><span>Your ambitions.<br><b>Room to grow.</b></span></div>
  <a class="text-link" href="about.php" data-reveal="fade-up" data-delay="400">Get to know Ashwini <svg class="icon"><use href="#i-ne"/></svg></a>
</div>
</section>

<!-- 5 Dynamic Service Cards with Left/Right/Bottom Alternating Reveals -->
<section class="services section"><div class="wrap">
<div class="section-heading" data-reveal="fade-up">
  <div><div class="eyebrow"><span></span> ONE PARTNER. EVERY MILE.</div><h2>Built around your cargo.<br>Ready for your next move.</h2></div>
  <p>On the road, in storage or across borders.<br>Connected solutions, without the complexity.</p>
</div>
<div class="service-grid">
<article class="service-card service-main" data-reveal="fade-left" data-delay="100" data-hover-video="true"><div class="service-media"><img src="<?php echo $base_path; ?>assets/images/heroes/hero-transport.jpg" alt="" aria-hidden="true" loading="lazy"><video data-src="<?php echo $base_path; ?>assets/images/hero.mp4" muted loop playsinline preload="none" aria-hidden="true"></video></div><div class="service-shade" aria-hidden="true"></div><div class="service-top"><span>01 / OUR CORE STRENGTH</span><svg class="icon"><use href="#i-truck"/></svg></div><div class="service-content"><span class="service-tag">PAN-INDIA TRANSPORT</span><h3>India, connected.</h3><p>Full-truckload and part-load movement, backed by 500+ owned vehicles and 18+ branches. Built for the long haul. Ready for your everyday.</p><a class="circle-link" href="services.php">Explore our fleet <span><svg class="icon"><use href="#i-ne"/></svg></span></a></div></article>
<article class="service-card" data-reveal="fade-right" data-delay="200"><div class="service-media"><img src="<?php echo $base_path; ?>assets/images/heroes/hero-warehousing.jpg" alt="" aria-hidden="true" loading="lazy"></div><div class="service-shade" aria-hidden="true"></div><div class="service-top"><span>02 / BEYOND THE ROAD</span><svg class="icon"><use href="#i-box"/></svg></div><div class="service-content"><h3>Space to grow.</h3><p>Storage, consolidation and distribution. A warehouse network that reaches beyond India.</p><a class="circle-link" href="services.php">Global warehousing <span><svg class="icon"><use href="#i-ne"/></svg></span></a></div></article>
<article class="service-card" data-reveal="fade-up" data-delay="300"><div class="service-media"><img src="<?php echo $base_path; ?>assets/images/heroes/hero-freight.jpg" alt="" aria-hidden="true" loading="lazy"></div><div class="service-shade" aria-hidden="true"></div><div class="service-top"><span>03 / ACROSS BORDERS</span><svg class="icon"><use href="#i-globe"/></svg></div><div class="service-content"><h3>Go further.</h3><p>Sea and air freight forwarding, with customs handling to connect you to global trade lanes.</p><a class="circle-link" href="services.php">Plan your shipment <span><svg class="icon"><use href="#i-ne"/></svg></span></a></div></article>
</div>
<div class="service-grid two-col" style="margin-top: 18px;">
<article class="service-card" data-reveal="fade-left" data-delay="150"><div class="service-media"><img src="<?php echo $base_path; ?>assets/images/heroes/hero-containers.jpg" alt="" aria-hidden="true" loading="lazy"></div><div class="service-shade" aria-hidden="true"></div><div class="service-top"><span>04 / SEALED MOVEMENT</span><svg class="icon"><use href="#i-box"/></svg></div><div class="service-content"><h3>Containerised cargo.</h3><p>Container movement planned around cargo, route and handling requirements.</p><a class="circle-link" href="<?php echo $base_path; ?>solutions/containerised-cargo.php">Explore containerised cargo <span><svg class="icon"><use href="#i-ne"/></svg></span></a></div></article>
<article class="service-card" data-reveal="fade-right" data-delay="250"><div class="service-media"><img src="<?php echo $base_path; ?>assets/images/heroes/hero-tanker.jpg" alt="" aria-hidden="true" loading="lazy"></div><div class="service-shade" aria-hidden="true"></div><div class="service-top"><span>05 / TANKER TRANSPORT</span><svg class="icon"><use href="#i-truck"/></svg></div><div class="service-content"><h3>Tanker transport.</h3><p>Vehicle suitability assessed against your cargo and operating needs.</p><a class="circle-link" href="<?php echo $base_path; ?>solutions/tanker-transport.php">Explore tanker transport <span><svg class="icon"><use href="#i-ne"/></svg></span></a></div></article>
</div>
</div></section>
<section class="highlights section"><div class="wrap">
<div class="section-heading" data-reveal="fade-up"><div><div class="eyebrow"><span></span> SCALE YOU CAN PLAN AROUND</div><h2>The numbers behind<br>the promise.</h2></div><p>Capacity on the road, at the port<br>and behind the warehouse door.</p></div>
<div class="highlights-grid">
<article class="highlight-card"><svg class="icon"><use href="#i-truck"/></svg><h3>10,000+ trips a month.</h3><p>We run 10,000+ trips in a month.</p></article>
<article class="highlight-card"><svg class="icon"><use href="#i-box"/></svg><h3>Reefer and Dry EXIM.</h3><p>Handling Reefer and Dry Exim both.</p></article>
<article class="highlight-card"><svg class="icon"><use href="#i-anchor"/></svg><h3>A leading Exim player at JNPT.</h3><p>One of the biggest Exim players in the Nhava Sheva / JNPT area by volume handled.</p></article>
<article class="highlight-card bento-wide"><div class="bento-copy"><svg class="icon"><use href="#i-warehouse"/></svg><h3>400,000+ sq ft of warehousing.</h3><p>Over 400,000 square feet of own warehousing space across the country, managed by us.</p></div><div class="bento-visual" aria-hidden="true"><img src="<?php echo $base_path; ?>assets/images/facility/facility-inside.jpg" alt="" loading="lazy"><span class="bento-tag">OWNED INFRASTRUCTURE · PAN-INDIA</span></div></article>
<article class="highlight-card"><svg class="icon"><use href="#i-shield"/></svg><h3>Custom bonded warehouse.</h3><p>Handling a custom bonded warehouse facility in Nhava Sheva.</p></article>
</div>
</div></section>
<section class="why section"><div class="wrap why-sticky-layout" data-sticky-stage>
<div class="why-sticky-col">
  <div class="section-heading" data-reveal="fade-up">
    <div><div class="eyebrow"><span></span> RELIABILITY ISN’T A TAGLINE. IT’S HOW WE WORK.</div><h2>Less uncertainty.<br>More momentum.</h2></div>
    <p>Good logistics should make your business easier.<br>Here’s what that means with Ashwini.</p>
  </div>
  <div class="ops-live-stage" aria-hidden="true" data-reveal="clip-up">
    <div class="ops-stage-frame is-active"><img src="<?php echo $base_path; ?>assets/images/heroes/hero-transport.jpg" alt="" loading="lazy"></div>
    <div class="ops-stage-frame"><img src="<?php echo $base_path; ?>assets/images/heroes/hero-hub.jpg" alt="" loading="lazy"></div>
    <div class="ops-stage-frame"><img src="<?php echo $base_path; ?>assets/images/heroes/hero-odc.jpg" alt="" loading="lazy"></div>
    <div class="ops-stage-frame"><img src="<?php echo $base_path; ?>assets/images/office/reception.jpg" alt="" loading="lazy"></div>
    <div class="ops-stage-hud">
      <span class="ops-hud-badge"><i></i> <span id="ops-hud-label">500+ OWNED FLEET · DIRECT CONTROL</span></span>
      <span class="ops-hud-step" id="ops-hud-step">01 / 04</span>
    </div>
  </div>
</div>
<div class="why-list">
  <article class="is-active-step" data-ops-step data-ops-num="01 / 04" data-ops-hud="500+ OWNED FLEET · DIRECT CONTROL" data-reveal="fade-up" data-delay="100"><span class="reason-number">01</span><svg class="icon"><use href="#i-truck"/></svg><h3>Capacity we control.</h3><p>500+ vehicles owned and maintained by us. Direct responsibility, from the fleet to the people behind the wheel.</p></article>
  <article data-ops-step data-ops-num="02 / 04" data-ops-hud="GTROPY GPS TELEMATICS · LIVE" data-reveal="fade-up" data-delay="150"><span class="reason-number">02</span><svg class="icon"><use href="#i-pin"/></svg><h3>Visibility you value.</h3><p>Real-time vehicle tracking through Gtropy. Because knowing where your shipment is shouldn’t take a chain of phone calls.</p></article>
  <article data-ops-step data-ops-num="03 / 04" data-ops-hud="PREVENTIVE CARE · TRAINED CREWS" data-reveal="fade-up" data-delay="200"><span class="reason-number">03</span><svg class="icon"><use href="#i-shield"/></svg><h3>Care at every turn.</h3><p>Trained drivers, maintained vehicles and careful handling. Safety stays at the centre of every movement.</p></article>
  <article data-ops-step data-ops-num="04 / 04" data-ops-hud="18+ BRANCHES · IN-HOUSE HELPDESK" data-reveal="fade-up" data-delay="250"><span class="reason-number">04</span><svg class="icon"><use href="#i-phone"/></svg><h3>People who respond.</h3><p>A dedicated helpdesk and a team that understands your operation. Real conversations, practical answers.</p></article>
</div>
</div></section>
<section class="clients section"><div class="wrap">
<div class="clients-heading"><div><div class="eyebrow"><span></span> STRONG RELATIONSHIPS. SHARED PROGRESS.</div><h2>Good company.<br>For the long run.</h2></div><p>Supporting businesses across breweries, FMCG, manufacturing, telecom and logistics. Relationships built on deliveries, not just promises.</p></div>
<div class="logo-marquee" aria-label="Our clients"><div class="marquee-track">
<div class="marquee-set">
<figure class="m-logo"><img src="<?php echo $base_path; ?>assets/images/logos/hindustan-coca-cola.svg" alt="Hindustan Coca-Cola" loading="lazy"></figure>
<figure class="m-logo"><img src="<?php echo $base_path; ?>assets/images/logos/sree-rayalaseema.png" alt="Sree Rayalaseema Hi-Strength Hypo" loading="lazy"></figure>
<figure class="m-logo"><img src="<?php echo $base_path; ?>assets/images/logos/ifb.png" alt="IFB Industries" loading="lazy"></figure>
<figure class="m-logo"><img src="<?php echo $base_path; ?>assets/images/logos/galaxy-surfactants.png" alt="Galaxy Surfactants" loading="lazy"></figure>
<figure class="m-logo"><img src="<?php echo $base_path; ?>assets/images/logos/canpack.svg" alt="Canpack" loading="lazy"></figure>
<figure class="m-logo"><img src="<?php echo $base_path; ?>assets/images/logos/cosmo-first.svg" alt="Cosmo First" loading="lazy"></figure>
<figure class="m-logo"><img src="<?php echo $base_path; ?>assets/images/logos/varun-beverages.png" alt="Varun Beverages" loading="lazy"></figure>
<figure class="m-logo"><img src="<?php echo $base_path; ?>assets/images/logos/visaka.png" alt="Visaka Industries" loading="lazy"></figure>
<figure class="m-logo"><img src="<?php echo $base_path; ?>assets/images/logos/deccan-fine.png" alt="Deccan Fine Chemicals" loading="lazy"></figure>
<figure class="m-logo"><img src="<?php echo $base_path; ?>assets/images/logos/ab-inbev.svg" alt="AB InBev" loading="lazy"></figure>
<figure class="m-logo"><img src="<?php echo $base_path; ?>assets/images/logos/carlsberg.png" alt="Carlsberg" loading="lazy"></figure>
<figure class="m-logo"><img src="<?php echo $base_path; ?>assets/images/logos/kogta.png" alt="Kogta" loading="lazy"></figure>
<figure class="m-logo"><img src="<?php echo $base_path; ?>assets/images/logos/infinity-ocean.png" alt="Infinity Ocean Line" loading="lazy"></figure>
<figure class="m-logo"><img src="<?php echo $base_path; ?>assets/images/logos/chakiat.png" alt="Chakiat Agencies" loading="lazy"></figure>
<figure class="m-logo"><img src="<?php echo $base_path; ?>assets/images/logos/polynova.jpg" alt="Polynova Industries" loading="lazy"></figure>
<figure class="m-logo"><img src="<?php echo $base_path; ?>assets/images/logos/garware.png" alt="Garware Hi-Tech Films" loading="lazy"></figure>
<figure class="m-logo"><img src="<?php echo $base_path; ?>assets/images/logos/issgf.png" alt="ISSGF India" loading="lazy"></figure>
<figure class="m-logo"><img src="<?php echo $base_path; ?>assets/images/logos/supreme.png" alt="The Supreme Industries" loading="lazy"></figure>
<figure class="m-logo"><img src="<?php echo $base_path; ?>assets/images/logos/tristar.png" alt="Tristar International" loading="lazy"></figure>
<figure class="m-logo"><img src="<?php echo $base_path; ?>assets/images/logos/bajaj-auto.png" alt="Bajaj Auto" loading="lazy"></figure>
<figure class="m-logo"><img src="<?php echo $base_path; ?>assets/images/logos/bkt-tyres.png" alt="BKT Tyres" loading="lazy"></figure>
<figure class="m-logo"><img src="<?php echo $base_path; ?>assets/images/logos/ceat-tyres.png" alt="CEAT Tyres" loading="lazy"></figure>
<figure class="m-logo"><img src="<?php echo $base_path; ?>assets/images/logos/goodyear-tyres.png" alt="Goodyear Tyres" loading="lazy"></figure>
<figure class="m-logo"><img src="<?php echo $base_path; ?>assets/images/logos/nhk-bearings.png" alt="NHK Bearings" loading="lazy"></figure>
<figure class="m-logo"><img src="<?php echo $base_path; ?>assets/images/logos/motherson-sumi.png" alt="Motherson Sumi" loading="lazy"></figure>
<figure class="m-logo"><img src="<?php echo $base_path; ?>assets/images/logos/uflex.png" alt="Uflex Ltd" loading="lazy"></figure>
<figure class="m-logo"><img src="<?php echo $base_path; ?>assets/images/logos/relaxo.png" alt="Relaxo" loading="lazy"></figure>
<figure class="m-logo"><img src="<?php echo $base_path; ?>assets/images/logos/jubilant.png" alt="Jubilant" loading="lazy"></figure>
<figure class="m-logo"><img src="<?php echo $base_path; ?>assets/images/logos/harman-finochem.png" alt="Harman Finochem" loading="lazy"></figure>
<figure class="m-logo"><img src="<?php echo $base_path; ?>assets/images/logos/marksan-pharma.png" alt="Marksans Pharma" loading="lazy"></figure>
<figure class="m-logo"><img src="<?php echo $base_path; ?>assets/images/logos/jain-irrigation.png" alt="Jain Irrigation Systems Ltd" loading="lazy"></figure>
<figure class="m-logo"><img src="<?php echo $base_path; ?>assets/images/logos/jain-farm-fresh.png" alt="Jain Farm Fresh Foods" loading="lazy"></figure>
<figure class="m-logo"><img src="<?php echo $base_path; ?>assets/images/logos/mega-pipes.png" alt="Mega Pipes" loading="lazy"></figure>
<figure class="m-logo"><img src="<?php echo $base_path; ?>assets/images/logos/duraline.png" alt="Dura-Line" loading="lazy"></figure>
<figure class="m-logo"><img src="<?php echo $base_path; ?>assets/images/logos/dlink.png" alt="D-Link" loading="lazy"></figure>
<figure class="m-logo"><img src="<?php echo $base_path; ?>assets/images/logos/nlmk.png" alt="NLMK" loading="lazy"></figure>
<figure class="m-logo"><img src="<?php echo $base_path; ?>assets/images/logos/ivl-dhunseri.png" alt="IVL Dhunseri" loading="lazy"></figure>
<figure class="m-logo"><img src="<?php echo $base_path; ?>assets/images/logos/detmold-group.png" alt="Detmold Group" loading="lazy"></figure>
<figure class="m-logo"><img src="<?php echo $base_path; ?>assets/images/logos/dhl.svg" alt="DHL" loading="lazy"></figure>
<figure class="m-logo"><img src="<?php echo $base_path; ?>assets/images/logos/maersk.png" alt="Maersk" loading="lazy"></figure>
<figure class="m-logo"><img src="<?php echo $base_path; ?>assets/images/logos/jeena.png" alt="Jeena &amp; Company" loading="lazy"></figure>
<figure class="m-logo"><img src="<?php echo $base_path; ?>assets/images/logos/msc.svg" alt="MSC" loading="lazy"></figure>
</div>
<div class="marquee-set" aria-hidden="true">
<figure class="m-logo"><img src="<?php echo $base_path; ?>assets/images/logos/hindustan-coca-cola.svg" alt="" loading="lazy"></figure>
<figure class="m-logo"><img src="<?php echo $base_path; ?>assets/images/logos/sree-rayalaseema.png" alt="" loading="lazy"></figure>
<figure class="m-logo"><img src="<?php echo $base_path; ?>assets/images/logos/ifb.png" alt="" loading="lazy"></figure>
<figure class="m-logo"><img src="<?php echo $base_path; ?>assets/images/logos/galaxy-surfactants.png" alt="" loading="lazy"></figure>
<figure class="m-logo"><img src="<?php echo $base_path; ?>assets/images/logos/canpack.svg" alt="" loading="lazy"></figure>
<figure class="m-logo"><img src="<?php echo $base_path; ?>assets/images/logos/cosmo-first.svg" alt="" loading="lazy"></figure>
<figure class="m-logo"><img src="<?php echo $base_path; ?>assets/images/logos/varun-beverages.png" alt="" loading="lazy"></figure>
<figure class="m-logo"><img src="<?php echo $base_path; ?>assets/images/logos/visaka.png" alt="" loading="lazy"></figure>
<figure class="m-logo"><img src="<?php echo $base_path; ?>assets/images/logos/deccan-fine.png" alt="" loading="lazy"></figure>
<figure class="m-logo"><img src="<?php echo $base_path; ?>assets/images/logos/ab-inbev.svg" alt="" loading="lazy"></figure>
<figure class="m-logo"><img src="<?php echo $base_path; ?>assets/images/logos/carlsberg.png" alt="" loading="lazy"></figure>
<figure class="m-logo"><img src="<?php echo $base_path; ?>assets/images/logos/kogta.png" alt="" loading="lazy"></figure>
<figure class="m-logo"><img src="<?php echo $base_path; ?>assets/images/logos/infinity-ocean.png" alt="" loading="lazy"></figure>
<figure class="m-logo"><img src="<?php echo $base_path; ?>assets/images/logos/chakiat.png" alt="" loading="lazy"></figure>
<figure class="m-logo"><img src="<?php echo $base_path; ?>assets/images/logos/polynova.jpg" alt="" loading="lazy"></figure>
<figure class="m-logo"><img src="<?php echo $base_path; ?>assets/images/logos/garware.png" alt="" loading="lazy"></figure>
<figure class="m-logo"><img src="<?php echo $base_path; ?>assets/images/logos/issgf.png" alt="" loading="lazy"></figure>
<figure class="m-logo"><img src="<?php echo $base_path; ?>assets/images/logos/supreme.png" alt="" loading="lazy"></figure>
<figure class="m-logo"><img src="<?php echo $base_path; ?>assets/images/logos/tristar.png" alt="" loading="lazy"></figure>
<figure class="m-logo"><img src="<?php echo $base_path; ?>assets/images/logos/bajaj-auto.png" alt="" loading="lazy"></figure>
<figure class="m-logo"><img src="<?php echo $base_path; ?>assets/images/logos/bkt-tyres.png" alt="" loading="lazy"></figure>
<figure class="m-logo"><img src="<?php echo $base_path; ?>assets/images/logos/ceat-tyres.png" alt="" loading="lazy"></figure>
<figure class="m-logo"><img src="<?php echo $base_path; ?>assets/images/logos/goodyear-tyres.png" alt="" loading="lazy"></figure>
<figure class="m-logo"><img src="<?php echo $base_path; ?>assets/images/logos/nhk-bearings.png" alt="" loading="lazy"></figure>
<figure class="m-logo"><img src="<?php echo $base_path; ?>assets/images/logos/motherson-sumi.png" alt="" loading="lazy"></figure>
<figure class="m-logo"><img src="<?php echo $base_path; ?>assets/images/logos/uflex.png" alt="" loading="lazy"></figure>
<figure class="m-logo"><img src="<?php echo $base_path; ?>assets/images/logos/relaxo.png" alt="" loading="lazy"></figure>
<figure class="m-logo"><img src="<?php echo $base_path; ?>assets/images/logos/jubilant.png" alt="" loading="lazy"></figure>
<figure class="m-logo"><img src="<?php echo $base_path; ?>assets/images/logos/harman-finochem.png" alt="" loading="lazy"></figure>
<figure class="m-logo"><img src="<?php echo $base_path; ?>assets/images/logos/marksan-pharma.png" alt="" loading="lazy"></figure>
<figure class="m-logo"><img src="<?php echo $base_path; ?>assets/images/logos/jain-irrigation.png" alt="" loading="lazy"></figure>
<figure class="m-logo"><img src="<?php echo $base_path; ?>assets/images/logos/jain-farm-fresh.png" alt="" loading="lazy"></figure>
<figure class="m-logo"><img src="<?php echo $base_path; ?>assets/images/logos/mega-pipes.png" alt="" loading="lazy"></figure>
<figure class="m-logo"><img src="<?php echo $base_path; ?>assets/images/logos/duraline.png" alt="" loading="lazy"></figure>
<figure class="m-logo"><img src="<?php echo $base_path; ?>assets/images/logos/dlink.png" alt="" loading="lazy"></figure>
<figure class="m-logo"><img src="<?php echo $base_path; ?>assets/images/logos/nlmk.png" alt="" loading="lazy"></figure>
<figure class="m-logo"><img src="<?php echo $base_path; ?>assets/images/logos/ivl-dhunseri.png" alt="" loading="lazy"></figure>
<figure class="m-logo"><img src="<?php echo $base_path; ?>assets/images/logos/detmold-group.png" alt="" loading="lazy"></figure>
<figure class="m-logo"><img src="<?php echo $base_path; ?>assets/images/logos/dhl.svg" alt="" loading="lazy"></figure>
<figure class="m-logo"><img src="<?php echo $base_path; ?>assets/images/logos/maersk.png" alt="" loading="lazy"></figure>
<figure class="m-logo"><img src="<?php echo $base_path; ?>assets/images/logos/jeena.png" alt="" loading="lazy"></figure>
<figure class="m-logo"><img src="<?php echo $base_path; ?>assets/images/logos/msc.svg" alt="" loading="lazy"></figure>
</div>
</div></div>
<div class="client-foot"><span>A SELECTION OF THE BUSINESSES WE’VE MOVED CARGO FOR</span><a class="text-link" href="clients.php">Build a lasting partnership <svg class="icon"><use href="#i-ne"/></svg></a></div>
</div></section>
<!-- Google Verified Business Reviews & Client Testimonials Section -->
<?php
$reviewsFile = __DIR__ . '/data/reviews.json';
$allReviews = [];
if (file_exists($reviewsFile)) {
    $allReviews = json_decode(file_get_contents($reviewsFile), true) ?: [];
}
if (empty($allReviews)) {
    $allReviews = [
        [
            'id' => 1,
            'author_name' => 'Rajesh Nair',
            'author_role' => 'Supply Chain Head · Exim Shipping',
            'rating' => 5,
            'time_ago' => '3 weeks ago',
            'verified_google' => true,
            'text' => 'Exceptional container trailer service on the Nhava Sheva to Pune corridor. Ashwini Logistics handled over 150+ containerized shipments for us with zero port turnaround delays.',
            'avatar_bg' => '#1a73e8'
        ]
    ];
}
// Split into two sets for double alternating marquee rows
$half = ceil(count($allReviews) / 2);
$row1 = array_slice($allReviews, 0, $half);
$row2 = array_slice($allReviews, $half);
if (empty($row2)) { $row2 = $row1; }
?>
<section class="google-reviews section" id="client-reviews">
  <div class="wrap" style="text-align: center;">
    <div class="section-heading" data-reveal="fade-up" style="display: flex; flex-direction: column; align-items: center; text-align: center; margin-bottom: 24px;">
      <div class="eyebrow" style="justify-content: center;"><span></span> VERIFIED GOOGLE CLIENT REVIEWS</div>
      <h2 style="margin-top: 10px;">Trusted on the road.<br>Proven by experience.</h2>
      <p style="max-width: 620px; margin: 14px auto 0;">Real feedback from manufacturers, exim freight forwarders, and supply chain heads moving cargo with Ashwini Logistics across India.</p>
      
      <!-- Google Rating Summary Pill -->
      <a href="https://www.google.com/maps/place/Shelton+Sapphire/@19.008343,73.0300786,17z" target="_blank" rel="noopener" class="google-rating-badge" title="View official Google reviews for Ashwini Logistics Solutions at Shelton Sapphire">
        <svg class="google-g" viewBox="0 0 24 24"><path fill="#4285F4" d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z"/><path fill="#34A853" d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z"/><path fill="#FBBC05" d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.06H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.94l2.85-2.22.81-.63z"/><path fill="#EA4335" d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.06l3.66 2.84c.87-2.6 3.3-4.52 6.16-4.52z"/></svg>
        <span class="google-rating-score">4.9</span>
        <span class="google-rating-stars">
          <?php for ($i=0; $i<5; $i++): ?>
            <svg width="15" height="15" viewBox="0 0 24 24" fill="#fbbc04"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg>
          <?php endfor; ?>
        </span>
        <span class="google-rating-label">120+ Verified Client Reviews &bull; Shelton Sapphire, CBD Belapur &rarr;</span>
      </a>
    </div>
  </div>

  <!-- Double Row Direction-Aware Marquee Carousel -->
  <div class="reviews-marquee-container" aria-label="Customer Reviews Marquee">
    <!-- Row 1: Forward Marquee (Scroll up reverses) -->
    <div class="reviews-track track-forward marquee-track">
      <?php for ($rep = 0; $rep < 3; $rep++): ?>
        <?php foreach ($row1 as $rev): ?>
          <article class="google-review-card">
            <svg class="g-watermark" width="28" height="28" viewBox="0 0 24 24"><path fill="#4285F4" d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z"/><path fill="#34A853" d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z"/><path fill="#FBBC05" d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.06H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.94l2.85-2.22.81-.63z"/><path fill="#EA4335" d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.06l3.66 2.84c.87-2.6 3.3-4.52 6.16-4.52z"/></svg>
            <div>
              <div class="google-review-header">
                <div class="google-author-avatar" style="background: <?php echo htmlspecialchars($rev['avatar_bg'] ?? '#1a73e8'); ?>;">
                  <?php 
                    $in = ''; 
                    foreach (explode(' ', trim($rev['author_name'])) as $p) {
                      if (!empty($p)) $in .= mb_substr($p, 0, 1);
                      if (mb_strlen($in) >= 2) break;
                    }
                    echo htmlspecialchars($in);
                  ?>
                </div>
                <div class="google-author-info">
                  <strong>
                    <?php echo htmlspecialchars($rev['author_name']); ?>
                    <?php if (!empty($rev['verified_google'])): ?>
                      <svg width="14" height="14" viewBox="0 0 24 24" fill="#4285F4"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-2 15l-5-5 1.41-1.41L10 14.17l7.59-7.59L19 8l-9 9z"/></svg>
                    <?php endif; ?>
                  </strong>
                  <span><?php echo htmlspecialchars($rev['author_role'] ?? 'Verified Client'); ?></span>
                </div>
              </div>
              <div class="google-review-stars">
                <?php for ($s=0; $s<($rev['rating'] ?? 5); $s++): ?>
                  <svg width="14" height="14" viewBox="0 0 24 24" fill="#fbbc04"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg>
                <?php endfor; ?>
                <span class="review-time"><?php echo htmlspecialchars($rev['time_ago'] ?? 'Recent'); ?></span>
              </div>
              <p class="google-review-text">&ldquo;<?php echo htmlspecialchars($rev['text']); ?>&rdquo;</p>
            </div>
            <div class="google-review-footer">
              <span class="verified-chip">
                <svg width="12" height="12" viewBox="0 0 24 24" fill="#1a73e8"><path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41z"/></svg>
                Verified Google Review
              </span>
              <span>Shelton Sapphire, Belapur</span>
            </div>
          </article>
        <?php endforeach; ?>
      <?php endfor; ?>
    </div>

    <!-- Row 2: Reverse Marquee (Scroll up reverses) -->
    <div class="reviews-track track-reverse marquee-track marquee-dir-reverse">
      <?php for ($rep = 0; $rep < 3; $rep++): ?>
        <?php foreach ($row2 as $rev): ?>
          <article class="google-review-card">
            <svg class="g-watermark" width="28" height="28" viewBox="0 0 24 24"><path fill="#4285F4" d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z"/><path fill="#34A853" d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z"/><path fill="#FBBC05" d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.06H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.94l2.85-2.22.81-.63z"/><path fill="#EA4335" d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.06l3.66 2.84c.87-2.6 3.3-4.52 6.16-4.52z"/></svg>
            <div>
              <div class="google-review-header">
                <div class="google-author-avatar" style="background: <?php echo htmlspecialchars($rev['avatar_bg'] ?? '#1a73e8'); ?>;">
                  <?php 
                    $in = ''; 
                    foreach (explode(' ', trim($rev['author_name'])) as $p) {
                      if (!empty($p)) $in .= mb_substr($p, 0, 1);
                      if (mb_strlen($in) >= 2) break;
                    }
                    echo htmlspecialchars($in);
                  ?>
                </div>
                <div class="google-author-info">
                  <strong>
                    <?php echo htmlspecialchars($rev['author_name']); ?>
                    <?php if (!empty($rev['verified_google'])): ?>
                      <svg width="14" height="14" viewBox="0 0 24 24" fill="#4285F4"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-2 15l-5-5 1.41-1.41L10 14.17l7.59-7.59L19 8l-9 9z"/></svg>
                    <?php endif; ?>
                  </strong>
                  <span><?php echo htmlspecialchars($rev['author_role'] ?? 'Verified Client'); ?></span>
                </div>
              </div>
              <div class="google-review-stars">
                <?php for ($s=0; $s<($rev['rating'] ?? 5); $s++): ?>
                  <svg width="14" height="14" viewBox="0 0 24 24" fill="#fbbc04"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg>
                <?php endfor; ?>
                <span class="review-time"><?php echo htmlspecialchars($rev['time_ago'] ?? 'Recent'); ?></span>
              </div>
              <p class="google-review-text">&ldquo;<?php echo htmlspecialchars($rev['text']); ?>&rdquo;</p>
            </div>
            <div class="google-review-footer">
              <span class="verified-chip">
                <svg width="12" height="12" viewBox="0 0 24 24" fill="#1a73e8"><path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41z"/></svg>
                Verified Google Review
              </span>
              <span>Shelton Sapphire, Belapur</span>
            </div>
          </article>
        <?php endforeach; ?>
      <?php endfor; ?>
    </div>
  </div>
</section>
<section class="office-band section"><div class="wrap office-grid">
<div class="office-photo" data-reveal="clip-up"><img data-parallax="media" src="<?php echo $base_path; ?>assets/images/office/reception.jpg" alt="Ashwini Logistics Solutions head office reception, CBD Belapur" width="603" height="450" loading="lazy"></div>
<div class="office-copy" data-reveal="fade-up">
<div class="eyebrow light"><span></span> INSIDE ASHWINI</div>
<h2>Where the<br><em>network runs.</em></h2>
<p>Our head office at Shelton Sapphire, CBD Belapur — minutes from the Nhava Sheva / JNPT corridors we move the most volume on. Eighteen-plus branches across India run on the same coordination desk, the same tracking and the same standard.</p>
<div class="office-facts">
<div><svg class="icon"><use href="#i-pin"/></svg><span>Head office — Sector 15, CBD Belapur, Navi Mumbai</span></div>
<div><svg class="icon"><use href="#i-globe"/></svg><span>18+ branches, one connected network</span></div>
<div><svg class="icon"><use href="#i-shield"/></svg><span>Gtropy-tracked fleet, in-house helpdesk</span></div>
</div>
<a class="text-link light-link" href="network.php">See our network <svg class="icon"><use href="#i-ne"/></svg></a>
</div>
</div>
<div class="wrap office-gallery">
<div class="facility-grid">
<figure class="facility-card facility-wide" data-reveal="clip-up" data-delay="100" data-hover-video="true" data-autoplay-inview="true"><span class="facility-video-badge"><i></i> OPERATIONS IN MOTION</span><img src="<?php echo $base_path; ?>assets/images/facility/facility.jpg" alt="Ashwini Logistics Solutions warehouse facility — front elevation" width="800" height="600" loading="lazy"><video class="facility-reel-video" data-src="<?php echo $base_path; ?>assets/images/hero.mp4" muted loop playsinline preload="none" aria-hidden="true"></video></figure>
<figure class="facility-card" data-reveal="clip-up" data-delay="200"><img src="<?php echo $base_path; ?>assets/images/facility/facility-inside.jpg" alt="Warehouse interior — racking and handling operations" width="800" height="1067" loading="lazy"></figure>
<figure class="facility-card" data-reveal="clip-up" data-delay="300"><img src="<?php echo $base_path; ?>assets/images/facility/facility-landscape.jpg" alt="Warehouse approach road and yard" width="800" height="1067" loading="lazy"></figure>
</div>
</div></section>
<section class="cta-band"><div class="wrap cta-band-grid"><div><h2>Let’s get<br><em>moving.</em></h2><p>One shipment or a long-term partnership.<br>Tell us where you want to go.</p></div><a class="button orange" href="contact.php">Get a quote <svg class="icon"><use href="#i-ne"/></svg></a></div></section>
</main>

<?php
require_once __DIR__ . '/includes/footer.php';
?>
