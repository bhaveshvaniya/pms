<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Project Manager') - ProManager</title>
    
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    
    <!-- Alpine.js -->
    <script defer src="https://cdnjs.cloudflare.com/ajax/libs/alpinejs/3.13.0/cdn.min.js"></script>

    <style>
        :root {
            --primary: #6366f1;
            --primary-dark: #4f46e5;
            --primary-light: #e0e7ff;
            --secondary: #64748b;
            --success: #10b981;
            --warning: #f59e0b;
            --danger: #ef4444;
            --info: #3b82f6;
            --white: #ffffff;
            --gray-50: #f8fafc;
            --gray-100: #f1f5f9;
            --gray-200: #e2e8f0;
            --gray-300: #cbd5e1;
            --gray-400: #94a3b8;
            --gray-500: #64748b;
            --gray-600: #475569;
            --gray-700: #334155;
            --gray-800: #1e293b;
            --gray-900: #0f172a;
            --sidebar-width: 260px;
            --header-height: 64px;
            --border-radius: 12px;
            --border-radius-sm: 8px;
            --shadow-sm: 0 1px 3px rgba(0,0,0,0.05), 0 1px 2px rgba(0,0,0,0.04);
            --shadow: 0 4px 6px -1px rgba(0,0,0,0.07), 0 2px 4px -1px rgba(0,0,0,0.04);
            --shadow-lg: 0 10px 15px -3px rgba(0,0,0,0.07), 0 4px 6px -2px rgba(0,0,0,0.04);
        }

        * { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: 'Inter', sans-serif;
            background: var(--gray-50);
            color: var(--gray-800);
            line-height: 1.6;
            font-size: 14px;
        }

        /* ============ SIDEBAR ============ */
        .sidebar {
            position: fixed;
            top: 0;
            left: 0;
            width: var(--sidebar-width);
            height: 100vh;
            background: var(--white);
            border-right: 1px solid var(--gray-200);
            display: flex;
            flex-direction: column;
            z-index: 100;
            transition: transform 0.3s ease;
            overflow-y: auto;
        }

        .sidebar-logo {
            padding: 20px 24px;
            border-bottom: 1px solid var(--gray-100);
            display: flex;
            align-items: center;
            gap: 12px;
            text-decoration: none;
        }

        .logo-icon {
            width: 36px;
            height: 36px;
            background: linear-gradient(135deg, var(--primary), var(--primary-dark));
            border-radius: var(--border-radius-sm);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 16px;
            font-weight: 700;
            flex-shrink: 0;
        }

        .logo-text {
            font-size: 18px;
            font-weight: 700;
            color: var(--gray-900);
            letter-spacing: -0.5px;
        }

        .sidebar-nav {
            padding: 16px 12px;
            flex: 1;
        }

        .nav-section {
            margin-bottom: 24px;
        }

        .nav-section-title {
            font-size: 11px;
            font-weight: 600;
            color: var(--gray-400);
            text-transform: uppercase;
            letter-spacing: 0.8px;
            padding: 0 12px;
            margin-bottom: 8px;
        }

        .nav-link {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 9px 12px;
            border-radius: var(--border-radius-sm);
            text-decoration: none;
            color: var(--gray-600);
            font-weight: 500;
            transition: all 0.2s;
            margin-bottom: 2px;
        }

        .nav-link:hover {
            background: var(--gray-100);
            color: var(--gray-900);
        }

        .nav-link.active {
            background: var(--primary-light);
            color: var(--primary);
        }

        .nav-link i {
            width: 18px;
            text-align: center;
            font-size: 14px;
        }

        .nav-badge {
            margin-left: auto;
            background: var(--primary);
            color: white;
            font-size: 10px;
            font-weight: 600;
            padding: 2px 6px;
            border-radius: 20px;
            min-width: 18px;
            text-align: center;
        }

        .sidebar-footer {
            padding: 16px 12px;
            border-top: 1px solid var(--gray-100);
        }

        .user-card {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 10px 12px;
            border-radius: var(--border-radius-sm);
            background: var(--gray-50);
        }

        .user-avatar {
            width: 34px;
            height: 34px;
            border-radius: 50%;
            object-fit: cover;
            flex-shrink: 0;
        }

        .user-info .user-name {
            font-weight: 600;
            font-size: 13px;
            color: var(--gray-800);
        }

        .user-info .user-role {
            font-size: 11px;
            color: var(--gray-500);
        }

        /* ============ MAIN CONTENT ============ */
        .main-wrapper {
            margin-left: var(--sidebar-width);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        /* ============ HEADER ============ */
        .header {
            height: var(--header-height);
            background: var(--white);
            border-bottom: 1px solid var(--gray-200);
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 24px;
            position: sticky;
            top: 0;
            z-index: 50;
        }

        .header-left {
            display: flex;
            align-items: center;
            gap: 16px;
        }

        .hamburger {
            display: none;
            background: none;
            border: none;
            cursor: pointer;
            padding: 6px;
            color: var(--gray-600);
            font-size: 18px;
        }

        .page-breadcrumb {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 13px;
            color: var(--gray-500);
        }

        .page-breadcrumb a {
            color: var(--gray-500);
            text-decoration: none;
        }

        .page-breadcrumb a:hover { color: var(--primary); }
        .page-breadcrumb .current { color: var(--gray-800); font-weight: 600; }

        .header-right {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .header-btn {
            width: 36px;
            height: 36px;
            border: 1px solid var(--gray-200);
            border-radius: var(--border-radius-sm);
            background: var(--white);
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            color: var(--gray-500);
            transition: all 0.2s;
            text-decoration: none;
        }

        .header-btn:hover {
            background: var(--gray-100);
            color: var(--gray-800);
        }

        /* ============ PAGE CONTENT ============ */
        .page-content {
            padding: 24px;
            flex: 1;
        }

        .page-header {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            margin-bottom: 24px;
            flex-wrap: wrap;
            gap: 12px;
        }

        .page-title {
            font-size: 22px;
            font-weight: 700;
            color: var(--gray-900);
            letter-spacing: -0.5px;
        }

        .page-subtitle {
            font-size: 13px;
            color: var(--gray-500);
            margin-top: 2px;
        }

        /* ============ CARDS ============ */
        .card {
            background: var(--white);
            border: 1px solid var(--gray-200);
            border-radius: var(--border-radius);
            overflow: hidden;
        }

        .card-header {
            padding: 16px 20px;
            border-bottom: 1px solid var(--gray-100);
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .card-title {
            font-size: 15px;
            font-weight: 600;
            color: var(--gray-800);
        }

        .card-body { padding: 20px; }

        /* ============ STATS CARDS ============ */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
            gap: 16px;
            margin-bottom: 24px;
        }

        .stat-card {
            background: var(--white);
            border: 1px solid var(--gray-200);
            border-radius: var(--border-radius);
            padding: 20px;
            display: flex;
            align-items: flex-start;
            gap: 14px;
        }

        .stat-icon {
            width: 44px;
            height: 44px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 18px;
            flex-shrink: 0;
        }

        .stat-icon.purple { background: #e0e7ff; color: var(--primary); }
        .stat-icon.green { background: #d1fae5; color: var(--success); }
        .stat-icon.yellow { background: #fef3c7; color: var(--warning); }
        .stat-icon.blue { background: #dbeafe; color: var(--info); }
        .stat-icon.red { background: #fee2e2; color: var(--danger); }

        .stat-value {
            font-size: 26px;
            font-weight: 700;
            color: var(--gray-900);
            line-height: 1;
        }

        .stat-label {
            font-size: 12px;
            color: var(--gray-500);
            margin-top: 4px;
        }

        /* ============ BUTTONS ============ */
        .btn {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 8px 16px;
            border-radius: var(--border-radius-sm);
            font-size: 13px;
            font-weight: 500;
            cursor: pointer;
            border: none;
            text-decoration: none;
            transition: all 0.2s;
            white-space: nowrap;
        }

        .btn-primary {
            background: var(--primary);
            color: white;
        }

        .btn-primary:hover { background: var(--primary-dark); color: white; }

        .btn-outline {
            background: transparent;
            border: 1px solid var(--gray-300);
            color: var(--gray-700);
        }

        .btn-outline:hover { background: var(--gray-100); }

        .btn-danger {
            background: var(--danger);
            color: white;
        }

        .btn-danger:hover { background: #dc2626; }

        .btn-sm { padding: 5px 10px; font-size: 12px; }

        .btn-icon {
            width: 32px;
            height: 32px;
            padding: 0;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: var(--border-radius-sm);
        }

        /* ============ FORMS ============ */
        .form-group { margin-bottom: 16px; }

        .form-label {
            display: block;
            font-size: 13px;
            font-weight: 500;
            color: var(--gray-700);
            margin-bottom: 6px;
        }

        .form-control {
            width: 100%;
            padding: 8px 12px;
            border: 1px solid var(--gray-300);
            border-radius: var(--border-radius-sm);
            font-size: 13px;
            color: var(--gray-800);
            background: var(--white);
            transition: border-color 0.2s;
            font-family: inherit;
        }

        .form-control:focus {
            outline: none;
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.1);
        }

        textarea.form-control { min-height: 80px; resize: vertical; }
        select.form-control { cursor: pointer; }

        .form-row {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
            gap: 16px;
        }

        /* ============ BADGES ============ */
        .badge {
            display: inline-flex;
            align-items: center;
            padding: 2px 8px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 600;
        }

        .badge-success { background: #d1fae5; color: #065f46; }
        .badge-warning { background: #fef3c7; color: #92400e; }
        .badge-danger { background: #fee2e2; color: #991b1b; }
        .badge-info { background: #dbeafe; color: #1e40af; }
        .badge-primary { background: #e0e7ff; color: #3730a3; }
        .badge-secondary { background: var(--gray-100); color: var(--gray-600); }

        /* ============ TABLE ============ */
        .table-container { overflow-x: auto; }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th {
            font-size: 11px;
            font-weight: 600;
            color: var(--gray-500);
            text-transform: uppercase;
            letter-spacing: 0.5px;
            padding: 10px 16px;
            text-align: left;
            background: var(--gray-50);
            border-bottom: 1px solid var(--gray-200);
        }

        td {
            padding: 12px 16px;
            border-bottom: 1px solid var(--gray-100);
            vertical-align: middle;
            color: var(--gray-700);
        }

        tr:last-child td { border-bottom: none; }
        tr:hover td { background: var(--gray-50); }

        /* ============ PROGRESS BAR ============ */
        .progress {
            height: 6px;
            background: var(--gray-100);
            border-radius: 20px;
            overflow: hidden;
        }

        .progress-bar {
            height: 100%;
            border-radius: 20px;
            background: linear-gradient(90deg, var(--primary), var(--primary-dark));
            transition: width 0.3s ease;
        }

        .progress-bar.green { background: linear-gradient(90deg, #10b981, #059669); }
        .progress-bar.yellow { background: linear-gradient(90deg, #f59e0b, #d97706); }
        .progress-bar.red { background: linear-gradient(90deg, #ef4444, #dc2626); }

        /* ============ MODAL ============ */
        .modal-overlay {
            position: fixed;
            inset: 0;
            background: rgba(0,0,0,0.4);
            z-index: 200;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 16px;
        }

        .modal {
            background: var(--white);
            border-radius: var(--border-radius);
            width: 100%;
            max-width: 560px;
            max-height: 90vh;
            overflow-y: auto;
            box-shadow: var(--shadow-lg);
        }

        .modal-header {
            padding: 20px 24px 16px;
            border-bottom: 1px solid var(--gray-100);
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .modal-title {
            font-size: 16px;
            font-weight: 600;
            color: var(--gray-900);
        }

        .modal-close {
            width: 28px;
            height: 28px;
            border: none;
            background: var(--gray-100);
            border-radius: 6px;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--gray-600);
        }

        .modal-close:hover { background: var(--gray-200); }

        .modal-body { padding: 20px 24px; }

        .modal-footer {
            padding: 16px 24px;
            border-top: 1px solid var(--gray-100);
            display: flex;
            align-items: center;
            justify-content: flex-end;
            gap: 8px;
        }

        /* ============ ALERTS ============ */
        .alert {
            padding: 12px 16px;
            border-radius: var(--border-radius-sm);
            margin-bottom: 16px;
            font-size: 13px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .alert-success { background: #d1fae5; color: #065f46; border: 1px solid #a7f3d0; }
        .alert-danger { background: #fee2e2; color: #991b1b; border: 1px solid #fecaca; }
        .alert-warning { background: #fef3c7; color: #92400e; border: 1px solid #fde68a; }

        /* ============ AVATAR ============ */
        .avatar {
            width: 32px;
            height: 32px;
            border-radius: 50%;
            object-fit: cover;
        }

        .avatar-group {
            display: flex;
        }

        .avatar-group .avatar {
            border: 2px solid white;
            margin-left: -8px;
        }

        .avatar-group .avatar:first-child { margin-left: 0; }

        /* ============ PROJECT CARD ============ */
        .project-card {
            background: var(--white);
            border: 1px solid var(--gray-200);
            border-radius: var(--border-radius);
            padding: 20px;
            transition: all 0.2s;
            text-decoration: none;
            color: inherit;
            display: block;
        }

        .project-card:hover {
            box-shadow: var(--shadow);
            border-color: var(--gray-300);
            transform: translateY(-1px);
        }

        .project-color-bar {
            height: 4px;
            border-radius: 4px;
            margin-bottom: 16px;
        }

        .project-name {
            font-size: 15px;
            font-weight: 600;
            color: var(--gray-900);
            margin-bottom: 4px;
        }

        .project-desc {
            font-size: 12px;
            color: var(--gray-500);
            margin-bottom: 14px;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        .project-meta {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-top: 14px;
            font-size: 12px;
            color: var(--gray-500);
        }

        /* ============ TASK BOARD ============ */
        .task-board {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 16px;
            align-items: start;
        }

        .task-column {
            background: var(--gray-50);
            border-radius: var(--border-radius);
            padding: 12px;
        }

        .task-column-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 12px;
            padding: 0 4px;
        }

        .column-title {
            font-size: 13px;
            font-weight: 600;
            color: var(--gray-700);
        }

        .column-count {
            background: var(--gray-200);
            color: var(--gray-600);
            font-size: 11px;
            font-weight: 600;
            padding: 2px 7px;
            border-radius: 20px;
        }

        .task-card {
            background: var(--white);
            border: 1px solid var(--gray-200);
            border-radius: var(--border-radius-sm);
            padding: 14px;
            margin-bottom: 8px;
            cursor: pointer;
            transition: all 0.2s;
        }

        .task-card:hover {
            box-shadow: var(--shadow-sm);
            border-color: var(--gray-300);
        }

        .task-title {
            font-size: 13px;
            font-weight: 500;
            color: var(--gray-800);
            margin-bottom: 8px;
        }

        .task-footer {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-top: 10px;
        }

        /* ============ TABS ============ */
        .tabs {
            display: flex;
            gap: 0;
            border-bottom: 2px solid var(--gray-200);
            margin-bottom: 24px;
            overflow-x: auto;
        }

        .tab {
            padding: 10px 16px;
            font-size: 13px;
            font-weight: 500;
            color: var(--gray-500);
            text-decoration: none;
            border-bottom: 2px solid transparent;
            margin-bottom: -2px;
            white-space: nowrap;
            display: flex;
            align-items: center;
            gap: 6px;
            transition: all 0.2s;
        }

        .tab:hover { color: var(--gray-800); }

        .tab.active {
            color: var(--primary);
            border-bottom-color: var(--primary);
        }

        /* ============ EMPTY STATE ============ */
        .empty-state {
            text-align: center;
            padding: 48px 24px;
        }

        .empty-icon {
            font-size: 40px;
            margin-bottom: 16px;
            color: var(--gray-300);
        }

        .empty-title {
            font-size: 16px;
            font-weight: 600;
            color: var(--gray-700);
            margin-bottom: 8px;
        }

        .empty-text {
            font-size: 13px;
            color: var(--gray-500);
            margin-bottom: 20px;
        }

        /* ============ SIDEBAR OVERLAY (mobile) ============ */
        .sidebar-overlay {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(0,0,0,0.5);
            z-index: 99;
        }

        /* ============ RESPONSIVE ============ */
        @media (max-width: 1024px) {
            .task-board {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (max-width: 768px) {
            .sidebar {
                transform: translateX(-100%);
            }

            .sidebar.open {
                transform: translateX(0);
            }

            .sidebar-overlay {
                display: block;
            }

            .main-wrapper {
                margin-left: 0;
            }

            .hamburger { display: flex; }

            .page-content { padding: 16px; }

            .task-board { grid-template-columns: 1fr; }

            .stats-grid { grid-template-columns: repeat(2, 1fr); }

            .page-header { flex-direction: column; }

            .form-row { grid-template-columns: 1fr; }

            .modal { max-height: 100vh; border-radius: 0; max-width: 100%; }
        }

        @media (max-width: 480px) {
            .stats-grid { grid-template-columns: 1fr 1fr; }
            .header { padding: 0 16px; }
        }
    </style>

    @stack('styles')
</head>
<body x-data="{ sidebarOpen: false }">

<!-- Sidebar Overlay (mobile) -->
<div class="sidebar-overlay" :class="{ 'open': sidebarOpen }" @click="sidebarOpen = false" x-show="sidebarOpen"></div>

<!-- Sidebar -->
<aside class="sidebar" :class="{ 'open': sidebarOpen }" id="sidebar">
    <a href="{{ route('dashboard') }}" class="sidebar-logo">
        <div class="logo-icon">P</div>
        <span class="logo-text">ProManager</span>
    </a>

    <nav class="sidebar-nav">
        <div class="nav-section">
            <a href="{{ route('dashboard') }}" class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                <i class="fas fa-home"></i>
                <span>Dashboard</span>
            </a>
            <a href="{{ route('projects.index') }}" class="nav-link {{ request()->routeIs('projects.*') ? 'active' : '' }}">
                <i class="fas fa-folder"></i>
                <span>All Projects</span>
            </a>
        </div>

        @if(isset($project))
        <div class="nav-section">
            <div class="nav-section-title">{{ Str::limit($project->name, 18) }}</div>
            <a href="{{ route('projects.show', $project) }}" class="nav-link {{ request()->routeIs('projects.show') ? 'active' : '' }}">
                <i class="fas fa-chart-line"></i>
                <span>Overview</span>
            </a>
            <a href="{{ route('projects.tasks.index', $project) }}" class="nav-link {{ request()->routeIs('projects.tasks.*') ? 'active' : '' }}">
                <i class="fas fa-tasks"></i>
                <span>Tasks</span>
            </a>
            <a href="{{ route('projects.time.index', $project) }}" class="nav-link {{ request()->routeIs('projects.time.*') ? 'active' : '' }}">
                <i class="fas fa-clock"></i>
                <span>Time Tracking</span>
            </a>
            <a href="{{ route('projects.meetings.index', $project) }}" class="nav-link {{ request()->routeIs('projects.meetings.*') ? 'active' : '' }}">
                <i class="fas fa-video"></i>
                <span>Meetings</span>
            </a>
            <a href="{{ route('projects.calls.index', $project) }}" class="nav-link {{ request()->routeIs('projects.calls.*') ? 'active' : '' }}">
                <i class="fas fa-phone"></i>
                <span>Calls</span>
            </a>
            <a href="{{ route('projects.documents.index', $project) }}" class="nav-link {{ request()->routeIs('projects.documents.*') ? 'active' : '' }}">
                <i class="fas fa-file-alt"></i>
                <span>Documents</span>
            </a>
            <a href="{{ route('projects.budget.index', $project) }}" class="nav-link {{ request()->routeIs('projects.budget.*') ? 'active' : '' }}">
                <i class="fas fa-dollar-sign"></i>
                <span>Budget</span>
            </a>
        </div>
        @endif
    </nav>

    <div class="sidebar-footer">
        <div class="user-card">
            <img src="{{ auth()->user()->avatar_url }}" alt="{{ auth()->user()->name }}" class="user-avatar">
            <div class="user-info">
                <div class="user-name">{{ auth()->user()->name }}</div>
                <div class="user-role">{{ ucfirst(auth()->user()->role) }}</div>
            </div>
        </div>
    </div>
</aside>

<!-- Main Content -->
<div class="main-wrapper">
    <!-- Header -->
    <header class="header">
        <div class="header-left">
            <button class="hamburger" @click="sidebarOpen = !sidebarOpen">
                <i class="fas fa-bars"></i>
            </button>
            <nav class="page-breadcrumb">
                @yield('breadcrumb')
            </nav>
        </div>
        <div class="header-right">
            <a href="{{ route('projects.create') }}" class="btn btn-primary btn-sm">
                <i class="fas fa-plus"></i>
                <span class="d-none-mobile">New Project</span>
            </a>
            <form action="{{ route('logout') }}" method="POST" style="display:inline">
                @csrf
                <button type="submit" class="header-btn" title="Logout">
                    <i class="fas fa-sign-out-alt"></i>
                </button>
            </form>
        </div>
    </header>

    <!-- Page Content -->
    <main class="page-content">
        @if(session('success'))
        <div class="alert alert-success">
            <i class="fas fa-check-circle"></i>
            {{ session('success') }}
        </div>
        @endif

        @if(session('error'))
        <div class="alert alert-danger">
            <i class="fas fa-exclamation-circle"></i>
            {{ session('error') }}
        </div>
        @endif

        @if($errors->any())
        <div class="alert alert-danger">
            <i class="fas fa-exclamation-circle"></i>
            <div>
                @foreach($errors->all() as $error)
                <div>{{ $error }}</div>
                @endforeach
            </div>
        </div>
        @endif

        @yield('content')
    </main>
</div>

<script>
// Auto-close alerts
setTimeout(() => {
    document.querySelectorAll('.alert').forEach(a => {
        a.style.transition = 'opacity 0.5s';
        a.style.opacity = '0';
        setTimeout(() => a.remove(), 500);
    });
}, 4000);
</script>

@stack('scripts')
</body>
</html>
