<nav class="sidebar-nav">
    <div class="nav-section">Utama</div>
    <div class="nav-item">
        <a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard') ? 'active' : '' }}">
            <i class="bi bi-grid-1x2-fill"></i> Dashboard
        </a>
    </div>

    <div class="nav-section">Operasional</div>
    <div class="nav-item">
        <a href="{{ route('orders.index') }}" class="{{ request()->routeIs('orders.*') ? 'active' : '' }}">
            <i class="bi bi-receipt"></i> Pesanan
        </a>
    </div>

    @if(auth()->user()->hasRole('admin', 'kasir'))
    <div class="nav-item">
        <a href="{{ route('kasir.index') }}" class="{{ request()->routeIs('kasir.*') ? 'active' : '' }}">
            <i class="bi bi-cash-stack"></i> Kasir
        </a>
    </div>
    @endif

    @if(auth()->user()->hasRole('admin'))
    <div class="nav-section">Master Data</div>
    <div class="nav-item">
        <a href="{{ route('admin.menus.index') }}" class="{{ request()->routeIs('admin.menus.*') ? 'active' : '' }}">
            <i class="bi bi-book-fill"></i> Menu Makanan
        </a>
    </div>
    <div class="nav-item">
        <a href="{{ route('admin.categories.index') }}" class="{{ request()->routeIs('admin.categories.*') ? 'active' : '' }}">
            <i class="bi bi-tag-fill"></i> Kategori
        </a>
    </div>
    <div class="nav-item">
        <a href="{{ route('admin.tables.index') }}" class="{{ request()->routeIs('admin.tables.*') ? 'active' : '' }}">
            <i class="bi bi-grid-3x3-gap-fill"></i> Meja
        </a>
    </div>
    @endif

    @if(auth()->user()->hasRole('admin', 'kasir'))
    <div class="nav-section">Laporan</div>
    <div class="nav-item">
        <a href="{{ route('reports.index') }}" class="{{ request()->routeIs('reports.*') ? 'active' : '' }}">
            <i class="bi bi-bar-chart-line-fill"></i> Laporan
        </a>
    </div>
    @endif

    @if(auth()->user()->hasRole('admin'))
    <div class="nav-section">Administrasi</div>
    <div class="nav-item">
        <a href="{{ route('admin.users.index') }}" class="{{ request()->routeIs('admin.users.*') ? 'active' : '' }}">
            <i class="bi bi-people-fill"></i> Pengguna
        </a>
    </div>
    @endif
</nav>
