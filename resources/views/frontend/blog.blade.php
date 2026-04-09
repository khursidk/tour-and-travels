@extends('frontend.layout.frontendlayout')

@section('content')
<!-- HEADER -->
    <section class="text-hero" style="background:var(--surface)">
      <div class="container">
        <h1 class="display-lg mb-3 text-on-surface-variant fade-up" style="letter-spacing:-0.03em">The Curator's Journal</h1>
        <p class="section-subtitle fade-up">Immersive stories from the soul of Odisha. Discover hidden heritage, coastal secrets, and the vibrant pulse of local traditions.</p>
      </div>
    </section>

    @if($blogs->count() > 0)
    <!-- FEATURED POST -->
    <section class="py-4">
      <div class="container">
        <div class="featured-blog fade-up">
          <div class="row g-0">
            <div class="col-lg-7">
              <div class="featured-blog-img">
                @if($blogs[0]->featured_image)
                    <img src="{{ asset('storage/' . $blogs[0]->featured_image) }}" alt="{{ $blogs[0]->title }}">
                @else
                    <img src="https://lh3.googleusercontent.com/aida-public/AB6AXuCmn4R5oxfM1wtEBWu84vtZ9l232LvUGIx_jFxZHMW9alaN17TSCgMysJfe6Pu5sCZ4UCvHWx9XH5qcSTHIp1IGjEVabS3vKVis2_VZZxd0YzBDJqmnMg-T2prHYgiy5Ax94tE4le87lIb7bMvO24rxEiku2J5FOAU4jiHNy7GrInAKPPnTDcW8tKMb1jc8X7poGrE0u0X0mH__4pI3ITR4HFJLwvfW9KXP5GxasIS3fwiFuCYusx36ovplzCeNI_aOvYfcDT5JIUM" alt="Placeholder">
                @endif
              </div>
            </div>
            <div class="col-lg-5 d-flex flex-column justify-content-center p-5">
              <div class="d-flex align-items-center gap-3 mb-4">
                <span class="label-md" style="background:var(--primary-fixed);color:var(--on-primary-fixed-variant);padding:.25rem .75rem;border-radius:var(--radius-full)">{{ $blogs[0]->tags ?? 'Featured' }}</span>
                <span class="text-on-surface-variant fst-italic" style="font-family:var(--font-headline);font-size:.875rem">{{ $blogs[0]->published_at ? $blogs[0]->published_at->format('M d, Y') : '' }}</span>
              </div>
              <h2 class="display-md mb-4" style="font-size:clamp(1.5rem,3vw,2.5rem)">{{ $blogs[0]->title }}</h2>
              <p class="body-lg text-on-surface-variant mb-4">{{ Str::limit(strip_tags($blogs[0]->content), 200) }}</p>
              <a href="{{ route('frontend.blog.details', $blogs[0]->slug) }}" class="btn-text-curator">Read the full story <span class="material-symbols-outlined">arrow_right_alt</span></a>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- ARTICLES GRID -->
    <section class="section-padding tonal-section-low" style="padding-top:3rem">
      <div class="container">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-end gap-3 mb-5">
          <div>
            <span class="section-label">Archive</span>
            <h3 class="section-title">Recent Observations</h3>
          </div>
        </div>
        <div class="row g-4">
          @foreach($blogs->skip(1) as $blog)
          <div class="col-lg-4 col-md-6 fade-up">
            <div class="blog-card">
              <div class="blog-img-wrapper" style="height: 250px;">
                @if($blog->featured_image)
                    <img src="{{ asset('storage/' . $blog->featured_image) }}" alt="{{ $blog->title }}" style="width:100%; height:100%; object-fit:cover;">
                @else
                    <img src="https://lh3.googleusercontent.com/aida-public/AB6AXuDH5X5-3PD1ZYOq6E6SveuiIplPciUJgtRbzA5kNVM-5A-foXvBhDJlIUrOFy4gbHxoQNObFkQYeoSDn-kI_rd8T482YYrBKrpnUG2lbNEPIGhLc58yeL698KrIQlTbBJhSf0vcFpAJ19CZpfR1TabIMDG2eyjjqCFNrcTawAxyJZj95IZN45mhFalE1H--l0VybVjJrnGf869U7XK4W9exDT0xYAL0iNVmrDokk3raq3fwGiit4Z9w9AdZltzOq9e400e5PUAPWP0" alt="Placeholder">
                @endif
                <div class="blog-date">{{ $blog->published_at ? $blog->published_at->format('M d, Y') : '' }}</div>
              </div>
              <span class="blog-category">{{ $blog->tags ?? 'Article' }}</span>
              <h4>{{ $blog->title }}</h4>
              <p class="blog-excerpt">{{ Str::limit(strip_tags($blog->content), 120) }}</p>
              <a href="{{ route('frontend.blog.details', $blog->slug) }}" class="btn-text-curator" style="font-size:.8rem">READ MORE <span class="material-symbols-outlined" style="font-size:1rem">arrow_right_alt</span></a>
            </div>
          </div>
          @endforeach
        </div>
        
        <div class="mt-5 d-flex justify-content-center">
            {{ $blogs->links('pagination::bootstrap-5') }}
        </div>
      </div>
    </section>
    @else
    <section class="section-padding py-5">
        <div class="container text-center py-5">
            <h3 class="text-muted">No journal entries published yet. Please check back later.</h3>
        </div>
    </section>
    @endif

    <!-- NEWSLETTER -->
    <section class="section-padding">
      <div class="container">
        <div class="newsletter-section fade-up">
          <div class="newsletter-circle top-right"></div>
          <div class="newsletter-circle bottom-left"></div>
          <div class="position-relative" style="z-index:2">
            <span class="material-symbols-outlined text-primary mb-3" style="font-size:3rem">auto_awesome</span>
            <h2 class="section-title mb-3" style="font-style:italic">Stay curated.</h2>
            <p class="section-subtitle mx-auto mb-4">Join our inner circle to receive monthly heritage reports, exclusive travel itineraries, and stories from the coast.</p>
            <form class="newsletter-form-inline d-flex flex-column flex-md-row gap-3 justify-content-center" style="max-width:500px;margin:0 auto">
              <input type="email" class="form-control" style="background:var(--surface-container-lowest);border:none;border-radius:var(--radius-xl);padding:1rem 1.5rem" placeholder="Your email address" required>
              <button class="btn btn-primary-curator" type="submit">Subscribe Now</button>
            </form>
          </div>
        </div>
      </div>
    </section>
@endsection
