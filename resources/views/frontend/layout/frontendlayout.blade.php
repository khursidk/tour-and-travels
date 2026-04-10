<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  @hasSection('meta')
    @yield('meta')
  @else
    <title> White Odisha Travels | Premium Odisha Tour Operator</title>
    <meta name="description" content=" White Odisha Travels offers curated travel experiences across Odisha's heritage temples, stunning coastlines, and vibrant culture. Book your journey today.">
    <link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}">
  @endif
  <!-- Bootstrap 5 -->
  <link href="{{ asset('css/bootstrap.min.css') }}" rel="stylesheet">
  <!-- Google Fonts -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Noto+Serif:ital,wght@0,400;0,700;1,400&family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet">
  <!-- Custom CSS -->
  <link href="{{ asset('css/style.css') }}" rel="stylesheet">
  <style>
    /* Chatbot Styles */
    .chatbot-btn {
        position: fixed;
        bottom: 2rem;
        left: 2rem;
        width: 60px;
        height: 60px;
        background: var(--primary);
        color: var(--on-primary);
        border-radius: var(--radius-full);
        display: flex;
        align-items: center;
        justify-content: center;
        box-shadow: 0 8px 24px rgba(155, 47, 0, 0.4);
        cursor: pointer;
        z-index: 1000;
        transition: transform 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275);
    }
    .chatbot-btn:hover {
        transform: scale(1.1);
    }
    .chatbot-btn .material-symbols-outlined {
        font-size: 2rem;
    }
    .chatbot-window {
        position: fixed;
        bottom: 6rem;
        left: 2rem;
        width: 350px;
        height: 480px;
        background: var(--surface-container-lowest);
        border-radius: var(--radius-xl);
        box-shadow: 0 12px 40px rgba(0, 0, 0, 0.15);
        z-index: 1000;
        display: flex;
        flex-direction: column;
        overflow: hidden;
        border: 1px solid rgba(225, 191, 181, 0.3);
        opacity: 0;
        pointer-events: none;
        transform: translateY(20px);
        transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
    }
    .chatbot-window.active {
        opacity: 1;
        pointer-events: auto;
        transform: translateY(0);
    }
    .chatbot-header {
        background: var(--primary);
        color: var(--on-primary);
        padding: 1.25rem;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }
    .chatbot-header h5 {
        margin: 0;
        font-family: var(--font-headline);
        font-weight: 700;
        font-size: 1.1rem;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }
    .chatbot-body {
        flex: 1;
        padding: 1.25rem;
        overflow-y: auto;
        background: var(--surface);
        display: flex;
        flex-direction: column;
        gap: 1rem;
    }
    .chat-message {
        max-width: 85%;
        padding: 0.75rem 1rem;
        border-radius: var(--radius-lg);
        font-size: 0.9rem;
        line-height: 1.4;
    }
    .chat-message.bot {
        background: var(--surface-container-low);
        color: var(--on-surface);
        align-self: flex-start;
        border-bottom-left-radius: 4px;
    }
    .chat-message.user {
        background: var(--primary-container);
        color: var(--on-primary-container);
        align-self: flex-end;
        border-bottom-right-radius: 4px;
    }
    .chatbot-footer {
        padding: 1rem;
        background: var(--surface-container-lowest);
        border-top: 1px solid rgba(225, 191, 181, 0.2);
    }
    .chat-input-wrapper {
        display: flex;
        gap: 0.5rem;
    }
    .chat-input-wrapper input {
        flex: 1;
        border: none;
        background: var(--surface-container-low);
        padding: 0.75rem 1rem;
        border-radius: var(--radius-full);
        font-family: var(--font-body);
        font-size: 0.9rem;
    }
    .chat-input-wrapper input:focus {
        outline: none;
        box-shadow: 0 0 0 2px var(--primary);
    }
    .chat-input-wrapper button {
        background: var(--primary);
        color: white;
        border: none;
        width: 40px;
        height: 40px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        transition: transform 0.2s;
    }
    .chat-input-wrapper button:hover {
        transform: scale(1.05);
    }
    @media (max-width: 576px) {
        .chatbot-window {
            width: calc(100% - 2rem);
            left: 1rem;
            bottom: 6rem;
        }
        .chatbot-btn {
            left: 1rem;
            bottom: 1rem;
        }
    }
  </style>
  @yield('styles')
  <style>
    html, body { overflow-x: hidden; max-width: 100%; }
  </style>
</head>
<body>

  <!-- ===== 5-SECOND LEAD POPUP ===== -->
  <div id="leadPopupOverlay" style="display:none;position:fixed;inset:0;background:rgba(0,0,0,0.65);z-index:9999;align-items:center;justify-content:center;backdrop-filter:blur(4px);">
    <div id="leadPopup" style="display:flex;max-width:860px;width:95%;border-radius:20px;overflow:hidden;box-shadow:0 30px 80px rgba(0,0,0,0.4);animation:popupSlideIn 0.45s cubic-bezier(0.22,1,0.36,1);max-height:95vh;overflow-y:auto;">
      
      <!-- LEFT BRANDING PANEL -->
      <div class="popup-left d-none d-md-flex" style="background:linear-gradient(145deg,#5B21B6,#9b2f00);color:#fff;padding:2.5rem 2rem;flex-direction:column;justify-content:space-between;min-width:300px;max-width:320px;position:relative;overflow:hidden;">
        <!-- Decorative circles -->
        <div style="position:absolute;width:200px;height:200px;border-radius:50%;background:rgba(255,255,255,0.06);top:-60px;right:-60px;"></div>
        <div style="position:absolute;width:150px;height:150px;border-radius:50%;background:rgba(255,255,255,0.05);bottom:-40px;left:-40px;"></div>
        
        <div style="position:relative;z-index:2;">
          <div style="display:flex;align-items:center;gap:10px;margin-bottom:1.5rem;">
            <img src="{{ asset('img/logo.png') }}" alt="Logo" style="height:40px;width:auto; ">
          </div>
          <h3 style="font-size:1.4rem;font-weight:800;line-height:1.2;margin-bottom:0.5rem;">Trending Offers<br><span style="color:#fbbf24;">& Deals</span></h3>
          <p style="font-size:0.85rem;opacity:0.85;margin-bottom:1.5rem;">Discover curated travel packages across Odisha's most sacred and scenic destinations.</p>
        </div>
        
        <!-- Stats Grid -->
        <div style="display:grid;grid-template-columns:1fr 1fr;gap:1rem;margin-bottom:1.5rem;position:relative;z-index:2;">
          <div style="text-align:center;background:rgba(255,255,255,0.1);border-radius:12px;padding:0.75rem 0.5rem;">
            <div style="font-size:1.25rem;font-weight:800;color:#fbbf24;">500+</div>
            <div style="font-size:0.7rem;opacity:0.85;">Happy Travelers</div>
          </div>
          <div style="text-align:center;background:rgba(255,255,255,0.1);border-radius:12px;padding:0.75rem 0.5rem;">
            <div style="font-size:1.25rem;font-weight:800;color:#fbbf24;">4.8★</div>
            <div style="font-size:0.7rem;opacity:0.85;">Rating</div>
          </div>
          <div style="text-align:center;background:rgba(255,255,255,0.1);border-radius:12px;padding:0.75rem 0.5rem;">
            <div style="font-size:1.25rem;font-weight:800;color:#fbbf24;">15+</div>
            <div style="font-size:0.7rem;opacity:0.85;">Years Expert</div>
          </div>
          <div style="text-align:center;background:rgba(255,255,255,0.1);border-radius:12px;padding:0.75rem 0.5rem;">
            <div style="font-size:1.25rem;font-weight:800;color:#fbbf24;">200+</div>
            <div style="font-size:0.7rem;opacity:0.85;">Packages</div>
          </div>
        </div>

        <div style="position:relative;z-index:2;">
          <a href="{{ url('/contact') }}" style="display:block;text-align:center;background:#fbbf24;color:#1a1a1a;font-weight:700;font-size:0.85rem;padding:0.75rem 1rem;border-radius:50px;text-decoration:none;margin-bottom:1rem;">Get Expert Advice Now!</a>
          <div style="font-size:0.75rem;opacity:0.8;text-align:center;">
            <div>📞 +91 95832 44441</div>
            <div>✉️ jagannathtravelsbbsr@gmail.com</div>
          </div>
        </div>
      </div>

      <!-- RIGHT FORM PANEL -->
      <div style="background:#fff;flex:1;padding:2.5rem 2rem;position:relative;">
        <!-- Close Button -->
        <button id="closeLeadPopup" style="position:absolute;top:1rem;right:1rem;background:rgba(0,0,0,0.08);border:none;width:34px;height:34px;border-radius:50%;cursor:pointer;display:flex;align-items:center;justify-content:center;font-size:1.1rem;color:#666;transition:background 0.2s;" title="Close">&times;</button>
        
        <h4 style="font-size:1.3rem;font-weight:800;color:#1a1a1a;margin-bottom:0.25rem;">Fill Out the Form Now &amp;</h4>
        <p style="font-size:1rem;font-weight:700;color:var(--primary,#9b2f00);margin-bottom:1.5rem;">Secure the Best Travel Offers</p>
        
        <div id="popupSuccessMsg" style="display:none;background:#dcfce7;border:1px solid #86efac;color:#166534;padding:0.85rem 1rem;border-radius:10px;margin-bottom:1rem;font-size:0.9rem;">
          ✅ Thank you! Our team will contact you shortly.
        </div>

        <form id="leadPopupForm" action="{{ route('contact.submit') }}" method="POST">
          @csrf
          <div style="display:grid;grid-template-columns:1fr 1fr;gap:0.85rem;margin-bottom:0.85rem;">
            <div>
              <label style="font-size:0.78rem;font-weight:600;color:#555;display:block;margin-bottom:4px;">Name <span style="color:red">*</span></label>
              <input type="text" name="name" required placeholder="Enter your name" style="width:100%;border:1.5px solid #e5e7eb;border-radius:8px;padding:0.6rem 0.85rem;font-size:0.88rem;outline:none;transition:border 0.2s;">
            </div>
            <div>
              <label style="font-size:0.78rem;font-weight:600;color:#555;display:block;margin-bottom:4px;">Email <span style="color:red">*</span></label>
              <input type="email" name="email" required placeholder="Enter your email" style="width:100%;border:1.5px solid #e5e7eb;border-radius:8px;padding:0.6rem 0.85rem;font-size:0.88rem;outline:none;transition:border 0.2s;">
            </div>
          </div>
          <div style="display:grid;grid-template-columns:1fr 1fr;gap:0.85rem;margin-bottom:0.85rem;">
            <div>
              <label style="font-size:0.78rem;font-weight:600;color:#555;display:block;margin-bottom:4px;">Mobile No</label>
              <input type="tel" name="phone" placeholder="+91 00000 00000" style="width:100%;border:1.5px solid #e5e7eb;border-radius:8px;padding:0.6rem 0.85rem;font-size:0.88rem;outline:none;">
            </div>
            <div>
              <label style="font-size:0.78rem;font-weight:600;color:#555;display:block;margin-bottom:4px;">Subject</label>
              <input type="text" name="service_interest" placeholder="e.g. Temple Tours" style="width:100%;border:1.5px solid #e5e7eb;border-radius:8px;padding:0.6rem 0.85rem;font-size:0.88rem;outline:none;">
            </div>
          </div>
          <div style="margin-bottom:1.1rem;">
            <label style="font-size:0.78rem;font-weight:600;color:#555;display:block;margin-bottom:4px;">Message <span style="color:red">*</span></label>
            <textarea name="message" required rows="3" placeholder="Enter your questions or travel requirements..." style="width:100%;border:1.5px solid #e5e7eb;border-radius:8px;padding:0.6rem 0.85rem;font-size:0.88rem;outline:none;resize:vertical;"></textarea>
          </div>
          <button type="submit" style="width:100%;background:linear-gradient(135deg,#5B21B6,#9b2f00);color:#fff;border:none;padding:0.9rem;border-radius:50px;font-weight:700;font-size:0.95rem;cursor:pointer;letter-spacing:0.03em;transition:opacity 0.2s;">Submit Inquiry</button>
        </form>
      </div>
    </div>
  </div>

  <style>
  @keyframes popupSlideIn {
    from { opacity:0; transform: translateY(30px) scale(0.97); }
    to   { opacity:1; transform: translateY(0) scale(1); }
  }
  @media (max-width: 600px) {
    #leadPopup { flex-direction: column !important; }
    #leadPopup .popup-left { display: flex !important; min-width:unset !important; max-width:unset !important; padding:1.5rem !important; }
  }
  </style>

  <!-- ===== TOPBAR ===== -->
  <div class="topbar">
    <div class="container-fluid px-4 px-lg-5">
      <div class="d-flex justify-content-between align-items-center">
        <!-- Left: Contact Info -->
        <div class="d-flex align-items-center gap-3 topbar-left">
          <a href="mailto:jagannathtravelsbbsr@gmail.com">
            <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect width="20" height="16" x="2" y="4" rx="2"/><path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"/></svg>
            jagannathtravelsbbsr@gmail.com
          </a>
          <span class="topbar-divider"></span>
          <a href="tel:+919583244441">
            <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
            +91 95832 44441
          </a>
        </div>
        <!-- Right: Social Links -->
        <div class="d-flex align-items-center gap-3 topbar-right">
          <a href="https://wa.me/919583244441" target="_blank" title="WhatsApp">
            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="currentColor"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/></svg>
          </a>
          
          <span class="topbar-divider"></span>
          <a href="tel:+919583244441" title="Call Us">
            <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
            +91 95832 44441
          </a>
        </div>
      </div>
    </div>
  </div>

  <!-- ===== NAVBAR ===== -->
  <nav class="navbar navbar-expand-lg navbar-curator sticky-top" id="main-navbar">
    <div class="container-fluid px-4 px-lg-5">
      <a class="navbar-brand d-flex align-items-center gap-2" href="{{ url('/') }}">
        <img src="{{ asset('img/logo.png') }}" alt=" White Odisha Travels Logo" style="height: 44px; width: auto; object-fit: contain;">
        <span class="d-none d-md-block" style="font-size: 1.05rem; font-weight: 700; color: #fff; line-height: 1.1;"> White Odisha<br><span style="font-size: 0.75rem; font-weight: 400; opacity: 0.85; letter-spacing: 0.08em;">TRAVELS</span></span>
      </a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu">
        <span class="material-symbols-outlined">menu</span>
      </button>
      <div class="collapse navbar-collapse justify-content-center" id="navMenu">
        <ul class="navbar-nav">
          <li class="nav-item"><a class="nav-link {{ request()->is('/') ? 'active' : '' }}" href="{{ url('/') }}">Home</a></li>
          <li class="nav-item"><a class="nav-link {{ request()->is('about') ? 'active' : '' }}" href="{{ url('/about') }}">About</a></li>
          <li class="nav-item"><a class="nav-link {{ request()->is('services') || request()->is('services/*') ? 'active' : '' }}" href="{{ url('/services') }}">Services</a></li>
          <li class="nav-item"><a class="nav-link {{ request()->is('gallery') ? 'active' : '' }}" href="{{ url('/gallery') }}">Gallery</a></li>
          <li class="nav-item"><a class="nav-link {{ request()->is('blog') || request()->is('blog/*') ? 'active' : '' }}" href="{{ url('/blog') }}">Blog</a></li>
          <li class="nav-item"><a class="nav-link {{ request()->is('car-rental') ? 'active' : '' }}" href="{{ url('/car-rental') }}">Car Rental</a></li>
          <li class="nav-item"><a class="nav-link {{ request()->is('contact') ? 'active' : '' }}" href="{{ url('/contact') }}">Contact</a></li>
          <li class="nav-item">
            @auth
              <a class="nav-link" href="{{ route('admin.dashboard') }}">Dashboard</a>
            @else
              <a class="nav-link" href="{{ route('admin.login') }}" title="Admin Login">
                <span class="material-symbols-outlined nav-icon" style="font-size: 1.1rem; vertical-align: middle; margin-right: 4px;">admin_panel_settings</span>
                Login
              </a>
            @endauth
          </li>
        </ul>
      </div>
      <a href="{{ url('/booking') }}" class="btn btn-cta-primary d-none d-lg-inline-block">Plan Your Journey</a>
    </div>
  </nav>

  <main>
    @yield('content')
  </main>

  <!-- ===== FLOATING BUTTONS ===== -->
  <div class="floating-buttons">
    <a href="https://wa.me/919583244441" target="_blank" class="floating-btn whatsapp" title="Chat on WhatsApp">
      <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/></svg>
    </a>
    <a href="tel:+919583244441" class="floating-btn call-btn" title="Call Us">
      <span class="material-symbols-outlined">call</span>
    </a>
  </div>

  <!-- ===== CHATBOT LEAD GENERATOR ===== -->
  <div class="chatbot-btn" id="chatbotToggle" title="Chat with Us">
      <span class="material-symbols-outlined">robot_2</span>
  </div>

  <div class="chatbot-window" id="chatbotWindow">
      <div class="chatbot-header">
          <h5><span class="material-symbols-outlined pb-1">robot_2</span> White Odisha Travels Bot</h5>
          <button type="button" class="btn-close btn-close-white" style="font-size: 0.8rem;" id="chatbotClose" aria-label="Close"></button>
      </div>
      <div class="chatbot-body" id="chatbotBody">
          <!-- Chat messages appended here via JS -->
      </div>
      <div class="chatbot-footer">
          <form id="chatbotForm" class="chat-input-wrapper">
              <input type="text" id="chatbotInput" placeholder="Type your answer..." autocomplete="off">
              <button type="submit" id="chatbotSubmitBtn"><span class="material-symbols-outlined" style="font-size: 1.2rem;">send</span></button>
          </form>
      </div>
  </div>

  <!-- ===== FOOTER ===== -->
  <footer class="footer-curator">
    <div class="container py-5">
      <div class="row g-5">
        <div class="col-lg-3 col-md-6">
          <div class="footer-brand mb-3 d-flex align-items-center gap-2">
            <img src="{{ asset('img/logo.png') }}" alt=" White Odisha Travels" style="height: 40px; width: auto;">
            <span> White Odisha Travels</span>
          </div>
          <p style="color:#78716c;font-family:var(--font-headline);font-size:.875rem">Your trusted travel partner for curated experiences across Odisha's temples, coastlines, and cultural heritage.</p>
        </div>
        <div class="col-lg-3 col-md-6">
          <h5>Quick Links</h5>
          <a href="{{ url('/services') }}">Tour Packages</a>
          <a href="{{ url('/car-rental') }}">Luxury Rentals</a>
          <a href="{{ url('/gallery') }}">Cultural Guide</a>
          <a href="{{ url('/about') }}">Our Story</a>
        </div>
        <div class="col-lg-3 col-md-6">
          <h5>Contact Details</h5>
          <ul class="list-unstyled footer-contact">
            <li><span class="material-symbols-outlined">location_on</span> Plot - 348, BJB Nagar Lewis Road, Bhubaneswar - 751014</li>
            <li><span class="material-symbols-outlined">mail</span> jagannathtravelsbbsr@gmail.com</li>
            <li><span class="material-symbols-outlined">call</span> +91 95832 44441</li>
          </ul>
        </div>
        <div class="col-lg-3 col-md-6">
          <h5>Newsletter</h5>
          <form class="newsletter-form-inline">
            <div class="newsletter-input">
              <input type="email" placeholder="Your Email Address" required>
              <button type="submit"><span class="material-symbols-outlined" style="font-size:1.1rem">send</span></button>
            </div>
          </form>
          <div class="mt-3">
            <a href="#" class="social-icon"><span class="material-symbols-outlined" style="font-size:1.1rem">public</span></a>
            <a href="#" class="social-icon"><span class="material-symbols-outlined" style="font-size:1.1rem">photo_camera</span></a>
            <a href="#" class="social-icon"><span class="material-symbols-outlined" style="font-size:1.1rem">play_circle</span></a>
          </div>
        </div>
      </div>
    </div>
    <div class="footer-bottom">
      <div class="container d-flex flex-column flex-md-row justify-content-between align-items-center gap-2">
        <p class="mb-0">© {{ date('Y') }}  White Odisha Travels. All rights reserved.</p>
        <div class="d-flex gap-4">
          <a href="#">Privacy Policy</a>
          <a href="#">Terms of Service</a>
          <a href="#">Cookie Settings</a>
        </div>
      </div>
    </div>
  </footer>

  <script src="{{ asset('js/bootstrap.bundle.min.js') }}"></script>
  <script src="{{ asset('js/main.js') }}"></script>
  
  <!-- Chatbot Logic -->
  <script>
      document.addEventListener('DOMContentLoaded', function() {
          const toggleBtn = document.getElementById('chatbotToggle');
          const windowEl = document.getElementById('chatbotWindow');
          const closeBtn = document.getElementById('chatbotClose');
          const form = document.getElementById('chatbotForm');
          const input = document.getElementById('chatbotInput');
          const body = document.getElementById('chatbotBody');
          
          let chatState = 0; // 0=ask name, 1=ask phone, 2=ask message, 3=done
          let leadData = {
              name: '',
              phone: '',
              message: ''
          };
          
          let botStarted = false;

          function addMessage(text, type) {
              const div = document.createElement('div');
              div.className = `chat-message ${type}`;
              div.textContent = text;
              body.appendChild(div);
              body.scrollTop = body.scrollHeight;
          }

          function startChat() {
              if (botStarted) return;
              botStarted = true;
              setTimeout(() => {
                  addMessage("Hello! Welcome to  White Odisha Travels.", 'bot');
                  setTimeout(() => {
                      addMessage("May I have your name to get started?", 'bot');
                  }, 800);
              }, 400);
          }

          toggleBtn.addEventListener('click', () => {
              windowEl.classList.toggle('active');
              if(windowEl.classList.contains('active')){
                  startChat();
                  input.focus();
              }
          });

          closeBtn.addEventListener('click', () => {
              windowEl.classList.remove('active');
          });

          form.addEventListener('submit', function(e) {
              e.preventDefault();
              const val = input.value.trim();
              if(!val) return;

              // User's reply
              addMessage(val, 'user');
              input.value = '';

              // State Machine
              if(chatState === 0) {
                  leadData.name = val;
                  chatState = 1;
                  setTimeout(() => addMessage(`Nice to meet you, ${val}! Could you provide your phone number so our curators can reach you?`, 'bot'), 600);
              } 
              else if(chatState === 1) {
                  leadData.phone = val;
                  chatState = 2;
                  setTimeout(() => addMessage("Thank you! How can we assist you today? (e.g., Booking a tour, general inquiry)", 'bot'), 600);
              } 
              else if(chatState === 2) {
                  leadData.message = val;
                  chatState = 3;
                  
                  // Disable further typing while sending
                  input.disabled = true;
                  input.placeholder = "Sending...";
                  
                  // Submit via Fetch API
                  fetch('{{ url("/chatbot/submit") }}', {
                      method: 'POST',
                      headers: {
                          'Content-Type': 'application/json',
                          'X-CSRF-TOKEN': '{{ csrf_token() }}'
                      },
                      body: JSON.stringify(leadData)
                  })
                  .then(response => response.json())
                  .then(data => {
                      setTimeout(() => {
                          addMessage("Thanks! Your query has been logged. Our team will contact you shortly.", 'bot');
                          input.placeholder = "Chat finished";
                      }, 600);
                  })
                  .catch(error => {
                      setTimeout(() => {
                          addMessage("Sorry, there was an issue logging your request. Please try the actual contact page.", 'bot');
                          input.disabled = false;
                          input.placeholder = "Type your answer...";
                          chatState = 2; // rollback state
                      }, 600);
                  });
              }
          });
      });
  </script>

  @yield('scripts')
  
  <!-- ===== LEAD POPUP LOGIC ===== -->
  <script>
  (function() {
    // Only show once per session
    if (sessionStorage.getItem('leadPopupShown')) return;

    const overlay = document.getElementById('leadPopupOverlay');
    const closeBtn = document.getElementById('closeLeadPopup');
    const form = document.getElementById('leadPopupForm');
    const successMsg = document.getElementById('popupSuccessMsg');

    function showPopup() {
      overlay.style.display = 'flex';
      sessionStorage.setItem('leadPopupShown', '1');
    }

    function hidePopup() {
      overlay.style.animation = 'none';
      overlay.style.opacity = '0';
      overlay.style.transition = 'opacity 0.3s';
      setTimeout(() => { overlay.style.display = 'none'; }, 300);
    }

    // Show after 5 seconds
    setTimeout(showPopup, 5000);

    // Close on X button
    closeBtn && closeBtn.addEventListener('click', hidePopup);

    // Close on overlay click (outside popup)
    overlay.addEventListener('click', function(e) {
      if (e.target === overlay) hidePopup();
    });

    // Close on Escape key
    document.addEventListener('keydown', function(e) {
      if (e.key === 'Escape' && overlay.style.display === 'flex') hidePopup();
    });

    // AJAX form submission
    form && form.addEventListener('submit', function(e) {
      e.preventDefault();
      const data = new FormData(form);
      const btn = form.querySelector('button[type=submit]');
      btn.disabled = true;
      btn.textContent = 'Sending...';

      fetch(form.action, {
        method: 'POST',
        body: data,
        headers: { 'X-Requested-With': 'XMLHttpRequest' }
      })
      .then(res => {
        // Laravel redirects on success even for AJAX; treat any 200 or redirect as success
        successMsg.style.display = 'block';
        form.reset();
        btn.disabled = false;
        btn.textContent = 'Submit Inquiry';
        setTimeout(hidePopup, 3000);
      })
      .catch(() => {
        btn.disabled = false;
        btn.textContent = 'Submit Inquiry';
        alert('Something went wrong. Please try the Contact page.');
      });
    });
  })();
  </script>
</body>
</html>
