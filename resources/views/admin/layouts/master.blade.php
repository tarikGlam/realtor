<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ config('cms.company_name') }} - @yield('title', 'Dashboard')</title>


    <link
        href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&family=Inter:wght@300;400;500;600&display=swap"
        rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <link href="https://code.jquery.com/ui/1.13.2/themes/base/jquery-ui.css" rel="stylesheet">
    <script src="https://code.jquery.com/ui/1.13.2/jquery-ui.min.js"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css" rel="stylesheet">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>

    @stack('styles')

    {{-- ============================================================
         ADMIN DESIGN SYSTEM — consistency layer
         Matches the Global Settings page as the design reference.
         All pages inherit these overrides automatically.
    ============================================================ --}}
    <style>
        /* ── Page title ── */
        .page-title-box h4,
        .page-title-box h2,
        .container-main h2.page-heading,
        .admin-page-title {
            font-family: 'Inter', sans-serif !important;
            font-size: 1.5rem !important;   /* matches font-size-18 */
            font-weight: 600 !important;
            color: var(--text-primary, #1f2937) !important;
            margin-bottom: 0.75rem;
        }

        /* ── Card header ── */
        .card-header {
            background-color: #fff !important;
            border-bottom: 1px solid #f0f0f0 !important;
            padding: 14px 20px !important;
            font-family: 'Inter', sans-serif;
        }
        .card-header h5 {
            font-size: 0.95rem !important;
            font-weight: 600 !important;
            color: var(--text-primary, #1f2937) !important;
            margin-bottom: 0 !important;
        }

        /* ── Labels ── */
        .form-label {
            font-weight: 600;
            font-size: 0.875rem;
            color: var(--text-primary, #1f2937);
        }

        /* ── Primary action buttons ──
           The reference page uses btn-primary for all primary actions.
           Remap btn-success used as primary (Add / Create / Save)
           to look identical to btn-primary.                        */
        .btn-primary,
        .btn-success.btn-add,
        .btn-success[href*="create"],
        .btn-success[href*="add"] {
            background-color: #3b5de7 !important;
            border-color: #3b5de7 !important;
            color: #fff !important;
        }
        .btn-primary:hover,
        .btn-success.btn-add:hover {
            background-color: #2f4ec9 !important;
            border-color: #2f4ec9 !important;
        }

        /* ── Table head ── strip inline gradient, use clean style ── */
        .table thead th {
            background-color: #f8f9fa !important;
            background-image: none !important;
            color: var(--text-primary, #1f2937) !important;
            font-size: 0.8rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.04em;
            border-bottom: 2px solid #e9ecef;
        }

        /* ── Container consistency ──
           Pages that use `container my-5` get normalised spacing   */
        .container-main > .container {
            max-width: 100% !important;
            padding-left: 1.5rem !important;
            padding-right: 1.5rem !important;
        }
        .container-main > .container.my-5 {
            margin-top: 1.5rem !important;
            margin-bottom: 1.5rem !important;
        }

        /* ── Page-title row spacing ── */
        .row.mb-4:has(h2) {
            margin-bottom: 1.25rem !important;
        }

        /* ── Alert polish ── */
        .alert {
            border-radius: 8px;
            font-size: 0.9rem;
        }

        /* ── Seriff heading override ──
           Some pages use Playfair Display for h2 with inline styles.
           This overrides those inline-font-family declarations.     */
        .container-main h2 {
            font-family: 'Inter', sans-serif !important;
            color: var(--text-primary, #1f2937) !important;
        }

        /* ── Modal header ── */
        .modal-header {
            border-bottom: 1px solid #f0f0f0;
        }
        .modal-header h5 {
            font-size: 0.95rem;
            font-weight: 600;
        }
    </style>


    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        :root {
            --primary: #0f5a9e;
            --primary-light: #1e7bc9;
            --primary-dark: #0a3d6d;
            --secondary: #00d9ff;
            --accent: #16a3e8;
            --bg-light: #f8fafc;
            --bg-lighter: #ffffff;
            --surface: #ffffff;
            --surface-light: #f3f7fb;
            --text-primary: #1f2937;
            --text-secondary: #6b7280;
            --text-muted: #9ca3af;
            --border: rgba(15, 90, 158, 0.15);
            --success: #10b981;
            --warning: #f59e0b;
            --danger: #ef4444;
            --divider: rgba(15, 90, 158, 0.1);
        }

        html,
        body {
            height: 100%;
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
            background: linear-gradient(135deg, var(--bg-light) 0%, var(--bg-lighter) 50%, #f0f5fb 100%);
            color: var(--text-secondary);
            overflow-x: hidden;
        }

        /* ===== NAVBAR ===== */
        .navbar {
            background: linear-gradient(90deg, var(--bg-lighter) 0%, var(--surface-light) 100%);
            backdrop-filter: blur(20px);
            border-bottom: 2px solid var(--border);
            padding: 0.75rem 0;
            position: fixed;
            width: 100%;
            top: 0;
            z-index: 1000;
            box-shadow: 0 4px 20px rgba(15, 90, 158, 0.1);
            height: 60px;
        }

        .navbar-content {
            display: flex;
            justify-content: flex-end;
            align-items: center;
            padding: 0 2rem;
            max-width: 1800px;
            margin: 0 auto;
            width: 100%;
            height: 100%;
            gap: 1rem;
        }

        .navbar-right {
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }

        .navbar-action {
            width: 40px;
            height: 40px;
            border-radius: 10px;
            border: none;
            background: rgba(15, 90, 158, 0.08);
            color: var(--primary);
            cursor: pointer;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1rem;
            position: relative;
        }

        .navbar-action:hover {
            background: rgba(15, 90, 158, 0.15);
            color: var(--accent);
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(15, 90, 158, 0.2);
        }

        .notification-badge {
            position: absolute;
            top: -5px;
            right: -5px;
            width: 18px;
            height: 18px;
            background: var(--danger);
            color: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 0.65rem;
            font-weight: bold;
            border: 2px solid white;
        }

        .toggle-sidebar {
            display: none;
        }

        @media (max-width: 768px) {
            .toggle-sidebar {
                display: flex;
            }
        }

        /* ===== DROPDOWNS ===== */
        .dropdown-menu {
            position: fixed;
            background: linear-gradient(135deg, var(--surface) 0%, var(--surface-light) 100%);
            border: 2px solid var(--border);
            border-radius: 12px;
            box-shadow: 0 10px 40px rgba(15, 90, 158, 0.2);
            min-width: 280px;
            max-width: 320px;
            padding: 1rem 0;
            z-index: 2000;
            display: none;
            opacity: 0;
            transform: translateY(-10px);
            transition: all 0.3s ease;
            max-height: 400px;
            overflow-y: auto;
        }

        .dropdown-menu.show {
            display: block;
            opacity: 1;
            transform: translateY(0);
        }

        .dropdown-header {
            padding: 0.75rem 1.25rem;
            font-weight: 700;
            color: var(--text-primary);
            font-size: 0.95rem;
            border-bottom: 2px solid var(--border);
        }

        .dropdown-item {
            padding: 0.875rem 1.25rem;
            display: flex;
            align-items: center;
            gap: 0.75rem;
            color: var(--text-secondary);
            text-decoration: none;
            cursor: pointer;
            transition: all 0.2s ease;
            border-bottom: 1px solid rgba(15, 90, 158, 0.05);
        }

        .dropdown-item:hover {
            background: rgba(15, 90, 158, 0.08);
            color: var(--primary);
            padding-left: 1.5rem;
        }

        .dropdown-item i {
            width: 20px;
            text-align: center;
            font-size: 1rem;
            color: var(--primary);
        }

        .dropdown-item.danger {
            color: var(--danger);
        }

        .dropdown-item.danger:hover {
            color: var(--danger);
            background: rgba(239, 68, 68, 0.08);
        }

        .dropdown-item.danger i {
            color: var(--danger);
        }

        .dropdown-divider {
            height: 1px;
            background: var(--divider);
            margin: 0.5rem 0;
        }

        .dropdown-footer {
            padding: 0.75rem 1.25rem;
            text-align: center;
            border-top: 1px solid var(--divider);
        }

        .dropdown-footer a {
            color: var(--primary);
            text-decoration: none;
            font-weight: 600;
            font-size: 0.9rem;
        }

        .dropdown-footer a:hover {
            color: var(--accent);
        }

        /* ===== SIDEBAR ===== */
        .sidebar {
            position: fixed;
            left: 0;
            top: 60px;
            width: 280px;
            height: calc(100vh - 60px);
            background: linear-gradient(180deg, var(--bg-lighter) 0%, var(--surface-light) 100%);
            border-right: 2px solid var(--border);
            padding: 0;
            overflow-y: auto;
            overflow-x: hidden;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            z-index: 999;
        }

        .sidebar.hidden {
            transform: translateX(-100%);
            opacity: 0;
        }

        .sidebar.collapsed {
            width: 80px;
        }

        .sidebar-header {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            padding: 1.25rem 1rem;
            border-bottom: 2px solid var(--border);
            background: rgba(15, 90, 158, 0.05);
        }

        .sidebar-brand {
            display: flex;
            flex-direction: column;
            gap: 0.1rem;
        }

        .sidebar-brand-name {
            font-weight: 700;
            color: var(--text-primary);
            font-size: 0.95rem;
            letter-spacing: -0.5px;
        }

        .sidebar.collapsed .sidebar-brand {
            display: none;
        }

        .collapse-toggle {
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 0.75rem;
            cursor: pointer;
            color: var(--primary);
            font-size: 1rem;
            background: none;
            border: none;
            transition: all 0.3s ease;
            margin-left: auto;
            flex-shrink: 0;
        }

        .collapse-toggle:hover {
            color: var(--accent);
            transform: scale(1.1);
        }

        .collapse-toggle i {
            transition: transform 0.3s ease;
            font-size: 1rem;
        }

        .sidebar.collapsed .collapse-toggle i {
            transform: rotate(180deg);
        }

        /* ===== SIDEBAR MENU ===== */
        .sidebar-menu {
            list-style: none;
            padding: 1rem 0.75rem;
        }

        .sidebar-title {
            padding: 1rem 0.75rem 0.5rem 0.75rem;
            font-size: 0.7rem;
            font-weight: 700;
            text-transform: uppercase;
            color: var(--text-muted);
            letter-spacing: 1px;
            margin-top: 1rem;
        }

        .sidebar-menu li {
            margin-bottom: 0.5rem;
        }

        .sidebar-menu a {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            padding: 0.75rem;
            color: var(--text-secondary);
            text-decoration: none;
            border-radius: 10px;
            transition: all 0.3s ease;
            font-weight: 500;
            font-size: 0.9rem;
            position: relative;
            overflow: hidden;
        }

        .sidebar-menu a::before {
            content: '';
            position: absolute;
            left: 0;
            width: 3px;
            height: 0;
            background: linear-gradient(180deg, var(--primary), var(--accent));
            transition: height 0.3s ease;
        }

        .sidebar-menu a:hover {
            color: var(--primary);
            background: rgba(15, 90, 158, 0.08);
        }

        .sidebar-menu a:hover::before {
            height: 100%;
        }

        .sidebar-menu a.active {
            color: var(--accent);
            background: linear-gradient(90deg, rgba(15, 90, 158, 0.15) 0%, transparent 100%);
            border-left: 3px solid var(--accent);
            padding-left: calc(0.75rem - 3px);
        }

        .sidebar-menu a.active::before {
            height: 100%;
        }

        .sidebar-menu i {
            width: 20px;
            text-align: center;
            font-size: 1rem;
        }

        /* Submenu */
        .sidebar-submenu {
            list-style: none;
            padding: 0.25rem 0 0.25rem 2.5rem;
            display: none;
        }

        .sidebar-submenu.open {
            display: block;
        }

        .sidebar-submenu li {
            margin-bottom: 0.25rem;
        }

        .sidebar-submenu a {
            padding: 0.5rem 0.75rem;
            font-size: 0.82rem;
            border-radius: 8px;
            color: var(--text-muted);
        }

        .sidebar-submenu a:hover {
            color: var(--primary);
            background: rgba(15, 90, 158, 0.06);
        }

        .sidebar-submenu a.active {
            color: var(--accent);
            background: rgba(15, 90, 158, 0.1);
        }

        .has-submenu>a .submenu-arrow {
            margin-left: auto;
            font-size: 0.75rem;
            transition: transform 0.3s ease;
        }

        .has-submenu.open>a .submenu-arrow {
            transform: rotate(90deg);
        }

        .sidebar.collapsed .sidebar-title {
            display: none;
        }

        .sidebar.collapsed .sidebar-menu a span {
            display: none;
        }

        .sidebar.collapsed .sidebar-menu a {
            justify-content: center;
            padding: 0.75rem;
        }

        .sidebar.collapsed .sidebar-menu i {
            width: 24px;
        }

        .sidebar.collapsed .sidebar-submenu {
            display: none !important;
        }

        /* ===== MAIN CONTENT ===== */
        .container-main {
            margin-left: 280px;
            margin-top: 60px;
            min-height: calc(100vh - 60px);
            padding: 2.5rem;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .sidebar.collapsed~.container-main {
            margin-left: 80px;
        }

        @media (max-width: 768px) {
            .navbar {
                height: 60px;
            }

            .navbar-content {
                padding: 0 1rem;
            }

            .container-main {
                margin-left: 0;
                padding: 1.5rem 1rem;
            }

            .sidebar {
                width: 75vw;
                max-width: 300px;
            }

            .sidebar.collapsed {
                width: 75vw;
                max-width: 300px;
            }

            .sidebar.collapsed .sidebar-menu a span {
                display: inline;
            }

            .sidebar.collapsed .sidebar-menu a {
                justify-content: flex-start;
                padding: 0.75rem;
            }

            .sidebar.collapsed .sidebar-title {
                display: block;
            }

            .collapse-toggle {
                display: none;
            }
        }

        @media (max-width: 480px) {
            .container-main {
                padding: 1rem;
            }
        }

        /* ===== PAGE HEADER ===== */
        .page-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 2rem;
            gap: 2rem;
        }

        .header-content h1 {
            font-size: 1.8rem;
            font-weight: 800;
            color: var(--text-primary);
            margin-bottom: 0.35rem;
            font-family: 'Poppins', sans-serif;
            letter-spacing: -0.5px;
        }

        .header-content p {
            font-size: 0.9rem;
            color: var(--text-secondary);
            font-weight: 500;
        }

        /* ===== BUTTONS ===== */
        .btn {
            padding: 0.65rem 1.25rem;
            border-radius: 10px;
            border: none;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            font-size: 0.875rem;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            text-decoration: none;
        }

        .btn-primary {
            background: linear-gradient(135deg, var(--primary) 0%, var(--accent) 100%);
            color: white;
            box-shadow: 0 4px 15px rgba(15, 90, 158, 0.3);
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 24px rgba(15, 90, 158, 0.4);
            color: white;
        }

        /* ===== SCROLLBAR ===== */
        ::-webkit-scrollbar {
            width: 8px;
            height: 8px;
        }

        ::-webkit-scrollbar-track {
            background: rgba(15, 90, 158, 0.05);
            border-radius: 10px;
        }

        ::-webkit-scrollbar-thumb {
            background: linear-gradient(180deg, var(--primary), var(--accent));
            border-radius: 10px;
        }

        /* ===== SIDEBAR OVERLAY ===== */
        .sidebar-overlay {
            display: none;
            position: fixed;
            top: 60px;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(0, 0, 0, 0.3);
            z-index: 998;
        }

        .sidebar-overlay.show {
            display: block;
        }

        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(20px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
    </style>
    <link href="{{ asset('admin/admin.css') }}" rel="stylesheet">
</head>

<body>
    <a class="skip-link" href="#main-content">Skip to content</a>
    <!-- NAVBAR -->
    <nav class="navbar" aria-label="Admin toolbar">
        <div class="navbar-content">
            <div class="navbar-left">
                <button class="navbar-action toggle-sidebar" id="toggleBtn" type="button"
                    aria-label="Open navigation" aria-controls="sidebar" aria-expanded="false">
                    <x-tabler-menu-2 />
                </button>
                <div class="toolbar-context">
                    <span>Admin workspace</span>
                    <strong>@yield('title', 'Dashboard')</strong>
                </div>
            </div>
            <div class="navbar-right">
                <a class="view-site" href="/" target="_blank" rel="noopener">
                    <x-tabler-external-link />
                    <span>View website</span>
                </a>

                <div style="position: relative;">
                    <button class="profile-trigger" id="profileBtn" type="button" aria-label="Open account menu"
                        aria-haspopup="true" aria-expanded="false">
                        <span class="profile-avatar">{{ strtoupper(substr(auth()->user()->name ?? 'A', 0, 1)) }}</span>
                        <span class="profile-copy">
                            <strong>{{ auth()->user()->name ?? 'Admin' }}</strong>
                            <small>Administrator</small>
                        </span>
                        <x-tabler-chevron-down />
                    </button>
                    <div class="dropdown-menu profile" id="profileDropdown">
                        <div class="dropdown-header">Signed in as</div>
                        <div style="padding: 1rem 1.25rem; border-bottom: 2px solid var(--border);">
                            <div style="font-weight: 600; color: var(--text-primary);">
                                {{ auth()->user()->name ?? 'Admin User' }}</div>
                            <div style="font-size: 0.85rem; color: var(--text-secondary); margin-top: 0.25rem;">
                                {{ auth()->user()->email ?? '' }}</div>
                        </div>
                        <a href="{{ route('settings.index') }}" class="dropdown-item"><x-tabler-adjustments /> Site settings</a>
                        <div class="dropdown-divider"></div>
                        <a href="{{ route('logout') }}" class="dropdown-item danger"
                            onclick="event.preventDefault(); document.getElementById('logout-form-profile').submit();">
                            <x-tabler-logout /> Sign Out
                        </a>
                        <form id="logout-form-profile" action="{{ route('logout') }}" method="POST" class="d-none">
                            @csrf</form>
                    </div>
                </div>

            </div>
        </div>
    </nav>

    <!-- SIDEBAR OVERLAY -->
    <div class="sidebar-overlay" id="overlay"></div>

    <!-- SIDEBAR -->
    <aside class="sidebar" id="sidebar">
        <div class="sidebar-header">
            <div class="sidebar-brand">
                <a href="{{ route('dashboard') }}" aria-label="{{ config('cms.company_name') }} dashboard">
                    @php
                        $adminLogo = setting('branding.admin_logo') ?: setting('branding.logo');
                        $adminLogoUrl = $adminLogo ? asset('storage/'.$adminLogo) : asset('admin/dummy-logo.svg');
                    @endphp
                    <img src="{{ $adminLogoUrl }}" alt="{{ setting('company.name', config('cms.company_name')) }}">
                </a>
            </div>
            <button class="collapse-toggle" id="collapseToggle" type="button" title="Collapse sidebar"
                aria-label="Collapse navigation" aria-controls="sidebar" aria-expanded="true">
                <x-tabler-chevron-left />
            </button>
        </div>

        <ul class="sidebar-menu">

            {{-- Dashboard --}}
            <li>
                <a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard') ? 'active' : '' }}">
                    <x-tabler-home />
                    <span>Dashboard</span>
                </a>
            </li>

            {{-- Slider --}}
            <li>
                <a href="{{ route('sliders.index') }}" class="{{ request()->routeIs('sliders.*') ? 'active' : '' }}">
                    <x-tabler-photo />
                    <span>Slider</span>
                </a>
            </li>

            {{-- About --}}
            <li>
                <a href="{{ route('about.index') }}" class="{{ request()->routeIs('about.*') ? 'active' : '' }}">
                    <x-tabler-info-circle />
                    <span>About Us</span>
                </a>
            </li>

             {{-- Gallery --}}
            <li>
                <a href="{{ route('gallery.index') }}" class="{{ request()->routeIs('gallery.*') ? 'active' : '' }}">
                    <x-tabler-photo />
                    <span>Home Gallery</span>
                </a>
            </li>

            {{-- Stories --}}
            <li class="{{ request()->routeIs('stories.*') ? 'open' : '' }}">
                <a href="{{ route('stories.index') }}"
                            class="{{ request()->routeIs('stories.index') ? 'active' : '' }}">
                    <x-tabler-book />
                    <span>Stories</span>
                </a>
            </li>

            {{-- Press & Media --}}
            <li class="{{ request()->routeIs('press-media.*') ? 'open' : '' }}">
                <a href="{{ route('press-media.index') }}"
                            class="{{ request()->routeIs('press-media.index') ? 'active' : '' }}">
                    <x-tabler-news />
                    <span>Press & Media</span>
                </a>
            </li>

            {{-- Projects --}}
            <li class="{{ request()->routeIs('projects.*') ? 'open' : '' }}">
                <a href="{{ route('projects.index') }}"
                            class="{{ request()->routeIs('projects.index') ? 'active' : '' }}">
                    <x-tabler-building />
                    <span>Projects</span>
                </a>
            </li>

            {{-- Amenity Templates --}}
            <li class="{{ request()->routeIs('amenities.*') ? 'open' : '' }}">
                <a href="{{ route('amenities.index') }}"
                            class="{{ request()->routeIs('amenities.*') ? 'active' : '' }}">
                    <x-tabler-layout-dashboard />
                    <span>Amenity</span>
                </a>
            </li>

            {{-- Pages --}}
            <li class="{{ request()->routeIs('pages.*') ? 'open' : '' }}">
                <a href="{{ route('pages.index') }}"
                            class="{{ request()->routeIs('pages.index') ? 'active' : '' }}">
                    <x-tabler-file-text />
                    <span>Pages</span>
                </a>
            </li>

            <li>
                <a href="{{ route('menus.index') }}" class="{{ request()->routeIs('menus.*') ? 'active' : '' }}">
                    <x-tabler-menu /><span>Navigation menus</span>
                </a>
            </li>

            {{-- Leads --}}
            <li>
                <a href="{{ route('leads.index') }}" class="{{ request()->routeIs('leads.*') ? 'active' : '' }}">
                    <x-tabler-users />
                    <span>Leads</span>
                </a>
            </li>

            <li>
                <a href="{{ route('media.index') }}" class="{{ request()->routeIs('media.*') ? 'active' : '' }}">
                    <x-tabler-movie /><span>Media library</span>
                </a>
            </li>

            {{-- Languages --}}
            <li>
                <a href="{{ route('languages.index') }}" class="{{ request()->routeIs('languages.*') ? 'active' : '' }}">
                    <x-tabler-language />
                    <span>Languages</span>
                </a>
            </li>

            {{-- Theme Settings --}}
            <li>
                <a href="{{ route('theme-settings.index') }}" class="{{ request()->routeIs('theme-settings.*') ? 'active' : '' }}">
                    <x-tabler-paint />
                    <span>Theme Settings</span>
                </a>
            </li>
            
            <li>
                <a href="{{ route('settings.index') }}" class="{{ request()->routeIs('settings.*') ? 'active' : '' }}">
                    <x-tabler-adjustments /><span>Site settings</span>
                </a>
            </li>
        </ul>
    </aside>

    <!-- MAIN CONTENT -->
    <main class="container-main" id="main-content" tabindex="-1">
        @yield('content')
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>

    @stack('scripts')

    <script>
        $(document).ready(function() {

            // ===== SIDEBAR COLLAPSE =====
            function loadCollapseState() {
                const isCollapsed = localStorage.getItem('sidebarCollapsed') === 'true';
                if (isCollapsed) $('#sidebar').addClass('collapsed');
            }

            $('#collapseToggle').click(function() {
                $('#sidebar').toggleClass('collapsed');
                const isCollapsed = $('#sidebar').hasClass('collapsed');
                localStorage.setItem('sidebarCollapsed', isCollapsed);
                $(this).attr('aria-expanded', !isCollapsed);
                $(this).attr('aria-label', isCollapsed ? 'Expand navigation' : 'Collapse navigation');
            });

            loadCollapseState();

            // ===== SUBMENU TOGGLE =====
            $('.has-submenu > a').click(function(e) {
                e.preventDefault();
                const parent = $(this).parent();
                const submenu = parent.find('.sidebar-submenu');
                const isOpen = parent.hasClass('open');

                $('.has-submenu').not(parent).removeClass('open').find('.sidebar-submenu').slideUp(200);
                parent.toggleClass('open', !isOpen);
                if (!isOpen) submenu.slideDown(200);
                else submenu.slideUp(200);
            });

            // Open submenu if active
            $('.has-submenu').each(function() {
                if ($(this).hasClass('open')) {
                    $(this).find('.sidebar-submenu').show();
                }
            });

            // ===== DROPDOWNS =====
            $('#profileBtn').click(function(e) {
                e.stopPropagation();
                const rect = this.getBoundingClientRect();
                $('#profileDropdown').css({
                    top: (rect.bottom + 10) + 'px',
                    right: (window.innerWidth - rect.right - 20) + 'px'
                }).toggleClass('show');
                $(this).attr('aria-expanded', $('#profileDropdown').hasClass('show'));
            });

            $(document).click(function() {
                $('.dropdown-menu').removeClass('show');
            });
            $('.dropdown-menu').click(function(e) {
                e.stopPropagation();
            });

            // ===== MOBILE SIDEBAR =====
            $('#toggleBtn').click(function() {
                $('#sidebar').toggleClass('hidden');
                $('#overlay').toggleClass('show');
                $(this).attr('aria-expanded', !$('#sidebar').hasClass('hidden'));
            });

            $('#overlay').click(function() {
                $('#sidebar').addClass('hidden');
                $('#overlay').removeClass('show');
                $('#toggleBtn').attr('aria-expanded', 'false');
            });

            if ($(window).width() <= 768) {
                $('#sidebar').addClass('hidden');
            }

            $('.sidebar-menu a').click(function() {
                if ($(window).width() <= 768) {
                    $('#sidebar').addClass('hidden');
                    $('#overlay').removeClass('show');
                }
            });

            // ===== TOASTR CONFIG =====
            toastr.options = {
                closeButton: true,
                progressBar: true,
                positionClass: 'toast-top-right',
                timeOut: 3000,
            };

            // Flash messages
            @if (session('success'))
                toastr.success('{{ session('success') }}');
            @endif
            @if (session('error'))
                toastr.error('{{ session('error') }}');
            @endif
            @if (session('warning'))
                toastr.warning('{{ session('warning') }}');
            @endif
        });
    </script>
    <style>
        /* Global CKEditor Custom Styles */
        .ck.ck-editor__main>.ck-editor__editable {
            min-height: 180px;
            border: 2px solid var(--border, #e5e7eb) !important;
            border-radius: 0 0 10px 10px !important;
            transition: all 0.2s;
            font-family: inherit;
            color: var(--text-primary, #1f2937);
        }

        .ck.ck-editor__main>.ck-editor__editable.ck-focused {
            border-color: var(--primary, #0f5a9e) !important;
            box-shadow: 0 0 0 3px rgba(15, 90, 158, 0.12) !important;
            outline: none !important;
        }

        .ck.ck-toolbar {
            border-radius: 10px 10px 0 0 !important;
            border: 2px solid var(--border, #e5e7eb) !important;
            border-bottom: 1px solid var(--border, #e5e7eb) !important;
            background: var(--surface-light, #f8fafc) !important;
            padding: 0.25rem 0.5rem !important;
        }

        .ck.ck-editor {
            border-radius: 10px !important;
            border: none !important;
        }

        .ck.ck-balloon-panel {
            z-index: 99999 !important;
        }

        .ck-rounded-corners .ck.ck-editor__top .ck-sticky-panel .ck-toolbar {
            border-radius: 10px 10px 0 0 !important;
        }
    </style>
    <!-- CKEditor 5 (Global) -->
    <script src="https://cdn.ckeditor.com/ckeditor5/41.4.2/classic/ckeditor.js"></script>
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            document.querySelectorAll('.ckeditor-classic').forEach((el) => {
                ClassicEditor.create(el, {
                    toolbar: ['heading', '|', 'bold', 'italic', 'link', 'bulletedList', 'numberedList', 'blockQuote', '|', 'undo', 'redo'],
                }).catch(error => { console.error(error); });
            });
        });
    </script>
</body>

</html>
