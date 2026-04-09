@extends('admin.layout.adminlayout')

@section('header_title', 'Edit Car')

@section('styles')
<!-- Summernote CSS -->
<link href="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-lite.min.css" rel="stylesheet">
@endsection

@section('content')
<div class="row align-items-center mb-4">
    <div class="col">
        <a href="{{ route('admin.cars.index') }}" class="btn btn-light border shadow-sm d-inline-flex align-items-center gap-2">
            <span class="material-symbols-outlined pb-1" style="font-size: 1.2rem;">arrow_back</span> Back to Cars
        </a>
    </div>
</div>

<div class="card border-0 shadow-sm rounded-4">
    <div class="card-body p-4 p-lg-5">
        
        @if ($errors->any())
            <div class="alert alert-danger mb-4">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('admin.cars.update', $car->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            
            <div class="row g-4">
                <div class="col-md-8">
                    <div class="mb-4">
                        <label class="form-label fw-bold">Car Name *</label>
                        <input type="text" name="car_name" class="form-control" value="{{ old('car_name', $car->car_name) }}" required>
                    </div>

                    <div class="row">
                        <div class="col-md-4 mb-4">
                            <label class="form-label fw-bold">Brand</label>
                            <input type="text" name="brand" class="form-control" value="{{ old('brand', $car->brand) }}">
                        </div>
                        <div class="col-md-4 mb-4">
                            <label class="form-label fw-bold">Model</label>
                            <input type="text" name="model" class="form-control" value="{{ old('model', $car->model) }}">
                        </div>
                        <div class="col-md-4 mb-4">
                            <label class="form-label fw-bold">Year</label>
                            <input type="number" name="year" class="form-control" value="{{ old('year', $car->year) }}">
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-4 mb-4">
                            <label class="form-label fw-bold">Fuel Type</label>
                            <select name="fuel_type" class="form-select">
                                <option value="">Select...</option>
                                <option value="Petrol" {{ old('fuel_type', $car->fuel_type) == 'Petrol' ? 'selected' : '' }}>Petrol</option>
                                <option value="Diesel" {{ old('fuel_type', $car->fuel_type) == 'Diesel' ? 'selected' : '' }}>Diesel</option>
                                <option value="Electric" {{ old('fuel_type', $car->fuel_type) == 'Electric' ? 'selected' : '' }}>Electric</option>
                            </select>
                        </div>
                        <div class="col-md-4 mb-4">
                            <label class="form-label fw-bold">Transmission</label>
                            <select name="transmission" class="form-select">
                                <option value="">Select...</option>
                                <option value="Manual" {{ old('transmission', $car->transmission) == 'Manual' ? 'selected' : '' }}>Manual</option>
                                <option value="Automatic" {{ old('transmission', $car->transmission) == 'Automatic' ? 'selected' : '' }}>Automatic</option>
                            </select>
                        </div>
                        <div class="col-md-4 mb-4">
                            <label class="form-label fw-bold">Seating Capacity</label>
                            <input type="number" name="seating_capacity" class="form-control" value="{{ old('seating_capacity', $car->seating_capacity) }}">
                        </div>
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-bold">Full Description</label>
                        <textarea name="description" id="summernote" class="form-control">{{ old('description', $car->description) }}</textarea>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="card bg-light border-0 rounded-3 mb-4">
                        <div class="card-body">
                            <label class="form-label fw-bold">Main Image</label>
                            @if($car->image)
                                <div class="mb-2">
                                    <img src="{{ asset('storage/' . $car->image) }}" alt="{{ $car->car_name }}" class="img-fluid rounded shadow-sm">
                                </div>
                            @endif
                            <input type="file" name="image" class="form-control mb-3" accept="image/*">
                            <small class="text-muted d-block mb-3">Leave empty to keep existing image</small>

                            <label class="form-label fw-bold">Gallery Images (Optional)</label>
                            <input type="file" name="gallery_images[]" class="form-control mb-3" accept="image/*" multiple>
                            <small class="text-muted d-block mb-3">Uploading new gallery images will replace the old ones</small>
                            
                            <label class="form-label fw-bold">Price Per Day (₹) *</label>
                            <input type="number" step="0.01" name="price_per_day" class="form-control mb-3" value="{{ old('price_per_day', $car->price_per_day) }}" required>
                            
                            <label class="form-label fw-bold">Location (Optional)</label>
                            <input type="text" name="location" class="form-control mb-3" value="{{ old('location', $car->location) }}">
                            
                            <label class="form-label fw-bold">Availability Status *</label>
                            <select name="availability_status" class="form-select mb-3" required>
                                <option value="Available" {{ old('availability_status', $car->availability_status) == 'Available' ? 'selected' : '' }}>Available</option>
                                <option value="Not Available" {{ old('availability_status', $car->availability_status) == 'Not Available' ? 'selected' : '' }}>Not Available</option>
                            </select>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-primary w-100 py-3 shadow-sm fw-bold">Update Car</button>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection

@section('scripts')
<!-- Summernote JS -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-lite.min.js"></script>
<script>
    $(document).ready(function() {
        $('#summernote').summernote({
            placeholder: 'Type car details here...',
            tabsize: 2,
            height: 250,
            toolbar: [
                ['style', ['style']],
                ['font', ['bold', 'underline', 'clear']],
                ['color', ['color']],
                ['para', ['ul', 'ol', 'paragraph']],
                ['table', ['table']],
                ['view', ['fullscreen', 'help']]
            ]
        });
    });
</script>
@endsection
