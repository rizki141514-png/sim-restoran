<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'SIM Restoran') }}</title>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <style>
        :root {
            --navy:       #1B3A2D;
            --navy-light: #244736;
            --navy-dark:  #132A20;
            --green:      #2E7D4F;
            --green-light:#3A9B63;
            --green-dark: #236B3F;
            --sidebar-w:  250px;
        }

        * { font-family: 'Inter', sans-serif; }

        body {
            background: #f0f2f5;
            min-height: 100vh;
        }

        /* ======= RESPONSIVE LAYOUT ======= */
        @media (min-width: 768px) {
            .sidebar-desktop {
                width: var(--sidebar-w);
                position: fixed;
                top: 0; bottom: 0; left: 0;
                z-index: 1040;
                background: linear-gradient(180deg, var(--navy-dark) 0%, var(--navy) 100%);
                display: flex;
                flex-direction: column;
                overflow-y: auto;
            }
            .main-content {
                margin-left: var(--sidebar-w);
                min-height: 100vh;
            }
            .btn-mobile-sidebar { display: none !important; }
        }

        @media (max-width: 767.98px) {
            .sidebar-desktop { display: none; }
            .main-content { width: 100%; min-height: 100vh; }
            .btn-mobile-sidebar { display: inline-block; }
        }

        /* ======= SIDEBAR SHARED STYLES ======= */
        .sidebar-brand {
            padding: 1.25rem 1rem;
            border-bottom: 1px solid rgba(255,255,255,0.08);
            display: flex;
            align-items: center;
            gap: 0.75rem;
            color: white;
            text-decoration: none;
        }
        .sidebar-brand:hover { color: white; }

        .sidebar-brand .brand-icon {
            width: 40px; height: 40px;
            background: var(--green);
            border-radius: 10px;
            display: flex; align-items: center; justify-content: center;
            font-size: 1.25rem; color: white;
        }

        .sidebar-brand span {
            font-weight: 700; font-size: 1.1rem;
        }

        .sidebar-nav { padding: 0.75rem 0; flex: 1; }

        .nav-section {
            padding: 0.75rem 1.25rem 0.35rem;
            font-size: 0.65rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.1em;
            color: rgba(255,255,255,0.35);
        }

        .nav-item a {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            padding: 0.6rem 1.25rem;
            color: rgba(255,255,255,0.65);
            text-decoration: none;
            font-size: 0.875rem;
            font-weight: 500;
            border-radius: 8px;
            transition: all 0.15s;
            margin: 0 0.5rem;
        }

        .nav-item a:hover {
            color: #fff;
            background: rgba(255,255,255,0.08);
        }

        .nav-item a.active {
            color: #fff;
            background: var(--green);
            box-shadow: 0 2px 8px rgba(46,125,79,0.4);
        }

        .nav-item a i { font-size: 1.15rem; width: 22px; text-align: center; }

        /* Sidebar footer */
        .sidebar-footer {
            padding: 1rem;
            border-top: 1px solid rgba(255,255,255,0.08);
            background: rgba(0,0,0,0.15);
        }

        .sidebar-footer .user-info {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            color: rgba(255,255,255,0.7);
        }

        .sidebar-footer .avatar {
            width: 36px; height: 36px;
            border-radius: 50%;
            background: var(--green);
            display: flex; align-items: center; justify-content: center;
            font-weight: 700; color: white; font-size: 0.85rem;
        }

        .sidebar-footer .user-name { font-weight: 600; font-size: 0.85rem; color: white; line-height: 1.2; }
        .sidebar-footer .user-role { font-size: 0.7rem; color: rgba(255,255,255,0.5); text-transform: capitalize; }

        /* Offcanvas dark theme override */
        .offcanvas-dark {
            background: linear-gradient(180deg, var(--navy-dark) 0%, var(--navy) 100%);
            border-right: none;
        }

        /* ======= MAIN CONTENT & TOPBAR ======= */
        .topbar {
            background: #fff;
            border-bottom: 1px solid #e5e7eb;
            padding: 0.75rem 1.5rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
            position: sticky;
            top: 0;
            z-index: 1020;
        }

        .btn-mobile-sidebar {
            border: none; background: none;
            font-size: 1.5rem; color: var(--navy);
            padding: 0; margin-right: 1rem;
        }

        @keyframes blink { 50% { opacity: 0; } }
        .blink-badge { animation: blink 1.2s linear infinite; }

        /* ======= CARD STYLES ======= */
        .stat-card {
            border: none; border-radius: 12px;
            box-shadow: 0 1px 3px rgba(0,0,0,0.08), 0 4px 12px rgba(0,0,0,0.04);
            transition: transform 0.2s, box-shadow 0.2s;
        }
        .stat-card:hover { transform: translateY(-2px); box-shadow: 0 4px 16px rgba(0,0,0,0.12); }
        .stat-icon { width: 48px; height: 48px; border-radius: 12px; display: flex; align-items: center; justify-content: center; font-size: 1.35rem; }

        /* Table grid */
        .table-grid-item {
            border-radius: 10px; padding: 1rem; text-align: center; font-weight: 700; font-size: 0.9rem;
            min-height: 70px; display: flex; flex-direction: column; align-items: center; justify-content: center;
            transition: transform 0.15s; cursor: default;
        }
        .table-grid-item:hover { transform: scale(1.05); }
        .table-grid-item .table-num { font-size: 1.1rem; }
        .table-grid-item .table-cap { font-size: 0.7rem; font-weight: 500; opacity: 0.8; }
    </style>
</head>
<body>

    <!-- Desktop Sidebar -->
    <aside class="sidebar-desktop shadow-lg">
        <a href="{{ route('dashboard') }}" class="sidebar-brand">
            <div class="brand-icon"><i class="bi bi-shop"></i></div>
            <span>SIM Restoran</span>
        </a>
        
        @include('layouts.sidebar')

        <div class="sidebar-footer">
            <div class="user-info">
                <div class="avatar">{{ strtoupper(substr(Auth::user()->name, 0, 1)) }}</div>
                <div style="flex:1; overflow:hidden;">
                    <div class="user-name text-truncate">{{ Auth::user()->name }}</div>
                    <div class="user-role"><i class="bi bi-person-badge me-1"></i>{{ Auth::user()->role }}</div>
                </div>
                <form method="POST" action="{{ route('logout') }}" class="ms-auto">
                    @csrf
                    <button type="submit" class="btn btn-sm text-white border-0" style="background:rgba(255,255,255,0.1)" title="Logout">
                        <i class="bi bi-box-arrow-right"></i>
                    </button>
                </form>
            </div>
        </div>
    </aside>

    <!-- Mobile Offcanvas Sidebar -->
    <div class="offcanvas offcanvas-start offcanvas-dark d-md-none" tabindex="-1" id="mobileSidebar" aria-labelledby="mobileSidebarLabel">
        <div class="d-flex flex-column h-100">
            <div class="d-flex justify-content-between align-items-center pe-3" style="border-bottom: 1px solid rgba(255,255,255,0.08);">
                <a href="{{ route('dashboard') }}" class="sidebar-brand border-0 w-100">
                    <div class="brand-icon"><i class="bi bi-shop"></i></div>
                    <span>SIM Restoran</span>
                </a>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas" aria-label="Close"></button>
            </div>
            
            <div style="overflow-y:auto; flex:1">
                @include('layouts.sidebar')
            </div>

            <div class="sidebar-footer mt-auto">
                <div class="user-info">
                    <div class="avatar">{{ strtoupper(substr(Auth::user()->name, 0, 1)) }}</div>
                    <div style="flex:1; overflow:hidden;">
                        <div class="user-name text-truncate">{{ Auth::user()->name }}</div>
                        <div class="user-role"><i class="bi bi-person-badge me-1"></i>{{ Auth::user()->role }}</div>
                    </div>
                    <form method="POST" action="{{ route('logout') }}" class="ms-auto">
                        @csrf
                        <button type="submit" class="btn btn-sm text-white border-0" style="background:rgba(255,255,255,0.1)" title="Logout">
                            <i class="bi bi-box-arrow-right"></i>
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Content -->
    <div class="main-content">
        <!-- Top Bar -->
        <div class="topbar">
            <div class="d-flex align-items-center">
                <button class="btn-mobile-sidebar" data-bs-toggle="offcanvas" data-bs-target="#mobileSidebar">
                    <i class="bi bi-list"></i>
                </button>

                <!-- Breadcrumb -->
                <nav aria-label="breadcrumb" class="d-none d-sm-block">
                    <ol class="breadcrumb mb-0" style="font-size:0.85rem; font-weight:500;">
                        <li class="breadcrumb-item">
                            <a href="{{ route('dashboard') }}" class="text-decoration-none" style="color:var(--green)">Home</a>
                        </li>
                        @php
                            $segments = request()->segments();
                            // Filter out "admin" prefix if it's the first segment for cleaner breadcrumb
                            if(!empty($segments) && $segments[0] === 'admin') {
                                array_shift($segments);
                            }
                        @endphp
                        @foreach($segments as $segment)
                            @if($loop->last)
                                <li class="breadcrumb-item active text-capitalize" aria-current="page">{{ $segment }}</li>
                            @else
                                <li class="breadcrumb-item text-capitalize text-muted">{{ $segment }}</li>
                            @endif
                        @endforeach
                    </ol>
                </nav>
                <div class="d-sm-none fw-bold" style="color:var(--navy)">{{ $header ?? 'SIM Restoran' }}</div>
            </div>

            <div class="d-flex align-items-center gap-4">
                <!-- Notifications (Pending Orders) -->
                @php
                    $pendingCount = \App\Models\Order::where('status', 'pending')->count();
                @endphp
                <a href="{{ route('orders.index', ['status' => 'pending']) }}" class="position-relative text-dark text-decoration-none">
                    <i class="bi bi-bell fs-5"></i>
                    @if($pendingCount > 0)
                        <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger blink-badge" style="font-size:0.6rem; border:2px solid #fff">
                            {{ $pendingCount }}
                        </span>
                    @endif
                </a>

                <!-- Clock & Date -->
                <div class="text-end d-none d-md-block" style="line-height:1.2">
                    <div class="fw-bold" style="color:var(--navy); font-size:0.85rem" id="liveClock">--:--:--</div>
                    <div class="text-muted" style="font-size:0.75rem">{{ now()->translatedFormat('l, d F Y') }}</div>
                </div>
            </div>
        </div>

        <!-- Page Content -->
        <div class="p-3 p-lg-4">
            @if(session('error'))
                <div class="alert alert-danger d-flex align-items-center" role="alert">
                    <i class="bi bi-exclamation-triangle-fill me-2"></i>
                    {{ session('error') }}
                </div>
            @endif
            @if(session('success'))
                <div class="alert alert-success d-flex align-items-center" role="alert">
                    <i class="bi bi-check-circle-fill me-2"></i>
                    {{ session('success') }}
                </div>
            @endif

            {{ $slot ?? '' }}
            @yield('content')
        </div>
    </div>

    <!-- Bootstrap 5 JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Live Clock
        function updateClock() {
            const now = new Date();
            const timeString = now.toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit', second: '2-digit' });
            document.getElementById('liveClock').innerText = timeString;
        }
        setInterval(updateClock, 1000);
        updateClock();
    </script>
    @stack('scripts')
</body>
</html>
