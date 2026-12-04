'use strict';
const menuButton = document.querySelector('.menu-toggle');
const nav = document.querySelector('#navigation');
function closeMenu() { if (!nav || !menuButton) return; nav.classList.remove('open'); menuButton.setAttribute('aria-expanded', 'false'); menuButton.setAttribute('aria-label', 'Open menu'); }
if (menuButton && nav) {
  menuButton.addEventListener('click', () => { const open = menuButton.getAttribute('aria-expanded') !== 'true'; nav.classList.toggle('open', open); menuButton.setAttribute('aria-expanded', String(open)); menuButton.setAttribute('aria-label', open ? 'Close menu' : 'Open menu'); });
  nav.addEventListener('click', e => { if (e.target.closest('a')) closeMenu(); });
  document.addEventListener('keydown', e => { if (e.key === 'Escape' && nav.classList.contains('open')) { closeMenu(); menuButton.focus(); } });
  document.addEventListener('click', e => { if (!e.target.closest('.header')) closeMenu(); });
  window.matchMedia('(min-width: 851px)').addEventListener('change', e => { if (e.matches) closeMenu(); });
}

const fleet = {
  trucks: { code: '01 / ROAD TRANSPORT', kicker: 'THE EVERYDAY ENGINE OF INDUSTRY', title: 'Big on capacity.\nPersonal on commitment.', copy: 'Full-truckload or part-load, our trucks connect businesses across India. Flexible road transport backed by an owned fleet and people who know your route.', pills: ['Full-truckload', 'Part-load', 'Pan-India routes'], service: 'Logistics', link: 'Find your transport solution' },
  containers: { code: '02 / CONTAINERISED CARGO', kicker: 'PROTECTION FROM ORIGIN TO DESTINATION', title: 'Sealed for the journey.\nReady for the road.', copy: 'Containerised movement for sensitive and high-value freight. Sealed, tracked and transported door to door, with the accountability of our own fleet behind every shipment.', pills: ['Sealed movement', 'Door-to-door', 'Vehicle tracking'], service: 'Containerised Cargo', link: 'Plan your container movement' },
  tankers: { code: '03 / TANKER TRANSPORT', kicker: 'A FLEET BUILT FOR DIFFERENT NEEDS', title: 'Your cargo requirement.\nThe right conversation.', copy: 'Tanker transport is part of our pan-India fleet offering. Share your cargo, route and handling requirements with our team so we can discuss the right vehicle for your movement.', pills: ['Tanker fleet', 'Route planning', 'Dedicated enquiry'], service: 'Tankers', link: 'Discuss your tanker requirement' }
};
const fleetTabs = [...document.querySelectorAll('[data-fleet]')];
if (fleetTabs.length) {
  function selectFleet(key) {
    const data = fleet[key];
    fleetTabs.forEach(tab => { const active = tab.dataset.fleet === key; tab.setAttribute('aria-selected', String(active)); tab.tabIndex = active ? 0 : -1; const v = document.querySelector('#vehicle-' + tab.dataset.fleet); if (v) v.toggleAttribute('hidden', !active); });
    const fp = document.querySelector('#fleet-panel'); if (fp) fp.setAttribute('aria-labelledby', 'tab-' + key);
    const vi = document.querySelector('#vehicle-illustration'); if (vi) vi.setAttribute('aria-label', 'Illustration of a ' + (key === 'tankers' ? 'tanker truck' : key === 'containers' ? 'container truck' : 'freight truck'));
    const vc = document.querySelector('#vehicle-code'); if (vc) vc.textContent = data.code;
    const fk = document.querySelector('#fleet-kicker'); if (fk) fk.textContent = data.kicker;
    const title = document.querySelector('#fleet-title'); 
    if (title) {
      title.replaceChildren();
      data.title.split('\n').forEach((line, i) => { if (i) title.append(document.createElement('br')); title.append(document.createTextNode(line)); });
    }
    const fc = document.querySelector('#fleet-copy'); if (fc) fc.textContent = data.copy;
    const fpills = document.querySelector('#fleet-pills'); 
    if (fpills) fpills.replaceChildren(...data.pills.map(text => { const span = document.createElement('span'); span.textContent = text; return span; }));
    const link = document.querySelector('#fleet-enquiry'); 
    if (link) { link.firstChild.textContent = data.link + ' '; link.dataset.service = data.service; }
  }
  fleetTabs.forEach((tab, index) => {
    tab.addEventListener('click', () => selectFleet(tab.dataset.fleet));
    tab.addEventListener('keydown', e => {
      let next;
      if (e.key === 'ArrowRight') next = (index + 1) % fleetTabs.length;
      if (e.key === 'ArrowLeft') next = (index - 1 + fleetTabs.length) % fleetTabs.length;
      if (e.key === 'Home') next = 0;
      if (e.key === 'End') next = fleetTabs.length - 1;
      if (next !== undefined) { e.preventDefault(); fleetTabs[next].focus(); selectFleet(fleetTabs[next].dataset.fleet); }
    });
  });
}

const branches = {
  north: ['Delhi', 'Noida', 'Nuh', 'Neemrana', 'Alwar'],
  west: ['Nhava Sheva / JNPT', 'Indore', 'Solapur', 'Pune', 'Wada', 'Aurangabad', 'Lonand', 'Jalgaon', 'Goa', 'Vapi', 'Navi Mumbai', 'Ankleshwar', 'Mundra'],
  south: ['Hyderabad', 'Chennai', 'Bengaluru', 'Kurnool'],
  east: ['Haldia', 'Kolkata']
};
const allBranches = ['Delhi', 'Noida', 'Nuh', 'Neemrana', 'Alwar', 'Nhava Sheva / JNPT', 'Indore', 'Solapur', 'Pune', 'Wada', 'Aurangabad', 'Lonand', 'Jalgaon', 'Goa', 'Vapi', 'Navi Mumbai', 'Ankleshwar', 'Mundra', 'Hyderabad', 'Chennai', 'Bengaluru', 'Kurnool', 'Haldia', 'Kolkata'];
if (document.querySelector('#branch-list')) {
  document.querySelectorAll('[data-region]').forEach(button => button.addEventListener('click', () => {
    const region = button.dataset.region;
    document.querySelectorAll('[data-region]').forEach(b => { const active = b === button; b.classList.toggle('active', active); b.setAttribute('aria-pressed', String(active)); });
    const bl = document.querySelector('#branch-list');
    if (bl) bl.textContent = (region === 'all' ? allBranches : branches[region]).join(' · ');
    document.querySelectorAll('.map-dot-group').forEach(g => g.classList.toggle('dimmed', region !== 'all' && g.dataset.mapRegion !== region));
  }));
}

const yearEl = document.querySelector('#year');
if (yearEl) yearEl.textContent = new Date().getFullYear();

/* --- Solutions nav dropdown (touch/click + a11y) --- */
document.querySelectorAll('.nav-drop').forEach(drop => {
  const btn = drop.querySelector('.nav-drop-btn');
  if (!btn) return;
  function setOpen(open) { if (open) { document.querySelectorAll('.nav-drop').forEach(other => { if (other !== drop) { other.classList.remove('open'); const otherBtn = other.querySelector('.nav-drop-btn'); if (otherBtn) otherBtn.setAttribute('aria-expanded', 'false'); } }); } drop.classList.toggle('open', open); btn.setAttribute('aria-expanded', String(open)); }
  btn.addEventListener('click', e => { e.preventDefault(); setOpen(btn.getAttribute('aria-expanded') !== 'true'); });
  drop.addEventListener('keydown', e => { if (e.key === 'Escape' && btn.getAttribute('aria-expanded') === 'true') { setOpen(false); btn.focus(); } });
  document.addEventListener('click', e => { if (!drop.contains(e.target)) setOpen(false); });
  drop.addEventListener('focusout', e => { if (!drop.contains(e.relatedTarget)) setOpen(false); });
});

/* --- Get a Quote form: per-service fields + PHP AJAX mailer --- */
const enquiryForm = document.querySelector('#enquiry-form');
if (enquiryForm) {
  const serviceSelect = enquiryForm.querySelector('#service');
  const svcPanels = [...enquiryForm.querySelectorAll('.svc-fields')];
  const requiredIn = panel => panel ? [...panel.querySelectorAll('[name]')] : [];
  function syncServiceFields() {
    const val = serviceSelect.value;
    svcPanels.forEach(panel => {
      const show = panel.dataset.service === val;
      panel.hidden = !show;
      requiredIn(panel).forEach(inp => { if (show) inp.setAttribute('required', ''); else inp.removeAttribute('required'); });
    });
  }
  if (serviceSelect) {
    serviceSelect.addEventListener('change', syncServiceFields);
    syncServiceFields();
  }

  const status = enquiryForm.querySelector('#form-status');
  const copyBtn = enquiryForm.querySelector('#copy-enquiry');
  const submitBtn = enquiryForm.querySelector('button[type="submit"]');

  function labelFor(input) {
    const label = enquiryForm.querySelector('label[for="' + input.id + '"]');
    return label ? label.textContent.replace(/\s*\*\s*$/, '').trim() : input.name;
  }

  enquiryForm.addEventListener('submit', function(e) {
    if (window.contactFormsHandledInPage) return;
    e.preventDefault();
    if (!enquiryForm.reportValidity()) return;

    if (submitBtn) {
      submitBtn.disabled = true;
      submitBtn.innerHTML = 'Sending enquiry... <svg class="icon"><use href="#i-ne"/></svg>';
    }

    const formData = new FormData(enquiryForm);
    const lines = [];
    enquiryForm.querySelectorAll('input[name], select[name], textarea[name]').forEach(input => {
      if (input.closest('.svc-fields') && input.closest('.svc-fields').hidden) return;
      if (!input.value.trim()) return;
      lines.push(labelFor(input) + ': ' + input.value.trim());
    });
    const summaryText = lines.join('\n');

    fetch(enquiryForm.action || 'mail_handler.php', {
      method: 'POST',
      body: formData
    })
    .then(res => res.json())
    .then(data => {
      if (submitBtn) {
        submitBtn.disabled = false;
        submitBtn.innerHTML = 'Send your enquiry <svg class="icon"><use href="#i-ne"/></svg>';
      }
      if (data.success) {
        if (status) {
          status.style.display = 'block';
          status.style.background = '#e6f4ea';
          status.style.color = '#137333';
          status.style.padding = '14px 18px';
          status.style.borderRadius = '6px';
          status.style.marginTop = '16px';
          status.textContent = data.message || 'Thank you for sharing your requirement. Our team will review the details and contact you shortly.';
          status.hidden = false;
        }
        if (copyBtn) {
          copyBtn.hidden = false;
          copyBtn.dataset.summary = summaryText;
        }
        enquiryForm.reset();
        if (serviceSelect) syncServiceFields();
      } else {
        if (status) {
          status.style.display = 'block';
          status.style.background = '#fce8e6';
          status.style.color = '#c5221f';
          status.style.padding = '14px 18px';
          status.style.borderRadius = '6px';
          status.style.marginTop = '16px';
          status.textContent = data.message || 'An error occurred while submitting. Please call us directly.';
          status.hidden = false;
        }
      }
    })
    .catch(err => {
      console.error('Submission error:', err);
      if (submitBtn) {
        submitBtn.disabled = false;
        submitBtn.innerHTML = 'Send your enquiry <svg class="icon"><use href="#i-ne"/></svg>';
      }
      // Mailto fallback if network or local server is completely offline
      const body = encodeURIComponent(summaryText);
      const subject = encodeURIComponent('Logistics enquiry — ' + (enquiryForm.querySelector('#company').value.trim() || enquiryForm.querySelector('#name').value.trim()));
      if (status) {
        status.style.display = 'block';
        status.style.background = '#e6f4ea';
        status.style.color = '#137333';
        status.style.padding = '14px 18px';
        status.style.borderRadius = '6px';
        status.style.marginTop = '16px';
        status.textContent = 'Enquiry prepared. Redirecting to your default mail application...';
        status.hidden = false;
      }
      window.location.href = 'mailto:info@ashwinilogistics.in?subject=' + subject + '&body=' + body;
    });
  });

  if (copyBtn) {
    copyBtn.addEventListener('click', () => {
      const text = copyBtn.dataset.summary || (status ? status.textContent : '');
      const done = () => { copyBtn.textContent = 'Copied ✓'; setTimeout(() => { copyBtn.textContent = 'Copy enquiry text'; }, 2000); };
      if (navigator.clipboard && navigator.clipboard.writeText) navigator.clipboard.writeText(text).then(done, done);
      else done();
    });
  }
}

/* ==========================================================================
   Ashwini Logistics - Trending Animations & Smooth Interaction Engine
   ========================================================================== */
(function() {
  const isReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

  /* --- 1. Reading Scroll Progress Bar --- */
  let progressBar = document.getElementById('scroll-progress');
  if (!progressBar) {
    progressBar = document.createElement('div');
    progressBar.id = 'scroll-progress';
    progressBar.setAttribute('aria-hidden', 'true');
    document.body.prepend(progressBar);
  }

  /* --- 2. Dynamic Sticky Header & Scroll Position Tracking --- */
  const header = document.querySelector('.header');
  let lastScrollY = window.scrollY;
  let ticking = false;

  function onScrollTick() {
    const currentY = window.scrollY;
    const maxScroll = document.documentElement.scrollHeight - window.innerHeight;
    
    // Update progress bar width
    if (progressBar && maxScroll > 0) {
      const pct = Math.min(100, Math.max(0, (currentY / maxScroll) * 100));
      progressBar.style.width = pct.toFixed(2) + '%';
    }

    // Toggle frosted header styling
    if (header) {
      header.classList.toggle('header-scrolled', currentY > 40);
    }

    // Toggle Back-to-Top button
    if (floatTopBtn) {
      floatTopBtn.classList.toggle('visible', currentY > 350);
    }

    // Scroll Direction Tracking for Dynamic Marquee
    // Scrolling down -> normal right-to-left. Scrolling up -> left-to-right (reversed)
    const isScrollingUp = currentY < lastScrollY - 2;
    const isScrollingDown = currentY > lastScrollY + 2;
    if (isScrollingUp || isScrollingDown) {
      document.querySelectorAll('.marquee-track').forEach(track => {
        if (isScrollingUp) {
          track.classList.add('marquee-reverse');
        } else {
          track.classList.remove('marquee-reverse');
        }
      });
    }

    lastScrollY = currentY;
    ticking = false;
  }

  window.addEventListener('scroll', () => {
    if (!ticking) {
      window.requestAnimationFrame(onScrollTick);
      ticking = true;
    }
  }, { passive: true });

  /* --- 3. Floating Quick Actions (Back-to-Top & Direct Call) --- */
  let floatActions = document.querySelector('.floating-actions');
  let floatTopBtn = null;
  if (!floatActions) {
    floatActions = document.createElement('div');
    floatActions.className = 'floating-actions';
    floatActions.innerHTML = `
      <a href="tel:+912240312345" class="btn-float-call" aria-label="Call Ashwini Logistics Helpdesk" title="Call Ashwini Logistics">
        <svg class="icon" style="width: 20px; height: 20px;"><use href="#i-phone"/></svg>
      </a>
      <button type="button" class="btn-float-top" aria-label="Back to top of page" title="Back to top">
        <svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M18 15l-6-6-6 6"/></svg>
      </button>
    `;
    document.body.appendChild(floatActions);
    floatTopBtn = floatActions.querySelector('.btn-float-top');
    if (floatTopBtn) {
      floatTopBtn.addEventListener('click', () => {
        window.scrollTo({ top: 0, behavior: isReducedMotion ? 'auto' : 'smooth' });
      });
    }
  }

  /* --- 4. Scroll Reveal Engine with Staggered Cascades --- */
  const revealSelectors = [
    '.section-heading',
    '.intro-top',
    '.promise-row > div',
    '.service-card',
    '.highlight-card',
    '.pcard',
    '.why-grid article',
    '.stat',
    '.timeline article',
    '.warehouse-visual',
    '.warehouse-copy',
    '.cta-band-grid'
  ];

  const elementsToReveal = document.querySelectorAll(revealSelectors.join(', '));
  
  // Auto-assign multi-directional reveals (alternating left, right, up) to grouped cards
  document.querySelectorAll('.service-grid, .highlights-grid, .why-grid, .detail-grid, .values-grid, .promise-row, .proof-grid, .solutions-grid, .region-grid, .team-grid').forEach(grid => {
    const children = grid.children;
    Array.from(children).forEach((child, index) => {
      if (!child.hasAttribute('data-reveal')) {
        // Multi-directional alternating reveal pattern:
        // Even index from left, odd index from right, multiples of 3 from up
        let revealType = 'fade-up';
        if (index % 3 === 0) revealType = 'fade-left';
        else if (index % 3 === 1) revealType = 'fade-right';
        else revealType = 'fade-up';

        child.setAttribute('data-reveal', revealType);
        const delay = Math.min((index % 4) * 90 + 80, 400);
        child.setAttribute('data-delay', String(delay));
      }
    });
  });

  elementsToReveal.forEach(el => {
    if (!el.hasAttribute('data-reveal')) {
      el.setAttribute('data-reveal', 'fade-up');
    }
  });

  if (!isReducedMotion && 'IntersectionObserver' in window) {
    const revealObserver = new IntersectionObserver((entries, obs) => {
      entries.forEach(entry => {
        if (entry.isIntersecting) {
          entry.target.classList.add('is-revealed');
          obs.unobserve(entry.target);
        }
      });
    }, {
      rootMargin: '0px 0px -40px 0px',
      threshold: 0.12
    });

    document.querySelectorAll('[data-reveal]').forEach(el => revealObserver.observe(el));
  } else {
    // If reduced motion is preferred or observer not supported, reveal immediately
    document.querySelectorAll('[data-reveal]').forEach(el => el.classList.add('is-revealed'));
  }

  /* --- 5. Dynamic Stat Counters Animation (CountUp) --- */
  function parseStat(str) {
    const clean = str.trim();
    const match = clean.match(/^([\d,]+)(\+?.*)$/);
    if (!match) return null;
    const num = parseInt(match[1].replace(/,/g, ''), 10);
    if (isNaN(num)) return null;
    return {
      number: num,
      suffix: match[2] || '',
      hasComma: match[1].includes(',')
    };
  }

  const statTargets = [];
  document.querySelectorAll('.stat strong, .fleet-total strong, .network-stat strong').forEach(el => {
    const parsed = parseStat(el.textContent);
    if (parsed) {
      statTargets.push({
        element: el,
        target: parsed.number,
        suffix: parsed.suffix,
        hasComma: parsed.hasComma,
        parent: el.closest('.stat, .fleet-total, .network-stat')
      });
      // Set initial 0 value
      el.textContent = '0' + parsed.suffix;
    }
  });

  if (statTargets.length && !isReducedMotion && 'IntersectionObserver' in window) {
    const countObserver = new IntersectionObserver((entries, obs) => {
      entries.forEach(entry => {
        if (entry.isIntersecting) {
          const item = statTargets.find(s => s.element === entry.target || (s.parent && s.parent === entry.target));
          if (item) {
            animateCount(item);
            obs.unobserve(entry.target);
          }
        }
      });
    }, { threshold: 0.2 });

    statTargets.forEach(item => countObserver.observe(item.parent || item.element));
  } else {
    statTargets.forEach(item => {
      item.element.textContent = (item.hasComma ? item.target.toLocaleString('en-IN') : item.target) + item.suffix;
    });
  }

  function animateCount(item) {
    const duration = 1600; // 1.6 seconds
    const start = performance.now();
    const target = item.target;

    function step(now) {
      const elapsed = now - start;
      const progress = Math.min(elapsed / duration, 1);
      // Ease out cubic
      const eased = 1 - Math.pow(1 - progress, 3);
      const current = Math.floor(eased * target);

      const formatted = item.hasComma ? current.toLocaleString('en-IN') : String(current);
      item.element.textContent = formatted + item.suffix;

      if (progress < 1) {
        window.requestAnimationFrame(step);
      } else {
        const finalFormatted = item.hasComma ? target.toLocaleString('en-IN') : String(target);
        item.element.textContent = finalFormatted + item.suffix;
        if (item.parent) item.parent.classList.add('counter-active');
      }
    }

    window.requestAnimationFrame(step);
  }

  /* --- 6. FAQ Smooth Accordion on Solution Pages --- */
  document.querySelectorAll('.faq-list dt').forEach(dt => {
    const parent = dt.parentElement;
    const dd = parent ? parent.querySelector('dd') : null;
    if (dd && !dd.querySelector('.faq-inner')) {
      const inner = document.createElement('div');
      inner.className = 'faq-inner';
      while (dd.firstChild) inner.appendChild(dd.firstChild);
      dd.appendChild(inner);
    }
    dt.setAttribute('role', 'button');
    dt.setAttribute('tabindex', '0');
    dt.setAttribute('aria-expanded', 'false');
    const toggleFaq = () => {
      if (!parent) return;
      const open = parent.classList.toggle('faq-open');
      dt.setAttribute('aria-expanded', String(open));
    };
    dt.addEventListener('click', toggleFaq);
    dt.addEventListener('keydown', e => {
      if (e.key === 'Enter' || e.key === ' ') {
        e.preventDefault();
        toggleFaq();
      }
    });
  });

  /* --- 7. Scroll-Scrub Parallax Engine (Hero + Media Frames) --- */
  document.querySelectorAll('.page-hero .hero-bg, .page-hero .hero-img').forEach(el => {
    if (!el.hasAttribute('data-parallax')) el.setAttribute('data-parallax', 'hero');
  });

  const parallaxEls = isReducedMotion ? [] : [...document.querySelectorAll('[data-parallax]')];
  function updateParallax() {
    if (!parallaxEls.length || window.innerWidth <= 768) {
      parallaxEls.forEach(el => {
        el.style.removeProperty('--py');
        el.style.removeProperty('--ps');
      });
      return;
    }
    const vh = window.innerHeight || 900;
    const scrollY = window.scrollY;
    parallaxEls.forEach(el => {
      const mode = el.dataset.parallax;
      if (mode === 'hero') {
        const hero = el.closest('.page-hero');
        if (!hero) return;
        const h = hero.offsetHeight || vh;
        const progress = Math.min(1, Math.max(0, scrollY / h));
        el.style.setProperty('--py', (progress * 42).toFixed(1) + 'px');
        el.style.setProperty('--ps', (1.02 + progress * 0.06).toFixed(3));
      } else {
        const rect = el.getBoundingClientRect();
        if (rect.bottom < -60 || rect.top > vh + 60) return;
        const centerOffset = ((rect.top + rect.height * 0.5) / vh) - 0.5;
        el.style.setProperty('--py', (-centerOffset * 24).toFixed(1) + 'px');
        el.style.setProperty('--ps', '1.05');
      }
    });
  }

  window.addEventListener('scroll', () => {
    if (!isReducedMotion && parallaxEls.length) {
      window.requestAnimationFrame(updateParallax);
    }
  }, { passive: true });
  updateParallax();

  /* --- 8. Cursor Spotlight Micro-Interaction (Fine Pointer Desktop) --- */
  if (window.matchMedia('(hover: hover) and (pointer: fine)').matches) {
    document.querySelectorAll('.service-card, .highlight-card, .pcard, .hub-card, .sol-card, .logo-card').forEach(card => {
      if (!card.hasAttribute('data-spotlight')) card.setAttribute('data-spotlight', '');
      card.addEventListener('pointermove', e => {
        const rect = card.getBoundingClientRect();
        card.style.setProperty('--mx', (e.clientX - rect.left).toFixed(0) + 'px');
        card.style.setProperty('--my', (e.clientY - rect.top).toFixed(0) + 'px');
      });
    });
  }

  /* --- 9. Sticky Operations Scrollytelling Stage (.why-sticky-layout) --- */
  const stickyStage = document.querySelector('[data-sticky-stage]');
  if (stickyStage) {
    const steps = [...stickyStage.querySelectorAll('[data-ops-step]')];
    const frames = [...stickyStage.querySelectorAll('.ops-stage-frame')];
    const hudLabel = stickyStage.querySelector('#ops-hud-label');
    const hudStep = stickyStage.querySelector('#ops-hud-step');

    function activateStep(idx) {
      steps.forEach((s, i) => s.classList.toggle('is-active-step', i === idx));
      frames.forEach((f, i) => f.classList.toggle('is-active', i === idx));
      const activeStep = steps[idx];
      if (activeStep && hudLabel && hudStep) {
        hudLabel.textContent = activeStep.dataset.opsHud || 'ASHWINI OPERATIONS';
        hudStep.textContent = activeStep.dataset.opsNum || '01 / 04';
      }
    }

    if ('IntersectionObserver' in window && steps.length) {
      const stepObserver = new IntersectionObserver(entries => {
        entries.forEach(entry => {
          if (entry.isIntersecting) {
            const idx = steps.indexOf(entry.target);
            if (idx !== -1) activateStep(idx);
          }
        });
      }, { rootMargin: '-32% 0px -45% 0px', threshold: 0.1 });
      steps.forEach(s => stepObserver.observe(s));
    }
    steps.forEach((s, idx) => s.addEventListener('mouseenter', () => activateStep(idx)));
  }

  /* --- 10. Lazy Ambient Video Loops on Cards & Facility Vignettes --- */
  const saveData = navigator.connection && navigator.connection.saveData;
  if (!isReducedMotion && !saveData) {
    document.querySelectorAll('.service-card[data-hover-video], .facility-card[data-hover-video]').forEach(card => {
      const video = card.querySelector('video');
      if (!video) return;
      const playReel = () => {
        if (!video.getAttribute('src') && video.dataset.src) {
          video.src = video.dataset.src;
        }
        const p = video.play();
        if (p && p.catch) p.catch(() => {});
        card.classList.add('is-video-playing', 'is-reel-active');
      };
      const pauseReel = () => {
        video.pause();
        card.classList.remove('is-video-playing', 'is-reel-active');
      };
      card.addEventListener('mouseenter', playReel);
      card.addEventListener('mouseleave', pauseReel);
      if ('IntersectionObserver' in window && card.dataset.autoplayInview === 'true') {
        const vidObs = new IntersectionObserver(entries => {
          entries.forEach(e => e.isIntersecting ? playReel() : pauseReel());
        }, { threshold: 0.35 });
        vidObs.observe(card);
      }
    });
  }

  /* --- 11. Clients Page Sector Filter Tabs --- */
  const sectorTabs = [...document.querySelectorAll('.client-sector-tab')];
  if (sectorTabs.length) {
    const groups = [...document.querySelectorAll('.sector-group')];
    sectorTabs.forEach(tab => {
      tab.addEventListener('click', () => {
        const target = tab.dataset.sector;
        sectorTabs.forEach(t => {
          const active = t === tab;
          t.classList.toggle('active', active);
          t.setAttribute('aria-pressed', String(active));
        });
        groups.forEach(g => {
          g.hidden = target !== 'all' && g.dataset.sectorGroup !== target;
        });
      });
    });
  }

  // Initial scroll trigger check on load
  onScrollTick();
})();

