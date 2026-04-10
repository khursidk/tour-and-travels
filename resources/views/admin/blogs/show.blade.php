@extends('admin.layout.adminlayout')

@section('header_title', 'Blog Details')

@section('content')
<div class="row align-items-center mb-4">
    <div class="col">
        <h1 class="h3 mb-0 text-gray-800 fw-bold">Post Details</h1>
        <p class="text-muted small mb-0">Full article content and metadata for "{{ $blog->title }}"</p>
    </div>
    <div class="col-auto d-flex gap-2">
        <a href="{{ route('admin.blogs.index') }}" class="btn btn-light border shadow-sm d-inline-flex align-items-center gap-2">
            <span class="material-symbols-outlined pb-1" style="font-size: 1.2rem;">arrow_back</span> Back to List
        </a>
        <a href="{{ route('admin.blogs.edit', $blog->id) }}" class="btn btn-primary shadow-sm d-inline-flex align-items-center gap-2">
            <span class="material-symbols-outlined pb-1" style="font-size: 1.2rem;">edit</span> Edit Post
        </a>
    </div>
</div>

<div class="row g-4">
    <!-- Left Column: Content -->
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm rounded-4 overflow-hidden mb-4">
            @if($blog->featured_image)
                <img src="{{ asset('storage/' . $blog->featured_image) }}" alt="{{ $blog->title }}" class="img-fluid w-100" style="max-height: 400px; object-fit: cover;">
            @else
                <div class="bg-light d-flex align-items-center justify-content-center text-muted" style="height: 300px;">
                    <span class="material-symbols-outlined" style="font-size: 5rem;">article</span>
                </div>
            @endif
            <div class="card-body p-5">
                <div class="d-flex align-items-center gap-3 mb-4">
                    <span class="badge bg-primary bg-opacity-10 text-primary px-3 py-2 rounded-pill">{{ $blog->tags ?? 'Article' }}</span>
                    <span class="text-muted small d-flex align-items-center gap-1">
                        <span class="material-symbols-outlined fs-6">calendar_today</span>
                        {{ $blog->published_at ? $blog->published_at->format('M d, Y') : 'Not Published' }}
                    </span>
                </div>
                
                <h2 class="fw-bold mb-4" style="line-height: 1.3;">{{ $blog->title }}</h2>
                
                <div class="blog-content lh-lg" style="color: #4a5568;">
                    {!! $blog->content !!}
                </div>
            </div>
        </div>
    </div>

    <!-- Right Column: Settings & SEO -->
    <div class="col-lg-4">
        <div class="card border-0 shadow-sm rounded-4 mb-4">
            <div class="card-body p-4">
                <h6 class="fw-bold mb-4 d-flex align-items-center gap-2">
                    <span class="material-symbols-outlined text-primary">info</span> Publishing Info
                </h6>
                
                <div class="space-y-4">
                    <div class="mb-3">
                        <label class="text-muted small d-block mb-1">Status</label>
                        @if($blog->status === 'published')
                            <div class="d-flex align-items-center gap-2 text-success">
                                <span class="material-symbols-outlined fs-5">check_circle</span>
                                <span class="fw-bold">PUBLISHED</span>
                            </div>
                        @else
                            <div class="d-flex align-items-center gap-2 text-warning">
                                <span class="material-symbols-outlined fs-5">edit_note</span>
                                <span class="fw-bold">DRAFT</span>
                            </div>
                        @endif
                    </div>

                    <div class="mb-3">
                        <label class="text-muted small d-block mb-1">Author Name</label>
                        <div class="fw-bold">{{ $blog->author_name ?: 'N/A' }}</div>
                    </div>

                    <div class="mb-3">
                        <label class="text-muted small d-block mb-1">URL Slug</label>
                        <div class="text-primary small" style="word-break: break-all;">{{ $blog->slug }}</div>
                    </div>
                </div>
            </div>
        </div>

        <div class="card border-0 shadow-sm rounded-4 mb-4">
            <div class="card-body p-4">
                <h6 class="fw-bold mb-4 d-flex align-items-center gap-2">
                    <span class="material-symbols-outlined text-primary">search</span> SEO / Social Media
                </h6>
                
                <div class="mb-4">
                    <label class="text-muted small d-block mb-2">Meta Title</label>
                    <div class="small fw-medium">{{ $blog->meta_title ?: 'Use default' }}</div>
                </div>

                <div class="mb-4">
                    <label class="text-muted small d-block mb-2">Meta Description</label>
                    <div class="small text-muted">{{ $blog->meta_description ?: 'No description provided.' }}</div>
                </div>

                <div>
                    <label class="text-muted small d-block mb-2">OG Image</label>
                    @if($blog->og_image)
                        <img src="{{ asset('storage/' . $blog->og_image) }}" class="img-fluid rounded border shadow-sm" alt="OG Image">
                    @else
                        <div class="bg-light rounded p-3 text-center text-muted small border border-dashed">
                            No social image set
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
