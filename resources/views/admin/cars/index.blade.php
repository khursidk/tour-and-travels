@extends('admin.layout.adminlayout')

@section('header_title', 'Cars Management')

@section('content')
<div class="row align-items-center mb-4">
    <div class="col">
        <h1 class="h3 mb-0 text-gray-800 fw-bold">Manage Cars</h1>
    </div>
    <div class="col-auto">
        <a href="{{ route('admin.cars.create') }}" class="btn btn-primary shadow-sm d-inline-flex align-items-center gap-2">
            <span class="material-symbols-outlined pb-1" style="font-size: 1.2rem;">add</span> Add New Car
        </a>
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
                        <th class="ps-4">Image</th>
                        <th>Car Name</th>
                        <th>Brand / Model</th>
                        <th>Price/Day</th>
                        <th>Availability</th>
                        <th class="text-end pe-4">Actions</th>
                    </tr>
                </thead>
                <tbody class="border-top-0">
                    @forelse($cars as $car)
                    <tr>
                        <td class="ps-4">
                            @if($car->image)
                                <img src="{{ asset('storage/' . $car->image) }}" alt="{{ $car->car_name }}" class="rounded shadow-sm" style="width: 60px; height: 60px; object-fit: cover;">
                            @else
                                <div class="bg-light rounded d-flex align-items-center justify-content-center text-muted" style="width: 60px; height: 60px;">
                                    <span class="material-symbols-outlined">directions_car</span>
                                </div>
                            @endif
                        </td>
                        <td class="fw-bold">{{ $car->car_name }}</td>
                        <td>{{ $car->brand }} {{ $car->model }} ({{ $car->year }})</td>
                        <td>₹{{ number_format($car->price_per_day, 2) }}</td>
                        <td>
                            @if($car->availability_status === 'Available')
                                <span class="badge bg-success bg-opacity-10 text-success rounded-pill px-3">Available</span>
                            @else
                                <span class="badge bg-danger bg-opacity-10 text-danger rounded-pill px-3">Not Available</span>
                            @endif
                        </td>
                        <td class="text-end pe-4">
                            <a href="{{ route('admin.cars.show', $car->id) }}" class="btn btn-sm btn-light border" title="View Details">
                                <span class="material-symbols-outlined pb-1" style="font-size: 1.1rem; color: #1a73e8;">visibility</span>
                            </a>
                            <a href="{{ route('admin.cars.edit', $car->id) }}" class="btn btn-sm btn-light border" title="Edit">
                                <span class="material-symbols-outlined pb-1" style="font-size: 1.1rem; color: #666;">edit</span>
                            </a>
                            <form action="{{ route('admin.cars.destroy', $car->id) }}" method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-light border text-danger" title="Delete" onclick="return confirm('Are you sure you want to delete this car?');">
                                    <span class="material-symbols-outlined pb-1" style="font-size: 1.1rem;">delete</span>
                                </button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center py-5 text-muted">
                            <span class="material-symbols-outlined d-block mb-2" style="font-size: 3rem; color: #ddd;">directions_car</span>
                            No cars found. Click "Add New Car" to create one.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
