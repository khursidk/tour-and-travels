@extends('admin.layout.adminlayout')

@section('header_title', 'Car Bookings Management')

@section('content')
<div class="row align-items-center mb-4">
    <div class="col">
        <h1 class="h3 mb-0 text-gray-800 fw-bold">Manage Car Bookings</h1>
    </div>
</div>

@if (session('success'))
<div class="alert alert-success alert-dismissible fade show border-0 shadow-sm" role="alert">
    <strong>Success!</strong> {{ session('success') }}
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
</div>
@endif

<div class="card border-0 shadow-sm rounded-4">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="ps-4">Booking ID</th>
                        <th>Customer</th>
                        <th>Car</th>
                        <th>Dates</th>
                        <th>Total Amount</th>
                        <th>Status</th>
                        <th class="text-end pe-4">Actions</th>
                    </tr>
                </thead>
                <tbody class="border-top-0">
                    @forelse($bookings as $booking)
                    <tr>
                        <td class="ps-4 fw-bold text-muted">#CB{{ str_pad($booking->id, 4, '0', STR_PAD_LEFT) }}</td>
                        <td>
                            <div class="fw-bold">{{ $booking->customer_name }}</div>
                            <small class="text-muted">{{ $booking->customer_phone }}</small>
                        </td>
                        <td>
                            @if($booking->car)
                                {{ $booking->car->car_name }}
                            @else
                                <span class="text-danger">Car Deleted</span>
                            @endif
                        </td>
                        <td>
                            {{ \Carbon\Carbon::parse($booking->pickup_date)->format('M d, Y') }}  - 
                            <br>
                            {{ \Carbon\Carbon::parse($booking->dropoff_date)->format('M d, Y') }}
                        </td>
                        <td class="fw-bold">₹{{ number_format($booking->total_amount, 2) }}</td>
                        <td>
                            @if($booking->booking_status === 'Pending')
                                <span class="badge bg-warning bg-opacity-10 text-warning rounded-pill px-3">Pending</span>
                            @elseif($booking->booking_status === 'Confirmed')
                                <span class="badge bg-primary bg-opacity-10 text-primary rounded-pill px-3">Confirmed</span>
                            @elseif($booking->booking_status === 'Completed')
                                <span class="badge bg-success bg-opacity-10 text-success rounded-pill px-3">Completed</span>
                            @else
                                <span class="badge bg-danger bg-opacity-10 text-danger rounded-pill px-3">Cancelled</span>
                            @endif
                            
                            @if($booking->payment_status === 'Paid')
                                <span class="badge bg-success bg-opacity-10 text-success rounded-pill px-2 ms-1">Paid</span>
                            @endif
                        </td>
                        <td class="text-end pe-4">
                            <a href="{{ route('admin.car-bookings.show', $booking->id) }}" class="btn btn-sm btn-light border" title="View details">
                                <span class="material-symbols-outlined pb-1" style="font-size: 1.1rem; color: #1a73e8;">visibility</span>
                            </a>
                            <form action="{{ route('admin.car-bookings.destroy', $booking->id) }}" method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-light border text-danger" title="Delete" onclick="return confirm('Are you sure you want to delete this booking?');">
                                    <span class="material-symbols-outlined pb-1" style="font-size: 1.1rem;">delete</span>
                                </button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center py-5 text-muted">
                            <span class="material-symbols-outlined d-block mb-2" style="font-size: 3rem; color: #ddd;">event_busy</span>
                            No car bookings found.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
