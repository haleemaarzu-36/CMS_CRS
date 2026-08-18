<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" dir="{{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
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
            display: flex;
            min-height: 100vh;
        }

        a { text-decoration: none; color: inherit; }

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
            z-index: 100;
        }
        .portal-brand {
            padding: 24px;
            display: flex;
            align-items: center;
            gap: 12px;
            color: #ffffff;
            font-size: 1.25rem;
            font-weight: 800;
            border-bottom: 1px solid rgba(255,255,255,0.08);
        }
        .portal-brand i { color: var(--primary-light); font-size: 1.6rem; }
        
        .portal-user-info {
            padding: 20px 24px;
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
        }
        .portal-top-bar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
            padding-bottom: 20px;
            border-bottom: 1px solid var(--border);
        }
        .portal-top-title h1 {
            font-size: 1.7rem;
            font-weight: 800;
            color: #0f172a;
        }

        /* Cards & Components */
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
            margin-bottom: 20px;
            padding-bottom: 12px;
            border-bottom: 1px solid #f1f5f9;
        }
        .card-title {
            font-size: 1.2rem;
            font-weight: 700;
            color: #1e293b;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 9px 18px;
            border-radius: var(--radius-sm);
            font-size: 0.9rem;
            font-weight: 600;
            cursor: pointer;
            border: 1px solid transparent;
            transition: all 0.2s ease;
        }
        .btn-primary { background: var(--primary); color: #fff; }
        .btn-primary:hover { background: var(--primary-dark); }
        .btn-outline { background: transparent; border-color: var(--border); color: #334155; }
        .btn-outline:hover { background: #f8fafc; }
        .btn-danger { background: #ef4444; color: #fff; }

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

        .alert {
            padding: 14px 18px;
            border-radius: var(--radius-sm);
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 12px;
            font-weight: 500;
        }
        .alert-success { background: #ecfdf5; color: #065f46; border: 1px solid #a7f3d0; }
        .alert-danger { background: #fef2f2; color: #991b1b; border: 1px solid #fecaca; }

        @media (max-width: 992px) {
            .portal-sidebar { width: 80px; }
            .portal-brand span, .portal-user-info div, .sidebar-item span, .sidebar-footer span { display: none; }
            .portal-main { {{ app()->getLocale() === 'ar' ? 'margin-right: 80px;' : 'margin-left: 80px;' }} padding: 20px; }
        }
    </style>
    @stack('styles')
</head>
<body>

    <!-- Sidebar -->
    <aside class="portal-sidebar">
        <div>
            <a href="{{ route('home') }}" class="portal-brand">
                <i class="fa-solid fa-heart-pulse"></i>
                <span>{{ __('messages.brand_name') }}</span>
            </a>

            @if(Auth::guard('patient')->check())
                <div class="portal-user-info">
                    <div class="patient-avatar">
                        {{ strtoupper(substr(Auth::guard('patient')->user()->name, 0, 1)) }}
                    </div>
                    <div>
                        <div style="font-weight: 700; color: #f8fafc; font-size: 0.95rem;">
                            {{ Auth::guard('patient')->user()->name }}
                        </div>
                        <div style="font-size: 0.8rem; color: #64748b;">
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
                    <a href="{{ route('booking.index') }}" style="background: rgba(20, 184, 166, 0.15); color: #2dd4bf;">
                        <i class="fa-solid fa-plus-circle"></i>
                        <span>{{ __('messages.book_appointment') }}</span>
                    </a>
                </li>
            </ul>
        </div>

        <div class="sidebar-footer">
            <div style="display: flex; gap: 10px; margin-bottom: 15px;">
                <a href="{{ route('lang.switch', app()->getLocale() === 'ar' ? 'en' : 'ar') }}" class="btn btn-outline" style="color: #cbd5e1; border-color: #334155; width: 100%; justify-content: center; font-size: 0.8rem;">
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

    <!-- Main Content -->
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

    @stack('scripts')
</body>
</html>
