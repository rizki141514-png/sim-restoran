@extends('layouts.app')

@section('content')
{{-- Alerts --}}
@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show d-flex align-items-center" role="alert">
        <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

<div class="row justify-content-center">
    <div class="col-lg-8">
        {{-- Header --}}
        <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
            <div>
                <h4 class="fw-bold mb-0" style="color:var(--navy)">
                    <i class="bi bi-receipt me-2"></i>{{ $order->order_code }}
                </h4>
                <small class="text-muted">{{ $order->order_time->format('d M Y, H:i') }} — oleh {{ $order->user->name }}</small>
            </div>
            <div class="d-flex gap-2">
                <a href="{{ route('orders.index') }}" class="btn btn-outline-secondary btn-sm">
                    <i class="bi bi-arrow-left me-1"></i> Kembali
                </a>
            </div>
        </div>

        {{-- Info Cards --}}
        <div class="row g-3 mb-4">
            <div class="col-sm-4">
                <div class="card border-0 shadow-sm text-center py-3" style="border-radius:12px">
                    <div class="text-muted fw-semibold" style="font-size:0.7rem">STATUS</div>
                    @php
                        $statusConfig = match($order->status) {
                            'pending'   => ['bg' => 'warning', 'color' => 'dark', 'icon' => 'clock', 'text' => 'Pending'],
                            'cooking'   => ['bg' => 'primary', 'color' => 'white', 'icon' => 'fire', 'text' => 'Cooking'],
                            'served'    => ['bg' => 'info', 'color' => 'dark', 'icon' => 'check2-circle', 'text' => 'Served'],
                            'paid'      => ['bg' => 'success', 'color' => 'white', 'icon' => 'check-circle-fill', 'text' => 'Paid'],
                            'cancelled' => ['bg' => 'danger', 'color' => 'white', 'icon' => 'x-circle', 'text' => 'Cancelled'],
                            default     => ['bg' => 'secondary', 'color' => 'white', 'icon' => 'question', 'text' => $order->status],
                        };
                    @endphp
                    <span class="badge bg-{{ $statusConfig['bg'] }} text-{{ $statusConfig['color'] }} fs-6 mt-1">
                        <i class="bi bi-{{ $statusConfig['icon'] }} me-1"></i>{{ $statusConfig['text'] }}
                    </span>
                </div>
            </div>
            <div class="col-sm-4">
                <div class="card border-0 shadow-sm text-center py-3" style="border-radius:12px">
                    <div class="text-muted fw-semibold" style="font-size:0.7rem">MEJA</div>
                    <div class="fw-bold fs-5 mt-1" style="color:var(--navy)">{{ $order->table->table_number ?? '-' }}</div>
                </div>
            </div>
            <div class="col-sm-4">
                <div class="card border-0 shadow-sm text-center py-3" style="border-radius:12px">
                    <div class="text-muted fw-semibold" style="font-size:0.7rem">PELANGGAN</div>
                    <div class="fw-bold mt-1" style="color:var(--navy)">{{ $order->customer_name ?: 'Walk-in' }}</div>
                </div>
            </div>
        </div>

        {{-- Status Change Buttons --}}
        @if(!in_array($order->status, ['paid', 'cancelled']))
        <div class="card border-0 shadow-sm mb-4" style="border-radius:12px">
            <div class="card-body py-3">
                <div class="d-flex align-items-center gap-2 flex-wrap">
                    <span class="fw-semibold me-2" style="font-size:0.85rem;color:var(--navy)">Ubah Status:</span>
                    @if($order->status === 'pending')
                        <form action="{{ route('orders.updateStatus', $order) }}" method="POST" class="d-inline">
                            @csrf @method('PATCH')
                            <input type="hidden" name="status" value="cooking">
                            <button class="btn btn-primary btn-sm"><i class="bi bi-fire me-1"></i>Mulai Masak</button>
                        </form>
                    @endif
                    @if($order->status === 'cooking')
                        <form action="{{ route('orders.updateStatus', $order) }}" method="POST" class="d-inline">
                            @csrf @method('PATCH')
                            <input type="hidden" name="status" value="served">
                            <button class="btn btn-info btn-sm text-dark"><i class="bi bi-check2-circle me-1"></i>Sudah Disajikan</button>
                        </form>
                    @endif
                    @if(in_array($order->status, ['pending', 'cooking', 'served']))
                        <form action="{{ route('orders.updateStatus', $order) }}" method="POST" class="d-inline">
                            @csrf @method('PATCH')
                            <input type="hidden" name="status" value="cancelled">
                            <button class="btn btn-outline-danger btn-sm"
                                    onclick="return confirm('Yakin ingin membatalkan pesanan ini?')">
                                <i class="bi bi-x-circle me-1"></i>Batalkan
                            </button>
                        </form>
                    @endif
                </div>
            </div>
        </div>
        @endif

        {{-- Items Table --}}
        <div class="card border-0 shadow-sm mb-4" style="border-radius:12px">
            <div class="card-body">
                <h6 class="fw-bold mb-3" style="color:var(--navy)"><i class="bi bi-list-check me-2"></i>Item Pesanan</h6>
                <div class="table-responsive">
                    <table class="table align-middle mb-0" style="font-size:0.85rem">
                        <thead class="table-light">
                            <tr>
                                <th>#</th>
                                <th>Menu</th>
                                <th class="text-center">Qty</th>
                                <th class="text-end">Harga</th>
                                <th class="text-end">Subtotal</th>
                                <th>Catatan</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($order->items as $item)
                                <tr>
                                    <td class="text-muted">{{ $loop->iteration }}</td>
                                    <td class="fw-semibold">{{ $item->menu_name }}</td>
                                    <td class="text-center">
                                        <span class="badge bg-dark rounded-pill">{{ $item->quantity }}x</span>
                                    </td>
                                    <td class="text-end">Rp {{ number_format($item->price, 0, ',', '.') }}</td>
                                    <td class="text-end fw-semibold">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</td>
                                    <td>
                                        @if($item->special_notes)
                                            <span class="text-muted fst-italic" style="font-size:0.78rem">{{ $item->special_notes }}</span>
                                        @else
                                            <span class="text-muted">—</span>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                        <tfoot>
                            <tr class="table-light">
                                <td colspan="4" class="text-end fw-bold" style="color:var(--navy)">TOTAL</td>
                                <td class="text-end fw-bold fs-5" style="color:var(--green)">
                                    Rp {{ number_format($order->total_price, 0, ',', '.') }}
                                </td>
                                <td></td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>

        {{-- Payment Info --}}
        @if($order->payment)
        <div class="card border-0 shadow-sm" style="border-radius:12px;border-left:4px solid var(--green)!important">
            <div class="card-body">
                <h6 class="fw-bold mb-3" style="color:var(--green)"><i class="bi bi-wallet2 me-2"></i>Informasi Pembayaran</h6>
                <div class="row" style="font-size:0.85rem">
                    <div class="col-sm-6">
                        <p class="mb-1"><strong>Metode:</strong> {{ strtoupper($order->payment->payment_method) }}</p>
                        <p class="mb-1"><strong>Total:</strong> Rp {{ number_format($order->payment->total_amount, 0, ',', '.') }}</p>
                    </div>
                    <div class="col-sm-6">
                        <p class="mb-1"><strong>Dibayar:</strong> Rp {{ number_format($order->payment->paid_amount, 0, ',', '.') }}</p>
                        <p class="mb-1"><strong>Kembalian:</strong> Rp {{ number_format($order->payment->change_amount, 0, ',', '.') }}</p>
                    </div>
                </div>
            </div>
        </div>
        @endif
    </div>
</div>
@endsection
