@extends('frontend.layout.frontendlayout')

@section('meta')
    <title>Tour Packages | White Odisha Travels</title>
    <meta name="description" content="Explore our handpicked Odisha tour packages. From heritage temples to wildlife sanctuaries, book your perfect journey today.">
@endsection

@section('content')

{{-- ===== PAGE HEADER (matches about/car-rental style) ===== --}}
<section class="page-hero">
    <div class="hero-bg">
        <img src="img/jan.jpg" alt="Konark Sun Temple Odisha">
    </div>
    <div class="hero-gradient-overlay"></div>
    <div class="container position-relative" style="z-index:10; padding-bottom: 3rem;">
        <div class="d-flex align-items-center gap-2 mb-3">
            <a href="/" class="text-decoration-none" style="color: var(--on-surface-variant); font-size: 0.875rem;">Home</a>
            <span style="color: var(--on-surface-variant); font-size: 0.875rem;">/</span>
            <span style="color: var(--primary); font-size: 0.875rem; font-weight: 600;">Our Services</span>
        </div>
        <h1 class="display-lg fade-up mb-3" style="font-family: var(--font-headline);">Explore Our <span class="text-primary" style="font-style: italic;">Services</span></h1>
        <p class="section-subtitle fade-up" style="max-width: 550px;">Discover unforgettable journeys across breathtaking destinations in Odisha.</p>
    </div>
</section>

{{-- ===== SEO INTRO SECTION ===== --}}
<section class="svc-seo-section" aria-labelledby="svc-seo-heading">
  <div class="container">

    {{-- Intro block --}}
    <div class="svc-seo-intro fade-up">
      <div class="svc-seo-pill">
        <span class="material-symbols-outlined">travel_explore</span>
        Our Services
      </div>
      <h1 class="svc-seo-heading" id="svc-seo-heading">Professional Travel Services by  White Odisha Travels</h1>
      <div class="svc-seo-divider"></div>
      <p class="svc-seo-body">
        At <strong> White Odisha Travels</strong>, we take pride in offering professional, reliable, and affordable travel solutions designed to meet the needs of modern travelers. Whether you are planning a local trip, a religious journey, a family vacation, or a corporate tour, we provide end-to-end travel services that ensure comfort, safety, and convenience. As a trusted travel service provider in <strong>Odisha</strong>, our goal is simple — to deliver a seamless and enjoyable travel experience to every customer. With a fleet of well-maintained vehicles, experienced drivers, and a strong focus on customer satisfaction, we have become a preferred choice for individuals, families, and businesses.
      </p>
    </div>

    {{-- 4 Service Feature Cards --}}
    <div class="svc-feature-grid fade-up">

      {{-- Card 1: Local Taxi --}}
      <div class="svc-feature-card">
        <div class="svc-feat-icon-wrap" style="background:#fff8ee; color:#8B6914;">
          <span class="material-symbols-outlined">local_taxi</span>
        </div>
        <h2 class="svc-feat-heading">Local Taxi Services in Bhubaneswar, Puri &amp; Cuttack</h2>
        <p class="svc-feat-body">
          We offer efficient and dependable local taxi services across <strong>Bhubaneswar, Puri, and Cuttack</strong>. Whether you need transportation for daily commuting, office travel, shopping, or city sightseeing, our taxi service is always ready to serve you. All our drivers are well-trained, professional, and familiar with the best routes, ensuring you travel stress-free.
        </p>
        <ul class="svc-feat-list">
          <li><span class="material-symbols-outlined">check_circle</span> On-time pickup &amp; drop</li>
          <li><span class="material-symbols-outlined">check_circle</span> Clean, well-maintained vehicles</li>
          <li><span class="material-symbols-outlined">check_circle</span> Flexible hourly &amp; full-day bookings</li>
        </ul>
      </div>

      {{-- Card 2: Odisha Tour Packages --}}
      <div class="svc-feature-card">
        <div class="svc-feat-icon-wrap" style="background:#f0faf0; color:#2d7a2d;">
          <span class="material-symbols-outlined">temple_hindu</span>
        </div>
        <h2 class="svc-feat-heading">Customized Odisha Tour Packages</h2>
        <p class="svc-feat-body">
          Odisha is a land of rich culture, spiritual heritage, and natural beauty. We specialize in creating customized tour packages that let you explore the best of <strong>Puri, Konark, Chilika Lake, and Bhubaneswar</strong>. From the divine experience of Jagannath Temple to the scenic charm of Chilika, we ensure a memorable journey.
        </p>
        <ul class="svc-feat-list">
          <li><span class="material-symbols-outlined">check_circle</span> One-day to multi-day packages</li>
          <li><span class="material-symbols-outlined">check_circle</span> Budget-based personalization</li>
          <li><span class="material-symbols-outlined">check_circle</span> Planning, transport &amp; guidance included</li>
        </ul>
      </div>

      {{-- Card 3: Outstation Travel --}}
      <div class="svc-feature-card">
        <div class="svc-feat-icon-wrap" style="background:#f0f4ff; color:#3730a3;">
          <span class="material-symbols-outlined">directions_car</span>
        </div>
        <h2 class="svc-feat-heading">Safe &amp; Comfortable Outstation Travel</h2>
        <p class="svc-feat-body">
          For those planning trips outside Odisha, we provide reliable outstation travel services across India. Whether it is a family vacation, a wedding trip, or a business journey, we ensure smooth, comfortable, long-distance travel. Our vehicles are regularly serviced and our drivers are trained for highway safety.
        </p>
        <ul class="svc-feat-list">
          <li><span class="material-symbols-outlined">check_circle</span> One-way, round &amp; multi-city trips</li>
          <li><span class="material-symbols-outlined">check_circle</span> Highway-trained, safety-first drivers</li>
          <li><span class="material-symbols-outlined">check_circle</span> All-India coverage</li>
        </ul>
      </div>

      {{-- Card 4: Group Travel --}}
      <div class="svc-feature-card">
        <div class="svc-feat-icon-wrap" style="background:#fff0f5; color:#9b1b4e;">
          <span class="material-symbols-outlined">groups</span>
        </div>
        <h2 class="svc-feat-heading">Group Travel &amp; Tempo Traveller Services</h2>
        <p class="svc-feat-body">
          Traveling with a group requires proper planning and spacious vehicles. Our <strong>Tempo Traveller services</strong> are perfect for family trips, school or college tours, religious journeys, and corporate outings. With comfortable seating, air conditioning, and ample luggage space, your group can travel together without any inconvenience.
        </p>
        <ul class="svc-feat-list">
          <li><span class="material-symbols-outlined">check_circle</span> AC &amp; non-AC tempo options</li>
          <li><span class="material-symbols-outlined">check_circle</span> Ample luggage space</li>
          <li><span class="material-symbols-outlined">check_circle</span> Ideal for 10–26 passengers</li>
        </ul>
      </div>

    </div>
  </div>
</section>

<style>
/* ============================================================
   SERVICE PAGE — SEO SECTION
   ============================================================ */
.svc-seo-section {
  background: #fff;
  padding: 60px 0 50px;
  border-bottom: 1px solid #f0ece4;
}

.svc-seo-intro {
  text-align: center;
  max-width: 860px;
  margin: 0 auto 3rem;
}

.svc-seo-pill {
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
.svc-seo-pill .material-symbols-outlined { font-size: 1rem; }

.svc-seo-heading {
  font-size: clamp(1.6rem, 3.2vw, 2.2rem);
  font-weight: 800;
  color: #1a1a1a;
  margin: 0 0 1.1rem;
  line-height: 1.25;
}

.svc-seo-divider {
  width: 56px;
  height: 3px;
  background: linear-gradient(90deg, #8B6914, #c8a96e);
  border-radius: 2px;
  margin: 0 auto 1.4rem;
}

.svc-seo-body {
  font-size: 1rem;
  line-height: 1.85;
  color: #4b5563;
  margin: 0;
}

/* 4-column responsive grid */
.svc-feature-grid {
  display: grid;
  grid-template-columns: repeat(4, 1fr);
  gap: 1.25rem;
}
@media (max-width: 1100px) { .svc-feature-grid { grid-template-columns: repeat(2, 1fr); } }
@media (max-width: 640px)  { .svc-feature-grid { grid-template-columns: 1fr; } }

.svc-feature-card {
  background: #fff;
  border: 1px solid #ede8df;
  border-radius: 1rem;
  padding: 1.6rem 1.4rem;
  display: flex;
  flex-direction: column;
  gap: .85rem;
  box-shadow: 0 3px 18px rgba(139,105,20,.06);
  position: relative;
  overflow: hidden;
  transition: box-shadow .25s, transform .25s;
}
.svc-feature-card::before {
  content: '';
  position: absolute;
  top: 0; left: 0; right: 0;
  height: 3px;
  background: linear-gradient(90deg, #8B6914, #c8a96e);
}
.svc-feature-card:hover {
  box-shadow: 0 8px 32px rgba(139,105,20,.14);
  transform: translateY(-3px);
}

.svc-feat-icon-wrap {
  width: 48px; height: 48px;
  border-radius: .75rem;
  display: grid;
  place-items: center;
  flex-shrink: 0;
}
.svc-feat-icon-wrap .material-symbols-outlined { font-size: 1.5rem; }

.svc-feat-heading {
  font-size: 1rem;
  font-weight: 700;
  color: #1a1a1a;
  margin: 0;
  line-height: 1.4;
}

.svc-feat-body {
  font-size: .87rem;
  line-height: 1.75;
  color: #4b5563;
  margin: 0;
  flex: 1;
}

.svc-feat-list {
  list-style: none;
  padding: 0;
  margin: 0;
  display: flex;
  flex-direction: column;
  gap: .45rem;
}
.svc-feat-list li {
  display: flex;
  align-items: center;
  gap: .45rem;
  font-size: .82rem;
  font-weight: 500;
  color: #374151;
}
.svc-feat-list .material-symbols-outlined {
  font-size: 1rem;
  color: #8B6914;
  flex-shrink: 0;
}
</style>

{{-- ===== MAIN CONTENT ===== --}}
<section style="background: #f7f8fc; padding: 50px 0;">
    <div class="container">
        <div class="row">

            {{-- ===== PACKAGE LIST (LEFT) ===== --}}
            <div class="col-lg-9">

                @forelse($services as $service)
                {{-- MAIN PACKAGE CARD --}}
                <div class="tour-package-card fade-up mb-4">
                    <div class="row g-0">

                        {{-- IMAGE --}}
                        <div class="col-md-4 position-relative package-img-wrap">
                            @if($service->image_path)
                                <img src="{{ asset('storage/' . $service->image_path) }}"
                                     alt="{{ $service->name }}"
                                     class="package-card-img">
                            @else
                                <div class="package-card-img d-flex align-items-center justify-content-center" style="background: linear-gradient(135deg, #e0e7ff, #c7d2fe);">
                                    <span class="material-symbols-outlined" style="font-size: 4rem; color: #6366f1; opacity: 0.5;">travel_explore</span>
                                </div>
                            @endif

                            {{-- DURATION BADGE OVERLAY --}}
                            @if($service->duration)
                            <div class="duration-badge">
                                <span class="material-symbols-outlined" style="font-size: 0.9rem; vertical-align: middle;">schedule</span>
                                {{ $service->duration }}
                            </div>
                            @endif
                        </div>

                        {{-- CONTENT --}}
                        <div class="col-md-8">
                            <div class="package-card-body">

                                <h2 class="package-title">{{ $service->name }}</h2>
                                <p class="package-desc">{{ Str::limit($service->short_description, 160) }}</p>

                                {{-- HIGHLIGHTS ROW --}}
                                <div class="package-highlights">
                                    <div class="highlight-item">
                                        <span class="material-symbols-outlined highlight-icon">verified</span>
                                        <span>Personalized Tour</span>
                                    </div>
                                    <div class="highlight-item">
                                        <span class="material-symbols-outlined highlight-icon">directions_car</span>
                                        <span>Private Cab</span>
                                    </div>
                                    <div class="highlight-item">
                                        <span class="material-symbols-outlined highlight-icon">support_agent</span>
                                        <span>24/7 Support</span>
                                    </div>
                                </div>

                                {{-- PRICE + ACTIONS --}}
                                <div class="package-footer">
                                    @if($service->price_details)
                                    <div class="package-price-block">
                                        <span class="price-label">Starting from</span>
                                        <span class="price-value">{{ $service->price_details }}</span>
                                    </div>
                                    @else
                                    <div class="package-price-block">
                                        <span class="price-value text-muted" style="font-size: 1rem;">Contact for pricing</span>
                                    </div>
                                    @endif

                                    <div class="package-actions">
                                        <a href="{{ route('frontend.service.details', $service->slug) }}" class="btn-details">
                                            View Details
                                        </a>
                                        <a href="{{ url('/booking/' . $service->slug) }}" class="btn-book-now">
                                            <span class="material-symbols-outlined" style="font-size:1rem">bookmark_added</span>
                                            Book This Package
                                        </a>
                                    </div>
                                </div>

                            </div>
                        </div>
                    </div>
                </div>
                @empty
                <div class="text-center py-5">
                    <span class="material-symbols-outlined d-block mb-3" style="font-size: 5rem; color: #ccc;">explore_off</span>
                    <h3 class="text-muted">No Packages Available Yet</h3>
                    <p class="text-muted">Our team is crafting amazing new tours. Check back shortly!</p>
                    <a href="{{ route('contact') }}" class="btn btn-outline-primary mt-3">Enquire About Custom Tours</a>
                </div>
                @endforelse

            </div>

            {{-- ===== SIDEBAR (RIGHT) ===== --}}
            <div class="col-lg-3 mt-4 mt-lg-0">
                <div class="sticky-top" style="top: 90px;">

                    {{-- QUICK ENQUIRY --}}
                    <div class="sidebar-card mb-4">
                        <div class="sidebar-card-header">
                            <span class="material-symbols-outlined">headset_mic</span> Quick Enquiry
                        </div>
                        <div class="sidebar-card-body">
                            <p class="text-muted small mb-3">Need help choosing the right package? Let us call you back!</p>
                            <a href="{{ route('contact') }}" class="btn btn-primary w-100 py-2 d-flex align-items-center justify-content-center gap-2">
                                <span class="material-symbols-outlined" style="font-size:1.1rem">send</span> Send Enquiry
                            </a>
                            <a href="https://wa.me/919583244441" target="_blank" class="btn btn-success w-100 py-2 mt-2 d-flex align-items-center justify-content-center gap-2 text-white">
                                <img src="https://upload.wikimedia.org/wikipedia/commons/6/6b/WhatsApp.svg" height="18" alt="wa"> Chat on WhatsApp
                            </a>
                        </div>
                    </div>

                    {{-- WHY CHOOSE US --}}
                    <div class="sidebar-card mb-4">
                        <div class="sidebar-card-header">
                            <span class="material-symbols-outlined">thumb_up</span> Why Choose Us
                        </div>
                        <div class="sidebar-card-body">
                            <ul class="list-unstyled mb-0">
                                <li class="mb-3 d-flex gap-2 align-items-start">
                                    <span class="material-symbols-outlined text-success" style="font-size:1.1rem; flex-shrink:0; margin-top:2px">check_circle</span>
                                    <span class="small">Local expertise with certified guides</span>
                                </li>
                                <li class="mb-3 d-flex gap-2 align-items-start">
                                    <span class="material-symbols-outlined text-success" style="font-size:1.1rem; flex-shrink:0; margin-top:2px">check_circle</span>
                                    <span class="small">Customizable tour itineraries</span>
                                </li>
                                <li class="mb-3 d-flex gap-2 align-items-start">
                                    <span class="material-symbols-outlined text-success" style="font-size:1.1rem; flex-shrink:0; margin-top:2px">check_circle</span>
                                    <span class="small">Comfortable private cab service</span>
                                </li>
                                <li class="mb-0 d-flex gap-2 align-items-start">
                                    <span class="material-symbols-outlined text-success" style="font-size:1.1rem; flex-shrink:0; margin-top:2px">check_circle</span>
                                    <span class="small">24/7 multilingual support</span>
                                </li>
                            </ul>
                        </div>
                    </div>

                    {{-- CONTACT INFO --}}
                    <div class="sidebar-card">
                        <div class="sidebar-card-header">
                            <span class="material-symbols-outlined">call</span> Contact Us Directly
                        </div>
                        <div class="sidebar-card-body text-center">
                            <div class="mb-3">
                                <a href="tel:+919583244441" class="btn btn-outline-primary w-100 py-2 d-flex align-items-center justify-content-center gap-2 text-decoration-none">
                                    <span class="material-symbols-outlined" style="font-size:1.1rem">call</span>+91 95832 44441
                                </a>
                            </div>
                        </div>
                    </div>

                </div>
            </div>

        </div>
    </div>
</section>

{{-- ===== CTA SECTION ===== --}}
<section style="background: linear-gradient(135deg, #1e0a4a, #2d1466); padding: 60px 0;">
    <div class="container text-center">
        <span class="material-symbols-outlined mb-3 d-block" style="font-size: 3rem; color: var(--accent);">route</span>
        <h2 class="fw-bold text-white mb-3" style="font-family: var(--font-headline);">Can't Find What You're Looking For?</h2>
        <p class="text-white-50 mb-4" style="max-width: 500px; margin: 0 auto;">Let us craft a custom itinerary tailored entirely to your preferences, schedule, and budget.</p>
        <a href="{{ route('contact') }}" class="btn btn-warning px-5 py-3 fw-bold rounded-pill" style="color: #1e0a4a;">Request Custom Tour</a>
    </div>
</section>

<style>
/* ===== TOUR PACKAGE CARD ===== */
.tour-package-card {
    background: #fff;
    border-radius: 16px;
    overflow: hidden;
    box-shadow: 0 2px 15px rgba(0,0,0,0.08);
    transition: box-shadow 0.3s ease, transform 0.3s ease;
    border: 1px solid rgba(0,0,0,0.04);
}
.tour-package-card:hover {
    box-shadow: 0 8px 35px rgba(91, 33, 182, 0.15);
    transform: translateY(-3px);
}
.package-img-wrap {
    min-height: 240px;
}
.package-card-img {
    width: 100%;
    height: 100%;
    min-height: 240px;
    object-fit: cover;
    display: block;
    transition: transform 0.5s ease;
}
.tour-package-card:hover .package-card-img {
    transform: scale(1.04);
}

/* DURATION BADGE */
.duration-badge {
    position: absolute;
    bottom: 12px;
    left: 12px;
    background: rgba(30, 10, 74, 0.85);
    color: #fbbf24;
    font-size: 0.78rem;
    font-weight: 600;
    padding: 5px 12px;
    border-radius: 20px;
    backdrop-filter: blur(5px);
    border: 1px solid rgba(251, 191, 36, 0.3);
    letter-spacing: 0.3px;
}

/* CARD BODY */
.package-card-body {
    padding: 24px 28px;
    display: flex;
    flex-direction: column;
    height: 100%;
}
.package-title {
    font-size: 1.25rem;
    font-weight: 700;
    color: #1e0a4a;
    margin-bottom: 10px;
    line-height: 1.4;
    font-family: var(--font-headline, 'Inter', sans-serif);
}
.package-desc {
    font-size: 0.9rem;
    color: #6b7280;
    margin-bottom: 16px;
    line-height: 1.65;
    flex-grow: 1;
}

/* HIGHLIGHTS */
.package-highlights {
    display: flex;
    flex-wrap: wrap;
    gap: 10px;
    margin-bottom: 18px;
    padding-bottom: 18px;
    border-bottom: 1px solid #f0f0f5;
}
.highlight-item {
    display: flex;
    align-items: center;
    gap: 5px;
    background: #f0f4ff;
    padding: 4px 12px;
    border-radius: 20px;
    font-size: 0.78rem;
    font-weight: 600;
    color: #3730a3;
}
.highlight-icon {
    font-size: 0.95rem;
    color: #5b21b6;
}

/* FOOTER */
.package-footer {
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 12px;
    margin-top: auto;
}
.package-price-block {
    display: flex;
    flex-direction: column;
}
.price-label {
    font-size: 0.72rem;
    color: #9ca3af;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    font-weight: 600;
    margin-bottom: 2px;
}
.price-value {
    font-size: 1.2rem;
    font-weight: 800;
    color: #5b21b6;
    font-family: var(--font-headline, 'Inter', sans-serif);
}

/* BUTTONS */
.package-actions {
    display: flex;
    gap: 8px;
    flex-wrap: wrap;
}
.btn-details {
    display: inline-flex;
    align-items: center;
    padding: 8px 18px;
    border-radius: 8px;
    font-size: 0.85rem;
    font-weight: 600;
    text-decoration: none;
    border: 2px solid #5b21b6;
    color: #5b21b6;
    background: transparent;
    transition: all 0.25s ease;
}
.btn-details:hover {
    background: #5b21b6;
    color: #fff;
}
.btn-book-now {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 8px 18px;
    border-radius: 8px;
    font-size: 0.85rem;
    font-weight: 700;
    text-decoration: none;
    background: linear-gradient(135deg, #5b21b6, #2d1466);
    color: #fff;
    transition: all 0.25s ease;
    box-shadow: 0 4px 15px rgba(91,33,182,0.3);
}
.btn-book-now:hover {
    background: linear-gradient(135deg, #4c1d95, #1e0a4a);
    transform: translateY(-1px);
    box-shadow: 0 6px 20px rgba(91,33,182,0.4);
    color: #fff;
}

/* ===== SIDEBAR ===== */
.sidebar-card {
    background: #fff;
    border-radius: 14px;
    overflow: hidden;
    box-shadow: 0 2px 15px rgba(0,0,0,0.07);
    border: 1px solid rgba(0,0,0,0.05);
}
.sidebar-card-header {
    background: linear-gradient(135deg, #1e0a4a, #2d1466);
    color: #fff;
    padding: 14px 20px;
    font-weight: 700;
    font-size: 0.9rem;
    display: flex;
    align-items: center;
    gap: 8px;
}
.sidebar-card-header .material-symbols-outlined {
    font-size: 1.2rem;
    color: #fbbf24;
}
.sidebar-card-body {
    padding: 20px;
}

/* ===== RESPONSIVE ===== */
@media (max-width: 767px) {
    .package-img-wrap {
        min-height: 200px;
    }
    .package-card-img {
        min-height: 200px;
    }
    .package-footer {
        flex-direction: column;
        align-items: flex-start;
    }
    .package-actions {
        width: 100%;
    }
    .btn-details, .btn-book-now {
        flex: 1;
        justify-content: center;
    }
}
</style>

@endsection
