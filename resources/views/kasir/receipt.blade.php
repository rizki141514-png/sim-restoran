@extends('layouts.app')

@section('content')
@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show d-flex align-items-center" role="alert">
        <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

<div class="row justify-content-center">
    <div class="col-lg-6">
        <div class="text-center mb-4">
            <div class="d-inline-flex align-items-center justify-content-center rounded-circle bg-success text-white mb-3"
                 style="width:64px;height:64px;font-size:1.8rem">
                <i class="bi bi-check-lg"></i>
            </div>
            <h4 class="fw-bold" style="color:var(--navy)">Pembayaran Berhasil!</h4>
            <p class="text-muted">Pesanan <strong>{{ $order->order_code }}</strong> telah lunas</p>
        </div>

        {{-- Receipt Card --}}
        <div class="card border-0 shadow-sm" style="border-radius:12px" id="receiptCard">
            <div class="card-body p-4">
                {{-- Receipt Header --}}
                <div class="text-center mb-3 pb-3" style="border-bottom:2px dashed #dee2e6">
                    <h5 class="fw-bold mb-0" style="color:var(--navy)">🍽️ SIM Restoran</h5>
                    <small class="text-muted">Jl. Contoh Alamat No. 123</small><br>
                    <small class="text-muted">Telp: (021) 1234-5678</small>
                </div>

                {{-- Order Info --}}
                <div class="row mb-3" style="font-size:0.82rem">
                    <div class="col-6">
                        <strong>No. Order:</strong><br>
                        <span>{{ $order->order_code }}</span>
                    </div>
                    <div class="col-6 text-end">
                        <strong>Tanggal:</strong><br>
                        <span>{{ $order->payment->paid_at->format('d/m/Y H:i') }}</span>
                    </div>
                </div>
                <div class="row mb-3" style="font-size:0.82rem">
                    <div class="col-6">
                        <strong>Meja:</strong> {{ $order->table->table_number ?? '-' }}
                    </div>
                    <div class="col-6 text-end">
                        <strong>Pelanggan:</strong> {{ $order->customer_name ?: 'Walk-in' }}
                    </div>
                </div>
                <div class="mb-3" style="font-size:0.82rem">
                    <strong>Kasir:</strong> {{ $order->payment->user->name ?? auth()->user()->name }}
                </div>

                <hr style="border-style:dashed">

                {{-- Items --}}
                <table class="table table-sm mb-0" style="font-size:0.82rem">
                    <tbody>
                        @foreach($order->items as $item)
                            <tr>
                                <td>
                                    {{ $item->menu_name }}
                                    @if($item->special_notes)
                                        <br><small class="text-muted fst-italic">↳ {{ $item->special_notes }}</small>
                                    @endif
                                </td>
                                <td class="text-center text-nowrap">{{ $item->quantity }}x</td>
                                <td class="text-end text-nowrap">Rp {{ number_format($item->price, 0, ',', '.') }}</td>
                                <td class="text-end fw-semibold text-nowrap">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>

                <hr style="border-style:dashed">

                {{-- Totals --}}
                @php
                    $subtotal = $order->total_price;
                    $tax = round($subtotal * 0.10, 2);
                @endphp
                <div style="font-size:0.85rem">
                    <div class="d-flex justify-content-between mb-1">
                        <span class="text-muted">Subtotal</span>
                        <span>Rp {{ number_format($subtotal, 0, ',', '.') }}</span>
                    </div>
                    <div class="d-flex justify-content-between mb-1">
                        <span class="text-muted">Pajak (10%)</span>
                        <span>Rp {{ number_format($tax, 0, ',', '.') }}</span>
                    </div>
                    <hr class="my-1">
                    <div class="d-flex justify-content-between fw-bold fs-6 mb-2">
                        <span>TOTAL</span>
                        <span style="color:var(--green)">Rp {{ number_format($order->payment->total_amount, 0, ',', '.') }}</span>
                    </div>
                    <div class="d-flex justify-content-between mb-1">
                        <span class="text-muted">Metode</span>
                        <span class="fw-semibold text-uppercase">{{ $order->payment->payment_method }}</span>
                    </div>
                    <div class="d-flex justify-content-between mb-1">
                        <span class="text-muted">Dibayar</span>
                        <span>Rp {{ number_format($order->payment->paid_amount, 0, ',', '.') }}</span>
                    </div>
                    @if($order->payment->change_amount > 0)
                        <div class="d-flex justify-content-between fw-bold">
                            <span>Kembalian</span>
                            <span class="text-success">Rp {{ number_format($order->payment->change_amount, 0, ',', '.') }}</span>
                        </div>
                    @endif
                </div>

                <hr style="border-style:dashed">

                {{-- Footer --}}
                <div class="text-center" style="font-size:0.78rem">
                    <p class="text-muted mb-1">Terima kasih atas kunjungan Anda!</p>
                    <p class="text-muted mb-0">Selamat menikmati hidangan 🙏</p>
                </div>
            </div>
        </div>

        {{-- Action Buttons --}}
        <div class="d-flex gap-2 mt-4 justify-content-center">
            <button onclick="printReceipt()" class="btn btn-outline-dark px-4">
                <i class="bi bi-printer me-2"></i>Cetak Struk
            </button>
            <a href="{{ route('kasir.index') }}" class="btn text-white px-4 fw-semibold" style="background:var(--green)">
                <i class="bi bi-check-lg me-2"></i>Selesai
            </a>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<style>
    @media print {
        body * { visibility: hidden !important; }
        #receiptCard, #receiptCard * { visibility: visible !important; }
        #receiptCard {
            position: absolute;
            left: 0; top: 0;
            width: 80mm;
            box-shadow: none !important;
            border: none !important;
            margin: 0;
            padding: 0;
        }
        .sidebar, .topbar, .alert, .btn, .main-content { margin: 0 !important; padding: 0 !important; }
        @page { size: 80mm auto; margin: 5mm; }
    }
</style>
<script>
    function printReceipt() {
        window.print();
    }

    // Auto-show receipt modal on load
    @if(session('success'))
        // Scroll ke receipt
        document.addEventListener('DOMContentLoaded', () => {
            document.getElementById('receiptCard').scrollIntoView({ behavior: 'smooth', block: 'center' });
        });
    @endif
</script>
@endpush
