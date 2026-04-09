@extends('frontend.layout.frontendlayout')

@section('meta')
    <title>Gallery |  White Odisha Travels</title>
    <meta name="description" content="A visual journey through Odisha's temples, coastlines, wildlife, and cultural heritage — real travel experiences by  White Odisha Travels.">
@endsection

@section('styles')
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/glightbox/dist/css/glightbox.min.css" />
    <style>
        /* Custom lightbox arrow styling */
        .gslider-controls .gnext,
        .gslider-controls .gprev {
            background-color: rgba(255,255,255,0.15) !important;
            backdrop-filter: blur(6px);
            border-radius: 50%;
            width: 56px !important;
            height: 56px !important;
        }

        /* ============================================================
           GALLERY PAGE — SEO INTRO SECTION
           ============================================================ */
        .gallery-seo-section {
            background: #fff;
            padding: 64px 0 56px;
            border-bottom: 1px solid #f0ece4;
        }

        .gallery-seo-intro {
            text-align: center;
            max-width: 860px;
            margin: 0 auto 3.5rem;
        }

        .gallery-seo-pill {
            display: inline-flex;
            align-items: center;
            gap: .45rem;
            background: #fdf5e6;
            color: #8B6914;
            border: 1px solid #c8a96e;
            border-radius: 2em;
            padding: .35em 1.2em;
            font-size: .78rem;
            font-weight: 700;
            letter-spacing: .12em;
            text-transform: uppercase;
            margin-bottom: 1.1rem;
        }
        .gallery-seo-pill .material-symbols-outlined { font-size: 1rem; }

        .gallery-seo-heading {
            font-size: clamp(1.7rem, 3.5vw, 2.4rem);
            font-weight: 800;
            color: #1a1a1a;
            margin: 0 0 1.1rem;
            line-height: 1.2;
        }

        .gallery-seo-divider {
            width: 56px;
            height: 3px;
            background: linear-gradient(90deg, #8B6914, #c8a96e);
            border-radius: 2px;
            margin: 0 auto 1.4rem;
        }

        .gallery-seo-body {
            font-size: 1rem;
            line-height: 1.85;
            color: #4b5563;
            margin: 0;
        }
        .gallery-seo-body.mt-3 { margin-top: 1rem !important; }

        /* Two-column highlight blocks */
        .gallery-highlights-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 1.5rem;
            max-width: 860px;
            margin: 0 auto;
        }
        @media (max-width: 768px) {
            .gallery-highlights-grid { grid-template-columns: 1fr; }
        }

        .gallery-highlight-card {
            background: #fdf5e6;
            border: 1px solid #e9dcc8;
            border-radius: 1.25rem;
            padding: 2rem 2rem 1.75rem;
        }

        .gallery-highlight-card-title {
            font-size: 1.05rem;
            font-weight: 700;
            color: #1a1a1a;
            margin: 0 0 1.1rem;
            display: flex;
            align-items: center;
            gap: .55rem;
        }
        .gallery-highlight-card-title .material-symbols-outlined {
            font-size: 1.3rem;
            color: #8B6914;
            flex-shrink: 0;
        }
        .gallery-highlight-card-title::after {
            content: '';
            display: block;
            height: 2px;
            flex: 1;
            background: linear-gradient(90deg, #c8a96e, transparent);
            border-radius: 2px;
            margin-left: .5rem;
        }

        .gallery-highlight-list {
            list-style: none;
            padding: 0;
            margin: 0;
            display: flex;
            flex-direction: column;
            gap: .55rem;
        }

        .gallery-highlight-list li {
            display: flex;
            align-items: flex-start;
            gap: .55rem;
            font-size: .93rem;
            color: #374151;
            font-weight: 500;
            line-height: 1.5;
        }

        .gallery-highlight-list li::before {
            content: '';
            display: inline-block;
            width: 6px;
            height: 6px;
            min-width: 6px;
            background: #8B6914;
            border-radius: 50%;
            margin-top: .45rem;
        }
    </style>
@endsection

@section('content')
    <!-- HERO -->
    <section class="text-hero" style="background:var(--surface)">
      <div class="container">
        <span class="section-label fade-up"> Our Gallery</span>
        <h1 class="display-lg mb-3 fade-up"> White Odisha  <br><span class="text-primary" style="font-style:italic"> Travels</span></h1>
        <p class="section-subtitle fade-up">
                        Welcome to the Gallery of <strong> White Odisha  Travels</strong>, where every image tells a story of comfort, trust, and memorable journeys. Our gallery showcases real travel experiences, beautiful destinations, and the quality of services we proudly offer to our customers across <strong>Odisha</strong> and beyond.

        </p>
      </div>
    </section>

    <!-- GALLERY SEO INTRO -->
    <section class="gallery-seo-section" aria-labelledby="gallery-seo-heading">
      <div class="container">
 
        <!-- Two highlight cards -->
        <div class="gallery-highlights-grid fade-up">

          <!-- Card 1: Real Experiences -->
          <div class="gallery-highlight-card">
            <h3 class="gallery-highlight-card-title">
              <span class="material-symbols-outlined">camera</span>
              Capturing Real Travel Experiences
            </h3>
            <p style="font-size:.9rem;color:#4b5563;line-height:1.75;margin-bottom:1rem">
              At  White Odisha Travels, every trip is special. Our gallery features real images from our travel services — local taxi rides, tour packages, group trips, and outstation journeys.
            </p>
            <ul class="gallery-highlight-list">
              <li>Comfortable and well-maintained vehicles</li>
              <li>Happy customers enjoying their trips</li>
              <li>Scenic destinations across Odisha</li>
              <li>Smooth and well-organized travel experiences</li>
            </ul>
          </div>

          <!-- Card 2: Odisha Through Our Lens -->
          <div class="gallery-highlight-card">
            <h3 class="gallery-highlight-card-title">
              <span class="material-symbols-outlined">travel_explore</span>
              Explore Odisha Through Our Lens
            </h3>
            <p style="font-size:.9rem;color:#4b5563;line-height:1.75;margin-bottom:1rem">
              From the divine atmosphere of <strong>Puri</strong> to the historic beauty of <strong>Konark</strong> and the peaceful waters of <strong>Chilika Lake</strong>, our images capture the very essence of Odisha tourism.
            </p>
            <ul class="gallery-highlight-list">
              <li>Temple visits and spiritual journeys</li>
              <li>Beach views and coastal beauty</li>
              <li>Historical landmarks and cultural sites</li>
              <li>Nature and scenic landscapes</li>
            </ul>
          </div>

        </div>

      </div>
    </section>

    <!-- GALLERY GRID -->
    <section class="section-padding" style="padding-top:3rem">
      <div class="container">
        @if($galleries->count() > 0)
        <div class="gallery-grid fade-up">
            @foreach($galleries as $index => $gallery)
                @php
                    $spans = [
                        0 => 'grid-column:span 7;grid-row:span 2',
                        1 => 'grid-column:span 5;grid-row:span 1',
                        2 => 'grid-column:span 5;grid-row:span 1',
                        3 => 'grid-column:span 4;grid-row:span 2',
                        4 => 'grid-column:span 4;grid-row:span 1',
                        5 => 'grid-column:span 4;grid-row:span 1',
                        6 => 'grid-column:span 4;grid-row:span 2',
                        7 => 'grid-column:span 4;grid-row:span 1',
                        8 => 'grid-column:span 4;grid-row:span 1',
                    ];
                    $spanStyle = $spans[$index % 9] ?? 'grid-column:span 4;grid-row:span 1';
                @endphp
                <a href="{{ asset('storage/' . $gallery->image_path) }}" 
                   class="gallery-item glightbox" 
                   style="{{ $spanStyle }}"
                   data-gallery="odisha-gallery"
                   data-description=" White Odisha Travels">
                    <img src="{{ asset('storage/' . $gallery->image_path) }}" 
                         alt="Gallery Image {{ $index + 1 }}" 
                         loading="lazy">
                    <div class="gallery-overlay"></div>
                    <div class="gallery-info">
                        <div class="glass-card">
                            <span class="material-symbols-outlined" style="font-size: 1.5rem; color: white;">zoom_out_map</span>
                        </div>
                    </div>
                </a>
            @endforeach
        </div>
        @else
        <!-- Empty State -->
        <div class="text-center py-5 my-5 fade-up">
            <span class="material-symbols-outlined text-primary mb-3" style="font-size: 4rem; opacity: 0.6;">photo_library</span>
            <h3 class="section-title" style="font-size: 1.75rem;">The visual archive is currently empty.</h3>
            <p class="text-on-surface-variant">Our curators are preparing new stunning photographs for this season.</p>
        </div>
        @endif
      </div>
    </section>

    <!-- NEWSLETTER -->
    <section class="section-padding">
      <div class="container">
        <div class="newsletter-section fade-up">
          <div class="newsletter-circle top-right"></div>
          <div class="newsletter-circle bottom-left"></div>
          <div class="position-relative" style="z-index:2">
            <span class="material-symbols-outlined text-primary mb-3" style="font-size:3rem">auto_awesome</span>
            <h2 class="section-title mb-3" style="font-style:italic">Stay curated.</h2>
            <p class="section-subtitle mx-auto mb-4">Monthly heritage reports, exclusive travel itineraries, and stories from the coast.</p>
            <form class="newsletter-form-inline d-flex flex-column flex-md-row gap-3 justify-content-center" style="max-width:500px;margin:0 auto">
              <input type="email" class="form-control" style="background:var(--surface-container-lowest);border:none;border-radius:var(--radius-xl);padding:1rem 1.5rem" placeholder="Your email address" required>
              <button class="btn btn-primary-curator" type="submit">Subscribe Now</button>
            </form>
          </div>
        </div>
      </div>
    </section>
@endsection

@section('scripts')
    <script src="https://cdn.jsdelivr.net/npm/glightbox/dist/js/glightbox.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            GLightbox({
                selector: '.glightbox',
                touchNavigation: true,
                loop: true,
                zoomable: true,
                openEffect: 'zoom',
                closeEffect: 'fade',
                slideEffect: 'slide',
                draggable: true,
            });
        });
    </script>
@endsection