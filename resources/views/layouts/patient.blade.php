<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" dir="{{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', __('messages.patient_portal') . ' - ' . __('messages.brand_name'))</title>
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;500;600;700;800&family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <style>
        :root {
            --primary: #0f766e;
            --primary-dark: #115e59;
            --primary-light: #14b8a6;
            --primary-soft: #f0fdfa;
            --sidebar-bg: #0f172a;
            --sidebar-hover: #1e293b;
            --text-main: #0f172a;
            --text-muted: #64748b;
            --bg-body: #f8fafc;
            --bg-card: #ffffff;
            --border: #e2e8f0;
            --radius-sm: 8px;
            --radius-md: 12px;
            --radius-lg: 16px;
            --shadow-sm: 0 1px 3px rgba(0,0,0,0.05);
            --shadow-md: 0 4px 6px -1px rgba(0,0,0,0.07);
            --shadow-lg: 0 10px 15px -3px rgba(0,0,0,0.1);
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: {{ app()->getLocale() === 'ar' ? "'Cairo', sans-serif" : "'Plus Jakarta Sans', sans-serif" }};
            background-color: var(--bg-body);
            color: var(--text-main);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            overflow-x: hidden;
        }

        a { text-decoration: none; color: inherit; }

        /* Mobile Top Header (Visible only on < 992px) */
        .portal-mobile-navbar {
            display: none;
            position: sticky;
            top: 0;
            left: 0;
            right: 0;
            height: 60px;
            background: var(--sidebar-bg);
            color: #ffffff;
            align-items: center;
            justify-content: space-between;
            padding: 0 16px;
            z-index: 999;
            box-shadow: 0 2px 10px rgba(0,0,0,0.15);
        }
        .mobile-toggle-btn {
            background: rgba(255,255,255,0.1);
            border: 1px solid rgba(255,255,255,0.15);
            color: #ffffff;
            width: 40px;
            height: 40px;
            border-radius: var(--radius-sm);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.2rem;
            cursor: pointer;
            transition: all 0.2s;
        }
        .mobile-toggle-btn:hover {
            background: rgba(255,255,255,0.2);
        }
        .mobile-nav-brand {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 1.1rem;
            font-weight: 800;
            color: #ffffff;
        }
        .mobile-nav-brand i {
            color: var(--primary-light);
            font-size: 1.3rem;
        }

        /* Backdrop Overlay for Mobile Drawer */
        .sidebar-backdrop {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(15, 23, 42, 0.6);
            backdrop-filter: blur(2px);
            z-index: 1040;
            transition: opacity 0.3s ease;
        }
        .sidebar-backdrop.active {
            display: block;
        }

        /* Patient Portal Sidebar */
        .portal-sidebar {
            width: 280px;
            background: var(--sidebar-bg);
            color: #94a3b8;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            position: fixed;
            top: 0;
            bottom: 0;
            {{ app()->getLocale() === 'ar' ? 'right: 0;' : 'left: 0;' }}
            z-index: 1050;
            transition: transform 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            overflow-y: auto;
        }

        .portal-brand {
            padding: 24px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            color: #ffffff;
            font-size: 1.25rem;
            font-weight: 800;
            border-bottom: 1px solid rgba(255,255,255,0.08);
        }
        .portal-brand-content {
            display: flex;
            align-items: center;
            gap: 12px;
        }
        .portal-brand i { color: var(--primary-light); font-size: 1.6rem; }
        
        .mobile-close-btn {
            display: none;
            background: transparent;
            border: none;
            color: #94a3b8;
            font-size: 1.3rem;
            cursor: pointer;
            padding: 6px;
        }
        .mobile-close-btn:hover { color: #ffffff; }

        .portal-user-info {
            padding: 18px 24px;
            background: rgba(255,255,255,0.03);
            display: flex;
            align-items: center;
            gap: 12px;
            border-bottom: 1px solid rgba(255,255,255,0.08);
        }
        .patient-avatar {
            width: 44px;
            height: 44px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--primary), var(--primary-light));
            display: flex;
            align-items: center;
            justify-content: center;
            color: #ffffff;
            font-weight: 700;
            font-size: 1.1rem;
            flex-shrink: 0;
        }

        .sidebar-menu {
            list-style: none;
            padding: 20px 14px;
            display: flex;
            flex-direction: column;
            gap: 6px;
            flex-grow: 1;
        }
        .sidebar-item a {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px 16px;
            border-radius: var(--radius-sm);
            font-weight: 600;
            font-size: 0.95rem;
            color: #cbd5e1;
            transition: all 0.2s ease;
        }
        .sidebar-item a:hover {
            background: var(--sidebar-hover);
            color: #ffffff;
        }
        .sidebar-item.active a {
            background: var(--primary);
            color: #ffffff;
            box-shadow: 0 4px 12px rgba(15, 118, 110, 0.3);
        }

        .sidebar-footer {
            padding: 20px 24px;
            border-top: 1px solid rgba(255,255,255,0.08);
        }

        /* Main Content Wrapper */
        .portal-main {
            flex-grow: 1;
            {{ app()->getLocale() === 'ar' ? 'margin-right: 280px;' : 'margin-left: 280px;' }}
            padding: 30px 40px;
            min-height: 100vh;
            transition: margin 0.3s ease;
        }

        .portal-top-bar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 16px;
            margin-bottom: 25px;
            padding-bottom: 18px;
            border-bottom: 1px solid var(--border);
        }
        .portal-top-title h1 {
            font-size: 1.6rem;
            font-weight: 800;
            color: #0f172a;
            line-height: 1.3;
        }
        .portal-top-title p {
            color: #64748b;
            font-size: 0.9rem;
            margin-top: 4px;
        }

        /* Responsive Cards & Grids */
        .card {
            background: var(--bg-card);
            border: 1px solid var(--border);
            border-radius: var(--radius-md);
            padding: 24px;
            box-shadow: var(--shadow-sm);
            margin-bottom: 24px;
        }
        .card-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 12px;
            margin-bottom: 20px;
            padding-bottom: 12px;
            border-bottom: 1px solid #f1f5f9;
        }
        .card-title {
            font-size: 1.15rem;
            font-weight: 700;
            color: #1e293b;
        }

        /* Buttons */
        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 10px 18px;
            border-radius: var(--radius-sm);
            font-size: 0.9rem;
            font-weight: 600;
            cursor: pointer;
            border: 1px solid transparent;
            transition: all 0.2s ease;
            white-space: nowrap;
            touch-action: manipulation;
        }
        .btn-sm { padding: 7px 14px; font-size: 0.82rem; }
        .btn-primary { background: var(--primary); color: #fff; }
        .btn-primary:hover { background: var(--primary-dark); }
        .btn-outline { background: transparent; border-color: var(--border); color: #334155; }
        .btn-outline:hover { background: #f8fafc; border-color: #cbd5e1; }
        .btn-danger { background: #ef4444; color: #fff; }
        .btn-danger:hover { background: #dc2626; }

        /* Badges */
        .badge {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            padding: 4px 10px;
            border-radius: 20px;
            font-size: 0.75rem;
            font-weight: 600;
        }
        .badge-success { background: #dcfce7; color: #166534; }
        .badge-warning { background: #fef3c7; color: #92400e; }
        .badge-danger { background: #fee2e2; color: #991b1b; }
        .badge-primary { background: #ccfbf1; color: #115e59; }
        .badge-secondary { background: #f1f5f9; color: #475569; }

        /* Alerts */
        .alert {
            padding: 14px 18px;
            border-radius: var(--radius-sm);
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 12px;
            font-weight: 500;
            font-size: 0.95rem;
        }
        .alert-success { background: #ecfdf5; color: #065f46; border: 1px solid #a7f3d0; }
        .alert-danger { background: #fef2f2; color: #991b1b; border: 1px solid #fecaca; }

        /* Responsive Form Controls */
        .form-label {
            display: block;
            font-size: 0.85rem;
            font-weight: 700;
            color: #334155;
            margin-bottom: 6px;
        }
        .bar-input, .bar-select {
            width: 100%;
            padding: 11px 14px;
            border: 1px solid var(--border);
            border-radius: var(--radius-sm);
            font-size: 0.95rem;
            background: #ffffff;
            font-family: inherit;
            color: #0f172a;
            transition: border-color 0.2s, box-shadow 0.2s;
        }
        .bar-input:focus, .bar-select:focus {
            outline: none;
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(15, 118, 110, 0.15);
        }

        /* Responsive Tables Wrapper */
        .table-responsive {
            width: 100%;
            overflow-x: auto;
            -webkit-overflow-scrolling: touch;
            margin-bottom: 12px;
        }
        .table-responsive table {
            min-width: 600px;
            width: 100%;
            border-collapse: collapse;
        }

        /* Responsive Grid Helper Utilities */
        .portal-grid-2 {
            display: grid;
            grid-template-columns: 1.2fr 1fr;
            gap: 24px;
        }
        .form-grid-2 {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 18px;
        }
        .form-grid-3 {
            display: grid;
            grid-template-columns: 1fr 1fr 1fr;
            gap: 18px;
        }
        .kpi-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 20px;
            margin-bottom: 25px;
        }

        /* Mobile & Tablet Breakpoints */
        @media (max-width: 992px) {
            .portal-mobile-navbar {
                display: flex;
            }
            .portal-sidebar {
                {{ app()->getLocale() === 'ar' ? 'transform: translateX(100%);' : 'transform: translateX(-100%);' }}
                box-shadow: var(--shadow-lg);
            }
            .portal-sidebar.mobile-open {
                transform: translateX(0);
            }
            .mobile-close-btn {
                display: block;
            }
            .portal-main {
                margin-left: 0 !important;
                margin-right: 0 !important;
                padding: 20px 16px;
                width: 100%;
            }
            .portal-grid-2 {
                grid-template-columns: 1fr;
            }
            .form-grid-2 {
                grid-template-columns: 1fr;
            }
            .form-grid-3 {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 640px) {
            .portal-top-bar {
                flex-direction: column;
                align-items: flex-start;
            }
            .portal-top-bar .btn {
                width: 100%;
            }
            .portal-top-title h1 {
                font-size: 1.35rem;
            }
            .card {
                padding: 18px 14px;
                border-radius: var(--radius-sm);
            }
            .kpi-grid {
                grid-template-columns: 1fr;
                gap: 14px;
            }
            .table-responsive table {
                min-width: 520px;
            }
        }
    </style>
    @stack('styles')
</head>
<body>

    <!-- Mobile Sticky Top Bar -->
    <header class="portal-mobile-navbar">
        <button type="button" class="mobile-toggle-btn" id="btn-mobile-sidebar-toggle" aria-label="Toggle Navigation Menu">
            <i class="fa-solid fa-bars"></i>
        </button>
        <a href="{{ route('home') }}" class="mobile-nav-brand">
            <i class="fa-solid fa-heart-pulse"></i>
            <span>{{ __('messages.brand_name') }}</span>
        </a>
        <div style="display: flex; align-items: center; gap: 8px;">
            <a href="{{ route('lang.switch', app()->getLocale() === 'ar' ? 'en' : 'ar') }}" class="btn btn-outline btn-sm" style="color: #ffffff; border-color: rgba(255,255,255,0.2); padding: 5px 10px; font-size: 0.75rem;">
                {{ app()->getLocale() === 'ar' ? 'EN' : 'عربي' }}
            </a>
            @if(Auth::guard('patient')->check())
                <div class="patient-avatar" style="width: 32px; height: 32px; font-size: 0.85rem;">
                    {{ strtoupper(substr(Auth::guard('patient')->user()->name, 0, 1)) }}
                </div>
            @endif
        </div>
    </header>

    <!-- Overlay Backdrop -->
    <div class="sidebar-backdrop" id="sidebar-backdrop"></div>

    <!-- Slide-in Portal Sidebar -->
    <aside class="portal-sidebar" id="portal-sidebar">
        <div>
            <div class="portal-brand">
                <a href="{{ route('home') }}" class="portal-brand-content">
                    <i class="fa-solid fa-heart-pulse"></i>
                    <span>{{ __('messages.brand_name') }}</span>
                </a>
                <button type="button" class="mobile-close-btn" id="btn-mobile-sidebar-close" aria-label="Close Menu">
                    <i class="fa-solid fa-xmark"></i>
                </button>
            </div>

            @if(Auth::guard('patient')->check())
                <div class="portal-user-info">
                    <div class="patient-avatar">
                        {{ strtoupper(substr(Auth::guard('patient')->user()->name, 0, 1)) }}
                    </div>
                    <div style="overflow: hidden;">
                        <div style="font-weight: 700; color: #f8fafc; font-size: 0.95rem; text-overflow: ellipsis; white-space: nowrap; overflow: hidden;">
                            {{ Auth::guard('patient')->user()->name }}
                        </div>
                        <div style="font-size: 0.8rem; color: #94a3b8;">
                            {{ Auth::guard('patient')->user()->phone }}
                        </div>
                    </div>
                </div>
            @endif

            <ul class="sidebar-menu">
                <li class="sidebar-item {{ request()->routeIs('patient.dashboard') ? 'active' : '' }}">
                    <a href="{{ route('patient.dashboard') }}">
                        <i class="fa-solid fa-chart-pie"></i>
                        <span>{{ __('messages.my_dashboard') }}</span>
                    </a>
                </li>
                <li class="sidebar-item {{ request()->routeIs('patient.appointments*') ? 'active' : '' }}">
                    <a href="{{ route('patient.appointments') }}">
                        <i class="fa-regular fa-calendar-check"></i>
                        <span>{{ __('messages.my_appointments') }}</span>
                    </a>
                </li>
                <li class="sidebar-item {{ request()->routeIs('patient.records*') ? 'active' : '' }}">
                    <a href="{{ route('patient.records') }}">
                        <i class="fa-solid fa-file-medical"></i>
                        <span>{{ __('messages.my_records') }}</span>
                    </a>
                </li>
                <li class="sidebar-item {{ request()->routeIs('patient.invoices*') ? 'active' : '' }}">
                    <a href="{{ route('patient.invoices') }}">
                        <i class="fa-solid fa-receipt"></i>
                        <span>{{ __('messages.my_invoices') }}</span>
                    </a>
                </li>
                <li class="sidebar-item {{ request()->routeIs('patient.profile') ? 'active' : '' }}">
                    <a href="{{ route('patient.profile') }}">
                        <i class="fa-regular fa-id-card"></i>
                        <span>{{ __('messages.my_profile') }}</span>
                    </a>
                </li>
                <li class="sidebar-item" style="margin-top: 15px;">
                    <a href="{{ route('booking.index') }}" style="background: rgba(20, 184, 166, 0.18); color: #2dd4bf; border: 1px solid rgba(45, 212, 191, 0.3);">
                        <i class="fa-solid fa-plus-circle"></i>
                        <span>{{ __('messages.book_appointment') }}</span>
                    </a>
                </li>
            </ul>
        </div>

        <div class="sidebar-footer">
            <div style="display: flex; gap: 10px; margin-bottom: 12px;">
                <a href="{{ route('lang.switch', app()->getLocale() === 'ar' ? 'en' : 'ar') }}" class="btn btn-outline" style="color: #cbd5e1; border-color: #334155; width: 100%; justify-content: center; font-size: 0.82rem;">
                    <i class="fa-solid fa-globe"></i> <span>{{ __('messages.switch_language') }}</span>
                </a>
            </div>
            <form action="{{ route('patient.logout') }}" method="POST">
                @csrf
                <button type="submit" class="btn btn-outline" style="color: #ef4444; border-color: rgba(239, 68, 68, 0.3); width: 100%; justify-content: center;">
                    <i class="fa-solid fa-arrow-right-from-bracket"></i> <span>{{ __('messages.logout') }}</span>
                </button>
            </form>
        </div>
    </aside>

    <!-- Main Content Body -->
    <main class="portal-main">
        <!-- Flash Alerts -->
        @if(session('success'))
            <div class="alert alert-success">
                <i class="fa-solid fa-circle-check"></i>
                <span>{{ session('success') }}</span>
            </div>
        @endif
        @if(session('error'))
            <div class="alert alert-danger">
                <i class="fa-solid fa-triangle-exclamation"></i>
                <span>{{ session('error') }}</span>
            </div>
        @endif

        @yield('content')
    </main>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const toggleBtn = document.getElementById('btn-mobile-sidebar-toggle');
            const closeBtn = document.getElementById('btn-mobile-sidebar-close');
            const sidebar = document.getElementById('portal-sidebar');
            const backdrop = document.getElementById('sidebar-backdrop');

            function openSidebar() {
                if (sidebar) sidebar.classList.add('mobile-open');
                if (backdrop) backdrop.classList.add('active');
                document.body.style.overflow = 'hidden';
            }

            function closeSidebar() {
                if (sidebar) sidebar.classList.remove('mobile-open');
                if (backdrop) backdrop.classList.remove('active');
                document.body.style.overflow = '';
            }

            if (toggleBtn) toggleBtn.addEventListener('click', openSidebar);
            if (closeBtn) closeBtn.addEventListener('click', closeSidebar);
            if (backdrop) backdrop.addEventListener('click', closeSidebar);

            // Close sidebar when clicking any navigation link on mobile
            const navLinks = document.querySelectorAll('.sidebar-menu a');
            navLinks.forEach(function(link) {
                link.addEventListener('click', function() {
                    if (window.innerWidth <= 992) {
                        closeSidebar();
                    }
                });
            });
        });
    </script>
    @stack('scripts')
</body>
</html>
