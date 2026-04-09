@extends('frontend.layout.frontendlayout')

@section('meta')
    <title>{{ $blog->meta_title ?? $blog->title }}</title>
    <meta name="description" content="{{ $blog->meta_description }}">
    <meta name="keywords" content="{{ $blog->meta_keywords }}">
    <link rel="canonical" href="{{ $blog->canonical_url ?? request()->url() }}">

    <!-- Open Graph -->
    <meta property="og:title" content="{{ $blog->og_title ?? $blog->title }}">
    <meta property="og:description" content="{{ $blog->og_description ?? Str::limit(strip_tags($blog->content), 150) }}">
    <meta property="og:url" content="{{ request()->url() }}">
    <meta property="og:type" content="article">
    @if($blog->og_image || $blog->featured_image)
        <meta property="og:image" content="{{ asset('storage/' . ($blog->og_image ?? $blog->featured_image)) }}">
    @endif
@endsection

@section('content')
<article class="pt-5 pb-5 mt-5">
    <!-- Header -->
    <header class="container text-center pt-5 pb-4">
        <div class="mb-3">
            <span class="badge bg-primary px-3 py-2 text-uppercase" style="letter-spacing:1px;font-size:0.8rem; border-radius:50px;">{{ $blog->tags ?? 'Article' }}</span>
        </div>
        <h1 class="display-4 fw-bold mb-4" style="color:var(--text-main); font-family:var(--font-headline)">{{ $blog->title }}</h1>
        <div class="d-flex justify-content-center align-items-center gap-4 text-muted mx-auto" style="font-size: 0.95rem;">
            <div class="d-flex align-items-center gap-2">
                <span class="material-symbols-outlined" style="font-size:1.1rem">person</span>
                <span>By <strong class="text-dark">{{ $blog->author_name ?? 'Curator Team' }}</strong></span>
            </div>
            <div class="d-flex align-items-center gap-2">
                <span class="material-symbols-outlined" style="font-size:1.1rem">calendar_month</span>
                <span>{{ $blog->published_at ? $blog->published_at->format('F d, Y') : '' }}</span>
            </div>
        </div>
    </header>

    <!-- Featured Image -->
    <div class="container mb-5">
        @if($blog->featured_image)
            <img src="{{ asset('storage/' . $blog->featured_image) }}" alt="{{ $blog->title }}" class="img-fluid w-100 rounded-4 shadow-sm" style="max-height: 500px; object-fit: cover;">
        @endif
    </div>

    <!-- Content -->
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8" style="font-size: 1.1rem; line-height: 1.8; color: #4B5563;">
                
                <div class="blog-rendered-content">
                    {!! $blog->content !!}
                </div>
                
                <!-- Share Footer -->
                <div class="d-flex border-top border-bottom py-3 mt-5 align-items-center justify-content-between">
                    <span class="fw-bold">Share this story:</span>
                    <div class="d-flex gap-3">
                        <a href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode(request()->url()) }}" target="_blank" class="text-secondary text-decoration-none px-2 py-1 rounded bg-light border">
                            Facebook
                        </a>
                        <a href="https://twitter.com/intent/tweet?url={{ urlencode(request()->url()) }}&text={{ urlencode($blog->title) }}" target="_blank" class="text-secondary text-decoration-none px-2 py-1 rounded bg-light border">
                            X (Twitter)
                        </a>
                    </div>
                </div>

                <!-- Back to Blog Button -->
                <div class="mt-4 pt-2">
                    <a href="{{ route('frontend.blog') }}" class="btn btn-outline-dark px-4 py-2 rounded-pill d-inline-flex align-items-center gap-2">
                        <span class="material-symbols-outlined" style="font-size: 1.2rem;">arrow_back</span>
                        Back to Journal
                    </a>
                </div>
            </div>
        </div>
    </div>
</article>

<style>
/* Scoped styles for the blog content */
.blog-rendered-content h1, 
.blog-rendered-content h2, 
.blog-rendered-content h3 {
    color: var(--text-main);
    margin-top: 2rem;
    margin-bottom: 1rem;
    font-family: var(--font-headline);
}
.blog-rendered-content blockquote {
    border-left: 4px solid var(--primary);
    padding-left: 1.5rem;
    font-style: italic;
    color: #6B7280;
    margin: 2rem 0;
    background: #f9fafb;
    padding: 1.5rem;
    border-radius: 4px;
}
</style>
@endsection
