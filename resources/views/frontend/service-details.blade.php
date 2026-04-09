@extends('frontend.layout.frontendlayout')

@section('meta')
    <title>{{ $service->name }} |  White Odisha Travels</title>
@endsection

@section('content')
<!-- DETAIL HERO -->
<section class="position-relative" style="height: 60vh; min-height: 400px; background-color: #222;">
    @if($service->image_path)
        <img src="{{ asset('storage/' . $service->image_path) }}" alt="{{ $service->name }}" style="width: 100%; height: 100%; object-fit: cover; opacity: 0.6;">
    @endif
    <div class="position-absolute top-0 start-0 w-100 h-100 d-flex flex-column justify-content-center align-items-center text-center text-white p-4">
        <span class="section-label text-white border-white fade-up mb-3" style="background: rgba(255,255,255,0.1); backdrop-filter: blur(10px);">Curated Service</span>
        <h1 class="display-lg fw-bold fade-up">{{ $service->name }}</h1>
    </div>
</section>

<!-- CONTENT AREA -->
<section class="section-padding">
    <div class="container">
        <div class="row justify-content-center">
            
            <!-- Main Content -->
            <div class="col-lg-8 pe-lg-5 fade-up">
                <a href="{{ url('/services') }}" class="btn-text-curator mb-4 d-inline-flex gap-2" style="text-decoration: none;"><span class="material-symbols-outlined pb-1">arrow_back</span> Back to Collection</a>
                
                <h2 class="mb-4" style="font-family: var(--font-headline);">About This Journey</h2>
                
                <div class="lead mb-5" style="color: var(--on-surface-variant); font-size: 1.25rem;">
                    {{ $service->short_description }}
                </div>
                
                <div class="service-full-content" style="font-size: 1.05rem; line-height: 1.8;">
                    {!! $service->full_description !!}
                </div>
            </div>

            <!-- Sidebar / Booking Box -->
            <div class="col-lg-4 mt-5 mt-lg-0 fade-up" style="animation-delay: 0.2s;">
                <div class="card border-0 rounded-4 sticky-top" style="background: var(--surface-container-lowest); box-shadow: 0 20px 40px rgba(155, 47, 0, 0.08); top: 120px;">
                    <div class="card-body p-4 p-md-5">
                        <h4 class="mb-4 fw-bold" style="font-family: var(--font-headline);">Service Details</h4>
                        
                        @if($service->price_details)
                        <div class="d-flex align-items-start gap-3 mb-4 pb-4 border-bottom">
                            <span class="material-symbols-outlined text-primary mt-1" style="font-size: 1.8rem;">payments</span>
                            <div>
                                <h6 class="text-uppercase text-muted fw-bold mb-1" style="font-size: 0.75rem; letter-spacing: 1px;">Pricing / Package</h6>
                                <p class="mb-0 fw-medium" style="font-size: 1.1rem; color: var(--on-surface);">{{ $service->price_details }}</p>
                            </div>
                        </div>
                        @endif

                        @if($service->duration)
                        <div class="d-flex align-items-start gap-3 mb-4 pb-4 border-bottom">
                            <span class="material-symbols-outlined text-secondary mt-1" style="font-size: 1.8rem;">schedule</span>
                            <div>
                                <h6 class="text-uppercase text-muted fw-bold mb-1" style="font-size: 0.75rem; letter-spacing: 1px;">Duration</h6>
                                <p class="mb-0 fw-medium" style="font-size: 1.1rem; color: var(--on-surface);">{{ $service->duration }}</p>
                            </div>
                        </div>
                        @endif

                        <div class="d-flex align-items-start gap-3 mb-5">
                            <span class="material-symbols-outlined text-primary mt-1" style="font-size: 1.8rem;">support_agent</span>
                            <div>
                                <h6 class="text-uppercase text-muted fw-bold mb-1" style="font-size: 0.75rem; letter-spacing: 1px;">Expert Assistance</h6>
                                <p class="mb-0" style="color: var(--on-surface-variant); font-size: 0.95rem;">Our curators are available to customize this journey to your exact preferences.</p>
                            </div>
                        </div>

                        <a href="{{ url('/booking/' . $service->slug) }}" class="btn btn-primary-curator w-100 py-3 mb-3 d-flex justify-content-center align-items-center gap-2">
                            Request Booking <span class="material-symbols-outlined pb-1">arrow_right_alt</span>
                        </a>
                        <a href="{{ route('contact') }}" class="btn btn-outline-dark w-100 py-3 d-flex justify-content-center align-items-center gap-2 rounded-full">
                            Ask a Question
                        </a>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>
@endsection
