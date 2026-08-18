<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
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
            --shadow-sm: 0 1px 3px rgba(0,0,0,0.05);
        }

        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: var(--bg-body);
            color: var(--text-main);
            display: flex;
            min-height: 100vh;
        }

        a { text-decoration: none; color: inherit; }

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
            z-index: 100;
        }
        .admin-brand {
            padding: 24px;
            display: flex;
            align-items: center;
            gap: 12px;
            color: #ffffff;
            font-size: 1.2rem;
            font-weight: 800;
            border-bottom: 1px solid rgba(255,255,255,0.08);
        }
        .admin-brand i { color: var(--primary-light); font-size: 1.5rem; }

        .admin-menu {
            list-style: none;
            padding: 20px 14px;
            display: flex;
            flex-direction: column;
            gap: 5px;
            flex-grow: 1;
            overflow-y: auto;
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
        }

        .admin-main {
            flex-grow: 1;
            margin-left: 270px;
            padding: 30px 40px;
            min-height: 100vh;
        }
        .admin-top-bar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
            padding-bottom: 15px;
            border-bottom: 1px solid var(--border);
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
            margin-bottom: 20px;
            padding-bottom: 12px;
            border-bottom: 1px solid #f1f5f9;
        }
        .card-title {
            font-size: 1.15rem;
            font-weight: 700;
            color: #1e293b;
        }

        .data-table {
            width: 100%;
            border-collapse: collapse;
            text-align: left;
            font-size: 0.9rem;
        }
        .data-table th {
            background: #f8fafc;
            color: #475569;
            font-weight: 600;
            padding: 12px 16px;
            border-bottom: 1px solid var(--border);
        }
        .data-table td {
            padding: 14px 16px;
            border-bottom: 1px solid #f1f5f9;
            color: #334155;
        }
        .data-table tr:hover {
            background: #f8fafc;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 8px 16px;
            border-radius: var(--radius-sm);
            font-size: 0.85rem;
            font-weight: 600;
            cursor: pointer;
            border: 1px solid transparent;
            transition: all 0.2s ease;
        }
        .btn-primary { background: var(--primary); color: #fff; }
        .btn-primary:hover { background: var(--primary-dark); }
        .btn-outline { background: #fff; border-color: var(--border); color: #334155; }
        .btn-outline:hover { background: #f8fafc; }
        .btn-sm { padding: 5px 10px; font-size: 0.8rem; }
        .btn-danger { background: #ef4444; color: #fff; }
        .btn-success { background: #10b981; color: #fff; }

        .badge {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            padding: 3px 8px;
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

        .form-group {
            margin-bottom: 18px;
        }
        .form-label {
            display: block;
            font-weight: 600;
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
            transition: border 0.2s ease;
        }
        .form-control:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(15, 118, 110, 0.1);
        }
    </style>
    @stack('styles')
</head>
<body>

    <!-- Admin Sidebar -->
    <aside class="admin-sidebar">
        <div>
            <a href="{{ route('admin.dashboard') }}" class="admin-brand">
                <i class="fa-solid fa-hospital-user"></i>
                <span>Arzu CRM Admin</span>
            </a>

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

        <div style="padding: 20px 24px; border-top: 1px solid rgba(255,255,255,0.08);">
            <div style="font-size: 0.8rem; color: #64748b; margin-bottom: 12px;">
                Logged in as: <strong style="color: #cbd5e1;">{{ Auth::user()->name ?? 'Admin' }}</strong>
            </div>
            <div style="display: flex; gap: 10px;">
                <a href="{{ route('home') }}" target="_blank" class="btn btn-outline" style="color: #cbd5e1; border-color: #334155; font-size: 0.8rem;">
                    <i class="fa-solid fa-arrow-up-right-from-square"></i> Website
                </a>
                <form action="{{ route('admin.logout') }}" method="POST" style="flex-grow: 1;">
                    @csrf
                    <button type="submit" class="btn btn-outline" style="color: #ef4444; border-color: rgba(239, 68, 68, 0.3); width: 100%; justify-content: center; font-size: 0.8rem;">
                        <i class="fa-solid fa-power-off"></i> Logout
                    </button>
                </form>
            </div>
        </div>
    </aside>

    <!-- Main Content -->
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

    @stack('scripts')
</body>
</html>
