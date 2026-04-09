@extends('admin.layout.adminlayout')

@section('content')
<div class="container-fluid py-4">
    <div class="row align-items-center mb-4">
        <div class="col-md-6">
            <h1 class="h3 mb-0" style="color: var(--primary); font-family: var(--font-headline);">Service Bookings</h1>
            <p class="text-muted small mb-0">Manage customer tour requests and their statuses.</p>
        </div>
        <div class="col-md-6 text-md-end">
            <div class="btn-group shadow-sm">
                <a href="{{ route('admin.bookings.index') }}" class="btn btn-outline-primary {{ !request('status') || request('status') == 'all' ? 'active' : '' }}">All</a>
                <a href="{{ route('admin.bookings.index', ['status' => 'pending']) }}" class="btn btn-outline-primary {{ request('status') == 'pending' ? 'active' : '' }}">Pending</a>
                <a href="{{ route('admin.bookings.index', ['status' => 'confirmed']) }}" class="btn btn-outline-primary {{ request('status') == 'confirmed' ? 'active' : '' }}">Confirmed</a>
                <a href="{{ route('admin.bookings.index', ['status' => 'completed']) }}" class="btn btn-outline-primary {{ request('status') == 'completed' ? 'active' : '' }}">Completed</a>
            </div>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success border-0 shadow-sm mb-4 d-flex align-items-center gap-2">
            <span class="material-symbols-outlined">check_circle</span>
            {{ session('success') }}
        </div>
    @endif

    <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead style="background: var(--surface-container-low);">
                    <tr>
                        <th class="ps-4 py-3">Customer Info</th>
                        <th class="py-3">Service Details</th>
                        <th class="py-3">Booking Date</th>
                        <th class="py-3">Status</th>
                        <th class="py-3 text-end pe-4">Actions</th>
                    </tr>
                </thead>
                <tbody class="border-top-0">
                    @forelse($bookings as $booking)
                    <tr>
                        <td class="ps-4 py-3">
                            <div class="d-flex align-items-center gap-3">
                                <div class="avatar-circle rounded-pill d-flex align-items-center justify-content-center" style="width: 40px; height: 40px; background: rgba(155, 47, 0, 0.1); color: var(--primary); font-weight: bold;">
                                    {{ strtoupper(substr($booking->customer_name, 0, 1)) }}
                                </div>
                                <div>
                                    <div class="fw-bold text-dark">{{ $booking->customer_name }}</div>
                                    <div class="text-muted small">{{ $booking->phone }}</div>
                                </div>
                            </div>
                        </td>
                        <td class="py-3">
                            <div class="fw-medium text-dark">{{ $booking->service->name }}</div>
                            @if($booking->service->price_details)
                                <div class="text-muted small">{{ $booking->service->price_details }}</div>
                            @endif
                        </td>
                        <td class="py-3 text-muted">
                            <div>{{ \Carbon\Carbon::parse($booking->booking_date)->format('M d, Y') }}</div>
                            @if($booking->booking_time)
                                <div class="small">{{ \Carbon\Carbon::parse($booking->booking_time)->format('h:i A') }}</div>
                            @endif
                        </td>
                        <td class="py-3">
                            @php
                                $statusClasses = [
                                    'pending' => 'bg-warning text-dark',
                                    'confirmed' => 'bg-info text-white',
                                    'completed' => 'bg-success text-white',
                                    'cancelled' => 'bg-danger text-white'
                                ];
                                $currentClass = $statusClasses[$booking->status] ?? 'bg-secondary text-white';
                            @endphp
                            <span class="badge rounded-pill {{ $currentClass }} px-3 py-2 text-uppercase" style="font-size: 0.65rem; letter-spacing: 0.5px;">
                                {{ $booking->status }}
                            </span>
                        </td>
                        <td class="py-3 text-end pe-4">
                            <div class="dropdown">
                                <button class="btn btn-sm btn-icon border-0 rounded-pill" data-bs-toggle="dropdown">
                                    <span class="material-symbols-outlined">more_vert</span>
                                </button>
                                <ul class="dropdown-menu dropdown-menu-end border-0 shadow-lg rounded-3">
                                    <li><a class="dropdown-item d-flex align-items-center gap-2" href="{{ route('admin.bookings.show', $booking->id) }}">
                                        <span class="material-symbols-outlined fs-5">visibility</span> View Details</a></li>
                                    <li><hr class="dropdown-divider"></li>
                                    <li>
                                        <form action="{{ route('admin.bookings.destroy', $booking->id) }}" method="POST" onsubmit="return confirm('Safe delete? This action cannot be undone.')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="dropdown-item text-danger d-flex align-items-center gap-2">
                                                <span class="material-symbols-outlined fs-5">delete_forever</span> Delete Record
                                            </button>
                                        </form>
                                    </li>
                                </ul>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="py-5 text-center">
                            <span class="material-symbols-outlined fs-1 text-muted opacity-25 d-block mb-2">event_busy</span>
                            <p class="text-muted mb-0">No booking requests found.</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($bookings->hasPages())
        <div class="card-footer bg-white border-top-0 py-3">
            {{ $bookings->appends(['status' => request('status')])->links() }}
        </div>
        @endif
    </div>
</div>
@endsection
