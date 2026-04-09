@extends('admin.layout.adminlayout')

@section('content')
<div class="container-fluid py-4">
    <nav aria-label="breadcrumb" class="mb-4">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('admin.bookings.index') }}" class="text-decoration-none">Bookings</a></li>
            <li class="breadcrumb-item active">Booking Details</li>
        </ol>
    </nav>

    <div class="row g-4">
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm rounded-4 p-4 p-md-5 mb-4">
                <div class="d-flex justify-content-between align-items-start mb-4 pb-3 border-bottom">
                    <div>
                        <h1 class="h3 mb-2" style="font-family: var(--font-headline); color: var(--primary);">#{{ $booking->id }} - {{ $booking->customer_name }}</h1>
                        <p class="text-muted small mb-0">Requested on {{ $booking->created_at->format('M d, Y at h:i A') }}</p>
                    </div>
                    @php
                        $statusClasses = [
                            'pending' => 'bg-warning text-dark',
                            'confirmed' => 'bg-info text-white',
                            'completed' => 'bg-success text-white',
                            'cancelled' => 'bg-danger text-white'
                        ];
                        $statusClass = $statusClasses[$booking->status] ?? 'bg-secondary text-white';
                    @endphp
                    <span class="badge rounded-pill {{ $statusClass }} px-4 py-2 text-uppercase" style="font-size: 0.75rem; letter-spacing: 1px;">
                        {{ strtoupper($booking->status) }}
                    </span>
                </div>

                <div class="row g-5">
                    <div class="col-md-6">
                        <h5 class="fw-bold mb-3">Customer Information</h5>
                        <ul class="list-unstyled mb-0">
                            <li class="mb-3 d-flex gap-3 align-items-start">
                                <span class="material-symbols-outlined text-primary fs-5">person</span>
                                <div><p class="mb-0 fw-bold">{{ $booking->customer_name }}</p><p class="text-muted small mb-0">Full Name</p></div>
                            </li>
                            <li class="mb-3 d-flex gap-3 align-items-start">
                                <span class="material-symbols-outlined text-primary fs-5">call</span>
                                <div><p class="mb-0 fw-bold">{{ $booking->phone }}</p><p class="text-muted small mb-0">Phone Number</p></div>
                            </li>
                            @if($booking->email)
                            <li class="mb-3 d-flex gap-3 align-items-start">
                                <span class="material-symbols-outlined text-primary fs-5">mail</span>
                                <div><p class="mb-0 fw-bold">{{ $booking->email }}</p><p class="text-muted small mb-0">Email Address</p></div>
                            </li>
                            @endif
                            @if($booking->address)
                            <li class="mb-0 d-flex gap-3 align-items-start">
                                <span class="material-symbols-outlined text-primary fs-5">location_on</span>
                                <div><p class="mb-0 fw-bold">{{ $booking->address }}</p><p class="text-muted small mb-0">Customer Address</p></div>
                            </li>
                            @endif
                        </ul>
                    </div>

                    <div class="col-md-6">
                        <h5 class="fw-bold mb-3">Service & Timing</h5>
                        <ul class="list-unstyled mb-0">
                            <li class="mb-3 d-flex gap-3 align-items-start">
                                <span class="material-symbols-outlined text-secondary fs-5">explore</span>
                                <div><p class="mb-0 fw-bold text-secondary">{{ $booking->service->name }}</p><p class="text-muted small mb-0">Selected Tour</p></div>
                            </li>
                            <li class="mb-3 d-flex gap-3 align-items-start">
                                <span class="material-symbols-outlined text-secondary fs-5">calendar_month</span>
                                <div><p class="mb-0 fw-bold">{{ \Carbon\Carbon::parse($booking->booking_date)->format('l, M d, Y') }}</p><p class="text-muted small mb-0">Preferred Date</p></div>
                            </li>
                            @if($booking->booking_time)
                            <li class="mb-3 d-flex gap-3 align-items-start">
                                <span class="material-symbols-outlined text-secondary fs-5">schedule</span>
                                <div><p class="mb-0 fw-bold">{{ \Carbon\Carbon::parse($booking->booking_time)->format('h:i A') }}</p><p class="text-muted small mb-0">Preferred Time</p></div>
                            </li>
                            @endif
                            @if($booking->service->price_details)
                            <li class="mb-0 d-flex gap-3 align-items-start">
                                <span class="material-symbols-outlined text-secondary fs-5">payments</span>
                                <div><p class="mb-0 fw-bold">{{ $booking->service->price_details }}</p><p class="text-muted small mb-0">Package Price</p></div>
                            </li>
                            @endif
                        </ul>
                    </div>

                    @if($booking->notes)
                    <div class="col-12 mt-4 pt-4 border-top">
                        <h5 class="fw-bold mb-3 d-flex align-items-center gap-2">
                            <span class="material-symbols-outlined text-muted fs-5">notes</span> Customer Notes
                        </h5>
                        <div class="bg-light p-4 rounded-3 text-on-surface-variant italic" style="font-style: italic;">
                            "{{ $booking->notes }}"
                        </div>
                    </div>
                    @endif
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card border-0 shadow-sm rounded-4 p-4 mb-4" style="background: var(--surface-container-low);">
                <h5 class="fw-bold mb-4">Manage Booking</h5>
                <form action="{{ route('admin.bookings.update_status', $booking->id) }}" method="POST">
                    @csrf
                    @method('PUT')
                    
                    <div class="mb-4">
                        <label class="form-label fw-bold text-muted small text-uppercase" style="letter-spacing: 0.5px;">Update Status</label>
                        <select name="status" class="form-select border-0 shadow-sm rounded-3 py-3 px-4">
                            <option value="pending" {{ $booking->status == 'pending' ? 'selected' : '' }}>Pending Request</option>
                            <option value="confirmed" {{ $booking->status == 'confirmed' ? 'selected' : '' }}>Confirmed Booking</option>
                            <option value="completed" {{ $booking->status == 'completed' ? 'selected' : '' }}>Tour Completed</option>
                            <option value="cancelled" {{ $booking->status == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                        </select>
                    </div>

                    <button type="submit" class="btn btn-primary w-100 py-3 rounded-3 shadow-sm d-flex align-items-center justify-content-center gap-2">
                        <span class="material-symbols-outlined fs-5">save</span> Update Status
                    </button>
                </form>
            </div>

            <div class="card border-0 shadow-sm rounded-4 p-4" style="background: rgba(var(--primary-rgb, 155, 47, 0), 0.05); border: 1px dashed var(--primary) !important;">
                <h6 class="fw-bold mb-3">Quick Actions</h6>
                <div class="d-grid gap-2">
                    <a href="tel:{{ $booking->phone }}" class="btn btn-outline-primary d-flex align-items-center justify-content-center gap-2">
                        <span class="material-symbols-outlined fs-5">call</span> Call Customer
                    </a>
                    @if($booking->email)
                    <a href="mailto:{{ $booking->email }}" class="btn btn-outline-secondary d-flex align-items-center justify-content-center gap-2">
                        <span class="material-symbols-outlined fs-5">mail</span> Email Customer
                    </a>
                    @endif
                    <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $booking->phone) }}" target="_blank" class="btn btn-success d-flex align-items-center justify-content-center gap-2 text-white">
                        <img src="https://upload.wikimedia.org/wikipedia/commons/6/6b/WhatsApp.svg" height="18" alt="wa"> WhatsApp Chat
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
