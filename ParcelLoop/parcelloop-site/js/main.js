/* =========================================================================
   ParcelLoop — Homepage interactivity
   This file intentionally stubs behaviour rather than fully implementing it —
   each block below is a hook point with the DOM already wired (IDs/classes
   in index.html) so real logic can be dropped in without touching markup.
   ========================================================================= */

document.addEventListener('DOMContentLoaded', () => {

  /* -----------------------------------------------------------------------
     1. Mobile nav dropdown toggle
     ------------------------------------------------------------------- */
  const nav = document.getElementById('main-nav');
  const navToggle = document.getElementById('nav-toggle');

  if (navToggle && nav) {
    navToggle.addEventListener('click', () => {
      const isOpen = nav.classList.toggle('is-open');
      navToggle.setAttribute('aria-expanded', String(isOpen));
    });

    // Close the mobile menu when a link (or the Sign up/Login pair) inside it is clicked.
    nav.querySelectorAll('.nav__link, .nav__link-actions .btn').forEach((link) => {
      link.addEventListener('click', () => {
        nav.classList.remove('is-open');
        navToggle.setAttribute('aria-expanded', 'false');
      });
    });
  }

  /* -----------------------------------------------------------------------
     2. Partner-logo carousel — dots + auto-advance
     Each dot shows/hides the matching `.partners__slide` grid (6 logo tiles
     per slide; 3x2 on mobile via CSS). Auto-advances every 2s and wraps back
     to slide 1 after the last one (infinite loop); pauses while the pointer
     is over the carousel so people can actually read the logos, and resumes
     on mouse-leave.
     ------------------------------------------------------------------- */
  const partnersCarousel = document.getElementById('partners-carousel');
  // Guarded: main.js is shared across pages (e.g. about.html has no partner carousel at
  // all), and this block used to assume the element always exists — calling
  // .querySelectorAll on a null partnersCarousel would throw and silently kill every
  // handler registered after it in this same callback (step-card jingle, CTA wiring, etc).
  if (partnersCarousel) {
    const dots = partnersCarousel.querySelectorAll('.partners__dots button');
    const slides = partnersCarousel.querySelectorAll('.partners__slide');
    const AUTO_ADVANCE_MS = 2000;
    let activeSlide = [...slides].findIndex((slide) => slide.classList.contains('is-active'));
    if (activeSlide < 0) activeSlide = 0;

    function goToSlide(index) {
      activeSlide = index;
      dots.forEach((d, i) => {
        if (i === index) d.setAttribute('aria-current', 'true');
        else d.removeAttribute('aria-current');
      });
      slides.forEach((slide, i) => slide.classList.toggle('is-active', i === index));
    }

    dots.forEach((dot, index) => {
      dot.addEventListener('click', () => goToSlide(index));
    });

    let autoAdvanceTimer = null;
    function startAutoAdvance() {
      autoAdvanceTimer = window.setInterval(() => {
        goToSlide((activeSlide + 1) % slides.length);
      }, AUTO_ADVANCE_MS);
    }
    function stopAutoAdvance() {
      window.clearInterval(autoAdvanceTimer);
    }

    startAutoAdvance();
    partnersCarousel.addEventListener('mouseenter', stopAutoAdvance);
    partnersCarousel.addEventListener('mouseleave', startAutoAdvance);
  }

  /* -----------------------------------------------------------------------
     2b. Testimonial carousel (About page) — dots + auto-advance
     Same show/hide-by-index pattern as the partner carousel above (guarded
     the same way, since only about.html has this element), just slower —
     2 testimonials to actually read per slide instead of 6 logos to glance at.
     ------------------------------------------------------------------- */
  const testimonialList = document.getElementById('testimonial-list');
  if (testimonialList) {
    const tDots = testimonialList.querySelectorAll('.testimonial-dots button');
    const tSlides = testimonialList.querySelectorAll('.testimonial-grid');
    const TESTIMONIAL_AUTO_ADVANCE_MS = 6000;
    let activeTestimonial = [...tSlides].findIndex((slide) => slide.classList.contains('is-active'));
    if (activeTestimonial < 0) activeTestimonial = 0;

    function goToTestimonialSlide(index) {
      activeTestimonial = index;
      tDots.forEach((d, i) => {
        if (i === index) d.setAttribute('aria-current', 'true');
        else d.removeAttribute('aria-current');
      });
      tSlides.forEach((slide, i) => slide.classList.toggle('is-active', i === index));
    }

    tDots.forEach((dot, index) => {
      dot.addEventListener('click', () => goToTestimonialSlide(index));
    });

    let testimonialAutoAdvanceTimer = null;
    function startTestimonialAutoAdvance() {
      testimonialAutoAdvanceTimer = window.setInterval(() => {
        goToTestimonialSlide((activeTestimonial + 1) % tSlides.length);
      }, TESTIMONIAL_AUTO_ADVANCE_MS);
    }
    function stopTestimonialAutoAdvance() {
      window.clearInterval(testimonialAutoAdvanceTimer);
    }

    startTestimonialAutoAdvance();
    testimonialList.addEventListener('mouseenter', stopTestimonialAutoAdvance);
    testimonialList.addEventListener('mouseleave', startTestimonialAutoAdvance);
  }

  /* -----------------------------------------------------------------------
     3. Step-card bell jingle
     `.step-card:hover` handles this on devices with real hover (see CSS).
     On top of that — on every device, hover or not — the same jingle also
     plays each time a card scrolls into view, so it's not hover-only on
     desktop either.
     ------------------------------------------------------------------- */
  const stepCards = document.querySelectorAll('.step-card');
  const jingleObserver = new IntersectionObserver((entries) => {
    entries.forEach((entry) => {
      if (entry.isIntersecting) {
        entry.target.classList.add('step-card--jingle');
      }
    });
  }, { threshold: 0.4 });
  stepCards.forEach((card) => {
    card.addEventListener('animationend', () => card.classList.remove('step-card--jingle'));
    jingleObserver.observe(card);
  });

  /* -----------------------------------------------------------------------
     4. "Watch our video" — video modal placeholder
     TODO: open a modal/lightbox with the actual product/demo video (e.g. a
     <dialog> element or a YouTube/Vimeo embed) when this is provided.
     ------------------------------------------------------------------- */
  const watchVideoBtn = document.getElementById('cta-watch-video');
  if (watchVideoBtn) {
    watchVideoBtn.addEventListener('click', () => {
      // TODO: replace with real modal open logic.
      console.log('TODO: open "Watch our video" modal');
    });
  }

  /* -----------------------------------------------------------------------
     5. Primary CTAs — routing / lead-capture placeholders
     These currently point at '#' or sibling pages that don't exist yet.
     TODO: wire to the real signup flow / quote form once it's built.
     ------------------------------------------------------------------- */
  const ctaIds = [
    'cta-sign-up', 'cta-login', 'cta-sign-up-mobile', 'cta-login-mobile',
    'cta-get-started', 'cta-get-quote', 'cta-get-started-now', 'footer-get-started',
    'cta-about-get-started', 'cta-about-get-quote',
    'cta-services-book-shipment', 'cta-services-get-quote',
  ];
  ctaIds.forEach((id) => {
    const el = document.getElementById(id);
    if (el) {
      el.addEventListener('click', (event) => {
        if (el.getAttribute('href') === '#' || !el.getAttribute('href')) {
          event.preventDefault();
          console.log(`TODO: wire up "${id}" action`);
        }
      });
    }
  });

  /* -----------------------------------------------------------------------
     5. "How it works" ribbon marquee
     Pure-CSS infinite scroll (see .ribbon-track in styles.css) — no JS
     needed for the base animation. Hook left here in case you want to
     pause on hover or sync speed to viewport width later.
     ------------------------------------------------------------------- */
  // TODO (optional): pause marquee animation on hover/focus for accessibility.

  /* -----------------------------------------------------------------------
     6. Contact form (contact.html only) — submits to a Google Apps Script
     Web App that appends each submission as a row in a Google Sheet (and,
     optionally, emails the owner). See the Apps Script code + setup steps
     shared alongside this build for how to stand that endpoint up — it's a
     free, no-server option chosen specifically so a non-technical owner
     only ever has to open a spreadsheet, not maintain a backend.

     CONTACT_FORM_ENDPOINT points at the deployed Apps Script Web App. If
     this ever needs to move (new sheet, new script, new deployment), swap
     the URL below — the guard further down still no-ops gracefully if it's
     ever reset to the placeholder value.
     ------------------------------------------------------------------- */
  const CONTACT_FORM_ENDPOINT = 'https://script.google.com/macros/s/AKfycbw78Z8fF57pDLkzEyIG5sqmaPSvDNBLch7DH8jwXlPc9l5iWJiSaP3I0kxbm58zJqBWeg/exec';

  const contactForm = document.getElementById('contact-form');
  if (contactForm) {
    const submitBtn = document.getElementById('contact-form-submit');
    const statusEl = document.getElementById('contact-form-status');

    const setStatus = (text, kind) => {
      statusEl.textContent = text;
      statusEl.classList.remove('contact-form__status--success', 'contact-form__status--error');
      if (kind) statusEl.classList.add(`contact-form__status--${kind}`);
    };

    contactForm.addEventListener('submit', async (event) => {
      event.preventDefault();

      if (!contactForm.checkValidity()) {
        contactForm.reportValidity();
        return;
      }

      if (CONTACT_FORM_ENDPOINT === 'REPLACE_WITH_YOUR_GOOGLE_APPS_SCRIPT_URL') {
        setStatus('Form isn’t connected yet — add the Apps Script URL in js/main.js.', 'error');
        return;
      }

      submitBtn.disabled = true;
      setStatus('Sending…');

      try {
        // Apps Script Web Apps generally don't return CORS headers fetch can
        // read, so this posts with no-cors: the request still reaches the
        // sheet, we just can't inspect the response and treat "didn't throw"
        // as success.
        await fetch(CONTACT_FORM_ENDPOINT, {
          method: 'POST',
          mode: 'no-cors',
          body: new FormData(contactForm),
        });
        setStatus('Thanks! We’ll be in touch shortly.', 'success');
        contactForm.reset();
      } catch (err) {
        setStatus('Something went wrong — please try again or call us.', 'error');
      } finally {
        submitBtn.disabled = false;
      }
    });
  }

});
