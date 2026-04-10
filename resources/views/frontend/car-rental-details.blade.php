@extends('frontend.layout.frontendlayout')

@section('content')
<!-- HERO -->
<section class="page-hero" style="height:50vh; background-image: url('{{ $car->image ? asset('storage/' . $car->image) : asset('images/default-hero.jpg') }}'); background-position: center; background-size: cover; background-repeat: no-repeat; position: relative;">
  <div style="position:absolute;inset:0;background:linear-gradient(to top, var(--surface) 0%, rgba(0,0,0,0.5) 100%)"></div>
  <div class="container position-relative h-100 d-flex flex-column justify-content-end" style="z-index:10;padding-bottom:3rem">
    <a href="{{ route('frontend.car-rental') }}" class="text-white mb-3 d-inline-flex align-items-center" style="text-decoration:none;"><span class="material-symbols-outlined pe-1">arrow_back</span> Back to Fleet</a>
    <h1 class="display-lg mb-2 fade-up text-white">{{ $car->car_name }}</h1>
    <p class="section-subtitle fade-up text-white opacity-75">{{ $car->brand }} {{ $car->model }}</p>
  </div>
</section>

<section class="section-padding">
  <div class="container">
    <div class="row g-5">
      <div class="col-lg-7">
        
        <!-- Car Stats -->
        <div class="row g-3 mb-5 fade-up">
            <div class="col-6 col-md-3">
                <div class="p-3 bg-light rounded-3 text-center border">
                    <span class="material-symbols-outlined text-primary mb-2">settings_suggest</span>
                    <div class="fw-bold">{{ $car->transmission ?: 'N/A' }}</div>
                    <div class="text-muted small">Transmission</div>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="p-3 bg-light rounded-3 text-center border">
                    <span class="material-symbols-outlined text-primary mb-2">local_gas_station</span>
                    <div class="fw-bold">{{ $car->fuel_type ?: 'N/A' }}</div>
                    <div class="text-muted small">Fuel Type</div>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="p-3 bg-light rounded-3 text-center border">
                    <span class="material-symbols-outlined text-primary mb-2">airline_seat_recline_normal</span>
                    <div class="fw-bold">{{ $car->seating_capacity ?: 'N/A' }} Seats</div>
                    <div class="text-muted small">Capacity</div>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="p-3 bg-light rounded-3 text-center border">
                    <span class="material-symbols-outlined text-primary mb-2">calendar_month</span>
                    <div class="fw-bold">{{ $car->year ?: 'N/A' }}</div>
                    <div class="text-muted small">Year</div>
                </div>
            </div>
        </div>

        <div class="fade-up">
            <h3 class="font-headline fw-bold mb-4">About this vehicle</h3>
            <div class="text-on-surface-variant lh-lg">
                {!! $car->description !!}
            </div>
        </div>

        @if($car->gallery_images && count($car->gallery_images) > 0)
        <div class="mt-5 fade-up">
            <h4 class="font-headline fw-bold mb-4">Gallery</h4>
            <div class="row g-3">
                @foreach($car->gallery_images as $image)
                <div class="col-6 col-md-4">
                    <img src="{{ asset('storage/' . $image) }}" class="img-fluid rounded shadow-sm" alt="Gallery Image" style="height: 150px; width: 100%; object-fit: cover;">
                </div>
                @endforeach
            </div>
        </div>
        @endif

      </div>
      
      <div class="col-lg-5">
        <div class="card border-0 shadow rounded-4 sticky-top fade-up" style="top: 100px;">
          <div class="card-body p-4 p-md-5">
            <div class="text-center mb-4">
                <div class="display-sm fw-bold text-primary mb-1">₹{{ number_format($car->price_per_day, 0) }}</div>
                <div class="text-muted">Per Day</div>
            </div>

            @if(session('success'))
            <div class="alert alert-success mb-4 rounded-3 border-0">
                <span class="material-symbols-outlined align-middle me-2">check_circle</span>
                {{ session('success') }}
            </div>
            @endif

            <hr class="mb-4">

            <h4 class="h5 fw-bold mb-4">Request Booking</h4>
            
            <form action="{{ route('car-rental.book.submit') }}" method="POST" id="bookingForm">
              @csrf
              <input type="hidden" name="car_id" value="{{ $car->id }}">
              <input type="hidden" id="price_per_day" value="{{ $car->price_per_day }}">
              
              <div class="mb-3">
                <label class="form-label fw-bold small text-muted">Full Name</label>
                <input type="text" class="form-control" name="customer_name" required placeholder="John Doe">
              </div>

              <div class="row">
                  <div class="col-md-6 mb-3">
                    <label class="form-label fw-bold small text-muted">Email Address</label>
                    <input type="email" class="form-control" name="customer_email" required placeholder="john@example.com">
                  </div>
                  <div class="col-md-6 mb-3">
                    <label class="form-label fw-bold small text-muted">Phone Number</label>
                    <input type="tel" class="form-control" name="customer_phone" required placeholder="+91 98765 43210">
                  </div>
              </div>

              <div class="row">
                  <div class="col-md-6 mb-3">
                    <label class="form-label fw-bold small text-muted">Pickup Date</label>
                    <input type="date" class="form-control" name="pickup_date" id="pickup_date" required min="{{ date('Y-m-d') }}">
                  </div>
                  <div class="col-md-6 mb-3">
                    <label class="form-label fw-bold small text-muted">Drop-off Date</label>
                    <input type="date" class="form-control" name="dropoff_date" id="dropoff_date" required min="{{ date('Y-m-d') }}">
                  </div>
              </div>

              <div id="bookingSummary" class="p-3 bg-light rounded-3 mb-4 border d-none">
                  <div class="d-flex justify-content-between mb-2">
                      <span class="text-muted">Total Days:</span>
                      <span id="summaryDays" class="fw-bold">0</span>
                  </div>
                  <div class="d-flex justify-content-between mb-2">
                      <span class="text-muted">Price per Day:</span>
                      <span class="fw-bold">₹{{ number_format($car->price_per_day, 0) }}</span>
                  </div>
                  <hr class="my-2">
                  <div class="d-flex justify-content-between">
                      <span class="fw-bold">Total Amount:</span>
                      <span id="summaryTotal" class="fw-bold text-primary fs-5">₹0</span>
                  </div>
              </div>

              <div class="row">
                  <div class="col-md-6 mb-3">
                    <label class="form-label fw-bold small text-muted">Pickup Location</label>
                    <input type="text" class="form-control" name="pickup_location" placeholder="e.g. Bhubaneswar Airport">
                  </div>
                  <div class="col-md-6 mb-3">
                    <label class="form-label fw-bold small text-muted">Drop-off Location</label>
                    <input type="text" class="form-control" name="dropoff_location" placeholder="e.g. Puri Hotel">
                  </div>
              </div>

              <div class="mb-4">
                <label class="form-label fw-bold small text-muted">Special Requests</label>
                <textarea class="form-control" name="special_request" rows="2" placeholder="Any specific requirements..."></textarea>
              </div>

              <button type="submit" class="btn btn-primary w-100 py-3 fw-bold rounded-pill">Submit Booking Request</button>
              
              <div class="text-center mt-3">
                <small class="text-muted"><span class="material-symbols-outlined align-middle" style="font-size: 1rem;">lock</span> Your information is secure. No payment required right now.</small>
              </div>

            </form>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

@endsection

@section('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const pickupDateInput = document.getElementById('pickup_date');
        const dropoffDateInput = document.getElementById('dropoff_date');
        const pricePerDay = parseFloat(document.getElementById('price_per_day').value);
        const bookingSummary = document.getElementById('bookingSummary');
        const summaryDays = document.getElementById('summaryDays');
        const summaryTotal = document.getElementById('summaryTotal');

        function calculateBooking() {
            const pickupValue = pickupDateInput.value;
            const dropoffValue = dropoffDateInput.value;

            if (pickupValue && dropoffValue) {
                const pickupDate = new Date(pickupValue);
                const dropoffDate = new Date(dropoffValue);

                // Set time to midnight for accurate day comparison
                pickupDate.setHours(0, 0, 0, 0);
                dropoffDate.setHours(0, 0, 0, 0);

                if (dropoffDate >= pickupDate) {
                    // Calculate inclusive days: (diff / ms_in_day) + 1
                    const diffTime = Math.abs(dropoffDate - pickupDate);
                    const diffDays = Math.floor(diffTime / (1000 * 60 * 60 * 24)) + 1;
                    
                    const totalAmount = diffDays * pricePerDay;

                    summaryDays.textContent = diffDays + (diffDays === 1 ? ' Day' : ' Days');
                    summaryTotal.textContent = '₹' + totalAmount.toLocaleString('en-IN');
                    
                    bookingSummary.classList.remove('d-none');
                } else {
                    bookingSummary.classList.add('d-none');
                }
            } else {
                bookingSummary.classList.add('d-none');
            }
        }

        pickupDateInput.addEventListener('change', function() {
            if (this.value) {
                dropoffDateInput.min = this.value;
                if(dropoffDateInput.value && dropoffDateInput.value < this.value) {
                    dropoffDateInput.value = this.value;
                }
            }
            calculateBooking();
        });

        dropoffDateInput.addEventListener('change', calculateBooking);
    });
</script>
@endsection
