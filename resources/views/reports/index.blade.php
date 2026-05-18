@extends('layouts.app')

@section('content')
{{-- Header --}}
<div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
    <div>
        <h4 class="fw-bold mb-0" style="color:var(--navy)"><i class="bi bi-bar-chart-line-fill me-2"></i>Laporan Transaksi</h4>
        <small class="text-muted">
            Periode: {{ $startDate->format('d M Y') }}
            @if($startDate->format('Ymd') !== $endDate->format('Ymd'))
                — {{ $endDate->format('d M Y') }}
            @endif
        </small>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ route('reports.export.csv', request()->all()) }}" class="btn btn-sm btn-outline-success">
            <i class="bi bi-filetype-csv me-1"></i> CSV
        </a>
        <a href="{{ route('reports.export.pdf', request()->all()) }}" class="btn btn-sm btn-outline-danger">
            <i class="bi bi-file-earmark-pdf me-1"></i> PDF
        </a>
        <button onclick="window.print()" class="btn btn-sm btn-outline-dark">
            <i class="bi bi-printer me-1"></i> Cetak
        </button>
    </div>
</div>

{{-- Filter --}}
<div class="card border-0 shadow-sm mb-4" style="border-radius:12px">
    <div class="card-body py-3">
        <form method="GET" action="{{ route('reports.index') }}">
            <div class="row g-2 align-items-end">
                {{-- Periode --}}
                <div class="col-md-2">
                    <label class="form-label fw-semibold" style="font-size:0.8rem"><i class="bi bi-calendar3 me-1"></i>Periode</label>
                    <select name="period" class="form-select form-select-sm" id="periodSelect"
                            onchange="toggleCustomDates()">
                        <option value="daily" {{ $period === 'daily' ? 'selected' : '' }}>Harian</option>
                        <option value="weekly" {{ $period === 'weekly' ? 'selected' : '' }}>Mingguan</option>
                        <option value="monthly" {{ $period === 'monthly' ? 'selected' : '' }}>Bulanan</option>
                        <option value="custom" {{ $period === 'custom' ? 'selected' : '' }}>Kustom</option>
                    </select>
                </div>

                {{-- Custom Dates --}}
                <div class="col-md-2" id="customStartDate" style="{{ $period === 'custom' ? '' : 'display:none' }}">
                    <label class="form-label fw-semibold" style="font-size:0.8rem">Dari</label>
                    <input type="date" name="start_date" class="form-control form-control-sm"
                           value="{{ $startDate->format('Y-m-d') }}">
                </div>
                <div class="col-md-2" id="customEndDate" style="{{ $period === 'custom' ? '' : 'display:none' }}">
                    <label class="form-label fw-semibold" style="font-size:0.8rem">Sampai</label>
                    <input type="date" name="end_date" class="form-control form-control-sm"
                           value="{{ $endDate->format('Y-m-d') }}">
                </div>

                {{-- Metode --}}
                <div class="col-md-2">
                    <label class="form-label fw-semibold" style="font-size:0.8rem"><i class="bi bi-credit-card me-1"></i>Metode</label>
                    <select name="payment_method" class="form-select form-select-sm">
                        <option value="">Semua</option>
                        <option value="cash" {{ request('payment_method') === 'cash' ? 'selected' : '' }}>Tunai</option>
                        <option value="transfer" {{ request('payment_method') === 'transfer' ? 'selected' : '' }}>Transfer</option>
                        <option value="qris" {{ request('payment_method') === 'qris' ? 'selected' : '' }}>QRIS</option>
                    </select>
                </div>

                {{-- Kasir --}}
                <div class="col-md-2">
                    <label class="form-label fw-semibold" style="font-size:0.8rem"><i class="bi bi-person me-1"></i>Kasir</label>
                    <select name="cashier" class="form-select form-select-sm">
                        <option value="">Semua Kasir</option>
                        @foreach($cashiers as $c)
                            <option value="{{ $c->id }}" {{ request('cashier') == $c->id ? 'selected' : '' }}>{{ $c->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-2 d-flex gap-2">
                    <button type="submit" class="btn btn-dark btn-sm flex-fill"><i class="bi bi-filter"></i> Tampilkan</button>
                    <a href="{{ route('reports.index') }}" class="btn btn-outline-secondary btn-sm"><i class="bi bi-arrow-counterclockwise"></i></a>
                </div>
            </div>
        </form>
    </div>
</div>

{{-- Summary Cards --}}
<div class="row g-3 mb-4">
    <div class="col-sm-6 col-lg-3">
        <div class="card border-0 shadow-sm h-100" style="border-radius:12px;border-left:4px solid var(--green)!important">
            <div class="card-body">
                <div class="d-flex align-items-center gap-3">
                    <div class="stat-icon" style="background:linear-gradient(135deg,#2E7D4F,#3A9B63);color:white">
                        <i class="bi bi-cash-coin"></i>
                    </div>
                    <div>
                        <small class="text-muted fw-semibold">Total Pendapatan</small>
                        <div class="fw-bold fs-5" style="color:var(--green)">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-lg-3">
        <div class="card border-0 shadow-sm h-100" style="border-radius:12px;border-left:4px solid #0d6efd!important">
            <div class="card-body">
                <div class="d-flex align-items-center gap-3">
                    <div class="stat-icon" style="background:linear-gradient(135deg,#0d6efd,#3d8bfd);color:white">
                        <i class="bi bi-receipt"></i>
                    </div>
                    <div>
                        <small class="text-muted fw-semibold">Jumlah Transaksi</small>
                        <div class="fw-bold fs-5" style="color:#0d6efd">{{ $totalTx }}</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-lg-3">
        <div class="card border-0 shadow-sm h-100" style="border-radius:12px;border-left:4px solid #fd7e14!important">
            <div class="card-body">
                <div class="d-flex align-items-center gap-3">
                    <div class="stat-icon" style="background:linear-gradient(135deg,#fd7e14,#ff922b);color:white">
                        <i class="bi bi-graph-up-arrow"></i>
                    </div>
                    <div>
                        <small class="text-muted fw-semibold">Rata-rata Transaksi</small>
                        <div class="fw-bold fs-5" style="color:#fd7e14">Rp {{ number_format($avgTransaction, 0, ',', '.') }}</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-lg-3">
        <div class="card border-0 shadow-sm h-100" style="border-radius:12px;border-left:4px solid #6f42c1!important">
            <div class="card-body">
                <div class="d-flex align-items-center gap-3">
                    <div class="stat-icon" style="background:linear-gradient(135deg,#6f42c1,#8b5cf6);color:white">
                        <i class="bi bi-trophy-fill"></i>
                    </div>
                    <div>
                        <small class="text-muted fw-semibold">Menu Terlaris</small>
                        <div class="fw-bold" style="color:#6f42c1;font-size:0.95rem">
                            {{ $topMenuQuery->menu_name ?? '-' }}
                            @if($topMenuQuery)
                                <span class="badge bg-dark rounded-pill ms-1">{{ $topMenuQuery->total_qty }}x</span>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Charts --}}
<div class="row g-3 mb-4">
    {{-- Line Chart: Revenue --}}
    <div class="col-lg-7">
        <div class="card border-0 shadow-sm" style="border-radius:12px">
            <div class="card-body">
                <h6 class="fw-bold mb-3" style="color:var(--navy)"><i class="bi bi-graph-up me-2"></i>Pendapatan Harian</h6>
                <canvas id="revenueChart" height="200"></canvas>
            </div>
        </div>
    </div>

    {{-- Donut: Payment Methods --}}
    <div class="col-lg-5">
        <div class="card border-0 shadow-sm" style="border-radius:12px">
            <div class="card-body">
                <h6 class="fw-bold mb-3" style="color:var(--navy)"><i class="bi bi-pie-chart-fill me-2"></i>Metode Pembayaran</h6>
                <div style="max-height:230px;display:flex;justify-content:center">
                    <canvas id="methodChart"></canvas>
                </div>
            </div>
        </div>
    </div>

    {{-- Bar: Top Menu --}}
    <div class="col-12">
        <div class="card border-0 shadow-sm" style="border-radius:12px">
            <div class="card-body">
                <h6 class="fw-bold mb-3" style="color:var(--navy)"><i class="bi bi-trophy me-2"></i>Top 5 Menu Terlaris</h6>
                <canvas id="topMenuChart" height="100"></canvas>
            </div>
        </div>
    </div>
</div>

{{-- Detail Table --}}
<div class="card border-0 shadow-sm" style="border-radius:12px">
    <div class="card-body p-0">
        <div class="p-3 border-bottom">
            <h6 class="fw-bold mb-0" style="color:var(--navy)"><i class="bi bi-table me-2"></i>Detail Transaksi</h6>
        </div>
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0" style="font-size:0.82rem">
                <thead>
                    <tr style="background:var(--navy)">
                        <th class="text-white ps-4" style="border:none;border-radius:0">Tanggal</th>
                        <th class="text-white" style="border:none">No Order</th>
                        <th class="text-white" style="border:none">Meja</th>
                        <th class="text-white" style="border:none">Kasir</th>
                        <th class="text-white text-center" style="border:none">Items</th>
                        <th class="text-white text-end" style="border:none">Total</th>
                        <th class="text-white text-center" style="border:none">Metode</th>
                        <th class="text-white text-center pe-4" style="border:none">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($transactions as $tx)
                        <tr>
                            <td class="ps-4">{{ $tx->paid_at->format('d/m/Y H:i') }}</td>
                            <td class="fw-semibold">{{ $tx->order->order_code }}</td>
                            <td><span class="badge bg-dark">{{ $tx->order->table->table_number ?? '-' }}</span></td>
                            <td>{{ $tx->user->name ?? '-' }}</td>
                            <td class="text-center">
                                <span class="badge bg-secondary rounded-pill">{{ $tx->order->items->count() }}</span>
                            </td>
                            <td class="text-end fw-semibold">Rp {{ number_format($tx->total_amount, 0, ',', '.') }}</td>
                            <td class="text-center">
                                @switch($tx->payment_method)
                                    @case('cash')
                                        <span class="badge bg-success">Tunai</span>
                                        @break
                                    @case('transfer')
                                        <span class="badge bg-primary">Transfer</span>
                                        @break
                                    @case('qris')
                                        <span class="badge bg-dark">QRIS</span>
                                        @break
                                @endswitch
                            </td>
                            <td class="text-center pe-4">
                                <button class="btn btn-sm btn-outline-primary" data-bs-toggle="modal"
                                        data-bs-target="#detailModal{{ $tx->id }}">
                                    <i class="bi bi-eye"></i>
                                </button>
                            </td>
                        </tr>

                        {{-- Detail Modal --}}
                        <div class="modal fade" id="detailModal{{ $tx->id }}" tabindex="-1">
                            <div class="modal-dialog modal-dialog-centered">
                                <div class="modal-content" style="border-radius:14px;border:none">
                                    <div class="modal-header border-0 pb-0">
                                        <h6 class="modal-title fw-bold" style="color:var(--navy)">
                                            <i class="bi bi-receipt me-2"></i>{{ $tx->order->order_code }}
                                        </h6>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                    </div>
                                    <div class="modal-body">
                                        <div class="mb-2" style="font-size:0.82rem">
                                            <span class="text-muted">Meja:</span> <strong>{{ $tx->order->table->table_number ?? '-' }}</strong> ·
                                            <span class="text-muted">Pelanggan:</span> <strong>{{ $tx->order->customer_name ?: 'Walk-in' }}</strong>
                                        </div>
                                        <table class="table table-sm mb-0" style="font-size:0.82rem">
                                            <thead class="table-light">
                                                <tr><th>Menu</th><th class="text-center">Qty</th><th class="text-end">Subtotal</th></tr>
                                            </thead>
                                            <tbody>
                                                @foreach($tx->order->items as $item)
                                                    <tr>
                                                        <td>
                                                            {{ $item->menu_name }}
                                                            @if($item->special_notes)
                                                                <br><small class="text-muted fst-italic">{{ $item->special_notes }}</small>
                                                            @endif
                                                        </td>
                                                        <td class="text-center">{{ $item->quantity }}x</td>
                                                        <td class="text-end">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</td>
                                                    </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                        <hr class="my-2">
                                        <div class="d-flex justify-content-between fw-bold" style="font-size:0.9rem">
                                            <span>Total (+ PPN 10%)</span>
                                            <span style="color:var(--green)">Rp {{ number_format($tx->total_amount, 0, ',', '.') }}</span>
                                        </div>
                                        <div class="d-flex justify-content-between text-muted" style="font-size:0.82rem">
                                            <span>Metode: {{ strtoupper($tx->payment_method) }}</span>
                                            <span>Bayar: Rp {{ number_format($tx->paid_amount, 0, ',', '.') }}</span>
                                        </div>
                                        @if($tx->change_amount > 0)
                                            <div class="text-end text-success fw-semibold" style="font-size:0.82rem">
                                                Kembalian: Rp {{ number_format($tx->change_amount, 0, ',', '.') }}
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center py-5">
                                <i class="bi bi-clipboard-x text-muted" style="font-size:3rem;opacity:0.3"></i>
                                <p class="text-muted mt-2 mb-0">Tidak ada transaksi pada periode ini.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="d-flex justify-content-center mt-4">
    {{ $transactions->links('pagination::bootstrap-5') }}
</div>
@endsection

@push('scripts')
{{-- Chart.js --}}
<script src="https://cdn.jsdelivr.net/npm/chart.js@4"></script>
<script>
    // Toggle custom date fields
    function toggleCustomDates() {
        const v = document.getElementById('periodSelect').value;
        document.getElementById('customStartDate').style.display = v === 'custom' ? '' : 'none';
        document.getElementById('customEndDate').style.display   = v === 'custom' ? '' : 'none';
    }

    // === LINE CHART: Revenue ===
    new Chart(document.getElementById('revenueChart'), {
        type: 'line',
        data: {
            labels: @json($chartLabels),
            datasets: [{
                label: 'Pendapatan (Rp)',
                data: @json($chartRevenue),
                borderColor: '#2E7D4F',
                backgroundColor: 'rgba(46,125,79,0.1)',
                fill: true,
                tension: 0.4,
                borderWidth: 2,
                pointRadius: 4,
                pointBackgroundColor: '#2E7D4F',
            }]
        },
        options: {
            responsive: true,
            plugins: { legend: { display: false } },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        callback: v => 'Rp ' + new Intl.NumberFormat('id-ID').format(v),
                        font: { size: 10 }
                    }
                },
                x: { ticks: { font: { size: 10 } } }
            }
        }
    });

    // === DONUT CHART: Payment Methods ===
    const methodData = @json($methodDist);
    const methodLabels = { cash: 'Tunai', transfer: 'Transfer', qris: 'QRIS' };
    new Chart(document.getElementById('methodChart'), {
        type: 'doughnut',
        data: {
            labels: Object.keys(methodData).map(k => methodLabels[k] || k),
            datasets: [{
                data: Object.values(methodData),
                backgroundColor: ['#198754', '#0d6efd', '#212529'],
                borderWidth: 0,
                hoverOffset: 8,
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: { position: 'bottom', labels: { padding: 15, font: { size: 11 } } }
            },
            cutout: '60%',
        }
    });

    // === BAR CHART: Top Menu ===
    const topMenus = @json($topMenus);
    new Chart(document.getElementById('topMenuChart'), {
        type: 'bar',
        data: {
            labels: topMenus.map(m => m.menu_name),
            datasets: [{
                label: 'Jumlah Terjual',
                data: topMenus.map(m => m.total_qty),
                backgroundColor: ['#2E7D4F', '#3A9B63', '#4DB876', '#6FCF97', '#A8E6CF'],
                borderRadius: 6,
                barThickness: 40,
            }]
        },
        options: {
            responsive: true,
            indexAxis: 'y',
            plugins: { legend: { display: false } },
            scales: {
                x: { beginAtZero: true, ticks: { stepSize: 1, font: { size: 10 } } },
                y: { ticks: { font: { size: 11, weight: '600' } } }
            }
        }
    });
</script>

<style>
    @media print {
        .sidebar, .topbar, .card.mb-4:first-of-type, .btn, .pagination { display: none !important; }
        .main-content { margin-left: 0 !important; }
    }
</style>
@endpush
