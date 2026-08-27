<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" dir="{{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', __('messages.brand_name') . ' - ' . __('messages.tagline'))</title>
    
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;500;600;700;800&family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    <!-- Font Awesome Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <style>
        :root {
            --primary: #0f766e;
            --primary-dark: #115e59;
            --primary-light: #14b8a6;
            --primary-soft: #f0fdfa;
            --accent: #d97706;
            --accent-soft: #fef3c7;
            --text-main: #0f172a;
            --text-muted: #64748b;
            --bg-body: #f8fafc;
            --bg-card: #ffffff;
            --border: #e2e8f0;
            --radius-sm: 8px;
            --radius-md: 12px;
            --radius-lg: 18px;
            --shadow-sm: 0 1px 2px rgba(0,0,0,0.05);
            --shadow-md: 0 4px 6px -1px rgba(0,0,0,0.07), 0 2px 4px -2px rgba(0,0,0,0.05);
            --shadow-lg: 0 10px 25px -5px rgba(15, 118, 110, 0.12), 0 8px 10px -6px rgba(0,0,0,0.04);
            --shadow-glow: 0 0 20px rgba(20, 184, 166, 0.3);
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
            line-height: 1.6;
            overflow-x: hidden;
        }

        a {
            text-decoration: none;
            color: inherit;
            transition: all 0.2s ease;
        }

        /* Top Notification Bar */
        .top-bar {
            background: linear-gradient(135deg, #0f172a, #1e293b);
            color: #cbd5e1;
            font-size: 0.85rem;
            padding: 8px 0;
            border-bottom: 1px solid rgba(255,255,255,0.08);
        }
        .top-bar-container {
            max-width: 1240px;
            margin: 0 auto;
            padding: 0 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 10px;
        }
        .top-bar-info {
            display: flex;
            gap: 20px;
            align-items: center;
        }
        .top-bar-item {
            display: flex;
            align-items: center;
            gap: 6px;
        }
        .top-bar-item i {
            color: var(--primary-light);
        }
        .top-bar-actions {
            display: flex;
            align-items: center;
            gap: 15px;
        }
        .crm-badge-status {
            background: rgba(20, 184, 166, 0.15);
            color: #2dd4bf;
            border: 1px solid rgba(45, 212, 191, 0.3);
            padding: 3px 8px;
            border-radius: 20px;
            font-size: 0.75rem;
            display: flex;
            align-items: center;
            gap: 5px;
        }
        .status-dot {
            width: 7px;
            height: 7px;
            border-radius: 50%;
            background-color: #2dd4bf;
            animation: pulse-dot 2s infinite;
        }
        @keyframes pulse-dot {
            0% { opacity: 1; transform: scale(1); }
            50% { opacity: 0.4; transform: scale(1.3); }
            100% { opacity: 1; transform: scale(1); }
        }

        /* Header Navigation */
        .main-header {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(12px);
            position: sticky;
            top: 0;
            z-index: 1000;
            border-bottom: 1px solid var(--border);
            box-shadow: var(--shadow-sm);
        }
        .nav-container {
            max-width: 1240px;
            margin: 0 auto;
            padding: 12px 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
        }
        .brand-logo {
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 1.35rem;
            font-weight: 800;
            color: var(--primary);
            letter-spacing: -0.5px;
            white-space: nowrap;
        }
        .brand-logo i {
            font-size: 1.7rem;
            color: var(--primary-light);
        }
        .nav-links {
            display: flex;
            gap: 22px;
            list-style: none;
            align-items: center;
        }
        .nav-link {
            font-size: 0.95rem;
            font-weight: 600;
            color: #334155;
            padding: 6px 4px;
            position: relative;
        }
        .nav-link:hover, .nav-link.active {
            color: var(--primary);
        }
        .nav-link.active::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            height: 2px;
            background: var(--primary);
            border-radius: 2px;
        }
        .nav-actions {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        /* Mobile Hamburger Button */
        .mobile-hamburger-btn {
            display: none;
            background: #f1f5f9;
            border: 1px solid var(--border);
            color: var(--text-main);
            width: 42px;
            height: 42px;
            border-radius: var(--radius-sm);
            align-items: center;
            justify-content: center;
            font-size: 1.2rem;
            cursor: pointer;
            transition: all 0.2s;
        }
        .mobile-hamburger-btn:hover {
            background: var(--primary-soft);
            color: var(--primary);
            border-color: var(--primary-light);
        }

        /* Mobile Drawer & Backdrop */
        .app-mobile-backdrop {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(15, 23, 42, 0.65);
            backdrop-filter: blur(2px);
            z-index: 1040;
        }
        .app-mobile-backdrop.active {
            display: block;
        }
        .app-mobile-drawer {
            position: fixed;
            top: 0;
            bottom: 0;
            {{ app()->getLocale() === 'ar' ? 'right: 0;' : 'left: 0;' }}
            width: 310px;
            max-width: 85vw;
            background: #ffffff;
            z-index: 1050;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            box-shadow: 0 0 30px rgba(0,0,0,0.25);
            transform: {{ app()->getLocale() === 'ar' ? 'translateX(100%)' : 'translateX(-100%)' }};
            transition: transform 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            overflow-y: auto;
        }
        .app-mobile-drawer.open {
            transform: translateX(0);
        }
        .drawer-header {
            padding: 20px;
            border-bottom: 1px solid var(--border);
            display: flex;
            align-items: center;
            justify-content: space-between;
            background: #f8fafc;
        }
        .drawer-close-btn {
            background: #e2e8f0;
            border: none;
            color: #475569;
            width: 36px;
            height: 36px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.1rem;
            cursor: pointer;
            transition: all 0.2s;
        }
        .drawer-close-btn:hover {
            background: #fee2e2;
            color: #991b1b;
        }
        .drawer-body {
            padding: 20px;
            flex-grow: 1;
            display: flex;
            flex-direction: column;
            gap: 20px;
        }
        .drawer-links {
            list-style: none;
            display: flex;
            flex-direction: column;
            gap: 4px;
        }
        .drawer-link {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px 14px;
            border-radius: var(--radius-sm);
            font-size: 0.95rem;
            font-weight: 600;
            color: #334155;
            transition: all 0.2s ease;
        }
        .drawer-link:hover, .drawer-link.active {
            background: var(--primary-soft);
            color: var(--primary);
        }
        .drawer-link i {
            width: 20px;
            text-align: center;
            color: var(--primary);
        }
        .drawer-footer {
            padding: 20px;
            border-top: 1px solid var(--border);
            background: #f8fafc;
            display: flex;
            flex-direction: column;
            gap: 12px;
            font-size: 0.85rem;
            color: var(--text-muted);
        }

        /* Buttons */
        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 9px 18px;
            border-radius: var(--radius-sm);
            font-size: 0.9rem;
            font-weight: 600;
            cursor: pointer;
            border: 1px solid transparent;
            transition: all 0.2s ease;
            white-space: nowrap;
            touch-action: manipulation;
        }
        .btn-primary {
            background-color: var(--primary);
            color: #ffffff;
        }
        .btn-primary:hover {
            background-color: var(--primary-dark);
            box-shadow: 0 4px 12px rgba(15, 118, 110, 0.25);
            transform: translateY(-1px);
        }
        .btn-outline {
            background-color: transparent;
            border-color: var(--primary);
            color: var(--primary);
        }
        .btn-outline:hover {
            background-color: var(--primary-soft);
        }
        .btn-accent {
            background-color: var(--accent);
            color: #fff;
        }
        .btn-accent:hover {
            background-color: #b45309;
        }
        .btn-lang {
            background: #f1f5f9;
            color: #1e293b;
            padding: 6px 12px;
            font-size: 0.85rem;
            border-radius: 20px;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            font-weight: 600;
        }
        .btn-lang:hover {
            background: #e2e8f0;
        }

        /* Layout Container */
        .page-wrapper {
            min-height: calc(100vh - 350px);
        }

        /* Alerts & Flash Messages */
        .alert-container {
            max-width: 1240px;
            margin: 15px auto 0;
            padding: 0 20px;
        }
        .alert {
            padding: 14px 18px;
            border-radius: var(--radius-sm);
            margin-bottom: 15px;
            display: flex;
            align-items: center;
            gap: 12px;
            font-weight: 500;
            font-size: 0.95rem;
        }
        .alert-success {
            background-color: #ecfdf5;
            color: #065f46;
            border: 1px solid #a7f3d0;
        }
        .alert-danger {
            background-color: #fef2f2;
            color: #991b1b;
            border: 1px solid #fecaca;
        }
        .alert-info {
            background-color: #f0f9ff;
            color: #075985;
            border: 1px solid #bae6fd;
        }

        /* Badges */
        .badge {
            display: inline-flex;
            align-items: center;
            gap: 5px;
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

        /* Floating WhatsApp & Call Tools */
        .floating-contact-tools {
            position: fixed;
            bottom: 25px;
            {{ app()->getLocale() === 'ar' ? 'left: 20px;' : 'right: 20px;' }}
            display: flex;
            flex-direction: column;
            gap: 12px;
            z-index: 999;
        }
        .floating-btn {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #fff;
            font-size: 1.4rem;
            box-shadow: 0 6px 16px rgba(0,0,0,0.18);
            cursor: pointer;
            transition: all 0.3s cubic-bezier(0.34, 1.56, 0.64, 1);
        }
        .floating-btn:hover {
            transform: scale(1.1);
        }
        .floating-whatsapp {
            background: linear-gradient(135deg, #25d366, #128c7e);
        }
        .floating-call {
            background: linear-gradient(135deg, #0284c7, #0369a1);
        }

        /* Footer */
        .main-footer {
            background: #0f172a;
            color: #94a3b8;
            padding: 60px 0 25px;
            border-top: 1px solid #1e293b;
            margin-top: 60px;
        }
        .footer-container {
            max-width: 1240px;
            margin: 0 auto;
            padding: 0 20px;
            display: grid;
            grid-template-columns: 2fr 1fr 1fr 1.5fr;
            gap: 40px;
        }
        .footer-col h4 {
            color: #f8fafc;
            font-size: 1.1rem;
            margin-bottom: 20px;
            font-weight: 700;
        }
        .footer-links {
            list-style: none;
            display: flex;
            flex-direction: column;
            gap: 10px;
        }
        .footer-links a:hover {
            color: var(--primary-light);
            padding-{{ app()->getLocale() === 'ar' ? 'right' : 'left' }}: 5px;
        }
        .footer-bottom {
            max-width: 1240px;
            margin: 40px auto 0;
            padding: 20px 20px 0;
            border-top: 1px solid #1e293b;
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-size: 0.85rem;
            flex-wrap: wrap;
            gap: 15px;
        }

        /* Responsive Breakpoints */
        @media (max-width: 992px) {
            .nav-links { display: none; }
            .mobile-hamburger-btn { display: flex; }
            .footer-container { grid-template-columns: 1fr 1fr; gap: 30px; }
            .top-bar-info { gap: 12px; }
        }
        @media (max-width: 640px) {
            .nav-actions .btn-outline { display: none; }
            .nav-actions .btn-primary { padding: 7px 12px; font-size: 0.82rem; }
            .brand-logo { font-size: 1.15rem; }
            .brand-logo i { font-size: 1.4rem; }
            .footer-container { grid-template-columns: 1fr; gap: 25px; }
            .top-bar { display: none; }
            .footer-bottom { flex-direction: column; text-align: center; }
            .floating-contact-tools { bottom: 15px; }
            .floating-btn { width: 44px; height: 44px; font-size: 1.2rem; }
        }
    </style>
    @stack('styles')
</head>
<body>

    <!-- Top Bar with Real-time Clinic Hours & CRM Status -->
    <div class="top-bar">
        <div class="top-bar-container">
            <div class="top-bar-info">
                <div class="top-bar-item">
                    <i class="fa-solid fa-clock"></i>
                    <span>{{ __('messages.opening_hours', ['hours' => '8:00 AM - 10:00 PM']) }}</span>
                </div>
                <div class="top-bar-item">
                    <i class="fa-solid fa-phone"></i>
                    <a href="tel:{{ env('CLINIC_PHONE', '+97148002798') }}" onclick="trackCall('{{ env('CLINIC_PHONE', '+97148002798') }}')">
                        {{ env('CLINIC_PHONE', '+971 4 800 2798') }}
                    </a>
                </div>
            </div>
            <div class="top-bar-actions">
                <div class="crm-badge-status" title="Clinic CRM system is live and synced">
                    <span class="status-dot"></span>
                    <span>{{ __('messages.synced_with_crm') }}</span>
                </div>
                <a href="{{ route('lang.switch', app()->getLocale() === 'ar' ? 'en' : 'ar') }}" class="btn-lang">
                    <i class="fa-solid fa-globe"></i> {{ __('messages.switch_language') }}
                </a>
            </div>
        </div>
    </div>

    <!-- Main Navigation Header -->
    <header class="main-header">
        <div class="nav-container">
            <div style="display: flex; align-items: center; gap: 12px;">
                <button type="button" class="mobile-hamburger-btn" id="btn-app-mobile-toggle" aria-label="Open Navigation Menu">
                    <i class="fa-solid fa-bars"></i>
                </button>
                <a href="{{ route('home') }}" class="brand-logo">
                    <i class="fa-solid fa-heart-pulse"></i>
                    <span>{{ __('messages.brand_name') }}</span>
                </a>
            </div>

            <!-- Desktop Nav Links -->
            <ul class="nav-links">
                <li><a href="{{ route('home') }}" class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}">{{ __('messages.home') }}</a></li>
                <li><a href="{{ route('doctors.index') }}" class="nav-link {{ request()->routeIs('doctors.*') ? 'active' : '' }}">{{ __('messages.doctors') }}</a></li>
                <li><a href="{{ route('treatments.index') }}" class="nav-link {{ request()->routeIs('treatments.*') ? 'active' : '' }}">{{ __('messages.treatments') }}</a></li>
                <li><a href="{{ route('campaigns.promotions') }}" class="nav-link {{ request()->is('campaigns*') ? 'active' : '' }}">{{ __('messages.campaigns') }}</a></li>
                <li><a href="{{ route('branches.index') }}" class="nav-link {{ request()->routeIs('branches.*') ? 'active' : '' }}">{{ __('messages.branches') }}</a></li>
                <li><a href="{{ route('about') }}" class="nav-link {{ request()->routeIs('about') ? 'active' : '' }}">{{ __('messages.about_us') }}</a></li>
                <li><a href="{{ route('contact') }}" class="nav-link {{ request()->routeIs('contact') ? 'active' : '' }}">{{ __('messages.contact_us') }}</a></li>
            </ul>

            <div class="nav-actions">
                @if(Auth::guard('patient')->check())
                    <a href="{{ route('patient.dashboard') }}" class="btn btn-outline">
                        <i class="fa-solid fa-user-circle"></i> {{ Auth::guard('patient')->user()->name }}
                    </a>
                @else
                    <a href="{{ route('patient.login') }}" class="btn btn-outline">
                        <i class="fa-regular fa-user"></i> {{ __('messages.patient_portal') }}
                    </a>
                @endif
                
                <a href="{{ route('booking.index') }}" class="btn btn-primary">
                    <i class="fa-regular fa-calendar-check"></i> <span>{{ __('messages.book_appointment') }}</span>
                </a>
            </div>
        </div>
    </header>

    <!-- Mobile Slide-In Navigation Drawer -->
    <div class="app-mobile-backdrop" id="app-mobile-backdrop"></div>
    <div class="app-mobile-drawer" id="app-mobile-drawer">
        <div>
            <div class="drawer-header">
                <a href="{{ route('home') }}" class="brand-logo">
                    <i class="fa-solid fa-heart-pulse"></i>
                    <span>{{ __('messages.brand_name') }}</span>
                </a>
                <button type="button" class="drawer-close-btn" id="btn-app-mobile-close" aria-label="Close Navigation Menu">
                    <i class="fa-solid fa-xmark"></i>
                </button>
            </div>

            <div class="drawer-body">
                <!-- Portal & Actions Widget -->
                <div style="display: flex; flex-direction: column; gap: 10px;">
                    @if(Auth::guard('patient')->check())
                        <a href="{{ route('patient.dashboard') }}" class="btn btn-outline" style="width: 100%; justify-content: flex-start; padding: 12px 16px;">
                            <i class="fa-solid fa-user-circle" style="font-size: 1.2rem;"></i>
                            <div style="text-align: left;">
                                <div style="font-weight: 700;">{{ Auth::guard('patient')->user()->name }}</div>
                                <div style="font-size: 0.75rem; color: #64748b;">{{ __('messages.patient_portal') }}</div>
                            </div>
                        </a>
                    @else
                        <a href="{{ route('patient.login') }}" class="btn btn-outline" style="width: 100%; justify-content: center; padding: 11px;">
                            <i class="fa-regular fa-user"></i> {{ __('messages.patient_portal') }}
                        </a>
                    @endif

                    <a href="{{ route('booking.index') }}" class="btn btn-primary" style="width: 100%; justify-content: center; padding: 12px;">
                        <i class="fa-regular fa-calendar-check"></i> {{ __('messages.book_appointment') }}
                    </a>
                </div>

                <!-- Navigation Links List -->
                <ul class="drawer-links">
                    <li>
                        <a href="{{ route('home') }}" class="drawer-link {{ request()->routeIs('home') ? 'active' : '' }}">
                            <i class="fa-solid fa-house"></i>
                            <span>{{ __('messages.home') }}</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('doctors.index') }}" class="drawer-link {{ request()->routeIs('doctors.*') ? 'active' : '' }}">
                            <i class="fa-solid fa-user-doctor"></i>
                            <span>{{ __('messages.doctors') }}</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('treatments.index') }}" class="drawer-link {{ request()->routeIs('treatments.*') ? 'active' : '' }}">
                            <i class="fa-solid fa-wand-magic-sparkles"></i>
                            <span>{{ __('messages.treatments') }}</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('campaigns.promotions') }}" class="drawer-link {{ request()->is('campaigns*') ? 'active' : '' }}">
                            <i class="fa-solid fa-tags"></i>
                            <span>{{ __('messages.campaigns') }}</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('branches.index') }}" class="drawer-link {{ request()->routeIs('branches.*') ? 'active' : '' }}">
                            <i class="fa-solid fa-building"></i>
                            <span>{{ __('messages.branches') }}</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('about') }}" class="drawer-link {{ request()->routeIs('about') ? 'active' : '' }}">
                            <i class="fa-solid fa-circle-info"></i>
                            <span>{{ __('messages.about_us') }}</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('contact') }}" class="drawer-link {{ request()->routeIs('contact') ? 'active' : '' }}">
                            <i class="fa-solid fa-envelope"></i>
                            <span>{{ __('messages.contact_us') }}</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('faq') }}" class="drawer-link {{ request()->routeIs('faq') ? 'active' : '' }}">
                            <i class="fa-solid fa-circle-question"></i>
                            <span>{{ __('messages.faq') }}</span>
                        </a>
                    </li>
                </ul>

                <!-- Language Switcher -->
                <div style="padding-top: 10px; border-top: 1px solid var(--border);">
                    <a href="{{ route('lang.switch', app()->getLocale() === 'ar' ? 'en' : 'ar') }}" class="btn-lang" style="width: 100%; justify-content: center; padding: 10px;">
                        <i class="fa-solid fa-globe"></i> {{ __('messages.switch_language') }}
                    </a>
                </div>
            </div>
        </div>

        <!-- Drawer Footer -->
        <div class="drawer-footer">
            <div><i class="fa-solid fa-phone" style="color: var(--primary);"></i> {{ env('CLINIC_PHONE', '+971 4 800 2798') }}</div>
            <div><i class="fa-solid fa-clock" style="color: var(--primary);"></i> 8:00 AM - 10:00 PM (Daily)</div>
            <div><i class="fa-solid fa-location-dot" style="color: var(--primary);"></i> Dubai Healthcare City, UAE</div>
        </div>
    </div>

    <!-- Global Flash Alerts -->
    <div class="alert-container">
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
        @if(session('info'))
            <div class="alert alert-info">
                <i class="fa-solid fa-circle-info"></i>
                <span>{{ session('info') }}</span>
            </div>
        @endif
    </div>

    <!-- Main Content Area -->
    <main class="page-wrapper">
        @yield('content')
    </main>

    <!-- Floating Contact Tools (WhatsApp & Call) -->
    <div class="floating-contact-tools">
        <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', env('WATI_WHATSAPP_NUMBER', '971501234567')) }}?text={{ urlencode('Hello Arzu Clinic, I would like to inquire about appointments and aesthetic services.') }}" 
           target="_blank" 
           class="floating-btn floating-whatsapp" 
           title="WhatsApp Concierge Chat">
            <i class="fa-brands fa-whatsapp"></i>
        </a>
        <a href="tel:{{ env('CLINIC_PHONE', '+97148002798') }}" 
           class="floating-btn floating-call" 
           onclick="trackCall('{{ env('CLINIC_PHONE', '+97148002798') }}')"
           title="Direct Call">
            <i class="fa-solid fa-phone"></i>
        </a>
    </div>

    <!-- Footer -->
    <footer class="main-footer">
        <div class="footer-container">
            <div class="footer-col">
                <div class="brand-logo" style="color: #f8fafc; margin-bottom: 15px;">
                    <i class="fa-solid fa-heart-pulse" style="color: var(--primary-light)"></i>
                    <span>{{ __('messages.brand_name') }}</span>
                </div>
                <p style="margin-bottom: 20px; font-size: 0.9rem;">
                    {{ __('messages.hero_subtitle') }}
                </p>
                <div class="crm-badge-status" style="display: inline-flex;">
                    <span class="status-dot"></span>
                    <span>CRM Single Source of Truth Live Synchronized</span>
                </div>
            </div>

            <div class="footer-col">
                <h4>{{ __('messages.treatments') }}</h4>
                <ul class="footer-links">
                    <li><a href="{{ route('campaigns.botox') }}">Botox Anti-Wrinkle</a></li>
                    <li><a href="{{ route('campaigns.fillers') }}">Dermal Fillers</a></li>
                    <li><a href="{{ route('campaigns.skin_rejuvenation') }}">Skin Rejuvenation</a></li>
                    <li><a href="{{ route('campaigns.body_contouring') }}">Body Sculpting</a></li>
                    <li><a href="{{ route('treatments.index') }}">{{ __('messages.view_all') }}</a></li>
                </ul>
            </div>

            <div class="footer-col">
                <h4>{{ __('messages.brand_name') }}</h4>
                <ul class="footer-links">
                    <li><a href="{{ route('about') }}">{{ __('messages.about_us') }}</a></li>
                    <li><a href="{{ route('doctors.index') }}">{{ __('messages.doctors') }}</a></li>
                    <li><a href="{{ route('branches.index') }}">{{ __('messages.branches') }}</a></li>
                    <li><a href="{{ route('patient.login') }}">{{ __('messages.patient_portal') }}</a></li>
                    <li><a href="{{ route('admin.login') }}">{{ __('messages.admin_portal') }}</a></li>
                    <li><a href="{{ route('faq') }}">{{ __('messages.faq') }}</a></li>
                </ul>
            </div>

            <div class="footer-col">
                <h4>{{ __('messages.contact_us') }}</h4>
                <p style="font-size: 0.9rem; margin-bottom: 10px;">
                    <i class="fa-solid fa-location-dot" style="color: var(--primary-light)"></i> Dubai Healthcare City, Bldg 42, UAE
                </p>
                <p style="font-size: 0.9rem; margin-bottom: 10px;">
                    <i class="fa-solid fa-phone" style="color: var(--primary-light)"></i> {{ env('CLINIC_PHONE', '+971 4 800 2798') }}
                </p>
                <p style="font-size: 0.9rem; margin-bottom: 15px;">
                    <i class="fa-solid fa-envelope" style="color: var(--primary-light)"></i> info@arzuclinic.com
                </p>
                <a href="{{ route('booking.index') }}" class="btn btn-primary" style="width: 100%;">
                    <i class="fa-regular fa-calendar-check"></i> {{ __('messages.book_appointment') }}
                </a>
            </div>
        </div>

        <div class="footer-bottom">
            <div>
                &copy; {{ date('Y') }} {{ __('messages.brand_name') }}. All rights reserved.
            </div>
            <div>
                <a href="{{ route('terms') }}" style="margin: 0 10px;">Privacy Policy & Terms</a> |
                <a href="{{ route('admin.login') }}" style="margin: 0 10px;">CRM Admin Access</a>
            </div>
        </div>
    </footer>

    <!-- Mobile Drawer Script -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const toggleBtn = document.getElementById('btn-app-mobile-toggle');
            const closeBtn = document.getElementById('btn-app-mobile-close');
            const drawer = document.getElementById('app-mobile-drawer');
            const backdrop = document.getElementById('app-mobile-backdrop');

            function openDrawer() {
                if (drawer) drawer.classList.add('open');
                if (backdrop) backdrop.classList.add('active');
                document.body.style.overflow = 'hidden';
            }

            function closeDrawer() {
                if (drawer) drawer.classList.remove('open');
                if (backdrop) backdrop.classList.remove('active');
                document.body.style.overflow = '';
            }

            if (toggleBtn) toggleBtn.addEventListener('click', openDrawer);
            if (closeBtn) closeBtn.addEventListener('click', closeDrawer);
            if (backdrop) backdrop.addEventListener('click', closeDrawer);

            // Auto-close on drawer link click
            const links = document.querySelectorAll('.drawer-link');
            links.forEach(function(l) {
                l.addEventListener('click', closeDrawer);
            });
        });

        function trackCall(phoneNumber) {
            fetch('{{ route("api.call.track") }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({
                    phone_dialed: phoneNumber,
                    source_page: window.location.href
                })
            }).catch(err => console.log('Call log tracked.'));
        }
    </script>

    @stack('scripts')
</body>
</html>
