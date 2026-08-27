<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'CRM Admin Dashboard - Arzu Clinic')</title>
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <style>
        :root {
            --primary: #0f766e;
            --primary-dark: #115e59;
            --primary-light: #14b8a6;
            --sidebar-bg: #0f172a;
            --sidebar-hover: #1e293b;
            --text-main: #0f172a;
            --text-muted: #64748b;
            --bg-body: #f1f5f9;
            --bg-card: #ffffff;
            --border: #e2e8f0;
            --radius-sm: 8px;
            --radius-md: 12px;
            --radius-lg: 16px;
            --shadow-sm: 0 1px 3px rgba(0,0,0,0.05);
            --shadow-md: 0 4px 6px -1px rgba(0,0,0,0.07);
            --shadow-lg: 0 10px 25px -5px rgba(0,0,0,0.15);
        }

        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: var(--bg-body);
            color: var(--text-main);
            display: flex;
            flex-direction: column;
            min-height: 100vh;
            overflow-x: hidden;
        }

        a { text-decoration: none; color: inherit; }

        /* Mobile Sticky Top Header (Visible only on < 992px) */
        .admin-mobile-navbar {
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
        .admin-mobile-toggle-btn {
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
        .admin-mobile-toggle-btn:hover { background: rgba(255,255,255,0.2); }
        .admin-mobile-brand {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 1.1rem;
            font-weight: 800;
            color: #ffffff;
        }
        .admin-mobile-brand i { color: var(--primary-light); font-size: 1.3rem; }

        /* Overlay Backdrop for Mobile Drawer */
        .admin-sidebar-backdrop {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(15, 23, 42, 0.65);
            backdrop-filter: blur(2px);
            z-index: 1040;
            transition: opacity 0.3s ease;
        }
        .admin-sidebar-backdrop.active { display: block; }

        /* Admin Sidebar */
        .admin-sidebar {
            width: 270px;
            background: var(--sidebar-bg);
            color: #94a3b8;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            position: fixed;
            top: 0;
            bottom: 0;
            left: 0;
            z-index: 1050;
            transition: transform 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            overflow-y: auto;
        }
        .admin-brand {
            padding: 22px 24px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            color: #ffffff;
            font-size: 1.2rem;
            font-weight: 800;
            border-bottom: 1px solid rgba(255,255,255,0.08);
        }
        .admin-brand-content {
            display: flex;
            align-items: center;
            gap: 12px;
        }
        .admin-brand i { color: var(--primary-light); font-size: 1.5rem; }

        .admin-mobile-close-btn {
            display: none;
            background: transparent;
            border: none;
            color: #94a3b8;
            font-size: 1.3rem;
            cursor: pointer;
            padding: 6px;
        }
        .admin-mobile-close-btn:hover { color: #ffffff; }

        .admin-menu {
            list-style: none;
            padding: 18px 12px;
            display: flex;
            flex-direction: column;
            gap: 5px;
            flex-grow: 1;
        }
        .admin-item a {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 11px 16px;
            border-radius: var(--radius-sm);
            font-weight: 600;
            font-size: 0.9rem;
            color: #cbd5e1;
            transition: all 0.2s ease;
        }
        .admin-item a:hover {
            background: var(--sidebar-hover);
            color: #ffffff;
        }
        .admin-item.active a {
            background: var(--primary);
            color: #ffffff;
            box-shadow: 0 4px 12px rgba(15, 118, 110, 0.3);
        }

        .admin-sidebar-footer {
            padding: 18px 20px;
            border-top: 1px solid rgba(255,255,255,0.08);
            background: rgba(0,0,0,0.15);
        }

        /* Admin Main Content Wrapper */
        .admin-main {
            flex-grow: 1;
            margin-left: 270px;
            padding: 30px 40px;
            min-height: 100vh;
            transition: margin 0.3s ease;
        }
        .admin-top-bar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 16px;
            margin-bottom: 25px;
            padding-bottom: 16px;
            border-bottom: 1px solid var(--border);
        }
        .admin-top-title h1 {
            font-size: 1.65rem;
            font-weight: 800;
            color: #0f172a;
            line-height: 1.3;
        }
        .admin-top-title p {
            color: #64748b;
            font-size: 0.9rem;
            margin-top: 4px;
        }

        /* Card & Table Utilities */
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

        /* Responsive Table Wrapper */
        .table-responsive {
            width: 100%;
            overflow-x: auto;
            -webkit-overflow-scrolling: touch;
            margin-bottom: 12px;
        }
        .data-table {
            width: 100%;
            min-width: 620px;
            border-collapse: collapse;
            text-align: left;
            font-size: 0.9rem;
        }
        .data-table th {
            background: #f8fafc;
            color: #475569;
            font-weight: 700;
            padding: 12px 14px;
            border-bottom: 1px solid var(--border);
            white-space: nowrap;
        }
        .data-table td {
            padding: 13px 14px;
            border-bottom: 1px solid #f1f5f9;
            color: #334155;
            vertical-align: middle;
        }
        .data-table tr:hover { background: #f8fafc; }

        /* Responsive Grids */
        .admin-kpi-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 18px;
            margin-bottom: 25px;
        }
        .admin-grid-2 {
            display: grid;
            grid-template-columns: 1.4fr 1fr;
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

        /* Buttons */
        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 9px 16px;
            border-radius: var(--radius-sm);
            font-size: 0.85rem;
            font-weight: 600;
            cursor: pointer;
            border: 1px solid transparent;
            transition: all 0.2s ease;
            white-space: nowrap;
            touch-action: manipulation;
        }
        .btn-primary { background: var(--primary); color: #fff; }
        .btn-primary:hover { background: var(--primary-dark); }
        .btn-outline { background: #fff; border-color: var(--border); color: #334155; }
        .btn-outline:hover { background: #f8fafc; border-color: #cbd5e1; }
        .btn-sm { padding: 6px 12px; font-size: 0.8rem; }
        .btn-danger { background: #ef4444; color: #fff; }
        .btn-danger:hover { background: #dc2626; }
        .btn-success { background: #10b981; color: #fff; }
        .btn-success:hover { background: #059669; }

        /* Badges */
        .badge {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            padding: 4px 9px;
            border-radius: 20px;
            font-size: 0.75rem;
            font-weight: 600;
            white-space: nowrap;
        }
        .badge-success { background: #dcfce7; color: #166534; }
        .badge-warning { background: #fef3c7; color: #92400e; }
        .badge-danger { background: #fee2e2; color: #991b1b; }
        .badge-primary { background: #ccfbf1; color: #115e59; }
        .badge-secondary { background: #f1f5f9; color: #475569; }

        .alert {
            padding: 14px 18px;
            border-radius: var(--radius-sm);
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 12px;
            font-weight: 500;
            font-size: 0.92rem;
        }
        .alert-success { background: #ecfdf5; color: #065f46; border: 1px solid #a7f3d0; }
        .alert-danger { background: #fef2f2; color: #991b1b; border: 1px solid #fecaca; }

        .form-group { margin-bottom: 18px; }
        .form-label {
            display: block;
            font-weight: 700;
            font-size: 0.85rem;
            margin-bottom: 6px;
            color: #334155;
        }
        .form-control {
            width: 100%;
            padding: 10px 14px;
            border: 1px solid var(--border);
            border-radius: var(--radius-sm);
            font-size: 0.9rem;
            outline: none;
            background: #ffffff;
            font-family: inherit;
            color: #0f172a;
            transition: border-color 0.2s ease, box-shadow 0.2s ease;
        }
        .form-control:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(15, 118, 110, 0.12);
        }

        /* Mobile Breakpoints */
        @media (max-width: 992px) {
            .admin-mobile-navbar { display: flex; }
            .admin-sidebar {
                transform: translateX(-100%);
                box-shadow: var(--shadow-lg);
            }
            .admin-sidebar.mobile-open {
                transform: translateX(0);
            }
            .admin-mobile-close-btn { display: block; }
            .admin-main {
                margin-left: 0 !important;
                padding: 20px 16px;
                width: 100%;
            }
            .admin-grid-2 { grid-template-columns: 1fr; }
            .form-grid-2 { grid-template-columns: 1fr; }
            .form-grid-3 { grid-template-columns: 1fr; }
        }

        @media (max-width: 640px) {
            .admin-top-bar {
                flex-direction: column;
                align-items: flex-start;
            }
            .admin-top-bar > div:last-child {
                width: 100%;
                display: flex;
                flex-direction: column;
            }
            .admin-top-bar .btn { width: 100%; }
            .card {
                padding: 18px 14px;
                border-radius: var(--radius-sm);
            }
            .admin-kpi-grid { grid-template-columns: 1fr; gap: 12px; }
            .data-table { min-width: 540px; }
        }
    </style>
    @stack('styles')
</head>
<body>

    <!-- Mobile Top Navigation Header -->
    <header class="admin-mobile-navbar">
        <button type="button" class="admin-mobile-toggle-btn" id="btn-admin-mobile-toggle" aria-label="Toggle Menu">
            <i class="fa-solid fa-bars"></i>
        </button>
        <a href="{{ route('admin.dashboard') }}" class="admin-mobile-brand">
            <i class="fa-solid fa-hospital-user"></i>
            <span>Arzu CRM Admin</span>
        </a>
        <a href="{{ route('home') }}" target="_blank" class="btn btn-outline btn-sm" style="color: #ffffff; border-color: rgba(255,255,255,0.25); background: transparent; padding: 5px 10px; font-size: 0.75rem;">
            <i class="fa-solid fa-globe"></i> Site
        </a>
    </header>

    <!-- Overlay Backdrop -->
    <div class="admin-sidebar-backdrop" id="admin-sidebar-backdrop"></div>

    <!-- Admin Sidebar Drawer -->
    <aside class="admin-sidebar" id="admin-sidebar">
        <div>
            <div class="admin-brand">
                <a href="{{ route('admin.dashboard') }}" class="admin-brand-content">
                    <i class="fa-solid fa-hospital-user"></i>
                    <span>Arzu CRM Admin</span>
                </a>
                <button type="button" class="admin-mobile-close-btn" id="btn-admin-mobile-close" aria-label="Close Menu">
                    <i class="fa-solid fa-xmark"></i>
                </button>
            </div>

            <ul class="admin-menu">
                <li class="admin-item {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                    <a href="{{ route('admin.dashboard') }}">
                        <i class="fa-solid fa-gauge-high"></i>
                        <span>Dashboard</span>
                    </a>
                </li>
                <li class="admin-item {{ request()->routeIs('admin.appointments*') ? 'active' : '' }}">
                    <a href="{{ route('admin.appointments.index') }}">
                        <i class="fa-regular fa-calendar-check"></i>
                        <span>Appointments</span>
                    </a>
                </li>
                <li class="admin-item {{ request()->routeIs('admin.doctors*') ? 'active' : '' }}">
                    <a href="{{ route('admin.doctors.index') }}">
                        <i class="fa-solid fa-user-doctor"></i>
                        <span>Doctors & Roster</span>
                    </a>
                </li>
                <li class="admin-item {{ request()->routeIs('admin.schedules*') ? 'active' : '' }}">
                    <a href="{{ route('admin.schedules.index') }}">
                        <i class="fa-regular fa-clock"></i>
                        <span>Schedules & Slots</span>
                    </a>
                </li>
                <li class="admin-item {{ request()->routeIs('admin.patients*') ? 'active' : '' }}">
                    <a href="{{ route('admin.patients.index') }}">
                        <i class="fa-solid fa-users"></i>
                        <span>Patients & Records</span>
                    </a>
                </li>
                <li class="admin-item {{ request()->routeIs('admin.invoices*') ? 'active' : '' }}">
                    <a href="{{ route('admin.invoices.index') }}">
                        <i class="fa-solid fa-file-invoice-dollar"></i>
                        <span>Invoices & Billing</span>
                    </a>
                </li>
                <li class="admin-item {{ request()->routeIs('admin.leads*') ? 'active' : '' }}">
                    <a href="{{ route('admin.leads.index') }}">
                        <i class="fa-solid fa-bullhorn"></i>
                        <span>Marketing Leads</span>
                    </a>
                </li>
                <li class="admin-item {{ request()->routeIs('admin.content*') ? 'active' : '' }}">
                    <a href="{{ route('admin.content.index') }}">
                        <i class="fa-solid fa-pen-to-square"></i>
                        <span>CMS Content</span>
                    </a>
                </li>
                <li class="admin-item {{ request()->routeIs('admin.crm_logs*') ? 'active' : '' }}">
                    <a href="{{ route('admin.crm_logs.index') }}">
                        <i class="fa-solid fa-rotate"></i>
                        <span>CRM Sync Logs</span>
                    </a>
                </li>
            </ul>
        </div>

        <div class="admin-sidebar-footer">
            <div style="font-size: 0.8rem; color: #94a3b8; margin-bottom: 12px; display: flex; align-items: center; gap: 8px;">
                <div style="width: 28px; height: 28px; border-radius: 50%; background: var(--primary); color: #fff; display: flex; align-items: center; justify-content: center; font-weight: 700; font-size: 0.75rem;">
                    {{ strtoupper(substr(Auth::user()->name ?? 'A', 0, 1)) }}
                </div>
                <div style="overflow: hidden; text-overflow: ellipsis; white-space: nowrap;">
                    <strong style="color: #cbd5e1; display: block; font-size: 0.85rem;">{{ Auth::user()->name ?? 'Admin' }}</strong>
                </div>
            </div>
            <div style="display: flex; gap: 8px;">
                <a href="{{ route('home') }}" target="_blank" class="btn btn-outline btn-sm" style="color: #cbd5e1; border-color: #334155; background: transparent; font-size: 0.78rem;">
                    <i class="fa-solid fa-arrow-up-right-from-square"></i> Site
                </a>
                <form action="{{ route('admin.logout') }}" method="POST" style="flex-grow: 1;">
                    @csrf
                    <button type="submit" class="btn btn-outline btn-sm" style="color: #ef4444; border-color: rgba(239, 68, 68, 0.3); background: transparent; width: 100%; justify-content: center; font-size: 0.78rem;">
                        <i class="fa-solid fa-power-off"></i> Logout
                    </button>
                </form>
            </div>
        </div>
    </aside>

    <!-- Main Content Body -->
    <main class="admin-main">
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
            const toggleBtn = document.getElementById('btn-admin-mobile-toggle');
            const closeBtn = document.getElementById('btn-admin-mobile-close');
            const sidebar = document.getElementById('admin-sidebar');
            const backdrop = document.getElementById('admin-sidebar-backdrop');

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

            // Auto-close on link click on mobile
            const navLinks = document.querySelectorAll('.admin-menu a');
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
