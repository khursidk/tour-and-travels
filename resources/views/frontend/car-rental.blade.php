@extends('frontend.layout.frontendlayout')

@section('styles')
<style>
/* ===== PREMIUM CAR CARDS ===== */
.car-card {
    background: var(--surface, #fff);
    border-radius: 20px;
    overflow: hidden;
    box-shadow: 0 4px 24px rgba(0,0,0,0.08);
    border: 1px solid rgba(0,0,0,0.06);
    transition: transform 0.35s cubic-bezier(0.22, 1, 0.36, 1), box-shadow 0.35s ease;
    position: relative;
    display: flex;
    flex-direction: column;
    height: 100%;
}
.car-card:hover {
    transform: translateY(-8px);
    box-shadow: 0 20px 60px rgba(0,0,0,0.15);
}
.car-card--featured {
    border: 2px solid var(--primary, #9b2f00);
    box-shadow: 0 8px 40px rgba(155,47,0,0.15);
}

/* Ribbon */
.car-card__ribbon {
    position: absolute;
    top: 16px;
    left: -30px;
    background: var(--primary, #9b2f00);
    color: #fff;
    font-size: 0.72rem;
    font-weight: 700;
    letter-spacing: 0.08em;
    text-transform: uppercase;
    padding: 5px 40px;
    transform: rotate(-45deg);
    z-index: 10;
    box-shadow: 0 2px 8px rgba(0,0,0,0.25);
}

/* Image */
.car-card__image {
    position: relative;
    width: 100%;
    height: 220px;
    background: #f0f0f0;
    overflow: hidden;
    flex-shrink: 0;
}
.car-card__image img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.5s cubic-bezier(0.22, 1, 0.36, 1);
    display: block;
}
.car-card:hover .car-card__image img {
    transform: scale(1.07);
}
.car-card__placeholder {
    width: 100%;
    height: 100%;
    display: flex;
    align-items: center;
    justify-content: center;
    background: linear-gradient(135deg, #f5f5f5, #e8e8e8);
}
.car-card__placeholder .material-symbols-outlined {
    font-size: 4rem;
    color: #bbb;
}

/* Hover Overlay */
.car-card__overlay {
    position: absolute;
    inset: 0;
    background: linear-gradient(to top, rgba(0,0,0,0.75) 0%, rgba(0,0,0,0.1) 60%, transparent 100%);
    display: flex;
    align-items: flex-end;
    justify-content: center;
    padding-bottom: 1.25rem;
    opacity: 0;
    transition: opacity 0.3s ease;
}
.car-card:hover .car-card__overlay {
    opacity: 1;
}
.car-card__overlay-btn {
    display: inline-flex;
    align-items: center;
    gap: 0.4rem;
    background: #fff;
    color: var(--primary, #9b2f00);
    font-weight: 700;
    font-size: 0.85rem;
    padding: 0.55rem 1.25rem;
    border-radius: 50px;
    text-decoration: none;
    transform: translateY(10px);
    transition: transform 0.3s ease, background 0.2s;
    box-shadow: 0 4px 16px rgba(0,0,0,0.2);
}
.car-card:hover .car-card__overlay-btn {
    transform: translateY(0);
}
.car-card__overlay-btn:hover {
    background: var(--primary, #9b2f00);
    color: #fff;
}

/* Status badge */
.car-card__status {
    position: absolute;
    top: 14px;
    right: 14px;
    display: inline-flex;
    align-items: center;
    gap: 5px;
    font-size: 0.72rem;
    font-weight: 700;
    padding: 4px 10px;
    border-radius: 50px;
    backdrop-filter: blur(8px);
    z-index: 5;
    letter-spacing: 0.04em;
    text-transform: uppercase;
}
.car-card__status--available {
    background: rgba(22, 163, 74, 0.88);
    color: #fff;
}
.car-card__status--unavailable {
    background: rgba(155, 47, 0, 0.85);
    color: #fff;
}
.car-card__status-dot {
    width: 6px;
    height: 6px;
    border-radius: 50%;
    background: #fff;
    opacity: 0.85;
}

/* Fuel tag */
.car-card__fuel-tag {
    position: absolute;
    bottom: 14px;
    left: 14px;
    display: inline-flex;
    align-items: center;
    gap: 4px;
    font-size: 0.72rem;
    font-weight: 600;
    padding: 4px 10px;
    border-radius: 50px;
    background: rgba(255,255,255,0.9);
    color: #444;
    backdrop-filter: blur(6px);
    z-index: 5;
    letter-spacing: 0.03em;
}

/* Card Body */
.car-card__body {
    padding: 1.25rem 1.4rem 1.4rem;
    display: flex;
    flex-direction: column;
    flex: 1;
    gap: 1rem;
}
.car-card__header {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    gap: 0.75rem;
}
.car-card__title {
    font-size: 1.1rem;
    font-weight: 700;
    margin: 0 0 4px;
    line-height: 1.3;
    color: var(--on-surface, #1a1a1a);
    font-family: var(--font-headline, sans-serif);
}
.car-card__meta {
    font-size: 0.78rem;
    color: var(--on-surface-variant, #666);
    font-weight: 500;
}
.car-card__price {
    text-align: right;
    flex-shrink: 0;
}
.car-card__price-amount {
    display: block;
    font-size: 1.4rem;
    font-weight: 800;
    color: var(--primary, #9b2f00);
    line-height: 1.1;
}
.car-card__price-label {
    font-size: 0.72rem;
    color: #888;
    font-weight: 500;
}

/* Specs */
.car-card__specs {
    display: flex;
    flex-wrap: wrap;
    gap: 0.5rem;
}
.car-card__spec {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    font-size: 0.78rem;
    font-weight: 600;
    color: var(--on-surface-variant, #555);
    background: var(--surface-container-low, #f5f5f5);
    padding: 5px 10px;
    border-radius: 8px;
}
.car-card__spec .material-symbols-outlined {
    font-size: 0.95rem;
    color: var(--primary, #9b2f00);
}

/* CTA */
.car-card__cta {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 0.4rem;
    background: var(--primary, #9b2f00);
    color: #fff;
    font-weight: 700;
    font-size: 0.88rem;
    padding: 0.8rem 1.25rem;
    border-radius: 12px;
    text-decoration: none;
    margin-top: auto;
    transition: background 0.2s, transform 0.2s;
    letter-spacing: 0.02em;
}
.car-card__cta:hover {
    background: var(--primary-hover, #7a2500);
    color: #fff;
    transform: translateY(-2px);
}
.car-card__cta .material-symbols-outlined {
    font-size: 1rem;
    transition: transform 0.2s;
}
.car-card__cta:hover .material-symbols-outlined {
    transform: translateX(4px);
}

/* ===== CAR RENTAL INTRO SECTION ===== */
.rental-intro-section {
    background: var(--surface-container-low, #f9f6f3);
    border-top: 1px solid rgba(155,47,0,0.08);
    border-bottom: 1px solid rgba(155,47,0,0.08);
}
.rental-intro__highlight {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    background: rgba(155,47,0,0.08);
    color: var(--primary, #9b2f00);
    font-size: 0.78rem;
    font-weight: 700;
    letter-spacing: 0.08em;
    text-transform: uppercase;
    padding: 5px 14px;
    border-radius: 50px;
    margin-bottom: 1.25rem;
}
.rental-intro__title {
    font-size: clamp(1.6rem, 3vw, 2.2rem);
    font-weight: 800;
    line-height: 1.25;
    color: var(--on-surface, #1a1a1a);
    margin-bottom: 1.25rem;
    font-family: var(--font-headline, sans-serif);
}
.rental-intro__title span {
    color: var(--primary, #9b2f00);
}
.rental-intro__body {
    font-size: 1rem;
    line-height: 1.8;
    color: var(--on-surface-variant, #555);
    margin-bottom: 0;
}
.rental-intro__divider {
    width: 48px;
    height: 3px;
    background: var(--primary, #9b2f00);
    border-radius: 2px;
    margin: 1.5rem 0;
    opacity: 0.6;
}
.rental-intro__pill-list {
    display: flex;
    flex-wrap: wrap;
    gap: 0.6rem;
    margin-top: 1.75rem;
}
.rental-intro__pill {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    font-size: 0.82rem;
    font-weight: 600;
    padding: 6px 14px;
    border-radius: 50px;
    border: 1px solid rgba(155,47,0,0.2);
    color: var(--on-surface, #333);
    background: #fff;
    white-space: nowrap;
}
.rental-intro__pill .material-symbols-outlined {
    font-size: 0.95rem;
    color: var(--primary, #9b2f00);
}
.rental-intro__side-card {
    background: var(--primary, #9b2f00);
    border-radius: 20px;
    padding: 2.25rem 2rem;
    color: #fff;
    height: 100%;
    display: flex;
    flex-direction: column;
    gap: 1.5rem;
    position: relative;
    overflow: hidden;
}
.rental-intro__side-card::before {
    content: '';
    position: absolute;
    width: 220px;
    height: 220px;
    border-radius: 50%;
    background: rgba(255,255,255,0.06);
    top: -60px;
    right: -60px;
}
.rental-intro__side-card::after {
    content: '';
    position: absolute;
    width: 140px;
    height: 140px;
    border-radius: 50%;
    background: rgba(255,255,255,0.04);
    bottom: -40px;
    left: -40px;
}
.rental-intro__stat {
    display: flex;
    flex-direction: column;
    gap: 3px;
    position: relative;
    z-index: 1;
}
.rental-intro__stat-number {
    font-size: 2.2rem;
    font-weight: 800;
    line-height: 1;
    color: #fff;
}
.rental-intro__stat-label {
    font-size: 0.82rem;
    color: rgba(255,255,255,0.72);
    font-weight: 500;
}
.rental-intro__stat-divider {
    height: 1px;
    background: rgba(255,255,255,0.15);
    position: relative;
    z-index: 1;
}
.rental-intro__contact-row {
    display: flex;
    align-items: center;
    gap: 10px;
    position: relative;
    z-index: 1;
    font-size: 0.88rem;
    color: rgba(255,255,255,0.85);
}
.rental-intro__contact-row .material-symbols-outlined {
    font-size: 1.1rem;
    opacity: 0.75;
}
</style>
@endsection

@section('content')
<!-- HERO -->
    <section class="page-hero" style="height:65vh">
      <div class="hero-bg">
        <img src="img/defender.jpg" alt="Luxury SUV on coastal road">
      </div>
      <div style="position:absolute;inset:0;background:linear-gradient(to right, var(--surface), transparent)"></div>
      <div class="container position-relative" style="z-index:10;padding-bottom:3rem">
        <span class="label-md fade-up" style="background:var(--primary-fixed);color:var(--on-primary-fixed-variant);padding:.35rem .85rem;border-radius:var(--radius-full);display:inline-block;margin-bottom:1.5rem">Premium Fleet</span>
        <h1 class="display-lg mb-3 fade-up">Explore Odisha at <br>Your Own Pace.</h1>
        <p class="section-subtitle fade-up">From temple trails to coastal drives, our curated fleet offers the perfect vessel for your journey through the soul of India.</p>
      </div>
    </section>

   

    <!-- ===== CAR RENTAL IN BHUBANESWAR INTRO ===== -->
   
    <!-- ===== END CAR RENTAL IN BHUBANESWAR ===== -->

    <!-- FLEET CATALOG -->
    <section class="section-padding tonal-section-low">
      <div class="container">
        <div class="d-flex justify-content-between align-items-end mb-5 fade-up">
          <div>
            <span class="section-label">Available Cars</span>
            <h2 class="section-title">The Curator's Fleet</h2>
            <p class="section-subtitle mt-2">Meticulously maintained vehicles ranging from agile urban hatchbacks to executive coaches.</p>
          </div>
        </div>
        <div class="row g-4">
          @forelse($cars as $car)
          <div class="col-lg-4 col-md-6 fade-up">
            <div class="car-card {{ $loop->first ? 'car-card--featured' : '' }}">
              @if($loop->first)
              <div class="car-card__ribbon">Featured</div>
              @endif

              <!-- Image Area -->
              <div class="car-card__image">
                @if($car->image)
                  <img src="{{ asset('storage/' . $car->image) }}" alt="{{ $car->car_name }}">
                @else
                  <div class="car-card__placeholder">
                    <span class="material-symbols-outlined">directions_car</span>
                  </div>
                @endif
                <!-- Hover Overlay -->
                <div class="car-card__overlay">
                  <a href="{{ route('frontend.car-rental.details', $car->car_slug) }}" class="car-card__overlay-btn">
                    <span class="material-symbols-outlined">open_in_new</span>
                    View & Book
                  </a>
                </div>
                <!-- Availability -->
                <div class="car-card__status {{ $car->availability_status === 'Available' ? 'car-card__status--available' : 'car-card__status--unavailable' }}">
                  <span class="car-card__status-dot"></span>
                  {{ $car->availability_status }}
                </div>
                @if($car->fuel_type)
                <div class="car-card__fuel-tag">
                  <span class="material-symbols-outlined" style="font-size: 0.9rem;">local_gas_station</span>
                  {{ $car->fuel_type }}
                </div>
                @endif
              </div>

              <!-- Card Body -->
              <div class="car-card__body">
                <div class="car-card__header">
                  <div>
                    <h3 class="car-card__title">{{ $car->car_name }}</h3>
                    @if($car->brand || $car->model)
                    <div class="car-card__meta">{{ $car->brand }} {{ $car->model }}{{ $car->year ? ' · '.$car->year : '' }}</div>
                    @endif
                  </div>
                  <div class="car-card__price">
                    <span class="car-card__price-amount">₹{{ number_format($car->price_per_day, 0) }}</span>
                    <span class="car-card__price-label">/day</span>
                  </div>
                </div>

                <!-- Specs Grid -->
                <div class="car-card__specs">
                  @if($car->seating_capacity)
                  <div class="car-card__spec">
                    <span class="material-symbols-outlined">airline_seat_recline_normal</span>
                    {{ $car->seating_capacity }} Seats
                  </div>
                  @endif
                  @if($car->transmission)
                  <div class="car-card__spec">
                    <span class="material-symbols-outlined">settings_suggest</span>
                    {{ $car->transmission }}
                  </div>
                  @endif
                  @if($car->location)
                  <div class="car-card__spec">
                    <span class="material-symbols-outlined">location_on</span>
                    {{ $car->location }}
                  </div>
                  @endif
                </div>

                <a href="{{ route('frontend.car-rental.details', $car->car_slug) }}" class="car-card__cta">
                  View Details & Book
                  <span class="material-symbols-outlined">arrow_forward</span>
                </a>
              </div>
            </div>
          </div>
          @empty
          <div class="col-12 text-center py-5">
            <span class="material-symbols-outlined d-block mb-3 text-muted" style="font-size: 4rem;">directions_car</span>
            <h4 class="text-muted">More cars arriving soon!</h4>
          </div>
          @endforelse
        </div>
      </div>
    </section>
 <section class="section-padding rental-intro-section">
      <div class="container">
        <div class="row g-5 align-items-center">

          <!-- Left: Content -->
          <div class="col-lg-7 fade-up">
            <div class="rental-intro__highlight">
              <span class="material-symbols-outlined" style="font-size:0.95rem">location_on</span>
              Bhubaneswar · Cuttack · Puri
            </div>
            <h2 class="rental-intro__title">
              Car Rental in <span>Bhubaneswar</span><br>Made Simple & Reliable
            </h2>
            <div class="rental-intro__divider"></div>
            <p class="rental-intro__body">
              Car Rental in Bhubaneswar is now more convenient, affordable, and reliable with White Odisha Travels. We are a trusted travel service provider offering a wide range of vehicles for all types of journeys across Bhubaneswar, Cuttack, and Puri. Whether you need a comfortable car for daily travel, a spacious vehicle for a family trip, or a reliable cab for business purposes, we have the perfect solution tailored to your needs.
            </p>
            <p class="rental-intro__body mt-3">
              At White Odisha Travels, we understand that travel should be smooth, safe, and stress-free. That's why we provide well-maintained vehicles, professional drivers, and on-time services that ensure a comfortable journey from start to finish. Our fleet includes hatchbacks, sedans, SUVs, Bolero, and tempo travellers, all maintained to the highest standards for your safety and satisfaction.
            </p>
            <p class="rental-intro__body mt-3">
              We specialize in local travel, airport pickup and drop services, outstation trips, and temple tours. Whether you're planning a visit to Jagannath Temple in Puri or need a quick airport transfer in Bhubaneswar, our team is always ready to serve you with efficiency and care. Our pricing is transparent, with no hidden charges, making us one of the most trusted names for car rental services in the region.
            </p>

            <!-- Service Pills -->
            <div class="rental-intro__pill-list">
              <span class="rental-intro__pill">
                <span class="material-symbols-outlined">flight</span>
                Airport Pickup &amp; Drop
              </span>
              <span class="rental-intro__pill">
                <span class="material-symbols-outlined">temple_hindu</span>
                Temple Tours
              </span>
              <span class="rental-intro__pill">
                <span class="material-symbols-outlined">map</span>
                Outstation Trips
              </span>
              <span class="rental-intro__pill">
                <span class="material-symbols-outlined">directions_car</span>
                Local City Travel
              </span>
              <span class="rental-intro__pill">
                <span class="material-symbols-outlined">business_center</span>
                Corporate Cab
              </span>
              <span class="rental-intro__pill">
                <span class="material-symbols-outlined">family_restroom</span>
                Family Trips
              </span>
            </div>
          </div>

          <!-- Right: Stats Card -->
          <div class="col-lg-5 fade-up">
            <div class="rental-intro__side-card">
              <div class="rental-intro__stat">
                <span class="rental-intro__stat-number">10,000+</span>
                <span class="rental-intro__stat-label">Happy Travellers Served</span>
              </div>
              <div class="rental-intro__stat-divider"></div>
              <div class="rental-intro__stat">
                <span class="rental-intro__stat-number">₹0</span>
                <span class="rental-intro__stat-label">Hidden Charges — Ever</span>
              </div>
              <div class="rental-intro__stat-divider"></div>
              <div class="rental-intro__stat">
                <span class="rental-intro__stat-number">24/7</span>
                <span class="rental-intro__stat-label">Booking &amp; Road Support</span>
              </div>
              <div class="rental-intro__stat-divider"></div>
              <div class="rental-intro__stat">
                <span class="rental-intro__stat-number">5</span>
                <span class="rental-intro__stat-label">Vehicle Categories Available</span>
              </div>
              <div class="rental-intro__stat-divider"></div>
              <div class="rental-intro__contact-row">
                <span class="material-symbols-outlined">verified_user</span>
                Professional drivers, fully verified
              </div>
              <div class="rental-intro__contact-row">
                <span class="material-symbols-outlined">star</span>
                Trusted across Bhubaneswar, Cuttack &amp; Puri
              </div>
            </div>
          </div>

        </div>
      </div>
    </section>
    <!-- CORPORATE -->
      <!-- BENEFITS -->
    <section class="section-padding" style="padding-bottom:3rem">
      <div class="container">
        <div class="row g-5 fade-up">
          <div class="col-md-4">
            <span class="material-symbols-outlined text-primary mb-3" style="font-size:2.5rem">verified_user</span>
            <h3 class="headline-md mb-2">Verified Pilots</h3>
            <p class="text-on-surface-variant">Our chauffeurs are more than drivers; they are local experts trained in luxury hospitality and safe navigation.</p>
          </div>
          <div class="col-md-4">
            <span class="material-symbols-outlined text-primary mb-3" style="font-size:2.5rem">support_agent</span>
            <h3 class="headline-md mb-2">24/7 Assistance</h3>
            <p class="text-on-surface-variant">Round-the-clock concierge support for route changes, vehicle needs, or emergency travel assistance anywhere in Odisha.</p>
          </div>
          <div class="col-md-4">
            <span class="material-symbols-outlined text-primary mb-3" style="font-size:2.5rem">payments</span>
            <h3 class="headline-md mb-2">Transparent Pricing</h3>
            <p class="text-on-surface-variant">No hidden fuel surcharges or surprise tolls. What you see on your booking voucher is exactly what you pay.</p>
          </div>
        </div>
      </div>
    </section>
    <!-- CTA -->
    <section style="padding-bottom:5rem">
      <div class="container">
        <div class="cta-banner container-cta text-center d-flex flex-column align-items-center fade-up">
          <div class="position-absolute" style="inset:0;opacity:.1;pointer-events:none;overflow:hidden">
            <span class="material-symbols-outlined" style="font-size:20rem;position:absolute;bottom:-5rem;left:-5rem">directions_car</span>
          </div>
          <h2 class="display-md mb-3 position-relative" style="color:var(--on-primary-container);z-index:2">Ready to begin your journey through Odisha?</h2>
          <p class="position-relative mb-4" style="font-size:1.15rem;opacity:.9;max-width:500px;z-index:2;color:var(--on-primary-container)">Join over 10,000 travelers who have explored the land of temples with  White Odisha Travels.</p>
          <div class="d-flex flex-wrap gap-3 position-relative" style="z-index:2">
            <a href="/booking" class="btn-cta-light">Book Your Ride</a>
            <a href="/contact" class="btn" style="padding:1rem 2.5rem;border:1px solid rgba(255,255,255,.3);color:white;border-radius:var(--radius-xl);font-weight:700">Contact Support</a>
          </div>
        </div>
      </div>
    </section>
@endsection