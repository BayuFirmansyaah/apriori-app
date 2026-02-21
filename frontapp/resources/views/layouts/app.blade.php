<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Apriori App') - Market Basket Analysis</title>

    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <style>
        /* ======================================
           ATLASSIAN / JIRA DESIGN SYSTEM
           ====================================== */
        :root {
            /* Atlassian Neutral Palette */
            --N0: #FFFFFF;
            --N10: #FAFBFC;
            --N20: #F4F5F7;
            --N30: #EBECF0;
            --N40: #DFE1E6;
            --N50: #C1C7D0;
            --N60: #B3BAC5;
            --N80: #97A0AF;
            --N100: #7A869A;
            --N200: #6B778C;
            --N300: #5E6C84;
            --N400: #505F79;
            --N500: #42526E;
            --N600: #344563;
            --N700: #253858;
            --N800: #172B4D;
            --N900: #091E42;

            /* Atlassian Blue */
            --B50: #DEEBFF;
            --B75: #B3D4FF;
            --B100: #4C9AFF;
            --B200: #2684FF;
            --B300: #0065FF;
            --B400: #0052CC;
            --B500: #0747A6;

            /* Atlassian Green */
            --G50: #E3FCEF;
            --G75: #ABF5D1;
            --G200: #57D9A3;
            --G300: #36B37E;
            --G400: #00875A;

            /* Atlassian Yellow */
            --Y50: #FFFAE6;
            --Y75: #FFF0B3;
            --Y200: #FFC400;
            --Y300: #FFAB00;

            /* Atlassian Red */
            --R50: #FFEBE6;
            --R75: #FFBDAD;
            --R300: #FF5630;
            --R400: #DE350B;

            /* Atlassian Purple */
            --P50: #EAE6FF;
            --P300: #6554C0;
            --P400: #5243AA;

            /* Atlassian Teal */
            --T50: #E6FCFF;
            --T300: #00B8D9;

            --sidebar-width: 240px;
            --topbar-height: 56px;
        }

        * {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Oxygen, Ubuntu, 'Fira Sans', 'Droid Sans', 'Helvetica Neue', sans-serif;
        }

        body {
            background-color: var(--N10);
            color: var(--N800);
            font-size: 14px;
            line-height: 1.42857143;
            margin: 0;
        }

        a {
            color: var(--B400);
            text-decoration: none;
        }

        a:hover {
            color: var(--B300);
            text-decoration: underline;
        }

        /* ============ TOP NAV BAR (Atlassian style) ============ */
        .topbar {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            height: var(--topbar-height);
            background: var(--B500);
            display: flex;
            align-items: center;
            padding: 0 12px;
            z-index: 1100;
            gap: 8px;
        }

        .topbar .brand {
            display: flex;
            align-items: center;
            gap: 8px;
            color: white;
            padding: 4px 8px;
            border-radius: 3px;
            cursor: default;
        }

        .topbar .brand-icon {
            width: 32px;
            height: 32px;
            background: rgba(255, 255, 255, 0.2);
            border-radius: 4px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 16px;
        }

        .topbar .brand-name {
            font-weight: 600;
            font-size: 14px;
            letter-spacing: -0.003em;
        }

        .topbar .nav-items {
            display: flex;
            gap: 4px;
            margin-left: 16px;
        }

        .topbar .nav-item {
            color: rgba(255, 255, 255, 0.85);
            padding: 6px 12px;
            border-radius: 3px;
            font-size: 14px;
            font-weight: 500;
            transition: background 0.1s;
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .topbar .nav-item:hover {
            background: rgba(255, 255, 255, 0.15);
            color: white;
            text-decoration: none;
        }

        .topbar .nav-item.active {
            background: rgba(255, 255, 255, 0.2);
            color: white;
        }

        .topbar .nav-item i {
            font-size: 15px;
        }

        /* ============ LEFT SIDEBAR ============ */
        .sidebar {
            position: fixed;
            top: var(--topbar-height);
            left: 0;
            bottom: 0;
            width: var(--sidebar-width);
            background: var(--N0);
            border-right: 1px solid var(--N30);
            overflow-y: auto;
            z-index: 1000;
            padding: 16px 0;
        }

        .sidebar .sidebar-section {
            padding: 0 8px;
            margin-bottom: 16px;
        }

        .sidebar .sidebar-heading {
            font-size: 11px;
            font-weight: 700;
            color: var(--N200);
            text-transform: uppercase;
            letter-spacing: 0.08em;
            padding: 8px 12px 4px;
        }

        .sidebar .sidebar-link {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 6px 12px;
            border-radius: 3px;
            color: var(--N500);
            font-size: 14px;
            font-weight: 400;
            transition: background 0.1s, color 0.1s;
        }

        .sidebar .sidebar-link:hover {
            background: var(--N20);
            color: var(--N800);
            text-decoration: none;
        }

        .sidebar .sidebar-link.active {
            background: var(--B50);
            color: var(--B400);
            font-weight: 500;
        }

        .sidebar .sidebar-link i {
            font-size: 16px;
            width: 20px;
            text-align: center;
            flex-shrink: 0;
        }

        .sidebar .sidebar-link.active i {
            color: var(--B400);
        }

        .sidebar .sidebar-divider {
            height: 1px;
            background: var(--N30);
            margin: 8px 12px;
        }

        .sidebar .project-info {
            padding: 12px;
            margin: 0 8px;
            background: var(--N20);
            border-radius: 3px;
        }

        .sidebar .project-info .project-icon {
            width: 24px;
            height: 24px;
            background: linear-gradient(135deg, var(--B400), var(--P400));
            border-radius: 3px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 12px;
            color: white;
            flex-shrink: 0;
        }

        .sidebar .project-info .project-name {
            font-weight: 600;
            font-size: 14px;
            color: var(--N800);
        }

        .sidebar .project-info .project-type {
            font-size: 12px;
            color: var(--N200);
        }

        /* ============ MAIN CONTENT ============ */
        .main-content {
            margin-left: var(--sidebar-width);
            margin-top: var(--topbar-height);
            min-height: calc(100vh - var(--topbar-height));
        }

        .page-header {
            background: var(--N0);
            border-bottom: 1px solid var(--N30);
            padding: 20px 32px 16px;
        }

        .page-header .breadcrumb {
            margin-bottom: 4px;
            font-size: 13px;
        }

        .page-header .breadcrumb-item+.breadcrumb-item::before {
            content: "/";
            color: var(--N80);
        }

        .page-header .breadcrumb-item a {
            color: var(--N200);
        }

        .page-header .breadcrumb-item.active {
            color: var(--N200);
        }

        .page-header h1 {
            font-size: 24px;
            font-weight: 500;
            color: var(--N900);
            margin: 0;
            line-height: 1.2;
        }

        .page-content {
            padding: 24px 32px;
        }

        /* ============ CARDS — Atlassian ============ */
        .atl-card {
            background: var(--N0);
            border: 1px solid var(--N30);
            border-radius: 3px;
            overflow: hidden;
        }

        .atl-card .card-header {
            background: var(--N0);
            border-bottom: 1px solid var(--N30);
            padding: 12px 16px;
            font-size: 14px;
            font-weight: 600;
            color: var(--N800);
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .atl-card .card-body {
            padding: 16px;
        }

        /* ============ STAT PANELS ============ */
        .stat-panel {
            background: var(--N0);
            border: 1px solid var(--N30);
            border-radius: 3px;
            padding: 16px 20px;
            display: flex;
            align-items: flex-start;
            gap: 16px;
        }

        .stat-panel .stat-icon-wrap {
            width: 40px;
            height: 40px;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 18px;
            flex-shrink: 0;
        }

        .stat-panel .stat-content .stat-value {
            font-size: 24px;
            font-weight: 600;
            color: var(--N900);
            line-height: 1.2;
        }

        .stat-panel .stat-content .stat-label {
            font-size: 12px;
            color: var(--N200);
            font-weight: 500;
            text-transform: uppercase;
            letter-spacing: 0.04em;
            margin-top: 2px;
        }

        /* ============ TABLES — Atlassian ============ */
        .atl-table {
            width: 100%;
            border-collapse: collapse;
        }

        .atl-table thead th {
            padding: 8px 12px;
            font-size: 12px;
            font-weight: 600;
            color: var(--N200);
            text-transform: uppercase;
            letter-spacing: 0.04em;
            border-bottom: 2px solid var(--N40);
            background: var(--N0);
            white-space: nowrap;
        }

        .atl-table tbody td {
            padding: 8px 12px;
            font-size: 14px;
            color: var(--N800);
            border-bottom: 1px solid var(--N30);
            vertical-align: middle;
        }

        .atl-table tbody tr:hover {
            background: var(--N10);
        }

        .atl-table tbody tr:last-child td {
            border-bottom: none;
        }

        /* ============ LOZENGES (Status pills) — Atlassian ============ */
        .lozenge {
            display: inline-flex;
            align-items: center;
            padding: 2px 8px;
            border-radius: 3px;
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.02em;
            line-height: 1.6;
        }

        .lozenge-success {
            background: var(--G50);
            color: var(--G400);
        }

        .lozenge-info {
            background: var(--B50);
            color: var(--B400);
        }

        .lozenge-warning {
            background: var(--Y50);
            color: #974F0C;
        }

        .lozenge-danger {
            background: var(--R50);
            color: var(--R400);
        }

        .lozenge-default {
            background: var(--N20);
            color: var(--N400);
        }

        /* ============ BUTTONS — Atlassian ============ */
        .btn-atl-primary {
            background: var(--B400);
            color: white;
            border: none;
            padding: 6px 12px;
            border-radius: 3px;
            font-size: 14px;
            font-weight: 500;
            cursor: pointer;
            transition: background 0.1s;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }

        .btn-atl-primary:hover {
            background: var(--B300);
            color: white;
            text-decoration: none;
        }

        .btn-atl-default {
            background: var(--N20);
            color: var(--N500);
            border: none;
            padding: 6px 12px;
            border-radius: 3px;
            font-size: 14px;
            font-weight: 500;
            cursor: pointer;
            transition: background 0.1s;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }

        .btn-atl-default:hover {
            background: var(--N30);
            color: var(--N800);
            text-decoration: none;
        }

        .btn-atl-subtle {
            background: transparent;
            color: var(--N200);
            border: none;
            padding: 6px 8px;
            border-radius: 3px;
            font-size: 14px;
            cursor: pointer;
            transition: background 0.1s;
            display: inline-flex;
            align-items: center;
            gap: 4px;
        }

        .btn-atl-subtle:hover {
            background: var(--N20);
            color: var(--N800);
            text-decoration: none;
        }

        /* ============ EMPTY STATE ============ */
        .empty-state {
            padding: 48px 24px;
            text-align: center;
        }

        .empty-state .empty-icon {
            font-size: 48px;
            color: var(--N50);
            margin-bottom: 16px;
        }

        .empty-state h3 {
            font-size: 20px;
            font-weight: 500;
            color: var(--N800);
            margin-bottom: 8px;
        }

        .empty-state p {
            font-size: 14px;
            color: var(--N200);
            margin-bottom: 20px;
            max-width: 400px;
            margin-left: auto;
            margin-right: auto;
        }

        /* ============ LINK STYLED AS ROW ============ */
        .atl-table tbody tr.clickable-row {
            cursor: pointer;
        }

        .atl-table tbody tr.clickable-row:hover {
            background: var(--N20);
        }

        /* ============ RESPONSIVE ============ */
        @media (max-width: 768px) {
            .sidebar {
                display: none;
            }

            .main-content {
                margin-left: 0;
            }

            .page-content {
                padding: 16px;
            }

            .page-header {
                padding: 16px;
            }
        }
    </style>
    @stack('styles')
</head>

<body>
    <!-- Atlassian Top Navigation -->
    <nav class="topbar">
        <div class="brand">
            <div class="brand-icon">
                <i class="bi bi-graph-up-arrow"></i>
            </div>
            <span class="brand-name">Apriori App</span>
        </div>

        <div class="nav-items">
            <a href="{{ route('dashboard') }}" class="nav-item {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                Dashboard
            </a>
            <a href="{{ route('analisa.create') }}"
                class="nav-item {{ request()->routeIs('analisa.*') ? 'active' : '' }}">
                Analisa
            </a>
            <a href="{{ route('history.index') }}"
                class="nav-item {{ request()->routeIs('history.*') || request()->routeIs('activity.*') ? 'active' : '' }}">
                Riwayat
            </a>
        </div>
    </nav>

    <!-- Left Sidebar -->
    <aside class="sidebar">
        <div class="sidebar-section">
            <div class="project-info d-flex align-items-center gap-10" style="gap:10px;">
                <div class="project-icon">
                    <i class="bi bi-diagram-3"></i>
                </div>
                <div>
                    <div class="project-name">Market Basket</div>
                    <div class="project-type">Analisis Apriori</div>
                </div>
            </div>
        </div>

        <div class="sidebar-section">
            <div class="sidebar-heading">Menu Utama</div>
            <a href="{{ route('dashboard') }}"
                class="sidebar-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                <i class="bi bi-grid-1x2"></i>
                <span>Dashboard</span>
            </a>
            <a href="{{ route('analisa.create') }}"
                class="sidebar-link {{ request()->routeIs('analisa.*') ? 'active' : '' }}">
                <i class="bi bi-plus-square"></i>
                <span>Analisa Baru</span>
            </a>
            <a href="{{ route('history.index') }}"
                class="sidebar-link {{ request()->routeIs('history.*') || request()->routeIs('activity.*') ? 'active' : '' }}">
                <i class="bi bi-clock-history"></i>
                <span>Riwayat Analisa</span>
            </a>
        </div>

        <div class="sidebar-divider"></div>

        <div class="sidebar-section">
            <div class="sidebar-heading">Informasi</div>
            <a href="#" class="sidebar-link">
                <i class="bi bi-info-circle"></i>
                <span>Tentang Apriori</span>
            </a>
            <a href="#" class="sidebar-link">
                <i class="bi bi-question-circle"></i>
                <span>Panduan Penggunaan</span>
            </a>
        </div>
    </aside>

    <!-- Main Content -->
    <main class="main-content">
        @yield('content')
    </main>

    <!-- Bootstrap 5 JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
        const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

        function showSuccess(title, text) {
            return Swal.fire({
                icon: 'success', title, text,
                confirmButtonText: 'OK',
                confirmButtonColor: '#0052CC',
                customClass: { popup: 'swal-atl' }
            });
        }

        function showError(title, text) {
            return Swal.fire({
                icon: 'error', title, text,
                confirmButtonText: 'OK',
                confirmButtonColor: '#DE350B',
                customClass: { popup: 'swal-atl' }
            });
        }

        function showLoading(title, text) {
            Swal.fire({
                title, text,
                allowOutsideClick: false,
                allowEscapeKey: false,
                showConfirmButton: false,
                didOpen: () => Swal.showLoading(),
            });
        }
    </script>

    @stack('scripts')
</body>

</html>