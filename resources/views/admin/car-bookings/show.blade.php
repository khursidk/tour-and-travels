@extends('admin.layout.adminlayout')

@section('header_title', 'Car Booking Details')

@section('content')
    <div class="row align-items-center mb-4">
        <div class="col">
            <a href="{{ route('admin.car-bookings.index') }}"
                class="btn btn-light border shadow-sm d-inline-flex align-items-center gap-2">
                <span class="material-symbols-outlined pb-1" style="font-size: 1.2rem;">arrow_back</span> Back to Bookings
            </a>
        </div>
    </div>

    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm" role="alert">
            <strong>Success!</strong> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="row g-4">
        <div class="col-md-7 border-0 card shadow-sm rounded-4  p-4 p-lg-5">
            <div class="mb-4 d-flex justify-content-between align-items-center">
                <h4 class="fw-bold mb-0">Booking Information</h4>
                <span class="badge bg-secondary text-white rounded-pill px-3 py-2">ID:
                    #CB{{ str_pad($booking->id, 4, '0', STR_PAD_LEFT) }}</span>
            </div>

            <table class="table table-borderless">
                <tbody>
                    <tr>
                        <td class="text-muted" style="width: 150px;">Customer Name</td>
                        <td class="fw-bold">{{ $booking->customer_name }}</td>
                    </tr>
                    <tr>
                        <td class="text-muted">Email</td>
                        <td>{{ $booking->customer_email }}</td>
                    </tr>
                    <tr>
                        <td class="text-muted">Phone</td>
                        <td>{{ $booking->customer_phone }}</td>
                    </tr>
                    <tr>
                        <td class="text-muted">Special Request</td>
                        <td>{{ $booking->special_request ?: 'N/A' }}</td>
                    </tr>
                </tbody>
            </table>

            <hr class="my-4 text-muted">

            <h5 class="fw-bold mb-3">Rental Details</h5>
            <table class="table table-borderless">
                <tbody>
                    <tr>
                        <td class="text-muted" style="width: 150px;">Pickup Date & Location</td>
                        <td class="fw-bold">{{ \Carbon\Carbon::parse($booking->pickup_date)->format('d M, Y') }}<br>
                            <small class="text-muted fw-normal">{{ $booking->pickup_location ?: 'N/A' }}</small>
                        </td>
                    </tr>
                    <tr>
                        <td class="text-muted">Dropoff Date & Location</td>
                        <td class="fw-bold">{{ \Carbon\Carbon::parse($booking->dropoff_date)->format('d M, Y') }}<br>
                            <small class="text-muted fw-normal">{{ $booking->dropoff_location ?: 'N/A' }}</small>
                        </td>
                    </tr>
                    <tr>
                        <td class="text-muted">Days Config</td>
                        <td><span class="fw-bold">{{ $booking->total_days }}</span> Days @
                            ₹{{ number_format($booking->price_per_day, 2) }} / day</td>
                    </tr>
                    <tr>
                        <td class="text-muted fs-5 align-middle">Total Amount</td>
                        <td class="fw-bold fs-4 text-primary">₹{{ number_format($booking->total_amount, 2) }}</td>
                    </tr>
                </tbody>
            </table>
        </div>

        <div class="col-md-5">
            <div class="card border-0 shadow-sm rounded-4 mb-4">
                <div class="card-body p-4">
                    <h5 class="fw-bold mb-3">Update Status</h5>
                    <form action="{{ route('admin.car-bookings.update_status', ['car_booking' => $booking->id]) }}"
                        method="POST"> @csrf
                        @method('PUT')

                        <div class="mb-3">
                            <label class="form-label fw-bold">Booking Status</label>
                            <select name="booking_status" class="form-select">
                                <option value="Pending" {{ $booking->booking_status == 'Pending' ? 'selected' : '' }}>Pending
                                </option>
                                <option value="Confirmed" {{ $booking->booking_status == 'Confirmed' ? 'selected' : '' }}>
                                    Confirmed</option>
                                <option value="Completed" {{ $booking->booking_status == 'Completed' ? 'selected' : '' }}>
                                    Completed</option>
                                <option value="Cancelled" {{ $booking->booking_status == 'Cancelled' ? 'selected' : '' }}>
                                    Cancelled</option>
                            </select>
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-bold">Payment Status</label>
                            <select name="payment_status" class="form-select">
                                <option value="Pending" {{ $booking->payment_status == 'Pending' ? 'selected' : '' }}>Pending
                                </option>
                                <option value="Paid" {{ $booking->payment_status == 'Paid' ? 'selected' : '' }}>Paid</option>
                            </select>
                        </div>

                        <button type="submit" class="btn btn-primary w-100 py-2 fw-bold">Update Tracking</button>
                    </form>
                </div>
            </div>

            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body p-4">
                    <h5 class="fw-bold mb-3">Car Details</h5>
                    @if($booking->car)
                        @if($booking->car->image)
                            <img src="{{ asset('storage/' . $booking->car->image) }}" class="img-fluid rounded mb-3"
                                alt="Car Image">
                        @endif
                        <div class="fw-bold fs-5 mb-1">{{ $booking->car->car_name }}</div>
                        <div class="text-muted mb-2">{{ $booking->car->brand }} {{ $booking->car->model }}</div>
                        <a href="{{ route('admin.cars.edit', $booking->car->id) }}"
                            class="btn btn-sm btn-outline-primary d-inline-flex align-items-center gap-1">
                            <span class="material-symbols-outlined" style="font-size: 1rem;">open_in_new</span> View Car
                        </a>
                    @else
                        <div class="alert alert-warning mb-0 border-0">
                            The car associated with this booking has been deleted from the system.
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
@endsection