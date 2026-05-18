@extends('layouts.app')

@section('content')
{{-- Header --}}
<div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
    <div>
        <h4 class="fw-bold mb-0" style="color:var(--navy)"><i class="bi bi-cash-stack me-2"></i>Kasir</h4>
        <small class="text-muted">Kelola pembayaran pesanan</small>
    </div>
</div>

@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show d-flex align-items-center" role="alert">
        <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif
@if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show d-flex align-items-center" role="alert">
        <i class="bi bi-exclamation-triangle-fill me-2"></i>{{ session('error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

{{-- Filters --}}
<div class="card border-0 shadow-sm mb-4" style="border-radius:12px">
    <div class="card-body py-3">
        <form method="GET" class="row g-2 align-items-end">
            <div class="col-md-5">
                <label class="form-label fw-semibold" style="font-size:0.8rem"><i class="bi bi-search me-1"></i>Cari</label>
                <input type="text" name="search" class="form-control form-control-sm"
                       placeholder="Kode order / nama pelanggan" value="{{ request('search') }}">
            </div>
            <div class="col-md-4">
                <label class="form-label fw-semibold" style="font-size:0.8rem"><i class="bi bi-funnel me-1"></i>Status</label>
                <select name="status" class="form-select form-select-sm">
                    <option value="">Semua Aktif</option>
                    <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>Pending</option>
                    <option value="cooking" {{ request('status') === 'cooking' ? 'selected' : '' }}>Cooking</option>
                    <option value="served" {{ request('status') === 'served' ? 'selected' : '' }}>Served (Siap Bayar)</option>
                    <option value="paid" {{ request('status') === 'paid' ? 'selected' : '' }}>Sudah Bayar</option>
                </select>
            </div>
            <div class="col-md-3 d-flex gap-2">
                <button type="submit" class="btn btn-dark btn-sm flex-fill"><i class="bi bi-filter"></i> Filter</button>
                <a href="{{ route('kasir.index') }}" class="btn btn-outline-secondary btn-sm"><i class="bi bi-arrow-counterclockwise"></i></a>
            </div>
        </form>
    </div>
</div>

{{-- Orders Table --}}
<div class="card border-0 shadow-sm" style="border-radius:12px">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0" style="font-size:0.85rem">
                <thead>
                    <tr style="background:var(--navy)">
                        <th class="text-white ps-4" style="border:none;border-radius:12px 0 0 0">No Order</th>
                        <th class="text-white" style="border:none">Meja</th>
                        <th class="text-white" style="border:none">Pelanggan</th>
                        <th class="text-white text-center" style="border:none">Items</th>
                        <th class="text-white text-end" style="border:none">Total</th>
                        <th class="text-white text-center" style="border:none">Status</th>
                        <th class="text-white" style="border:none">Waktu</th>
                        <th class="text-white text-center pe-4" style="border:none;border-radius:0 12px 0 0">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($orders as $order)
                        <tr class="{{ $order->status === 'served' ? 'table-success' : '' }}">
                            <td class="ps-4 fw-semibold">{{ $order->order_code }}</td>
                            <td><span class="badge bg-dark">{{ $order->table->table_number ?? '-' }}</span></td>
                            <td>{{ $order->customer_name ?: 'Walk-in' }}</td>
                            <td class="text-center">
                                <span class="badge bg-secondary rounded-pill">{{ $order->items->count() }}</span>
                            </td>
                            <td class="text-end fw-semibold">Rp {{ number_format($order->total_price, 0, ',', '.') }}</td>
                            <td class="text-center">
                                @switch($order->status)
                                    @case('pending')
                                        <span class="badge bg-warning text-dark"><i class="bi bi-clock me-1"></i>Pending</span>
                                        @break
                                    @case('cooking')
                                        <span class="badge bg-primary"><i class="bi bi-fire me-1"></i>Cooking</span>
                                        @break
                                    @case('served')
                                        <span class="badge bg-success"><i class="bi bi-check2-circle me-1"></i>Served</span>
                                        @break
                                    @case('paid')
                                        <span class="badge bg-dark"><i class="bi bi-check-circle-fill me-1"></i>Paid</span>
                                        @break
                                @endswitch
                            </td>
                            <td class="text-muted">{{ $order->order_time->format('d/m H:i') }}</td>
                            <td class="text-center pe-4">
                                @if($order->status === 'paid')
                                    <a href="{{ route('kasir.receipt', $order) }}" class="btn btn-sm btn-outline-dark" title="Lihat Struk">
                                        <i class="bi bi-receipt"></i>
                                    </a>
                                @else
                                    <a href="{{ route('kasir.pay', $order) }}" class="btn btn-sm btn-success fw-semibold">
                                        <i class="bi bi-wallet2 me-1"></i>Bayar
                                    </a>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center py-5">
                                <i class="bi bi-emoji-smile text-muted" style="font-size:3rem;opacity:0.3"></i>
                                <p class="text-muted mt-2 mb-0">Tidak ada pesanan aktif saat ini.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="d-flex justify-content-center mt-4">
    {{ $orders->links('pagination::bootstrap-5') }}
</div>
@endsection
