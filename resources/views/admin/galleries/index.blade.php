@extends('admin.layout.adminlayout')

@section('header_title', 'Manage Gallery')

@section('content')
<div class="row">
    <div class="col-12 mb-4">
        <div class="card border-0 shadow-sm rounded-3">
            <div class="card-header bg-white border-bottom py-3">
                <h5 class="mb-0 fw-bold">Upload Images</h5>
            </div>
            <div class="card-body p-4">
                <form action="{{ route('admin.galleries.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="row align-items-end">
                        <div class="col-md-9">
                            <label class="form-label fw-medium">Select Images (Multiple allowed)</label>
                            <input type="file" name="images[]" class="form-control" accept="image/*" multiple required>
                            <div class="form-text">Accepted formats: JPG, PNG, WEBP (Max 5MB each)</div>
                        </div>
                        <div class="col-md-3 mt-3 mt-md-0 d-grid">
                            <button type="submit" class="btn btn-primary d-flex align-items-center justify-content-center gap-2">
                                <span class="material-symbols-outlined">cloud_upload</span> Upload
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="col-12">
        <div class="card border-0 shadow-sm rounded-3">
            <div class="card-header bg-white border-bottom py-3">
                <h5 class="mb-0 fw-bold">Gallery Photos</h5>
            </div>
            <div class="card-body p-4">
                @if(session('success'))
                    <div class="alert alert-success">{{ session('success') }}</div>
                @endif
                
                @if($galleries->count() > 0)
                    <div class="row g-4">
                        @foreach($galleries as $gallery)
                            <div class="col-6 col-md-4 col-lg-3">
                                <div class="position-relative bg-light rounded overflow-hidden" style="padding-top: 100%;">
                                    <img src="{{ asset('storage/' . $gallery->image_path) }}" alt="Gallery Item" class="position-absolute top-0 start-0 w-100 h-100" style="object-fit: cover;">
                                    
                                    <form action="{{ route('admin.galleries.destroy', $gallery->id) }}" method="POST" class="position-absolute top-0 end-0 m-2">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger rounded-circle p-1 shadow-sm" onclick="return confirm('Delete this image?')" title="Delete Image">
                                            <span class="material-symbols-outlined" style="font-size: 1.1rem; display: block;">close</span>
                                        </button>
                                    </form>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="text-center text-muted py-5">
                        <span class="material-symbols-outlined mb-2" style="font-size: 3rem; opacity: 0.5;">imagesmode</span>
                        <p>No images in your gallery yet.</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
