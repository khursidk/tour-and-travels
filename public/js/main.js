/* ============================================
    White Odisha Travels — Main JavaScript
   ============================================ */

document.addEventListener('DOMContentLoaded', () => {

  // ---- Navbar scroll effect ----
  const navbar = document.querySelector('.navbar-curator');
  if (navbar) {
    window.addEventListener('scroll', () => {
      navbar.classList.toggle('scrolled', window.scrollY > 50);
    });
  }

  // ---- Hero Slider ---- (new slider code is embedded directly on index.php for performance)
  // Keyboard navigation for contact/other pages using old .dot/.slide elements (fallback)
  const legacySlides = document.querySelectorAll('.hero-slider .slide');
  const legacyDots   = document.querySelectorAll('.slider-dots .dot');
  let legacyActive = 0;
  let legacyTimer;
  if (legacySlides.length > 0 && legacyDots.length > 0) {
    // old fade-based slider is no longer used — kept for safety
  }

  // ---- Scroll animations (fade-up) ----
  const fadeEls = document.querySelectorAll('.fade-up');
  if (fadeEls.length) {
    const observer = new IntersectionObserver((entries) => {
      entries.forEach(entry => {
        if (entry.isIntersecting) {
          entry.target.classList.add('visible');
          observer.unobserve(entry.target);
        }
      });
    }, { threshold: 0.15 });
    fadeEls.forEach(el => observer.observe(el));
  }

  // ---- Destination select cards (booking page) ----
  const destCards = document.querySelectorAll('.destination-select-card');
  destCards.forEach(card => {
    card.addEventListener('click', () => {
      destCards.forEach(c => c.classList.remove('selected'));
      card.classList.add('selected');
      // Update summary if exists
      const destName = card.querySelector('.dest-name')?.textContent;
      const summaryDest = document.getElementById('summary-destination');
      if (summaryDest && destName) summaryDest.textContent = destName + ' Heritage';
    });
  });

  // ---- Package select cards (booking page) ----
  const pkgCards = document.querySelectorAll('.package-card');
  pkgCards.forEach(card => {
    card.addEventListener('click', () => {
      pkgCards.forEach(c => c.classList.remove('selected'));
      card.classList.add('selected');
    });
  });

  // ---- Category filter pills (blog page) ----
  const filterPills = document.querySelectorAll('.filter-pill');
  filterPills.forEach(pill => {
    pill.addEventListener('click', () => {
      filterPills.forEach(p => p.classList.remove('active'));
      pill.classList.add('active');
    });
  });

  // ---- Testimonial carousel ----
  const testimonials = document.querySelectorAll('.testimonial-slide');
  let currentSlide = 0;
  const prevBtn = document.getElementById('testimonial-prev');
  const nextBtn = document.getElementById('testimonial-next');

  function showSlide(index) {
    testimonials.forEach((slide, i) => {
      slide.style.display = i === index ? 'block' : 'none';
      slide.style.opacity = i === index ? '1' : '0';
    });
  }

  if (testimonials.length > 0) {
    showSlide(0);
    if (nextBtn) nextBtn.addEventListener('click', () => {
      currentSlide = (currentSlide + 1) % testimonials.length;
      showSlide(currentSlide);
    });
    if (prevBtn) prevBtn.addEventListener('click', () => {
      currentSlide = (currentSlide - 1 + testimonials.length) % testimonials.length;
      showSlide(currentSlide);
    });
  }

  // ---- Smooth scroll for anchor links ----
  document.querySelectorAll('a[href^="#"]').forEach(anchor => {
    anchor.addEventListener('click', function(e) {
      const href = this.getAttribute('href');
      if (href !== '#') {
        e.preventDefault();
        const target = document.querySelector(href);
        if (target) target.scrollIntoView({ behavior: 'smooth' });
      }
    });
  });

  // ---- Contact form validation UX (Removed preventDefault to allow backend submission) ----

  // ---- Newsletter form ----
  document.querySelectorAll('.newsletter-form-inline').forEach(form => {
    form.addEventListener('submit', function(e) {
      e.preventDefault();
      const input = this.querySelector('input');
      const btn = this.querySelector('button');
      if (input && input.value) {
        const origHTML = btn.innerHTML;
        btn.innerHTML = '✓';
        input.value = '';
        setTimeout(() => { btn.innerHTML = origHTML; }, 2000);
      }
    });
  });

  // ---- Gallery lightbox (simple) (Removed to use GLightbox natively in gallery view) ----

  // ---- Counter animation for stats ----
  const counters = document.querySelectorAll('[data-counter]');
  if (counters.length) {
    const counterObserver = new IntersectionObserver((entries) => {
      entries.forEach(entry => {
        if (entry.isIntersecting) {
          const el = entry.target;
          const target = parseInt(el.dataset.counter);
          let current = 0;
          const step = target / 60;
          const timer = setInterval(() => {
            current += step;
            if (current >= target) { current = target; clearInterval(timer); }
            el.textContent = Math.floor(current).toLocaleString() + (el.dataset.suffix || '');
          }, 16);
          counterObserver.unobserve(el);
        }
      });
    }, { threshold: 0.5 });
    counters.forEach(el => counterObserver.observe(el));
  }

});
