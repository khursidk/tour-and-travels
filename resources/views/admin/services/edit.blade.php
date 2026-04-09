@extends('admin.layout.adminlayout')

@section('header_title', 'Edit Service')

@section('styles')
<!-- Summernote CSS -->
<link href="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-lite.min.css" rel="stylesheet">
@endsection

@section('content')
<div class="row align-items-center mb-4">
    <div class="col">
        <a href="{{ route('admin.services.index') }}" class="btn btn-light border shadow-sm d-inline-flex align-items-center gap-2">
            <span class="material-symbols-outlined pb-1" style="font-size: 1.2rem;">arrow_back</span> Back to Services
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

        <form action="{{ route('admin.services.update', $service->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            
            <div class="row g-4">
                <div class="col-md-8">
                    <div class="mb-4">
                        <label class="form-label fw-bold">Service Name</label>
                        <input type="text" name="name" class="form-control" value="{{ old('name', $service->name) }}" required>
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-bold">Short Description</label>
                        <textarea name="short_description" class="form-control" rows="3" required>{{ old('short_description', $service->short_description) }}</textarea>
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-bold">Full Description (Itinerary)</label>
                        <textarea name="full_description" id="summernote" class="form-control" required>{{ old('full_description', $service->full_description) }}</textarea>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="card bg-light border-0 rounded-3 mb-4">
                        <div class="card-body">
                            <label class="form-label fw-bold">Current Image</label>
                            @if($service->image_path)
                                <img src="{{ asset('storage/' . $service->image_path) }}" alt="Service Image" class="img-fluid rounded mb-3" style="max-height: 150px; object-fit: cover; width: 100%;">
                            @else
                                <div class="bg-white rounded mb-3 text-muted d-flex align-items-center justify-content-center" style="height: 100px; border: 1px dashed #ccc;">
                                    No image uploaded
                                </div>
                            @endif

                            <label class="form-label fw-bold">Replace Image (Optional)</label>
                            <input type="file" name="image" class="form-control mb-3" accept="image/*">
                            
                            <label class="form-label fw-bold">Price / Package Details</label>
                            <input type="text" name="price_details" class="form-control mb-3" value="{{ old('price_details', $service->price_details) }}">
                            
                            <label class="form-label fw-bold">Duration</label>
                            <input type="text" name="duration" class="form-control mb-3" value="{{ old('duration', $service->duration) }}" placeholder="e.g. 3 Days / 2 Nights">
                            
                            <div class="form-check form-switch mt-4">
                                <input class="form-check-input" type="checkbox" role="switch" id="statusSwitch" name="is_active" value="1" {{ $service->is_active ? 'checked' : '' }}>
                                <label class="form-check-label fw-bold" for="statusSwitch">Service Active</label>
                            </div>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-primary w-100 py-3 shadow-sm fw-bold">Update Details</button>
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
            placeholder: 'Type your detailed itinerary, locations, and schedules here...',
            tabsize: 2,
            height: 300,
            toolbar: [
                ['style', ['style']],
                ['font', ['bold', 'underline', 'clear']],
                ['color', ['color']],
                ['para', ['ul', 'ol', 'paragraph']],
                ['table', ['table']],
                ['insert', ['link']],
                ['view', ['fullscreen', 'help']]
            ]
        });
    });
</script>
@endsection
