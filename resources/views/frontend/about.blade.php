@extends('frontend.layout.frontendlayout')

@section('content')
<!-- HERO -->
    <section class="page-hero">
      <div class="hero-bg">
        <img src="img/kon.jpg" alt="Konark Sun Temple carvings at sunrise">
      </div>
      <div class="hero-gradient-overlay"></div>
      <div class="container position-relative" style="z-index:10; padding-bottom:3rem">
        <h1 class="display-xl mb-3 fade-up">The Silent <span class="text-primary" style="font-style:italic">Storytellers.</span></h1>
        <p class="section-subtitle fade-up" style="max-width:600px">We are curators of heritage, bridging the gap between ancient stone whispers and the modern traveler's soul.</p>
      </div>
    </section>

    <!-- ABOUT SEO INTRO -->
    <section class="about-seo-section" aria-labelledby="about-seo-heading">
      <div class="container">

        <!-- Intro block -->
        <div class="about-seo-intro fade-up">
          <div class="about-seo-pill">
            <span class="material-symbols-outlined">info</span>
            About Us
          </div>
          <h1 class="about-seo-heading" id="about-seo-heading">About  White Odisha Travels</h1>
          <div class="about-seo-divider"></div>
          <p class="about-seo-body">
            At <strong>White Odisha Travels</strong>, we turn every trip into a meaningful experience filled with comfort, care, and unforgettable moments. Our goal is not just to take you from one place to another, but to make every journey smooth, enjoyable, and truly special. We offer complete travel solutions designed to suit every type of traveler — whether you're planning a relaxing family vacation, a corporate trip, a spiritual visit, or an adventurous getaway. Our team carefully plans each journey to match your preferences, budget, and expectations. With a strong presence in <strong>Bhubaneswar</strong>, we proudly provide curated Odisha tour experiences, including sacred visits to <strong>Puri Jagannath Temple</strong>, the architectural beauty of <strong>Konark Sun Temple</strong>, and the serene landscapes of <strong>Chilika Lake</strong>. Along with local tours, we also organize all-India and international travel services with attention to every detail.
          </p>
          <p class="about-seo-body mt-3">
            At White Odisha Travels, we believe travel is about discovering new places, connecting with different cultures, and creating memories that last forever. That's why we focus on reliability, transparency, and personalized service in everything we do.
          </p>
        </div>

        <!-- Services offered list -->
        <div class="about-services-block fade-up">
          <h2 class="about-services-title">Our Services Include</h2>
          <div class="about-services-grid">
            <div class="about-service-item">
              <span class="material-symbols-outlined">flight_takeoff</span>
              Domestic &amp; International Tour Planning
            </div>
            <div class="about-service-item">
              <span class="material-symbols-outlined">hotel</span>
              Hotel &amp; Transportation Arrangements
            </div>
            <div class="about-service-item">
              <span class="material-symbols-outlined">temple_hindu</span>
              Pilgrimage &amp; Spiritual Tours
            </div>
            <div class="about-service-item">
              <span class="material-symbols-outlined">travel_explore</span>
              Customized Holiday Packages
            </div>
            <div class="about-service-item">
              <span class="material-symbols-outlined">groups</span>
              Corporate &amp; Group Travel Management
            </div>
            <div class="about-service-item">
              <span class="material-symbols-outlined">support_agent</span>
              24/7 Customer Assistance
            </div>
          </div>
        </div>

      </div>
    </section>

    <style>
    /* ============================================================
       ABOUT PAGE — SEO SECTION
       ============================================================ */
    .about-seo-section {
      background: #fff;
      padding: 64px 0 56px;
      border-bottom: 1px solid #f0ece4;
    }

    .about-seo-intro {
      text-align: center;
      max-width: 860px;
      margin: 0 auto 3rem;
    }

    .about-seo-pill {
      display: inline-flex;
      align-items: center;
      gap: .45rem;
      background: #fdf5e6;
      color: #8B6914;
      border: 1px solid #c8a96e;
      border-radius: 2em;
      padding: .35em 1.2em;
      font-size: .78rem;
      font-weight: 700;
      letter-spacing: .12em;
      text-transform: uppercase;
      margin-bottom: 1.1rem;
    }
    .about-seo-pill .material-symbols-outlined { font-size: 1rem; }

    .about-seo-heading {
      font-size: clamp(1.7rem, 3.5vw, 2.4rem);
      font-weight: 800;
      color: #1a1a1a;
      margin: 0 0 1.1rem;
      line-height: 1.2;
    }

    .about-seo-divider {
      width: 56px;
      height: 3px;
      background: linear-gradient(90deg, #8B6914, #c8a96e);
      border-radius: 2px;
      margin: 0 auto 1.4rem;
    }

    .about-seo-body {
      font-size: 1rem;
      line-height: 1.85;
      color: #4b5563;
      margin: 0;
    }
    .about-seo-body.mt-3 { margin-top: 1rem !important; }

    /* Services offered block */
    .about-services-block {
      background: #fdf5e6;
      border: 1px solid #e9dcc8;
      border-radius: 1.25rem;
      padding: 2.5rem 2.5rem 2rem;
      max-width: 860px;
      margin: 0 auto;
    }

    .about-services-title {
      font-size: 1.15rem;
      font-weight: 700;
      color: #1a1a1a;
      margin: 0 0 1.5rem;
      text-align: center;
      position: relative;
    }
    .about-services-title::after {
      content: '';
      display: block;
      width: 40px;
      height: 2px;
      background: #8B6914;
      margin: .6rem auto 0;
      border-radius: 2px;
    }

    .about-services-grid {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: .8rem 2rem;
    }
    @media (max-width: 600px) { .about-services-grid { grid-template-columns: 1fr; } }

    .about-service-item {
      display: flex;
      align-items: center;
      gap: .6rem;
      font-size: .93rem;
      font-weight: 600;
      color: #374151;
      padding: .55rem .75rem;
      background: #fff;
      border-radius: .6rem;
      border: 1px solid #ede8df;
      transition: box-shadow .2s;
    }
    .about-service-item:hover { box-shadow: 0 4px 14px rgba(139,105,20,.1); }
    .about-service-item .material-symbols-outlined {
      font-size: 1.2rem;
      color: #8B6914;
      flex-shrink: 0;
    }

    /* ============================================================
       OUR STORY — image column fix
       ============================================================ */
    .story-img-col {
      padding-bottom: 5rem; /* makes room for the floating quote card */
    }

    .story-quote-float {
      position: absolute;
      bottom: 0;
      right: -2rem;
      width: 58%;
      padding: 1.5rem 1.75rem;
      background: var(--surface-container-high);
      border-radius: var(--radius-xl);
      z-index: 2;
      box-shadow: 0 8px 32px rgba(0,0,0,.12);
    }

    @media (max-width: 991px) {
      .story-quote-float { display: none !important; }
      .story-img-col { padding-bottom: 0; }
    }
    </style>

    <!-- MISSION & VISION -->
    <section class="section-padding">
      <div class="container">
        <div class="row g-4 fade-up">
          <div class="col-lg-8">
            <div class="p-5 rounded-4" style="background:var(--surface-container-low)">
              <span class="section-label">Our Philosophy</span>
              <h2 class="section-title mb-4">Preserving the <br>Modern Temple.</h2>
              <p class="body-lg text-on-surface-variant mb-3">Odisha's heritage is not a static museum; it is a living, breathing ecosystem of traditions, crafts, and landscapes. Our mission is to curate travel experiences that honor the architectural precision of our ancestors while supporting the communities that keep these stories alive.</p>
              <p class="body-lg text-on-surface-variant">We believe tourism should be a ritual of discovery—a modern pilgrimage that transforms the traveler and sustains the destination.</p>
            </div>
          </div>
          <div class="col-lg-4">
            <div class="d-flex flex-column gap-4 h-100">
              <div class="p-4 rounded-4 text-white d-flex flex-column justify-content-end flex-fill" style="background:var(--primary-container)">
                <span class="material-symbols-outlined mb-3" style="font-size:2.5rem">visibility</span>
                <h3 style="font-size:1.75rem" class="mb-2">Our Vision</h3>
                <p style="font-size:.875rem;opacity:.9" class="mb-0">To make Odisha the global benchmark for conscious heritage tourism by 2030.</p>
              </div>
              <div class="p-4 rounded-4 d-flex flex-column justify-content-end flex-fill" style="background:var(--surface-container-highest)">
                <span class="material-symbols-outlined text-primary mb-3" style="font-size:2.5rem">diversity_3</span>
                <h3 style="font-size:1.75rem" class="mb-2">Community</h3>
                <p style="font-size:.875rem" class="text-on-surface-variant mb-0">Empowering 500+ local artisans through immersive tour modules.</p>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- OUR STORY -->
    <section class="section-padding tonal-section-white">
      <div class="container">
        <div class="row align-items-center g-5">

          {{-- IMAGE COLUMN — padding-bottom makes room for the floating quote card --}}
          <div class="col-lg-6 fade-up story-img-col">
            <div class="position-relative">
              <div style="aspect-ratio:4/5;border-radius:var(--radius-xl);overflow:hidden;box-shadow:var(--shadow-hero)">
                {{-- Using a local Odisha-themed image that matches the site palette --}}
                <img src="img/kon.jpg"
                     alt="Konark Sun Temple — Heritage Path"
                     style="width:100%;height:100%;object-fit:cover;object-position:center 30%">
              </div>
              {{-- Floating quote card — sits inside the padded space below the image --}}
              <div class="story-quote-float d-none d-lg-flex align-items-center justify-content-center">
                <p class="font-headline fst-italic text-center mb-0"
                   style="font-size:1.1rem;color:var(--on-secondary-fixed-variant);line-height:1.6">
                  "Every stone in Odisha has a story. We just give it a voice."
                </p>
              </div>
            </div>
          </div>

          {{-- TEXT COLUMN --}}
          <div class="col-lg-6 fade-up">
            <span class="section-label">The Heritage Path</span>
            <h2 class="display-md mb-4">A Journey Born <br>from the Soil.</h2>
            <p class="body-lg text-on-surface-variant mb-3">Founded in the heart of Bhubaneswar,  White Odisha Travels began as a small collective of historians and travel enthusiasts. We felt the world was seeing only the surface of our "Soul of India."</p>
            <p class="body-lg text-on-surface-variant mb-4">We spent years mapping forgotten trails, befriending weaver communities in Sambalpur, and documenting the silent rituals of the Chilika Lake fishermen. Today, we stand as the premier boutique agency for those who seek the profound over the popular.</p>
            <a href="/services" class="btn-text-curator">Explore our curated routes <span class="material-symbols-outlined">arrow_right_alt</span></a>
          </div>

        </div>
      </div>
    </section>

    <!-- TEAM -->
     

    <!-- CTA -->
    <section class="section-padding" style="padding-bottom:5rem">
      <div class="container">
        <div class="cta-banner d-flex flex-column flex-lg-row justify-content-between align-items-center gap-4 fade-up">
          <div style="max-width:600px" class="text-center text-lg-start">
            <h2 class="display-md mb-3" style="color:white">Ready to curate your own odyssey?</h2>
            <p style="font-size:1.15rem;opacity:.9;font-weight:300">Join us for a journey that goes beyond sight-seeing into the very soul of the land.</p>
          </div>
          <a href="/booking" class="btn-cta-light">Start Your Discovery</a>
          <div class="cta-circle"></div>
        </div>
      </div>
    </section>
@endsection