@extends('admin.layout.adminlayout')

@section('header_title', 'Add New Service')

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

        <form action="{{ route('admin.services.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            
            <div class="row g-4">
                <div class="col-md-8">
                    <div class="mb-4">
                        <label class="form-label fw-bold">Service Name</label>
                        <input type="text" name="name" class="form-control" value="{{ old('name') }}" placeholder="e.g. Heritage Temple Tour" required>
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-bold">Short Description</label>
                        <textarea name="short_description" class="form-control" rows="3" placeholder="A brief summary for the services grid..." required>{{ old('short_description') }}</textarea>
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-bold">Full Description (Itinerary)</label>
                        <textarea name="full_description" id="summernote" class="form-control" required>{{ old('full_description') }}</textarea>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="card bg-light border-0 rounded-3 mb-4">
                        <div class="card-body">
                            <label class="form-label fw-bold">Service Image</label>
                            <input type="file" name="image" class="form-control mb-3" accept="image/*" id="imageInput">
                            
                            <label class="form-label fw-bold">Price / Package Details</label>
                            <input type="text" name="price_details" class="form-control mb-3" value="{{ old('price_details') }}" placeholder="e.g. ₹5,000 / Person">
                            
                            <label class="form-label fw-bold">Duration</label>
                            <input type="text" name="duration" class="form-control mb-3" value="{{ old('duration') }}" placeholder="e.g. 3 Days / 2 Nights">
                            
                            <div class="form-check form-switch mt-4">
                                <input class="form-check-input" type="checkbox" role="switch" id="statusSwitch" name="is_active" checked value="1">
                                <label class="form-check-label fw-bold" for="statusSwitch">Service Active</label>
                            </div>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-primary w-100 py-3 shadow-sm fw-bold">Publish Service</button>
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
