@extends('frontend.layout.frontendlayout')

@section('meta')
    <title>Book Your Journey | White Odisha Travels</title>
@endsection

@section('content')
<section class="section-padding" style="background: var(--surface); min-height: 100vh;">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-10">
                
                @if(session('success'))
                    <div class="alert alert-success border-0 rounded-4 p-4 mb-5 shadow-sm d-flex align-items-center gap-3 fade-up">
                        <span class="material-symbols-outlined fs-1">check_circle</span>
                        <div>
                            <h5 class="alert-heading mb-1 fw-bold">Success!</h5>
                            <p class="mb-0">{{ session('success') }}</p>
                        </div>
                    </div>
                @endif

                <div class="mb-5 fade-up">
                    <h1 class="display-md text-primary mb-3" style="font-family: var(--font-headline);">Book Your <span class="text-secondary" style="font-style: italic;">Odisha</span> Experience</h1>
                    <p class="section-subtitle">Fill in your details below. Our travel experts will contact you within 24 hours to confirm your personalized itinerary.</p>
                </div>

                <div class="row g-5">
                    <!-- Booking Form -->
                    <div class="col-lg-7 fade-up">
                        <div class="card border-0 rounded-4 shadow-sm p-4 p-md-5" style="background: var(--surface-container-lowest);">
                            <form action="{{ route('booking.submit') }}" method="POST">
                                @csrf
                                
                                <div class="row g-4">
                                    <div class="col-12">
                                        <h5 class="fw-bold mb-3 d-flex align-items-center gap-2">
                                            <span class="material-symbols-outlined text-primary">person</span> Personal Information
                                        </h5>
                                    </div>
                                    
                                    <div class="col-md-12">
                                        <label class="form-label fw-medium">Full Name *</label>
                                        <input type="text" name="customer_name" class="form-control @error('customer_name') is-invalid @enderror" value="{{ old('customer_name') }}" placeholder="Enter your full name" required>
                                        @error('customer_name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                    </div>

                                    <div class="col-md-6">
                                        <label class="form-label fw-medium">Phone Number *</label>
                                        <input type="text" name="phone" class="form-control @error('phone') is-invalid @enderror" value="{{ old('phone') }}" placeholder="Mobile number" required>
                                        @error('phone') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                    </div>

                                    <div class="col-md-6">
                                        <label class="form-label fw-medium">Email Address</label>
                                        <input type="email" name="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email') }}" placeholder="yourname@example.com">
                                        @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                    </div>

                                    <div class="col-12">
                                        <label class="form-label fw-medium">Address</label>
                                        <textarea name="address" class="form-control @error('address') is-invalid @enderror" rows="2" placeholder="Your current city/address">{{ old('address') }}</textarea>
                                        @error('address') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                    </div>

                                    <div class="col-12 mt-5">
                                        <h5 class="fw-bold mb-3 d-flex align-items-center gap-2">
                                            <span class="material-symbols-outlined text-secondary">explore</span> Tour Details
                                        </h5>
                                    </div>

                                    <div class="col-12">
                                        <label class="form-label fw-medium">Select Service / Package *</label>
                                        <select name="service_id" class="form-select @error('service_id') is-invalid @enderror" required>
                                            <option value="">-- Choose a Service --</option>
                                            @foreach($services as $service)
                                                <option value="{{ $service->id }}" {{ (isset($selectedService) && $selectedService->id == $service->id) || old('service_id') == $service->id ? 'selected' : '' }}>
                                                    {{ $service->name }} @if($service->price_details) ({{ $service->price_details }}) @endif
                                                </option>
                                            @endforeach
                                        </select>
                                        @error('service_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                    </div>

                                    <div class="col-md-6">
                                        <label class="form-label fw-medium">Preferred Date *</label>
                                        <input type="date" name="booking_date" class="form-control @error('booking_date') is-invalid @enderror" value="{{ old('booking_date', date('Y-m-d')) }}" required>
                                        @error('booking_date') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                    </div>

                                    <div class="col-md-6">
                                        <label class="form-label fw-medium">Preferred Time</label>
                                        <input type="time" name="booking_time" class="form-control @error('booking_time') is-invalid @enderror" value="{{ old('booking_time') }}">
                                        @error('booking_time') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                    </div>

                                    <div class="col-12">
                                        <label class="form-label fw-medium">Special Requests / Notes</label>
                                        <textarea name="notes" class="form-control @error('notes') is-invalid @enderror" rows="4" placeholder="Any specific requirements or questions?">{{ old('notes') }}</textarea>
                                        @error('notes') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                    </div>

                                    <div class="col-12 pt-3">
                                        <button type="submit" class="btn btn-primary-curator w-100 py-3 shadow-sm d-flex justify-content-center align-items-center gap-2" style="font-size: 1.1rem; font-weight: 600;">
                                            Confirm Booking Request <span class="material-symbols-outlined fs-4">send</span>
                                        </button>
                                        <p class="text-center text-muted small mt-3">By clicking above, you agree to our terms of service and privacy policy.</p>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>

                    <!-- Sidebar Info -->
                    <div class="col-lg-5 fade-up" style="animation-delay: 0.2s;">
                        <div class="sticky-top" style="top: 100px;">
                            <div class="card border-0 rounded-4 p-4 mb-4" style="background: linear-gradient(135deg, var(--primary), var(--primary-container)); color: white;">
                                <h4 class="fw-bold mb-4">Why Book With Us?</h4>
                                <ul class="list-unstyled mb-0">
                                    <li class="mb-4 d-flex gap-3">
                                        <span class="material-symbols-outlined opacity-75">verified_user</span>
                                        <div>
                                            <p class="fw-bold mb-1">Local Expertise</p>
                                            <p class="mb-0 small opacity-75">Certified guides with deep knowledge of Odisha's heritage and culture.</p>
                                        </div>
                                    </li>
                                    <li class="mb-4 d-flex gap-3">
                                        <span class="material-symbols-outlined opacity-75">thumb_up</span>
                                        <div>
                                            <p class="fw-bold mb-1">Flexible Itineraries</p>
                                            <p class="mb-0 small opacity-75">Customize every aspect of your tour to suit your schedule and interests.</p>
                                        </div>
                                    </li>
                                    <li class="mb-0 d-flex gap-3">
                                        <span class="material-symbols-outlined opacity-75">support_agent</span>
                                        <div>
                                            <p class="fw-bold mb-1">24/7 Support</p>
                                            <p class="mb-0 small opacity-75">Our dedicated support team is always available during your journey.</p>
                                        </div>
                                    </li>
                                </ul>
                            </div>

                            <div class="card border-0 rounded-4 p-4" style="background: var(--surface-container-low);">
                                <h5 class="fw-bold mb-3 d-flex align-items-center gap-2">
                                    <span class="material-symbols-outlined text-secondary">help</span> Need Instant Help?
                                </h5>
                                <p class="text-on-surface-variant mb-3" style="font-size: 0.9rem;">Chat via WhatsApp for a faster response.</p>
                                <a href="https://wa.me/919583244445" target="_blank"
                                   style="display:inline-flex; align-items:center; gap:8px; background:#25D366; color:#fff; text-decoration:none; font-weight:600; font-size:0.875rem; padding:9px 18px; border-radius:8px; width:100%; justify-content:center;">
                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" width="16" height="16"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/></svg>
                                    WhatsApp Chat
                                </a>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
</section>
@endsection
