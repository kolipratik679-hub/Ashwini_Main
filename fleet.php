<?php
$page_title = 'Fleet & Infrastructure | 500+ Owned Vehicles — Ashwini Logistics Solutions';
$page_description = 'Explore Ashwini Logistics fleet and infrastructure: 500+ company-owned GPS-tracked vehicles, dedicated maintenance workshops, and strategic hubs across India.';
$current_page = 'fleet';

require_once __DIR__ . '/includes/header.php';
?>

<main id="main">
<section class="page-hero">
<div class="wrap">
<span class="mini-label" data-reveal="fade-up">FLEET &amp; INFRASTRUCTURE</span>
<h1 data-reveal="fade-up" data-delay="100">Capacity we control.<br><b>500+ owned vehicles.</b></h1>
<p class="hero-sub" data-reveal="fade-up" data-delay="200">Direct responsibility from the wheels to the steering. Our company-owned fleet and strategic maintenance infrastructure ensure predictable schedules and absolute accountability.</p>
</div>
</section>

<!-- Proof Stats -->
<section class="proof" style="background: #0c2330; border-top: 1px solid rgba(255,255,255,0.12); padding: 36px 0;">
<div class="wrap proof-grid" data-reveal="fade-up">
<div class="proof-intro"><span class="eyebrow" style="color: var(--orange);">BUILT FOR SCALE</span><p style="font-size: 22px; font-weight: 500;">Engineered for high-volume corridors and sensitive industrial freight.</p></div>
<div class="stat" data-reveal="fade-left" data-delay="100"><strong>500<span>+</span></strong><span>OWNED FLEET UNITS</span></div>
<div class="stat" data-reveal="fade-up" data-delay="200"><strong>100<span>%</span></strong><span>GTROPY GPS EQUIPPED</span></div>
<div class="stat" data-reveal="fade-right" data-delay="300"><strong>24<span>/7</span></strong><span>MAINTENANCE WORKSHOPS</span></div>
</div>
</section>

<!-- Fleet Categories -->
<section class="section">
<div class="wrap">
<div class="intro-heading" style="margin-bottom: 48px;" data-reveal="fade-up">
    <div class="eyebrow"><span></span> DIVERSIFIED ASSETS</div>
    <h2>Diverse fleet capacity<br><span>matched to your cargo demands.</span></h2>
    <div class="intro-copy">
        <p>Whether moving high-speed FMCG goods, sensitive pharmaceuticals, heavy industrial project machinery or bulk liquids, our diversified fleet delivers the right vehicle for every requirement.</p>
    </div>
</div>

<div class="solutions-grid" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(320px, 1fr)); gap: 24px;">
    <article class="sol-card" data-reveal="fade-left" data-delay="100" style="background: #ffffff; border: 1px solid #e2e8f0; border-radius: 10px; padding: 28px; box-shadow: 0 4px 20px rgba(16,44,58,0.05); transition: transform 0.3s ease, box-shadow 0.3s ease;">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 16px;">
            <span class="mini-label" style="background: rgba(250,107,57,0.12); color: var(--orange); padding: 4px 10px; border-radius: 4px; font-weight: 700;">LONG-HAUL FREIGHT</span>
            <svg class="icon" style="color: var(--navy); width: 24px; height: 24px;"><use href="#i-truck"/></svg>
        </div>
        <h3 style="font-size: 22px; color: var(--navy); margin-bottom: 10px;">Multi-Axle &amp; Heavy Linehauls</h3>
        <p style="font-size: 15.5px; color: var(--muted); line-height: 1.6; margin-bottom: 18px;">High-capacity 10-wheel, 12-wheel, and 14-wheel multi-axle trucks designed for non-stop interstate linehauls with maximum payload efficiency.</p>
        <div style="display: flex; flex-wrap: wrap; gap: 8px; margin-bottom: 18px;">
            <span style="font-size: 12px; background: #f1f5f9; color: #334155; padding: 4px 10px; border-radius: 14px; font-weight: 600;">25–35 MT Payload</span>
            <span style="font-size: 12px; background: #f1f5f9; color: #334155; padding: 4px 10px; border-radius: 14px; font-weight: 600;">Sealed All-Weather</span>
            <span style="font-size: 12px; background: #f1f5f9; color: #334155; padding: 4px 10px; border-radius: 14px; font-weight: 600;">Dual Driver Crews</span>
        </div>
        <a href="contact.php" class="text-link" style="font-size: 14px; font-weight: 700; color: var(--orange);">Request multi-axle capacity <svg class="icon" style="width: 14px; height: 14px;"><use href="#i-ne"/></svg></a>
    </article>

    <article class="sol-card" data-reveal="fade-right" data-delay="200" style="background: #ffffff; border: 1px solid #e2e8f0; border-radius: 10px; padding: 28px; box-shadow: 0 4px 20px rgba(16,44,58,0.05); transition: transform 0.3s ease, box-shadow 0.3s ease;">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 16px;">
            <span class="mini-label" style="background: rgba(250,107,57,0.12); color: var(--orange); padding: 4px 10px; border-radius: 4px; font-weight: 700;">CONTAINER LOGISTICS</span>
            <svg class="icon" style="color: var(--navy); width: 24px; height: 24px;"><use href="#i-box"/></svg>
        </div>
        <h3 style="font-size: 22px; color: var(--navy); margin-bottom: 10px;">Port &amp; Domestic Container Trailers</h3>
        <p style="font-size: 15.5px; color: var(--muted); line-height: 1.6; margin-bottom: 18px;">Specialized skeletals and flatbed trailers operating 24/7 between JNPT/Nhava Sheva, Mundra, Chennai and inland container depots.</p>
        <div style="display: flex; flex-wrap: wrap; gap: 8px; margin-bottom: 18px;">
            <span style="font-size: 12px; background: #f1f5f9; color: #334155; padding: 4px 10px; border-radius: 14px; font-weight: 600;">20ft / 40ft / High-Cube</span>
            <span style="font-size: 12px; background: #f1f5f9; color: #334155; padding: 4px 10px; border-radius: 14px; font-weight: 600;">Twist-Lock Certified</span>
            <span style="font-size: 12px; background: #f1f5f9; color: #334155; padding: 4px 10px; border-radius: 14px; font-weight: 600;">Port Clearance Desk</span>
        </div>
        <a href="<?php echo $base_path; ?>solutions/containerised-cargo.php" class="text-link" style="font-size: 14px; font-weight: 700; color: var(--orange);">Explore container fleet <svg class="icon" style="width: 14px; height: 14px;"><use href="#i-ne"/></svg></a>
    </article>

    <article class="sol-card" data-reveal="fade-left" data-delay="150" style="background: #ffffff; border: 1px solid #e2e8f0; border-radius: 10px; padding: 28px; box-shadow: 0 4px 20px rgba(16,44,58,0.05); transition: transform 0.3s ease, box-shadow 0.3s ease;">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 16px;">
            <span class="mini-label" style="background: rgba(250,107,57,0.12); color: var(--orange); padding: 4px 10px; border-radius: 4px; font-weight: 700;">PROJECT CARGO</span>
            <svg class="icon" style="color: var(--navy); width: 24px; height: 24px;"><use href="#i-shield"/></svg>
        </div>
        <h3 style="font-size: 22px; color: var(--navy); margin-bottom: 10px;">Hydraulic Axles &amp; Low-Bed Trailers</h3>
        <p style="font-size: 15.5px; color: var(--muted); line-height: 1.6; margin-bottom: 18px;">Heavy-duty modular hydraulic axles for Over-Dimensional Cargo (ODC), plant equipment, power transformers, and precision machinery.</p>
        <div style="display: flex; flex-wrap: wrap; gap: 8px; margin-bottom: 18px;">
            <span style="font-size: 12px; background: #f1f5f9; color: #334155; padding: 4px 10px; border-radius: 14px; font-weight: 600;">Up to 150+ MT</span>
            <span style="font-size: 12px; background: #f1f5f9; color: #334155; padding: 4px 10px; border-radius: 14px; font-weight: 600;">Route Survey &amp; Escorts</span>
            <span style="font-size: 12px; background: #f1f5f9; color: #334155; padding: 4px 10px; border-radius: 14px; font-weight: 600;">Civil &amp; RTO Clearances</span>
        </div>
        <a href="contact.php" class="text-link" style="font-size: 14px; font-weight: 700; color: var(--orange);">Plan project cargo <svg class="icon" style="width: 14px; height: 14px;"><use href="#i-ne"/></svg></a>
    </article>

    <article class="sol-card" data-reveal="fade-right" data-delay="250" style="background: #ffffff; border: 1px solid #e2e8f0; border-radius: 10px; padding: 28px; box-shadow: 0 4px 20px rgba(16,44,58,0.05); transition: transform 0.3s ease, box-shadow 0.3s ease;">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 16px;">
            <span class="mini-label" style="background: rgba(250,107,57,0.12); color: var(--orange); padding: 4px 10px; border-radius: 4px; font-weight: 700;">BULK LIQUIDS</span>
            <svg class="icon" style="color: var(--navy); width: 24px; height: 24px;"><use href="#i-truck"/></svg>
        </div>
        <h3 style="font-size: 22px; color: var(--navy); margin-bottom: 10px;">Dedicated Chemical &amp; Food-Grade Tankers</h3>
        <p style="font-size: 15.5px; color: var(--muted); line-height: 1.6; margin-bottom: 18px;">Insulated stainless-steel and mild-steel tankers engineered for chemical manufacturers, edible oil brands, and liquid raw materials.</p>
        <div style="display: flex; flex-wrap: wrap; gap: 8px; margin-bottom: 18px;">
            <span style="font-size: 12px; background: #f1f5f9; color: #334155; padding: 4px 10px; border-radius: 14px; font-weight: 600;">SS304 / SS316 Food-Grade</span>
            <span style="font-size: 12px; background: #f1f5f9; color: #334155; padding: 4px 10px; border-radius: 14px; font-weight: 600;">Pressure-Tested Valves</span>
            <span style="font-size: 12px; background: #f1f5f9; color: #334155; padding: 4px 10px; border-radius: 14px; font-weight: 600;">CIP Sanitization</span>
        </div>
        <a href="<?php echo $base_path; ?>solutions/tanker-transport.php" class="text-link" style="font-size: 14px; font-weight: 700; color: var(--orange);">Explore tanker transport <svg class="icon" style="width: 14px; height: 14px;"><use href="#i-ne"/></svg></a>
    </article>
</div>

<!-- Facilities & In-House Workshops Gallery -->
<div style="margin-top: 80px;">
    <div style="margin-bottom: 30px;" data-reveal="fade-up">
        <span class="mini-label">MAINTENANCE &amp; HUB INFRASTRUCTURE</span>
        <h2 style="font-size: 32px; margin: 8px 0 0; color: #102a38;">In-House Workshops &amp; Operating Facilities</h2>
        <p style="color: #57606a; margin-top: 8px; font-size: 17px; max-width: 650px;">Zero reliance on external repair delays. Our dedicated workshop facilities conduct regular fitness inspections, tyre balancing and engine diagnostics.</p>
    </div>

    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 24px;">
        <div class="facility-card-item" data-reveal="clip-up" data-delay="100" style="border-radius: 10px; overflow: hidden; border: 1px solid #e1e4e8; background: #fff; box-shadow: 0 4px 16px rgba(16,44,58,0.06); transition: transform 0.3s ease;">
            <div style="height: 230px; overflow: hidden; background: #0b202c;">
                <img src="<?php echo $base_path; ?>assets/facility/facility.jpg" alt="Ashwini Logistics Hub Facility" style="width: 100%; height: 100%; object-fit: cover; transition: transform 0.4s ease;" onerror="this.src='<?php echo $base_path; ?>assets/images/facility/facility.jpg'">
            </div>
            <div style="padding: 20px;">
                <span style="font-size: 11px; font-weight: 800; color: var(--orange); letter-spacing: 1.2px; text-transform: uppercase;">STRATEGIC TERMINAL</span>
                <h4 style="margin: 6px 0 8px; font-size: 18px; color: #102a38; font-weight: 700;">Central Operating Hub</h4>
                <p style="margin: 0; font-size: 14px; color: #57606a; line-height: 1.6;">Primary linehaul dispatch terminal handling daily 24/7 convoy departures and driver crew safety briefings.</p>
            </div>
        </div>

        <div class="facility-card-item" data-reveal="clip-up" data-delay="200" style="border-radius: 10px; overflow: hidden; border: 1px solid #e1e4e8; background: #fff; box-shadow: 0 4px 16px rgba(16,44,58,0.06); transition: transform 0.3s ease;">
            <div style="height: 230px; overflow: hidden; background: #0b202c;">
                <img src="<?php echo $base_path; ?>assets/facility/facility-inside.jpg" alt="Ashwini Logistics In-House Workshop" style="width: 100%; height: 100%; object-fit: cover; transition: transform 0.4s ease;" onerror="this.src='<?php echo $base_path; ?>assets/images/facility/facility-inside.jpg'">
            </div>
            <div style="padding: 20px;">
                <span style="font-size: 11px; font-weight: 800; color: var(--orange); letter-spacing: 1.2px; text-transform: uppercase;">PREVENTIVE MAINTENANCE</span>
                <h4 style="margin: 6px 0 8px; font-size: 18px; color: #102a38; font-weight: 700;">Dedicated In-House Workshop</h4>
                <p style="margin: 0; font-size: 14px; color: #57606a; line-height: 1.6;">Full-service hydraulic repair bays, computer diagnostics, wheel balancing and pre-trip mechanical certifications.</p>
            </div>
        </div>

        <div class="facility-card-item" data-reveal="clip-up" data-delay="300" style="border-radius: 10px; overflow: hidden; border: 1px solid #e1e4e8; background: #fff; box-shadow: 0 4px 16px rgba(16,44,58,0.06); transition: transform 0.3s ease;">
            <div style="height: 230px; overflow: hidden; background: #0b202c;">
                <img src="<?php echo $base_path; ?>assets/facility/facility-landscape.jpg" alt="Logistics Park Staging Yards" style="width: 100%; height: 100%; object-fit: cover; transition: transform 0.4s ease;" onerror="this.src='<?php echo $base_path; ?>assets/images/facility/facility-landscape.jpg'">
            </div>
            <div style="padding: 20px;">
                <span style="font-size: 11px; font-weight: 800; color: var(--orange); letter-spacing: 1.2px; text-transform: uppercase;">TRANSIT YARDS</span>
                <h4 style="margin: 6px 0 8px; font-size: 18px; color: #102a38; font-weight: 700;">Transit Staging Yards</h4>
                <p style="margin: 0; font-size: 14px; color: #57606a; line-height: 1.6;">Secure, flood-lit paved parking and transshipment aprons across prime freight corridors with 24/7 security.</p>
            </div>
        </div>
    </div>
</div>

<!-- Telematics Banner -->
<div class="telematics-sweep" data-reveal="fade-up" style="margin-top: 60px; background: linear-gradient(135deg, #0b202c 0%, #102a38 100%); color: #ffffff; border-radius: 14px; padding: 42px; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 24px; box-shadow: 0 16px 40px rgba(11,32,44,0.3); border: 1px solid rgba(255,255,255,0.08);">
    <div style="max-width: 620px;">
        <div style="display: flex; align-items: center; gap: 10px; margin-bottom: 8px;">
            <span style="display: inline-block; width: 8px; height: 8px; border-radius: 50%; background: #22c55e; box-shadow: 0 0 10px #22c55e;"></span>
            <span class="mini-label" style="color: #ff8559; letter-spacing: 1.2px;">LIVE TELEMATICS · 100% FLEET CONNECTED</span>
        </div>
        <h3 style="color: #ffffff; font-size: 26px; margin: 4px 0 12px; font-weight: 600;">Powered by Gtropy Fleet GPS &amp; CTYF ERP</h3>
        <p style="color: #cbd5e1; font-size: 15px; margin: 0; line-height: 1.7;">
            Every single truck in our fleet sends continuous telematics pings. Speed monitoring, route adherence, geofencing and instant SOS alerts guarantee maximum cargo safety.
        </p>
    </div>
    <div style="display: flex; gap: 14px; flex-wrap: wrap;">
        <a href="tracking.php" class="button orange" style="padding: 13px 26px;">Track a Consignment <svg class="icon"><use href="#i-ne"/></svg></a>
        <a href="contact.php" class="button" style="background: rgba(255,255,255,0.08); border: 1px solid rgba(255,255,255,0.25); color: #fff; padding: 13px 26px;">Request Fleet Capacity</a>
    </div>
</div>

</div>
</section>
</main>

<?php
require_once __DIR__ . '/includes/footer.php';
?>
