@extends('frontend.layout.frontendlayout')

@section('content')

{{-- ===== PERFORMANCE: Preload critical image ===== --}}
@push('head')
<link rel="preload" as="image" href="{{ asset('img/hero (1).webp') }}" fetchpriority="high">
@endpush

{{-- ===== HERO SLIDER ===== --}}
<section class="hs-root" id="hero" aria-label="Featured destinations slideshow">
  <div class="hs-viewport">
    <div class="hs-track" id="sliderTrack">
      <div class="hs-slide"><img src="{{ asset('img/hero (1).webp') }}" alt="Odisha Heritage Temple at golden hour" fetchpriority="high" decoding="sync"></div>
      <div class="hs-slide"><img src="{{ asset('img/hero (2).webp') }}" alt="Serene coastal beauty of Odisha" loading="lazy" decoding="async"></div>
      <div class="hs-slide"><img src="{{ asset('img/hero (3).webp') }}" alt="Vibrant Odisha cultural experience" loading="lazy" decoding="async"></div>
    </div>

    {{-- Hero overlay text --}}
    <!-- <div class="hs-caption">
      <span class="hs-eyebrow"> White Odisha Travels</span>
      <h1 class="hs-headline">Where Every Journey<br>Becomes a Pilgrimage</h1>
      <div class="hs-actions">
        <a href="#packages" class="btn-primary-hero">Explore Packages</a>
        <a href="#contact" class="btn-ghost-hero">Plan My Trip</a>
      </div>
    </div> -->

    <button class="hs-arrow hs-prev" id="slider-prev" aria-label="Previous slide">
      <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="15 18 9 12 15 6"></polyline></svg>
    </button>
    <button class="hs-arrow hs-next" id="slider-next" aria-label="Next slide">
      <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="9 18 15 12 9 6"></polyline></svg>
    </button>

    <div class="hs-dots" id="sliderDots" role="tablist" aria-label="Slide navigation">
      <button class="hs-dot active" data-index="0" role="tab" aria-label="Slide 1" aria-selected="true"></button>
      <button class="hs-dot" data-index="1" role="tab" aria-label="Slide 2" aria-selected="false"></button>
      <button class="hs-dot" data-index="2" role="tab" aria-label="Slide 3" aria-selected="false"></button>
    </div>
  </div>
</section>

{{-- ===== QUICK STATS STRIP ===== --}}
<section class="stats-strip">
  <div class="container">
    <div class="stats-grid">
      <div class="stat-item">
        <span class="stat-num">14+</span>
        <span class="stat-label">Years of Excellence</span>
      </div>
      <div class="stat-divider"></div>
      <div class="stat-item">
        <span class="stat-num">8,500+</span>
        <span class="stat-label">Happy Travellers</span>
      </div>
      <div class="stat-divider"></div>
      <div class="stat-item">
        <span class="stat-num">120+</span>
        <span class="stat-label">Curated Itineraries</span>
      </div>
      <div class="stat-divider"></div>
      <div class="stat-item">
        <span class="stat-num">4.9 ★</span>
        <span class="stat-label">Average Guest Rating</span>
      </div>
    </div>
  </div>
</section>

{{-- ===== SEO WELCOME SECTION ===== --}}
<section class="sec-pad seo-section" id="welcome" aria-labelledby="welcome-heading">
  <div class="container">

    {{-- Block 1: Welcome Intro --}}
    <div class="seo-welcome-block fade-up">
      <div class="seo-label-pill">
        <span class="material-symbols-outlined">explore</span>
         White Odisha Travels
      </div>
      <h1 class="seo-main-heading" id="welcome-heading">Welcome to  White Odisha Travels</h1>
      <div class="seo-intro-divider"></div>
      <p class="seo-intro-text">
        Welcome to <strong> White Odisha Travels</strong>, your trusted destination for reliable, affordable, and comfortable travel services in Odisha. We are dedicated to making every journey smooth, safe, and memorable for our customers. Whether you are planning a local trip, a religious journey, a family vacation, or a business tour, we provide complete travel solutions tailored to your needs. With a strong focus on customer satisfaction, professional service, and quality travel experience, we have built a reputation as one of the most dependable travel service providers in Odisha. Our goal is simple — to provide you with a stress-free and enjoyable journey every time you travel with us.
      </p>
    </div>

    {{-- Blocks 2 & 3: Two Column Cards --}}
    <div class="seo-cards-grid fade-up">

      {{-- Block 2: Travel with Trust --}}
      <div class="seo-card seo-card-trust">
        <div class="seo-card-icon-wrap">
          <span class="material-symbols-outlined">directions_car</span>
        </div>
        <h2 class="seo-card-heading">Travel with Trust and Comfort</h2>
        <p class="seo-card-text">
          At  White Odisha Travels, we believe that travel is more than just reaching a destination. It is about the comfort, safety, and experience you have during the journey. We understand that every traveler has different expectations, and that's why we offer flexible and customized travel services.
        </p>
        <p class="seo-card-text">
          Whether you are traveling alone, with family, or in a group, we ensure that your journey is comfortable, safe, and well-organized. From the moment you book your ride to the completion of your trip, our team is always ready to assist you.
        </p>
        <div class="seo-trust-badges">
          <div class="seo-badge-item">
            <span class="material-symbols-outlined">verified</span>
            <span>Trusted Service</span>
          </div>
          <div class="seo-badge-item">
            <span class="material-symbols-outlined">shield</span>
            <span>Safe Journey</span>
          </div>
          <div class="seo-badge-item">
            <span class="material-symbols-outlined">support_agent</span>
            <span>24/7 Support</span>
          </div>
        </div>
      </div>

      {{-- Block 3: Reliable Local Taxi --}}
      <div class="seo-card seo-card-taxi">
        <div class="seo-card-icon-wrap">
          <span class="material-symbols-outlined">local_taxi</span>
        </div>
        <h2 class="seo-card-heading">Reliable Local Taxi Services</h2>
        <p class="seo-card-text">
          We provide fast and dependable local taxi services in <strong>Bhubaneswar, Puri, Cuttack</strong>, and surrounding areas. Our taxi services are perfect for daily commuting, office travel, shopping, and city sightseeing. Our drivers are experienced, polite, and familiar with local routes, ensuring that you reach your destination on time without any hassle.
        </p>
        <ul class="seo-features-list">
          <li>
            <span class="material-symbols-outlined seo-check-icon">check_circle</span>
            Clean and well-maintained vehicles
          </li>
          <li>
            <span class="material-symbols-outlined seo-check-icon">check_circle</span>
            On-time pickup and drop
          </li>
          <li>
            <span class="material-symbols-outlined seo-check-icon">check_circle</span>
            Affordable pricing with no hidden charges
          </li>
          <li>
            <span class="material-symbols-outlined seo-check-icon">check_circle</span>
            Comfortable and safe rides
          </li>
        </ul>
        <a href="#contact" class="seo-cta-btn">
          Book a Taxi <span class="material-symbols-outlined">arrow_forward</span>
        </a>
      </div>

    </div>
  </div>
</section>

<style>
/* ============================================================
   SEO WELCOME SECTION
   ============================================================ */
.seo-section { background: var(--surface, #fff); }

/* ---- Welcome intro block ---- */
.seo-welcome-block {
  text-align: center;
  max-width: 860px;
  margin: 0 auto 3.5rem;
}

.seo-label-pill {
  display: inline-flex;
  align-items: center;
  gap: .45rem;
  background: var(--primary-surface, #fdf5e6);
  color: var(--primary, #8B6914);
  border: 1px solid var(--primary-light, #c8a96e);
  border-radius: 2em;
  padding: .35em 1.2em;
  font-size: .78rem;
  font-weight: 700;
  letter-spacing: .12em;
  text-transform: uppercase;
  margin-bottom: 1.2rem;
}
.seo-label-pill .material-symbols-outlined { font-size: 1rem; }

.seo-main-heading {
  font-size: clamp(1.7rem, 3.5vw, 2.4rem);
  font-weight: 800;
  color: var(--color-on-surface, #1a1a1a);
  margin: 0 0 1.2rem;
  line-height: 1.2;
}

.seo-intro-divider {
  width: 60px;
  height: 3px;
  background: linear-gradient(90deg, var(--primary, #8B6914), var(--primary-light, #c8a96e));
  border-radius: 2px;
  margin: 0 auto 1.5rem;
}

.seo-intro-text {
  font-size: 1rem;
  line-height: 1.85;
  color: var(--color-on-surface-variant, #4b5563);
  margin: 0;
}

/* ---- Two-column cards grid ---- */
.seo-cards-grid {
  display: grid;
  grid-template-columns: 1fr 1fr;
  gap: 1.5rem;
}
@media (max-width: 768px) { .seo-cards-grid { grid-template-columns: 1fr; } }

.seo-card {
  background: var(--surface, #fff);
  border-radius: var(--radius-xl, 1rem);
  padding: 2rem 2rem 2rem;
  border: 1px solid var(--outline-variant, #e9e4dc);
  box-shadow: 0 4px 24px rgba(139, 105, 20, 0.07);
  display: flex;
  flex-direction: column;
  gap: 1rem;
  transition: box-shadow .25s, transform .25s;
  position: relative;
  overflow: hidden;
}
.seo-card::before {
  content: '';
  position: absolute;
  top: 0; left: 0; right: 0;
  height: 3px;
  background: linear-gradient(90deg, var(--primary, #8B6914), var(--primary-light, #c8a96e));
}
.seo-card:hover {
  box-shadow: 0 10px 40px rgba(139, 105, 20, 0.15);
  transform: translateY(-3px);
}

.seo-card-icon-wrap {
  width: 52px; height: 52px;
  background: var(--primary-surface, #fdf5e6);
  color: var(--primary, #8B6914);
  border-radius: .9rem;
  display: grid;
  place-items: center;
  flex-shrink: 0;
}
.seo-card-icon-wrap .material-symbols-outlined { font-size: 1.6rem; }

.seo-card-heading {
  font-size: 1.25rem;
  font-weight: 700;
  color: var(--color-on-surface, #1a1a1a);
  margin: 0;
  line-height: 1.3;
}

.seo-card-text {
  font-size: .92rem;
  line-height: 1.8;
  color: var(--color-on-surface-variant, #4b5563);
  margin: 0;
}

/* Trust badges */
.seo-trust-badges {
  display: flex;
  gap: 1rem;
  flex-wrap: wrap;
  margin-top: .5rem;
}
.seo-badge-item {
  display: flex;
  align-items: center;
  gap: .4rem;
  background: var(--primary-surface, #fdf5e6);
  border: 1px solid var(--primary-light, #e2c98a);
  border-radius: 2em;
  padding: .3em .9em;
  font-size: .78rem;
  font-weight: 600;
  color: var(--primary, #7a5c10);
}
.seo-badge-item .material-symbols-outlined { font-size: .95rem; }

/* Features checklist */
.seo-features-list {
  list-style: none;
  padding: 0;
  margin: 0;
  display: flex;
  flex-direction: column;
  gap: .6rem;
}
.seo-features-list li {
  display: flex;
  align-items: center;
  gap: .55rem;
  font-size: .92rem;
  color: var(--color-on-surface-variant, #374151);
  font-weight: 500;
}
.seo-check-icon {
  font-size: 1.15rem;
  color: var(--primary, #8B6914);
  flex-shrink: 0;
}

/* CTA button inside card */
.seo-cta-btn {
  display: inline-flex;
  align-items: center;
  gap: .45rem;
  background: var(--primary, #8B6914);
  color: #fff;
  padding: .6rem 1.5rem;
  border-radius: .5rem;
  font-size: .9rem;
  font-weight: 700;
  text-decoration: none;
  margin-top: .5rem;
  align-self: flex-start;
  transition: background .2s, transform .15s;
}
.seo-cta-btn .material-symbols-outlined { font-size: 1rem; }
.seo-cta-btn:hover { background: var(--primary-dark, #6a5009); color: #fff; transform: translateX(2px); }
</style>

{{-- ===== FEATURED DESTINATIONS ===== --}}
<section class="sec-pad" id="destinations">
  <div class="container">
    <div class="sec-header fade-up">
      <span class="section-label">Curated Exhibits</span>
      <h2 class="section-title">The Sacred Triangle &amp; Beyond</h2>
    </div>

    <div class="bento-grid fade-up">
      {{-- Puri (main) --}}
      <div class="destination-card bento-main">
        <img src="{{ asset('img/puri.png') }}" alt="Jagannath Temple in Puri" loading="lazy" decoding="async">
        <div class="card-overlay"></div>
        <div class="card-info">
          <div class="glass-card">
            <h3>Puri</h3>
            <p>Where divinity meets the rhythmic pulse of the Bay of Bengal.</p>
            <span class="explore-link">Explore Holy Trails <span class="material-symbols-outlined">arrow_forward</span></span>
          </div>
        </div>
      </div>
      {{-- Right column --}}
      <div class="bento-right">
        <div class="destination-card">
          <div class="card-img-wrapper" style="height:280px">
            <img src="{{ asset('img/chillika.png') }}" alt="Chilika Lake — Mangalajodi Bird Sanctuary" loading="lazy">
          </div>
          <div class="card-overlay"></div>
          <div class="card-info">
            <div class="glass-card">
              <h3>Chilika Lake</h3>
              <p class="label-sm" style="letter-spacing:.15em">Asia's Largest Brackish Water Lagoon</p>
            </div>
          </div>
        </div>
        <div class="destination-card">
          <img src="{{ asset('img/konark.png') }}" alt="Lingaraj Temple Bhubaneswar" loading="lazy" decoding="async">
          <div class="card-overlay"></div>
          <div class="card-info">
            <div class="glass-card">
              <h3>Bhubaneswar</h3>
              <p class="label-sm" style="letter-spacing:.15em">The City of Temples</p>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

{{-- ===== POPULAR PACKAGES ===== --}}
<section class="sec-pad tonal-section-low" id="packages">
  <div class="container">
    <div class="sec-header fade-up">
      <span class="section-label">Our Services</span>
      <h2 class="section-title">Explore Our Premium Services</h2>
      <p class="section-sub">Every journey is designed by  White Odisha Travels experts — immersive, unhurried, and deeply personal.</p>
    </div>

    <div class="packages-grid fade-up">
      @foreach($latestServices as $service)
      <div class="pkg-card">
        <div class="pkg-img-wrap">
          @if($service->image_path)
            <img src="{{ asset('storage/' . $service->image_path) }}" alt="{{ $service->name }}" loading="lazy" decoding="async">
          @else
            <img src="{{ asset('img/puri.png') }}" alt="{{ $service->name }}" loading="lazy" decoding="async">
          @endif
          @if($loop->first)
            <span class="pkg-badge">New Package</span>
          @endif
        </div>
        <div class="pkg-body">
          <span class="pkg-tag">{{ $service->category ?? 'Tour Package' }}</span>
          <h4 class="pkg-title">{{ $service->name }}</h4>
          <p class="pkg-desc">{{ Str::limit(strip_tags($service->short_description), 90) }}</p>
          <div class="pkg-meta">
            @if($service->duration)
              <span><span class="material-symbols-outlined pkg-icon">schedule</span> {{ $service->duration }}</span>
            @endif
            <span><span class="material-symbols-outlined pkg-icon">group</span> 2–12 Pax</span>
          </div>
          <div class="pkg-footer">
            <div>
              <span class="pkg-price-from">Starting from</span>
              <span class="pkg-price">₹{{ number_format((float)$service->price_details, 0) }}<small>/person</small></span>
            </div>
            <a href="{{ route('frontend.service.details', $service->slug) }}" class="btn-pkg">View Details</a>
          </div>
        </div>
      </div>
      @endforeach
    </div>

    <div class="text-center mt-5 fade-up">
      <a href="/services" class="btn-outline-primary">View All Services <span class="material-symbols-outlined" style="font-size:1rem;vertical-align:middle">arrow_forward</span></a>
    </div>
  </div>
</section>

{{-- ===== WHY US / PHILOSOPHY ===== --}}
<section class="sec-pad" id="about">
  <div class="container">
    <div class="row align-items-center g-5">
      <div class="col-lg-6 fade-up">
        <div class="philosophy-img-wrap">
          <img src="{{ asset('img/toour.png') }}" alt="Tour guide in temple courtyard" loading="lazy" decoding="async">
        </div>
      </div>
      <div class="col-lg-6 fade-up">
        <span class="section-label">Our Philosophy</span>
        <h2 class="section-title mb-4">Beyond Tourism,<br>A Curated Pilgrimage.</h2>
        <div class="features-list">
          <div class="feature-item">
            <div class="feature-icon"><span class="material-symbols-outlined">temple_hindu</span></div>
            <div>
              <h4>Heritage Masterclasses</h4>
              <p>Walk through history with  White Odisha Travels archaeologists and scholars who breathe life into every stone carving and ritual.</p>
            </div>
          </div>
          <div class="feature-item">
            <div class="feature-icon"><span class="material-symbols-outlined">spa</span></div>
            <div>
              <h4>Spiritual Immersion</h4>
              <p>Exclusive access to rituals, wellness retreats by the coast, and meditative journeys through ancient shrines.</p>
            </div>
          </div>
          <div class="feature-item">
            <div class="feature-icon"><span class="material-symbols-outlined">travel_explore</span></div>
            <div>
              <h4>Local Expertise</h4>
              <p>Navigated by native guides who connect you with the soul of the land—from tribal villages to artisan workshops.</p>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

{{-- ===== TESTIMONIAL ===== --}}
<section class="sec-pad tonal-section-white" id="testimonials">
  <div class="container">
    <div class="testimonial-section fade-up">
      <span class="material-symbols-outlined material-symbols-filled quote-icon mb-4">format_quote</span>
      <div class="testimonial-slide" id="testimonialSlide">
        <blockquote id="testimonialQuote">
          " White Odisha Travels didn't just show us monuments; they helped us feel the rhythm of a civilization. From the dawn at Konark to the silent boats of Chilika, every moment was an editorial masterpiece."
        </blockquote>
        <div class="testimonial-author">
          <div style="aspect-ratio:3/2;border-radius:var(--radius-xl);overflow:hidden">
            <img src="{{ asset('img/beach.jpg') }}" alt="Puri Golden Beach sunset" loading="lazy">
          </div>
           
          <div>
            <h5 id="testimonialName" class="fw-bold mb-1">Bhagyalaxmi Das</h5>
            <p id="testimonialRole" class="label-sm text-on-surface-variant">Luxury Travel Journalist</p>
          </div>
        </div>
      </div>
      <div class="testimonial-controls">
        <button class="btn-testimonial-nav" id="testimonial-prev" aria-label="Previous testimonial"><span class="material-symbols-outlined">chevron_left</span></button>
        <span class="testimonial-indicator" id="testimonialIndicator">1 / 3</span>
        <button class="btn-testimonial-nav" id="testimonial-next" aria-label="Next testimonial"><span class="material-symbols-outlined">chevron_right</span></button>
      </div>
    </div>
  </div>
</section>

{{-- ===== QUICK CONTACT / CTA SECTION ===== --}}
<section class="sec-pad cta-section" id="contact">
  <div class="container">
    <div class="cta-inner fade-up">
      <div class="row align-items-center g-4">
        <div class="col-lg-7">
          <span class="section-label" style="color:var(--primary-400,#c8a96e)">Start Planning</span>
          <h2 class="section-title" style="color:#fff;margin-bottom:.5rem">Ready for Your Odisha Journey?</h2>
          <p style="color:rgba(255,255,255,.7);max-width:500px">Drop us your details and interests — our team will craft a bespoke itinerary just for you.</p>
        </div>
        <div class="col-lg-5">
          @if(session('success'))
            <div class="alert alert-success border-0 shadow-sm mb-4">
                {{ session('success') }}
            </div>
          @endif
          <div class="cta-form-card">
            <form action="{{ route('inquiry.submit') }}" method="POST">
                @csrf
                <div class="mb-3">
                  <label class="cta-label" for="ctaName">Your Name</label>
                  <input type="text" name="name" id="ctaName" class="cta-input @error('name') is-invalid @enderror" placeholder="Priya Sharma" value="{{ old('name') }}" required>
                  @error('name') <div class="invalid-feedback text-white-50">{{ $message }}</div> @enderror
                </div>
                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <label class="cta-label" for="ctaEmail">Email</label>
                        <input type="email" name="email" id="ctaEmail" class="cta-input @error('email') is-invalid @enderror" placeholder="priya@example.com" value="{{ old('email') }}" required>
                        @error('email') <div class="invalid-feedback text-white-50">{{ $message }}</div> @enderror
                    </div>
                    <div class="col-md-6">
                        <label class="cta-label" for="ctaPhone">Phone / WhatsApp</label>
                        <input type="tel" name="phone" id="ctaPhone" class="cta-input @error('phone') is-invalid @enderror" placeholder="+91 98765 43210" value="{{ old('phone') }}" required>
                        @error('phone') <div class="invalid-feedback text-white-50">{{ $message }}</div> @enderror
                    </div>
                </div>
                <div class="mb-3">
                  <label class="cta-label" for="ctaPackage">Service Interested In</label>
                  <select name="service_id" id="ctaPackage" class="cta-input @error('service_id') is-invalid @enderror">
                    <option value="" disabled>Select a service…</option>
                    @foreach($services as $s)
                        <option value="{{ $s->id }}" {{ old('service_id') == $s->id ? 'selected' : '' }}>{{ $s->name }}</option>
                    @endforeach
                    <option value="other">Other / Custom Itinerary</option>
                  </select>
                  @error('service_id') <div class="invalid-feedback text-white-50">{{ $message }}</div> @enderror
                </div>
                <div class="mb-3">
                    <label class="cta-label" for="ctaMessage">Message (Optional)</label>
                    <textarea name="message" id="ctaMessage" class="cta-input @error('message') is-invalid @enderror" rows="2" placeholder="Tell us about your travel plans...">{{ old('message') }}</textarea>
                    @error('message') <div class="invalid-feedback text-white-50">{{ $message }}</div> @enderror
                </div>
                <button type="submit" class="btn-cta-submit">
                  Send Inquiry <span class="material-symbols-outlined" style="font-size:1rem;vertical-align:middle">send</span>
                </button>
            </form>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<style>
/* ============================================================
   GLOBAL RESETS FOR THIS PAGE
   Prevents section overlap by ensuring display:block + clearfix
   ============================================================ */
section { display: block; position: relative; overflow: hidden; box-sizing: border-box; }

/* ============================================================
   SECTION PADDING UTILITY (replaces .section-padding)
   ============================================================ */
.sec-pad { padding: 80px 0; }
.sec-header { margin-bottom: 3rem; }
.sec-header .section-sub { color: var(--color-on-surface-variant, #6b7280); max-width: 560px; margin-top:.5rem; font-size:1rem; }

@media (max-width: 768px) { .sec-pad { padding: 52px 0; } }

/* ============================================================
   HERO SLIDER — FIXED OVERLAP & PERFORMANCE
   ============================================================ */
.hs-root { width: 100%; max-width: 100%; overflow-x: hidden; }
/* Full image visible on all screen sizes — no cropping */
.hs-viewport { position: relative; width: 100%; height: auto; overflow: hidden; background: #111; }

.hs-track {
  display: flex;
  width: 100%;
  height: auto;
  transform: translateX(0);
  transition: transform .55s cubic-bezier(.4,0,.2,1);
  will-change: transform;
}

.hs-slide {
  flex: 0 0 100%;
  width: 100%;
  height: auto;
}

.hs-slide img {
  width: 100%;
  height: auto;
  display: block;
}

/* Caption overlay */
.hs-caption {
  position: absolute;
  inset: 0;
  display: flex;
  flex-direction: column;
  align-items: center;
  justify-content: center;
  text-align: center;
  padding: 0 1.5rem;
  background: linear-gradient(to top, rgba(0,0,0,.55) 0%, rgba(0,0,0,.15) 50%, transparent 100%);
  pointer-events: none;
  z-index: 2;
}
.hs-caption .hs-eyebrow {
  display: inline-block;
  letter-spacing: .2em;
  text-transform: uppercase;
  font-size: .78rem;
  color: rgba(255,255,255,.85);
  background: rgba(255,255,255,.12);
  border: 1px solid rgba(255,255,255,.25);
  padding: .35em 1.1em;
  border-radius: 2em;
  margin-bottom: 1rem;
}
.hs-caption .hs-headline {
  font-size: clamp(2rem, 5vw, 3.5rem);
  color: #fff;
  font-weight: 700;
  line-height: 1.15;
  margin-bottom: 1.75rem;
  text-shadow: 0 2px 18px rgba(0,0,0,.35);
}
.hs-actions { display: flex; gap: 1rem; flex-wrap: wrap; justify-content: center; pointer-events: all; }

.btn-primary-hero {
  display: inline-block;
  padding: .75rem 2rem;
  background: var(--primary, #b8860b);
  color: #fff;
  border-radius: 4px;
  font-weight: 600;
  font-size: .95rem;
  text-decoration: none;
  letter-spacing: .05em;
  transition: background .2s, transform .15s;
}
.btn-primary-hero:hover { background: var(--primary-dark, #9a6f08); transform: translateY(-1px); color:#fff; }

.btn-ghost-hero {
  display: inline-block;
  padding: .75rem 2rem;
  background: transparent;
  color: #fff;
  border: 1.5px solid rgba(255,255,255,.65);
  border-radius: 4px;
  font-weight: 600;
  font-size: .95rem;
  text-decoration: none;
  letter-spacing: .05em;
  transition: background .2s, transform .15s;
}
.btn-ghost-hero:hover { background: rgba(255,255,255,.12); transform: translateY(-1px); color:#fff; }

/* Arrows */
.hs-arrow {
  position: absolute;
  top: 50%;
  transform: translateY(-50%);
  z-index: 5;
  background: rgba(255,255,255,.15);
  backdrop-filter: blur(6px);
  -webkit-backdrop-filter: blur(6px);
  border: 1px solid rgba(255,255,255,.25);
  color: #fff;
  border-radius: 50%;
  width: 46px;
  height: 46px;
  display: grid;
  place-items: center;
  cursor: pointer;
  transition: background .2s, transform .2s;
}
.hs-arrow:hover { background: rgba(255,255,255,.3); transform: translateY(-50%) scale(1.05); }
.hs-prev { left: 1.25rem; }
.hs-next { right: 1.25rem; }

/* Dots */
.hs-dots { position: absolute; bottom: 1.25rem; left: 50%; transform: translateX(-50%); display: flex; gap: .5rem; z-index: 5; }
.hs-dot {
  width: 8px; height: 8px;
  border-radius: 50%;
  border: none;
  background: rgba(255,255,255,.45);
  cursor: pointer;
  padding: 0;
  transition: background .25s, width .25s;
}
.hs-dot.active { background: #fff; width: 24px; border-radius: 4px; }

/* ============================================================
   STATS STRIP
   ============================================================ */
.stats-strip {
  background: var(--primary, #8B6914);
  padding: 1.5rem 0;
  position: relative;
  z-index: 1;
}
.stats-grid {
  display: flex;
  align-items: center;
  justify-content: center;
  flex-wrap: wrap;
  gap: 0;
}
.stat-item {
  display: flex;
  flex-direction: column;
  align-items: center;
  padding: .5rem 2.5rem;
}
.stat-num { font-size: 1.6rem; font-weight: 700; color: #fff; line-height: 1.1; }
.stat-label { font-size: .78rem; color: rgba(255,255,255,.75); letter-spacing: .1em; text-transform: uppercase; margin-top:.2rem; }
.stat-divider { width: 1px; height: 40px; background: rgba(255,255,255,.25); }
@media (max-width:600px) {
  .stats-grid { gap: 1rem; }
  .stat-divider { display: none; }
  .stat-item { padding: .25rem 1rem; }
}

/* ============================================================
   BENTO GRID — DESTINATIONS
   ============================================================ */
.bento-grid {
  display: grid;
  grid-template-columns: 1.5fr 1fr;
  gap: 1.25rem;
  align-items: stretch;
}
.bento-right {
  display: flex;
  flex-direction: column;
  gap: 1.25rem;
}
.bento-right .destination-card { flex: 1; min-height: 200px; }
.bento-main { min-height: 460px; }

.destination-card {
  position: relative;
  border-radius: var(--radius-xl, 1rem);
  overflow: hidden;
  display: block;
}
.destination-card img {
  width: 100%; height: 100%;
  object-fit: cover;
  display: block;
  transition: transform .6s ease;
}
.destination-card:hover img { transform: scale(1.04); }
.card-overlay {
  position: absolute;
  inset: 0;
  background: linear-gradient(to top, rgba(0,0,0,.65) 0%, transparent 55%);
  pointer-events: none;
}
.card-info {
  position: absolute;
  bottom: 0; left: 0; right: 0;
  padding: 1.25rem;
}
.glass-card {
  background: rgba(255,255,255,.1);
  backdrop-filter: blur(8px);
  -webkit-backdrop-filter: blur(8px);
  border: 1px solid rgba(255,255,255,.2);
  border-radius: .75rem;
  padding: 1rem 1.25rem;
  color: #fff;
}
.glass-card h3 { margin: 0 0 .25rem; font-size: 1.5rem; font-weight: 700; }
.glass-card p { margin: 0 0 .5rem; font-size: .9rem; opacity: .85; }
.explore-link {
  display: inline-flex;
  align-items: center;
  gap: .4rem;
  font-size: .82rem;
  text-transform: uppercase;
  letter-spacing: .1em;
  font-weight: 600;
  color: var(--primary-light, #e8c87a);
  cursor: pointer;
}

@media (max-width: 768px) {
  .bento-grid { grid-template-columns: 1fr; }
  .bento-main { min-height: 320px; }
}

/* ============================================================
   PACKAGES GRID
   ============================================================ */
.packages-grid {
  display: grid;
  grid-template-columns: repeat(3, 1fr);
  gap: 1.5rem;
}
@media (max-width: 992px) { .packages-grid { grid-template-columns: repeat(2, 1fr); } }
@media (max-width: 600px) { .packages-grid { grid-template-columns: 1fr; } }

.pkg-card {
  background: var(--surface, #fff);
  border-radius: var(--radius-xl, 1rem);
  overflow: hidden;
  box-shadow: 0 2px 16px rgba(0,0,0,.07);
  display: flex;
  flex-direction: column;
  transition: box-shadow .25s, transform .25s;
}
.pkg-card:hover { box-shadow: 0 8px 32px rgba(0,0,0,.13); transform: translateY(-4px); }

.pkg-img-wrap { position: relative; height: 200px; overflow: hidden; }
.pkg-img-wrap img { width: 100%; height: 100%; object-fit: cover; display: block; transition: transform .5s ease; }
.pkg-card:hover .pkg-img-wrap img { transform: scale(1.06); }

.pkg-badge {
  position: absolute;
  top: .85rem;
  left: .85rem;
  background: var(--primary, #8B6914);
  color: #fff;
  font-size: .72rem;
  font-weight: 700;
  text-transform: uppercase;
  letter-spacing: .08em;
  padding: .25em .75em;
  border-radius: 2em;
}
.pkg-badge-gold { background: #b8860b; }

.pkg-body { padding: 1.25rem; display: flex; flex-direction: column; flex: 1; }
.pkg-tag {
  font-size: .72rem;
  text-transform: uppercase;
  letter-spacing: .12em;
  color: var(--primary, #8B6914);
  font-weight: 600;
  margin-bottom: .5rem;
  display: block;
}
.pkg-title { font-size: 1.15rem; font-weight: 700; margin: 0 0 .5rem; }
.pkg-desc { font-size: .88rem; color: var(--color-on-surface-variant, #6b7280); flex: 1; margin-bottom: .75rem; }
.pkg-meta { display: flex; gap: 1rem; font-size: .82rem; color: var(--color-on-surface-variant, #6b7280); margin-bottom: 1rem; flex-wrap: wrap; }
.pkg-meta span { display: flex; align-items: center; gap: .3rem; }
.pkg-icon { font-size: 1rem; }
.pkg-footer { display: flex; justify-content: space-between; align-items: flex-end; border-top: 1px solid var(--outline-variant, #e5e7eb); padding-top: .85rem; gap: .5rem; }
.pkg-price-from { display: block; font-size: .72rem; color: var(--color-on-surface-variant, #9ca3af); }
.pkg-price { font-size: 1.2rem; font-weight: 700; color: var(--primary, #8B6914); }
.pkg-price small { font-size: .72rem; font-weight: 400; }
.btn-pkg {
  display: inline-block;
  background: var(--primary, #8B6914);
  color: #fff;
  padding: .5rem 1.25rem;
  border-radius: 4px;
  font-size: .85rem;
  font-weight: 600;
  text-decoration: none;
  white-space: nowrap;
  transition: background .2s;
}
.btn-pkg:hover { background: var(--primary-dark, #6a5009); color: #fff; }

.btn-outline-primary {
  display: inline-block;
  padding: .7rem 2rem;
  border: 2px solid var(--primary, #8B6914);
  color: var(--primary, #8B6914);
  border-radius: 4px;
  font-weight: 600;
  font-size: .95rem;
  text-decoration: none;
  transition: background .2s, color .2s;
}
.btn-outline-primary:hover { background: var(--primary, #8B6914); color: #fff; }

/* ============================================================
   PHILOSOPHY SECTION
   ============================================================ */
.philosophy-img-wrap { border-radius: var(--radius-xl, 1rem); overflow: hidden; box-shadow: var(--shadow-hero, 0 20px 60px rgba(0,0,0,.15)); }
.philosophy-img-wrap img { width: 100%; height: 550px; object-fit: cover; display: block; }
.features-list { display: flex; flex-direction: column; gap: 1.5rem; margin-top: 1.5rem; }
.feature-item { display: flex; align-items: flex-start; gap: 1rem; }
.feature-icon {
  flex-shrink: 0;
  width: 48px; height: 48px;
  background: var(--primary-surface, #fdf5e6);
  color: var(--primary, #8B6914);
  border-radius: .75rem;
  display: grid;
  place-items: center;
}
.feature-item h4 { margin: 0 0 .25rem; font-size: 1.05rem; font-weight: 700; }
.feature-item p { margin: 0; font-size: .9rem; color: var(--color-on-surface-variant, #6b7280); }

/* ============================================================
   TESTIMONIAL
   ============================================================ */
.testimonial-section {
  max-width: 680px;
  margin: 0 auto;
  text-align: center;
  padding: 2.5rem 2rem;
}
.quote-icon { font-size: 3rem; color: var(--primary, #8B6914); display: block; }
.testimonial-slide blockquote {
  font-size: 1.15rem;
  line-height: 1.75;
  color: var(--color-on-surface, #1f2937);
  font-style: italic;
  margin: 0 0 1.5rem;
  transition: opacity .3s;
}
.testimonial-author { display: flex; flex-direction: column; align-items: center; gap: .5rem; }
.testimonial-avatar { width: 60px; height: 60px; border-radius: 50%; overflow: hidden; border: 3px solid var(--primary, #8B6914); }
.testimonial-avatar img { width: 100%; height: 100%; object-fit: cover; }
.testimonial-controls {
  display: flex;
  align-items: center;
  justify-content: center;
  gap: .75rem;
  margin-top: 1.5rem;
}
.btn-testimonial-nav {
  background: transparent;
  border: 1px solid var(--outline-variant, #d1d5db);
  border-radius: 50%;
  width: 38px; height: 38px;
  display: grid;
  place-items: center;
  cursor: pointer;
  transition: background .2s, border-color .2s;
}
.btn-testimonial-nav:hover { background: var(--primary-surface, #fdf5e6); border-color: var(--primary, #8B6914); }
.testimonial-indicator { font-size: .82rem; color: var(--color-on-surface-variant, #9ca3af); min-width: 3rem; }

/* ============================================================
   CTA / CONTACT SECTION
   ============================================================ */
.cta-section { background: transparent; }
.cta-inner {
  background: linear-gradient(135deg, #1a1206 0%, #3b2a06 50%, #1a1206 100%);
  border-radius: var(--radius-xl, 1.25rem);
  padding: 3.5rem 3rem;
}
@media (max-width: 600px) { .cta-inner { padding: 2rem 1.25rem; } }

.cta-form-card {
  background: rgba(255,255,255,.06);
  border: 1px solid rgba(255,255,255,.12);
  border-radius: 1rem;
  padding: 1.75rem 1.5rem;
}
.cta-label { display: block; font-size: .8rem; color: rgba(255,255,255,.65); margin-bottom: .35rem; letter-spacing: .05em; }
.cta-input {
  width: 100%;
  background: rgba(255,255,255,.08);
  border: 1px solid rgba(255,255,255,.18);
  border-radius: .5rem;
  padding: .65rem .9rem;
  color: #fff;
  font-size: .9rem;
  outline: none;
  transition: border-color .2s;
  box-sizing: border-box;
}
.cta-input::placeholder { color: rgba(255,255,255,.35); }
.cta-input:focus { border-color: var(--primary-light, #c8a96e); }
.cta-input option { color: #111; background: #fff; }

.btn-cta-submit {
  width: 100%;
  background: var(--primary, #b8860b);
  color: #fff;
  border: none;
  border-radius: .5rem;
  padding: .8rem;
  font-size: .95rem;
  font-weight: 700;
  cursor: pointer;
  transition: background .2s, transform .15s;
  letter-spacing: .05em;
  display: flex;
  align-items: center;
  justify-content: center;
  gap: .5rem;
  margin-top: .25rem;
}
.btn-cta-submit:hover { background: #9a6f08; transform: translateY(-1px); }

/* ============================================================
   TONAL BACKGROUNDS
   ============================================================ */
.tonal-section-low { background: var(--surface, #f9f7f4); }
.tonal-section-white { background: #fff; }

/* ============================================================
   FADE-UP ANIMATION
   ============================================================ */
.fade-up {
  opacity: 0;
  transform: translateY(28px);
  transition: opacity .55s ease, transform .55s ease;
}
.fade-up.in-view { opacity: 1; transform: none; }

/* ============================================================
   RESPONSIVE TWEAKS
   ============================================================ */
@media (max-width: 768px) {
  .philosophy-img-wrap img { height: 320px; }
  .stat-item { padding: .5rem 1rem; }
}
</style>
@endsection

@section('scripts')
<script>
/* =============================================================
   HERO SLIDER — performant, no zoom, GPU composited
   ============================================================= */
(function () {
  var track = document.getElementById('sliderTrack');
  var dots = document.querySelectorAll('.hs-dot');
  var prevBtn = document.getElementById('slider-prev');
  var nextBtn = document.getElementById('slider-next');
  if (!track) return;
  var total = track.children.length;
  var current = 0;
  var timer = null;

  function goTo(idx) {
    current = (idx + total) % total;
    track.style.transform = 'translateX(-' + (current * 100) + '%)';
    dots.forEach(function (d, i) {
      d.classList.toggle('active', i === current);
      d.setAttribute('aria-selected', i === current ? 'true' : 'false');
    });
  }

  function startAuto() {
    clearInterval(timer);
    timer = setInterval(function () { goTo(current + 1); }, 5000);
  }

  if (prevBtn) prevBtn.addEventListener('click', function () { goTo(current - 1); startAuto(); });
  if (nextBtn) nextBtn.addEventListener('click', function () { goTo(current + 1); startAuto(); });
  dots.forEach(function (dot) {
    dot.addEventListener('click', function () { goTo(parseInt(dot.dataset.index)); startAuto(); });
  });

  document.addEventListener('keydown', function (e) {
    var active = document.activeElement;
    if (active && (active.tagName === 'INPUT' || active.tagName === 'TEXTAREA' || active.tagName === 'SELECT')) return;
    if (e.key === 'ArrowLeft')  { e.preventDefault(); goTo(current - 1); startAuto(); }
    if (e.key === 'ArrowRight') { e.preventDefault(); goTo(current + 1); startAuto(); }
  });

  var touchStartX = 0;
  track.addEventListener('touchstart', function (e) { touchStartX = e.changedTouches[0].clientX; }, { passive: true });
  track.addEventListener('touchend', function (e) {
    var diff = touchStartX - e.changedTouches[0].clientX;
    if (Math.abs(diff) > 50) { diff > 0 ? goTo(current + 1) : goTo(current - 1); startAuto(); }
  }, { passive: true });

  /* Pause on visibility hidden — saves CPU when tab not visible */
  document.addEventListener('visibilitychange', function () {
    document.hidden ? clearInterval(timer) : startAuto();
  });

  startAuto();
})();

/* =============================================================
   TESTIMONIAL SLIDER
   ============================================================= */
(function () {
  var testimonials = [
    {
      quote: '" White Odisha Travels didn\'t just show us monuments; they helped us feel the rhythm of a civilization. From the dawn at Konark to the silent boats of Chilika, every moment was an editorial masterpiece."',
      name: 'Elena Rodriguez',
      role: 'Luxury Travel Journalist'
    },
    {
      quote: '"The Heritage Deep Dive was unlike any tour I\'ve experienced. Our guide\'s knowledge of Kalinga architecture turned every stone into a story. We came as tourists and left as pilgrims."',
      name: 'Arvind Mehta',
      role: 'CEO, Mumbai'
    },
    {
      quote: '"Three generations of our family travelled together on the Sacred Triangle package. The team handled every detail with grace.  White Odisha Travels made our dream pilgrimage a reality."',
      name: 'Sunita Panda',
      role: 'Retired Educator, Delhi'
    }
  ];

  var idx = 0;
  var quoteEl = document.getElementById('testimonialQuote');
  var nameEl = document.getElementById('testimonialName');
  var roleEl = document.getElementById('testimonialRole');
  var indicator = document.getElementById('testimonialIndicator');
  var prev = document.getElementById('testimonial-prev');
  var next = document.getElementById('testimonial-next');

  function render(i) {
    if (!quoteEl) return;
    var t = testimonials[i];
    quoteEl.style.opacity = '0';
    setTimeout(function () {
      quoteEl.textContent = t.quote;
      nameEl.textContent = t.name;
      roleEl.textContent = t.role;
      indicator.textContent = (i + 1) + ' / ' + testimonials.length;
      quoteEl.style.opacity = '1';
    }, 180);
  }

  if (prev) prev.addEventListener('click', function () { idx = (idx - 1 + testimonials.length) % testimonials.length; render(idx); });
  if (next) next.addEventListener('click', function () { idx = (idx + 1) % testimonials.length; render(idx); });

  render(0);
})();

/* =============================================================
   FADE-UP INTERSECTION OBSERVER
   ============================================================= */
(function () {
  if (!('IntersectionObserver' in window)) {
    document.querySelectorAll('.fade-up').forEach(function (el) { el.classList.add('in-view'); });
    return;
  }
  var obs = new IntersectionObserver(function (entries) {
    entries.forEach(function (entry) {
      if (entry.isIntersecting) {
        entry.target.classList.add('in-view');
        obs.unobserve(entry.target);
      }
    });
  }, { threshold: 0.12 });

  document.querySelectorAll('.fade-up').forEach(function (el) { obs.observe(el); });
})();
</script>
@endsection