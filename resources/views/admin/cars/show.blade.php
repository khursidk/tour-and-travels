@extends('admin.layout.adminlayout')

@section('header_title', 'Car Details')

@section('content')
<div class="row align-items-center mb-4">
    <div class="col">
        <h1 class="h3 mb-0 text-gray-800 fw-bold">Vehicle Details</h1>
        <p class="text-muted small mb-0">Full specifications and status for {{ $car->car_name }}</p>
    </div>
    <div class="col-auto d-flex gap-2">
        <a href="{{ route('admin.cars.index') }}" class="btn btn-light border shadow-sm d-inline-flex align-items-center gap-2">
            <span class="material-symbols-outlined pb-1" style="font-size: 1.2rem;">arrow_back</span> Back to List
        </a>
        <a href="{{ route('admin.cars.edit', $car->id) }}" class="btn btn-primary shadow-sm d-inline-flex align-items-center gap-2">
            <span class="material-symbols-outlined pb-1" style="font-size: 1.2rem;">edit</span> Edit Vehicle
        </a>
    </div>
</div>

<div class="row g-4">
    <!-- Left Column: Media & Highlights -->
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm rounded-4 overflow-hidden mb-4">
            <div class="position-relative">
                @if($car->image)
                    <img src="{{ asset('storage/' . $car->image) }}" alt="{{ $car->car_name }}" class="img-fluid w-100" style="height: 400px; object-fit: cover;">
                @else
                    <div class="bg-light d-flex align-items-center justify-content-center text-muted" style="height: 400px;">
                        <span class="material-symbols-outlined" style="font-size: 5rem;">directions_car</span>
                    </div>
                @endif
                <div class="position-absolute bottom-0 start-0 w-100 p-4" style="background: linear-gradient(transparent, rgba(0,0,0,0.7));">
                    <h2 class="text-white fw-bold mb-1">{{ $car->car_name }}</h2>
                    <div class="d-flex gap-3 text-white-50">
                        <span>{{ $car->brand }} {{ $car->model }}</span>
                        <span>•</span>
                        <span>{{ $car->year }}</span>
                    </div>
                </div>
            </div>
        </div>

        <div class="card border-0 shadow-sm rounded-4 mb-4">
            <div class="card-body p-4">
                <h5 class="fw-bold mb-4">Vehicle Description</h5>
                <div class="text-muted lh-lg">
                    {!! $car->description ?: 'No description provided.' !!}
                </div>
            </div>
        </div>

        @if($car->gallery_images && count($car->gallery_images) > 0)
        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-body p-4">
                <h5 class="fw-bold mb-4">Gallery Images</h5>
                <div class="row g-3">
                    @foreach($car->gallery_images as $image)
                    <div class="col-md-4">
                        <img src="{{ asset('storage/' . $image) }}" class="img-fluid rounded-3 shadow-sm border" alt="Gallery" style="height: 150px; width: 100%; object-fit: cover;">
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
        @endif
    </div>

    <!-- Right Column: Stats & Status -->
    <div class="col-lg-4">
        <div class="card border-0 shadow-sm rounded-4 mb-4">
            <div class="card-body p-4">
                <div class="text-center mb-4">
                    <div class="display-6 fw-bold text-primary mb-0">₹{{ number_format($car->price_per_day, 0) }}</div>
                    <p class="text-muted small">Daily Rental Rate</p>
                    
                    @if($car->availability_status === 'Available')
                        <div class="badge bg-success bg-opacity-10 text-success border border-success-subtle px-4 py-2 rounded-pill fw-bold">
                            AVAILABLE
                        </div>
                    @else
                        <div class="badge bg-danger bg-opacity-10 text-danger border border-danger-subtle px-4 py-2 rounded-pill fw-bold">
                            NOT AVAILABLE
                        </div>
                    @endif
                </div>

                <hr class="my-4 opacity-10">

                <div class="space-y-4">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <div class="d-flex align-items-center gap-2">
                            <span class="material-symbols-outlined text-muted">settings_suggest</span>
                            <span class="text-muted small">Transmission</span>
                        </div>
                        <span class="fw-bold">{{ $car->transmission ?: 'N/A' }}</span>
                    </div>
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <div class="d-flex align-items-center gap-2">
                            <span class="material-symbols-outlined text-muted">local_gas_station</span>
                            <span class="text-muted small">Fuel Type</span>
                        </div>
                        <span class="fw-bold">{{ $car->fuel_type ?: 'N/A' }}</span>
                    </div>
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <div class="d-flex align-items-center gap-2">
                            <span class="material-symbols-outlined text-muted">airline_seat_recline_normal</span>
                            <span class="text-muted small">Seating</span>
                        </div>
                        <span class="fw-bold">{{ $car->seating_capacity ?: 'N/A' }} Seats</span>
                    </div>
                    <div class="d-flex align-items-center justify-content-between">
                        <div class="d-flex align-items-center gap-2">
                            <span class="material-symbols-outlined text-muted">location_on</span>
                            <span class="text-muted small">Location</span>
                        </div>
                        <span class="fw-bold">{{ $car->location ?: 'N/A' }}</span>
                    </div>
                </div>
            </div>
        </div>

        <div class="card border-0 shadow-sm rounded-4 bg-light">
            <div class="card-body p-4">
                <h6 class="fw-bold mb-3">System Info</h6>
                <div class="text-muted small">
                    <div class="mb-2 d-flex justify-content-between">
                        <span>Database ID:</span>
                        <span class="fw-bold">#{{ $car->id }}</span>
                    </div>
                    <div class="mb-2 d-flex justify-content-between">
                        <span>Added On:</span>
                        <span class="fw-bold">{{ $car->created_at ? $car->created_at->format('M d, Y') : 'N/A' }}</span>
                    </div>
                    <div class="d-flex justify-content-between">
                        <span>Last Updated:</span>
                        <span>{{ $car->updated_at ? $car->updated_at->diffForHumans() : 'N/A' }}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
