@extends('layouts.app')

@section('content')
<div class="row g-3 mb-4">

    {{-- Card: Pendapatan Hari Ini --}}
    <div class="col-sm-6 col-xl-3">
        <div class="card stat-card h-100">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="stat-icon text-white" style="background:linear-gradient(135deg,#2E7D4F,#3A9B63)">
                    <i class="bi bi-wallet2"></i>
                </div>
                <div>
                    <div class="text-muted" style="font-size:0.75rem;font-weight:600">PENDAPATAN HARI INI</div>
                    <div class="fw-bold fs-5">Rp {{ number_format($revenueToday, 0, ',', '.') }}</div>
                    <div style="font-size:0.75rem">
                        @if($revenueChange > 0)
                            <span class="text-success"><i class="bi bi-arrow-up-short"></i>{{ $revenueChange }}%</span>
                        @elseif($revenueChange < 0)
                            <span class="text-danger"><i class="bi bi-arrow-down-short"></i>{{ abs($revenueChange) }}%</span>
                        @else
                            <span class="text-muted">— sama dengan kemarin</span>
                        @endif
                        <span class="text-muted ms-1">vs kemarin</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Card: Order Aktif --}}
    <div class="col-sm-6 col-xl-3">
        <div class="card stat-card h-100">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="stat-icon text-white" style="background:linear-gradient(135deg,#e67e22,#f39c12)">
                    <i class="bi bi-fire"></i>
                </div>
                <div>
                    <div class="text-muted" style="font-size:0.75rem;font-weight:600">ORDER AKTIF</div>
                    <div class="fw-bold fs-5">{{ $activeOrders }}</div>
                    <div style="font-size:0.75rem" class="text-muted">Pending & Sedang Dimasak</div>
                </div>
            </div>
        </div>
    </div>

    {{-- Card: Meja Tersedia --}}
    <div class="col-sm-6 col-xl-3">
        <div class="card stat-card h-100">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="stat-icon text-white" style="background:linear-gradient(135deg,#3498db,#2980b9)">
                    <i class="bi bi-grid-3x3-gap-fill"></i>
                </div>
                <div>
                    <div class="text-muted" style="font-size:0.75rem;font-weight:600">MEJA TERSEDIA</div>
                    <div class="fw-bold fs-5">{{ $tablesAvailable }} / {{ $tablesTotal }}</div>
                    <div style="font-size:0.75rem">
                        <span class="text-danger">{{ $tablesOccupied }} terisi</span>
                        @if($tablesReserved > 0)
                            <span class="text-muted mx-1">·</span>
                            <span class="text-secondary">{{ $tablesReserved }} reserved</span>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Card: Menu Terlaris --}}
    <div class="col-sm-6 col-xl-3">
        <div class="card stat-card h-100">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="stat-icon text-white" style="background:linear-gradient(135deg,#9b59b6,#8e44ad)">
                    <i class="bi bi-trophy-fill"></i>
                </div>
                <div>
                    <div class="text-muted" style="font-size:0.75rem;font-weight:600">MENU TERLARIS</div>
                    @if($topMenus->count() > 0)
                        <div class="fw-bold" style="font-size:0.95rem">{{ $topMenus->first()->menu_name }}</div>
                        <div style="font-size:0.75rem" class="text-muted">{{ $topMenus->first()->total_qty }}x terjual hari ini</div>
                    @else
                        <div class="fw-bold" style="font-size:0.95rem">—</div>
                        <div style="font-size:0.75rem" class="text-muted">Belum ada penjualan</div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row g-3 mb-4">
    {{-- Chart: Pendapatan 7 Hari --}}
    <div class="col-lg-8">
        <div class="card stat-card h-100">
            <div class="card-body">
                <h6 class="fw-bold mb-3"><i class="bi bi-bar-chart-line me-2" style="color:var(--green)"></i>Pendapatan 7 Hari Terakhir</h6>
                <div style="position:relative;height:280px">
                    <canvas id="revenueChart"></canvas>
                </div>
            </div>
        </div>
    </div>

    {{-- Top 5 Menu Terlaris --}}
    <div class="col-lg-4">
        <div class="card stat-card h-100">
            <div class="card-body">
                <h6 class="fw-bold mb-3"><i class="bi bi-trophy me-2" style="color:#e67e22"></i>Top 5 Menu Hari Ini</h6>
                @forelse($topMenus as $index => $menu)
                    <div class="d-flex align-items-center mb-2 p-2 rounded {{ $index === 0 ? 'bg-light' : '' }}">
                        <span class="fw-bold me-3" style="width:24px;height:24px;border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:0.75rem;
                            {{ $index === 0 ? 'background:#2E7D4F;color:white' : 'background:#e9ecef;color:#666' }}">
                            {{ $index + 1 }}
                        </span>
                        <div class="flex-grow-1">
                            <div class="fw-semibold" style="font-size:0.85rem">{{ $menu->menu_name }}</div>
                        </div>
                        <span class="badge rounded-pill" style="background:{{ $index === 0 ? '#2E7D4F' : '#6c757d' }}">
                            {{ $menu->total_qty }}x
                        </span>
                    </div>
                @empty
                    <div class="text-center text-muted py-4">
                        <i class="bi bi-inbox fs-1 d-block mb-2"></i>
                        Belum ada penjualan hari ini
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</div>

<div class="row g-3 mb-4">
    {{-- Pesanan Aktif --}}
    <div class="col-lg-7">
        <div class="card stat-card h-100">
            <div class="card-body">
                <h6 class="fw-bold mb-3"><i class="bi bi-receipt-cutoff me-2" style="color:#e67e22"></i>Pesanan Aktif</h6>
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0" style="font-size:0.85rem">
                        <thead class="table-light">
                            <tr>
                                <th>Kode</th>
                                <th>Meja</th>
                                <th>Pelanggan</th>
                                <th>Total</th>
                                <th class="text-center">Status</th>
                                <th>Waktu</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($recentOrders as $order)
                                <tr>
                                    <td class="fw-semibold">{{ $order->order_code }}</td>
                                    <td><span class="badge bg-dark">{{ $order->table->table_number ?? '-' }}</span></td>
                                    <td>{{ $order->customer_name ?? '-' }}</td>
                                    <td>Rp {{ number_format($order->total_price, 0, ',', '.') }}</td>
                                    <td class="text-center">
                                        @switch($order->status)
                                            @case('pending')
                                                <span class="badge bg-warning text-dark"><i class="bi bi-clock me-1"></i>Pending</span>
                                                @break
                                            @case('cooking')
                                                <span class="badge bg-primary"><i class="bi bi-fire me-1"></i>Cooking</span>
                                                @break
                                            @case('served')
                                                <span class="badge bg-success"><i class="bi bi-check-circle me-1"></i>Served</span>
                                                @break
                                        @endswitch
                                    </td>
                                    <td class="text-muted">{{ $order->order_time->format('H:i') }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center text-muted py-4">
                                        <i class="bi bi-emoji-smile fs-4 d-block mb-1"></i>
                                        Tidak ada pesanan aktif saat ini
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    {{-- Grid Status Meja --}}
    <div class="col-lg-5">
        <div class="card stat-card h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h6 class="fw-bold mb-0"><i class="bi bi-grid-3x3 me-2" style="color:#3498db"></i>Status Meja</h6>
                    <div class="d-flex gap-2" style="font-size:0.7rem">
                        <span><span class="d-inline-block rounded-circle me-1" style="width:10px;height:10px;background:#2E7D4F"></span>Kosong</span>
                        <span><span class="d-inline-block rounded-circle me-1" style="width:10px;height:10px;background:#dc3545"></span>Terisi</span>
                        <span><span class="d-inline-block rounded-circle me-1" style="width:10px;height:10px;background:#adb5bd"></span>Reserved</span>
                    </div>
                </div>
                <div class="row g-2">
                    @forelse($allTables as $table)
                        @php
                            $bgColor = match($table->status) {
                                'available' => '#2E7D4F',
                                'occupied'  => '#dc3545',
                                'reserved'  => '#adb5bd',
                                default     => '#6c757d',
                            };
                            $textColor = $table->status === 'reserved' ? '#333' : '#fff';
                        @endphp
                        <div class="col-4 col-md-3">
                            <div class="table-grid-item" style="background:{{ $bgColor }};color:{{ $textColor }}">
                                <div class="table-num">{{ $table->table_number }}</div>
                                <div class="table-cap"><i class="bi bi-person-fill"></i> {{ $table->capacity }}</div>
                            </div>
                        </div>
                    @empty
                        <div class="col-12 text-center text-muted py-4">
                            <i class="bi bi-grid-3x3 fs-1 d-block mb-2"></i>
                            Belum ada data meja
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const ctx = document.getElementById('revenueChart').getContext('2d');
        new Chart(ctx, {
            type: 'bar',
            data: {
                labels: @json($chartLabels),
                datasets: [{
                    label: 'Pendapatan (Rp)',
                    data: @json($chartData),
                    backgroundColor: function(context) {
                        const chart = context.chart;
                        const {ctx, chartArea} = chart;
                        if (!chartArea) return '#2E7D4F';
                        const gradient = ctx.createLinearGradient(0, chartArea.top, 0, chartArea.bottom);
                        gradient.addColorStop(0, 'rgba(46,125,79,0.85)');
                        gradient.addColorStop(1, 'rgba(46,125,79,0.4)');
                        return gradient;
                    },
                    borderColor: '#2E7D4F',
                    borderWidth: 1,
                    borderRadius: 6,
                    borderSkipped: false,
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                return 'Rp ' + new Intl.NumberFormat('id-ID').format(context.raw);
                            }
                        }
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            callback: function(value) {
                                return 'Rp ' + new Intl.NumberFormat('id-ID').format(value);
                            },
                            font: { size: 11 }
                        },
                        grid: { color: 'rgba(0,0,0,0.05)' }
                    },
                    x: {
                        grid: { display: false },
                        ticks: { font: { size: 11 } }
                    }
                }
            }
        });
    });
</script>
@endpush
