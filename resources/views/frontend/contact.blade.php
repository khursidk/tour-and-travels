@extends('frontend.layout.frontendlayout')

@section('content')
<!-- HERO -->
    <section class="text-hero" style="background:var(--surface)">
      <div class="container">
        <h1 class="display-lg mb-3 fade-up">Get in <span class="text-primary" style="font-style:italic">Touch</span></h1>
        <p class="section-subtitle fade-up" style="max-width:600px">Whether you're planning a pilgrimage to Puri or a serene escape to Chilika Lake, our curators are here to guide your journey through the soul of Odisha.</p>
      </div>
    </section>

    <!-- CONTACT SECTION -->
    <section class="section-padding" style="padding-top:2rem">
      <div class="container">
        <div class="row g-5">
          <!-- Left: Contact Info -->
          <div class="col-lg-5 fade-up">
            <div class="d-flex flex-column gap-4 mb-5">
              <div class="contact-info-card">
                <div class="info-icon"><span class="material-symbols-outlined">location_on</span></div>
                <div>
                  <h3 class="headline-md mb-2">Our Office</h3>
                  <p class="text-on-surface-variant">Plot - 348, BJB Nagar Lewis Road,<br>Bhubaneswar, Odisha 751014</p>
                </div>
              </div>
              <div class="contact-info-card">
                <div class="info-icon"><span class="material-symbols-outlined">call</span></div>
                <div>
                  <h3 class="headline-md mb-2">Reach Out</h3>
                  <p class="text-on-surface-variant">+91 95832 44441</p>
                </div>
              </div>
              <div class="contact-info-card">
                <div class="info-icon"><span class="material-symbols-outlined">mail</span></div>
                <div>
                  <h3 class="headline-md mb-2">Email Us</h3>
                  <p class="text-on-surface-variant">jagannathtravelsbbsr@gmail.com</p>
                </div>
              </div>
            </div>

            <!-- Social Links -->
            <div class="pt-4" style="border-top:1px solid rgba(225,191,181,.3)">
              <h3 class="headline-md mb-3">Connect With Us</h3>
              <div class="d-flex gap-3">
                <a href="#" class="social-icon" style="width:48px;height:48px"><span class="material-symbols-outlined">public</span></a>
                <a href="#" class="social-icon" style="width:48px;height:48px"><span class="material-symbols-outlined">share</span></a>
                <a href="#" class="social-icon" style="width:48px;height:48px"><span class="material-symbols-outlined">camera</span></a>
              </div>
            </div>

            <!-- Decorative image -->
            <div class="d-none d-lg-block mt-5" style="border-radius:var(--radius-xl);overflow:hidden;position:relative;aspect-ratio:4/3">
              <img src="https://lh3.googleusercontent.com/aida-public/AB6AXuDGh8j-31Vc0Pzc8qRP7F26LP4PApv2i4dvtULwvtorXy8uKMkLD99dq0iPSeO9XJQeyCulHc-YlmuTPa6_dJ7tlx92LGxdwy1qJstrn7g5b4onoxOPi3h_5WXQGjJdCsOL0XbAukoXU-TjGUHBdbeFVxK5UoD5u_AihFP3mPZDITRy7g7606HS4SmNCAwI67u1PYhOa10UVz9Lvteqe3wHlRnh052qB7h-x6SQJ-9Le-52D2kwSo_xWnqqXwgd6KUlIlugQ0J__M8" alt="Mukteshwar Temple carvings" style="width:100%;height:100%;object-fit:cover">
              <div style="position:absolute;inset:0;background:linear-gradient(to top,rgba(0,0,0,.4),transparent)"></div>
              <p style="position:absolute;bottom:1rem;left:1rem;color:white;font-size:.85rem;font-style:italic;opacity:.8" class="mb-0">Mukteshwar Temple, Bhubaneswar</p>
            </div>
          </div>

          <!-- Right: Contact Form -->
          <div class="col-lg-7 fade-up">
            <div class="p-4 p-md-5 rounded-4 contact-form" style="background:var(--surface-container-lowest);border:1px solid rgba(225,191,181,.1);box-shadow:0 1px 3px rgba(0,0,0,.03)">
              <h2 class="section-title mb-4">Send a Message</h2>
              @if(session('success'))
                  <div class="alert alert-success mt-2 mb-4">
                      {{ session('success') }}
                  </div>
              @endif
              <form id="contact-form" action="{{ route('contact.submit') }}" method="POST" class="row g-4">
                @csrf
                <div class="col-md-6">
                  <label class="form-label ms-2">Full Name <span class="text-danger">*</span></label>
                  <input type="text" name="name" class="form-control" placeholder="Jayanta Mohanty" required value="{{ old('name') }}">
                  @error('name') <small class="text-danger">{{ $message }}</small> @enderror
                </div>
                <div class="col-md-6">
                  <label class="form-label ms-2">Email Address <span class="text-danger">*</span></label>
                  <input type="email" name="email" class="form-control" placeholder="jayanta@example.com" required value="{{ old('email') }}">
                  @error('email') <small class="text-danger">{{ $message }}</small> @enderror
                </div>
                <div class="col-md-6">
                  <label class="form-label ms-2">Phone Number</label>
                  <input type="tel" name="phone" class="form-control" placeholder="+91 00000 00000" value="{{ old('phone') }}">
                </div>
                <div class="col-md-6">
                  <label class="form-label ms-2">Service Interest</label>
                  <input type="text" name="service_interest" class="form-control" placeholder="e.g. Temple Tours, Beach Stays..." value="{{ old('service_interest') }}">
                </div>
                <div class="col-12">
                  <label class="form-label ms-2">Message <span class="text-danger">*</span></label>
                  <textarea name="message" class="form-control" rows="5" placeholder="Tell us about your dream Odisha experience..." required>{{ old('message') }}</textarea>
                  @error('message') <small class="text-danger">{{ $message }}</small> @enderror
                </div>
                <div class="col-12 pt-2">
                  <button type="submit" class="btn w-100 py-3 fw-bold text-white d-flex align-items-center justify-content-center gap-2" style="background:var(--primary);border-radius:var(--radius-full);box-shadow:0 8px 20px rgba(155,47,0,.2)">
                    <span>Send Inquiry</span>
                    <span class="material-symbols-outlined">send</span>
                  </button>
                </div>
              </form>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- MAP SECTION -->
    <section class="map-section" style="padding: 0; position: relative; height: 450px; overflow: hidden;">
      <iframe src="https://www.google.com/maps/embed?pb=!1m14!1m8!1m3!1d59891.09916908393!2d85.841291!3d20.2508!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3a190a0d2b78fd17%3A0x1372b35cbb9d56a3!2sJagannath%20Tours%20%26Travels-%20Best%20Travel%20agency%20in%20Bhubaneswar%20-%20Taxi%20service%20in%20Odisha!5e0!3m2!1sen!2sin!4v1775625575850!5m2!1sen!2sin" width="100%" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
    </section>
@endsection
