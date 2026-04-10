<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Portal |  White Odisha Travels</title>
    <link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}">
    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Google Fonts: Inter -->
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap">
    <!-- Material Symbols -->
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@24,400,0,0" />
    @yield('styles')
    
    <style>
        :root {
            --sidebar-width: 260px;
            --topbar-height: 70px;
            
            /* Color System — White Odisha Travels Brand */
            --bg-body: #f3f3f8;
            --bg-surface: #ffffff;
            
            --sidebar-bg: #1e0a4a;           /* Deep purple (logo shade) */
            --sidebar-hover: #2d1466;
            --sidebar-text: #c4b5fd;
            --sidebar-text-active: #ffffff;
            
            --primary: #5B21B6;              /* Logo Purple */
            --primary-hover: #4c1d95;
            --accent: #D97706;               /* Logo Amber/Yellow chevrons */
            
            --text-main: #1a1625;
            --text-muted: #6b7280;
            
            --border-color: #e5e7eb;
        }

        body, html {
            height: 100%;
            margin: 0;
            font-family: 'Inter', sans-serif;
            background-color: var(--bg-body);
            color: var(--text-main);
        }

        /* ----- SIDEBAR ----- */
        .admin-sidebar {
            width: var(--sidebar-width);
            height: 100vh;
            background-color: var(--sidebar-bg);
            position: fixed;
            left: 0;
            top: 0;
            display: flex;
            flex-direction: column;
            z-index: 1000;
            transition: all 0.3s ease;
        }

        .sidebar-brand {
            height: var(--topbar-height);
            display: flex;
            align-items: center;
            padding: 0 1.5rem;
            color: white;
            font-size: 1.25rem;
            font-weight: 700;
            letter-spacing: -0.02em;
            border-bottom: 1px solid rgba(255,255,255,0.05);
        }

        .sidebar-brand span {
            color: var(--accent);
        }

        .sidebar-menu {
            flex: 1;
            padding: 1.5rem 1rem;
            overflow-y: auto;
        }

        .sidebar-section-title {
            font-size: 0.75rem;
            text-transform: uppercase;
            font-weight: 600;
            color: #4b5563;
            letter-spacing: 0.1em;
            margin-bottom: 0.75rem;
            margin-top: 1.5rem;
            padding-left: 0.5rem;
        }
        .sidebar-section-title:first-child { margin-top: 0; }

        .nav-link-custom {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 0.75rem 1rem;
            color: var(--sidebar-text);
            text-decoration: none;
            border-radius: 8px;
            font-weight: 500;
            transition: all 0.2s ease;
            margin-bottom: 0.25rem;
        }

        .nav-link-custom:hover, .nav-link-custom.active {
            color: var(--sidebar-text-active);
            background-color: var(--sidebar-hover);
        }

        .nav-link-custom.active {
            border-left: 3px solid var(--primary);
            border-radius: 0 8px 8px 0;
        }

        .nav-icon {
            font-size: 1.25rem;
        }

        /* ----- MAIN WRAPPER ----- */
        .admin-wrapper {
            margin-left: var(--sidebar-width);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        /* ----- TOPBAR ----- */
        .admin-topbar {
            height: var(--topbar-height);
            background-color: var(--bg-surface);
            border-bottom: 1px solid var(--border-color);
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 2rem;
            position: sticky;
            top: 0;
            z-index: 999;
        }

        .profile-dropdown .btn {
            display: flex;
            align-items: center;
            gap: 10px;
            background: transparent;
            border: none;
            color: var(--text-main);
            font-weight: 500;
        }

        .profile-dropdown .btn:hover { background: var(--bg-body); }
        
        .avatar-circle {
            width: 36px;
            height: 36px;
            background-color: var(--primary);
            color: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 600;
            font-size: 0.9rem;
        }

        /* ----- CONTENT ----- */
        .admin-content {
            flex: 1;
            padding: 2rem;
        }

        /* ----- RESPONSIVE ----- */
        .sidebar-toggle {
            display: none;
            background: none;
            border: none;
            color: var(--text-main);
            padding: 0;
            cursor: pointer;
        }

        @media (max-width: 991.98px) {
            .admin-sidebar {
                left: calc(-1 * var(--sidebar-width));
                box-shadow: 10px 0 30px rgba(0,0,0,0.1);
            }
            .admin-sidebar.show {
                left: 0;
            }
            .admin-wrapper {
                margin-left: 0;
            }
            .sidebar-toggle {
                display: block;
            }
            .admin-topbar {
                padding: 0 1rem;
            }
            .admin-content {
                padding: 1.5rem 1rem;
            }
        }
    </style>
</head>
<body>

    <!-- Sidebar -->
    <aside class="admin-sidebar">
        <div class="sidebar-brand" style="background: linear-gradient(135deg, #1e0a4a, #2d1466); border-bottom: 1px solid rgba(196,181,253,0.15); gap: 0.75rem;">
            <img src="{{ asset('img/logo.png') }}" alt=" White Odisha Travels" style="height: 38px; width: auto; object-fit: contain; flex-shrink: 0;">
            <div style="line-height: 1.1;">
                <div style="font-size: 0.95rem; font-weight: 700; color: #fff;"> White Odisha</div>
                <div style="font-size: 0.7rem; color: #D97706; letter-spacing: 0.1em; text-transform: uppercase;">Tour & Travel Admin</div>
            </div>
        </div>
        <div class="sidebar-menu">
            <div class="sidebar-section-title">Main</div>
            <a href="{{ route('admin.dashboard') }}" class="nav-link-custom {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                <span class="material-symbols-outlined nav-icon">dashboard</span>
                Dashboard
            </a>

            <div class="sidebar-section-title">Lead Center</div>
             <a href="{{ route('admin.inquiries.index') }}" class="nav-link-custom {{ request()->routeIs('admin.inquiries.*') ? 'active' : '' }}">
                <span class="material-symbols-outlined nav-icon">person_search</span>
                Service Inquiries
            </a>
            <a href="{{ route('admin.contact-messages.index') }}" class="nav-link-custom {{ request()->routeIs('admin.contact-messages.*') ? 'active' : '' }}">
                <span class="material-symbols-outlined nav-icon">inbox</span>
                Contact Messages
            </a>
            <a href="{{ route('admin.chatbot-leads.index') }}" class="nav-link-custom {{ request()->routeIs('admin.chatbot-leads.*') ? 'active' : '' }}">
                <span class="material-symbols-outlined nav-icon">robot_2</span>
                Chatbot Leads
            </a>

            <div class="sidebar-section-title">Reservations</div>
            <a href="{{ route('admin.bookings.index') }}" class="nav-link-custom {{ request()->routeIs('admin.bookings.*') ? 'active' : '' }}">
                <span class="material-symbols-outlined nav-icon">book_online</span>
                Service Bookings
            </a>
            <a href="{{ route('admin.car-bookings.index') }}" class="nav-link-custom {{ request()->routeIs('admin.car-bookings.*') ? 'active' : '' }}">
                <span class="material-symbols-outlined nav-icon">minor_crash</span>
                Car Bookings
            </a>

            <div class="sidebar-section-title">Site Content</div>
            <a href="{{ route('admin.services.index') }}" class="nav-link-custom {{ request()->routeIs('admin.services.*') ? 'active' : '' }}">
                <span class="material-symbols-outlined nav-icon">travel_explore</span>
                Tours & Services
            </a>
            <a href="{{ route('admin.cars.index') }}" class="nav-link-custom {{ request()->routeIs('admin.cars.*') ? 'active' : '' }}">
                <span class="material-symbols-outlined nav-icon">directions_car</span>
                Manage Cars
            </a>
             <a href="{{ route('admin.blogs.index') }}" class="nav-link-custom {{ request()->routeIs('admin.blogs.*') ? 'active' : '' }}">
                <span class="material-symbols-outlined nav-icon">article</span>
                Blog Posts
            </a>
            <a href="{{ route('admin.galleries.index') }}" class="nav-link-custom {{ request()->routeIs('admin.galleries.*') ? 'active' : '' }}">
                <span class="material-symbols-outlined nav-icon">collections</span>
                Gallery Management
            </a>

            <div class="sidebar-section-title">System</div>
            <a href="{{ route('admin.administrators.index') }}" class="nav-link-custom {{ request()->routeIs('admin.administrators.*') ? 'active' : '' }}">
                <span class="material-symbols-outlined nav-icon">group</span>
                Administrators
            </a>
        </div>
    </aside>

    <!-- Main Wrapper -->
    <div class="admin-wrapper">
        
        <!-- Topbar -->
        <header class="admin-topbar">
            <div class="d-flex align-items-center gap-3">
                <button class="sidebar-toggle" id="sidebarToggle">
                    <span class="material-symbols-outlined">menu</span>
                </button>
                <h5 class="mb-0 fw-bold">@yield('header_title', 'Dashboard')</h5>
            </div>
            
            <div class="d-flex align-items-center gap-3">
                 
                
                <div class="dropdown profile-dropdown">
                    <button class="btn dropdown-toggle" type="button" data-bs-toggle="dropdown">
                        <div class="avatar-circle">
                            {{ substr(Auth::user()->name, 0, 1) }}
                        </div>
                        <span class="d-none d-md-block">{{ Auth::user()->name }}</span>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end shadow-sm border-0 mt-2">
                        <li><a class="dropdown-item py-2" href="{{ route('admin.profile') }}"><span class="material-symbols-outlined align-middle me-2" style="font-size:1.1rem">person</span>Profile</a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li>
                            <form action="{{ route('admin.logout') }}" method="POST">
                                @csrf
                                <button type="submit" class="dropdown-item py-2 text-danger"><span class="material-symbols-outlined align-middle me-2" style="font-size:1.1rem">logout</span>Logout</button>
                            </form>
                        </li>
                    </ul>
                </div>
            </div>
        </header>

        <!-- Dynamic Content -->
        <main class="admin-content">
            @yield('content')
        </main>
        
    </div>

    <!-- Scripts -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const sidebarToggle = document.getElementById('sidebarToggle');
            const adminSidebar = document.querySelector('.admin-sidebar');
            
            if (sidebarToggle && adminSidebar) {
                sidebarToggle.addEventListener('click', function(e) {
                    e.stopPropagation();
                    adminSidebar.classList.toggle('show');
                });

                // Close sidebar when clicking outside on mobile
                document.addEventListener('click', function(e) {
                    if (window.innerWidth < 992 && adminSidebar.classList.contains('show')) {
                        if (!adminSidebar.contains(e.target) && !sidebarToggle.contains(e.target)) {
                            adminSidebar.classList.remove('show');
                        }
                    }
                });
            }
        });
    </script>
    @yield('scripts')
</body>
</html>
