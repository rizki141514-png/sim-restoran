@extends('layouts.app')

@section('content')
<div x-data="paymentApp({{ $total }})" x-cloak>
    <div class="row justify-content-center g-3">

        {{-- LEFT: Order Summary --}}
        <div class="col-lg-7">
            <div class="d-flex align-items-center mb-4">
                <a href="{{ route('kasir.index') }}" class="btn btn-outline-secondary me-3">
                    <i class="bi bi-arrow-left"></i>
                </a>
                <div>
                    <h4 class="fw-bold mb-0" style="color:var(--navy)">
                        <i class="bi bi-wallet2 me-2"></i>Pembayaran {{ $order->order_code }}
                    </h4>
                    <small class="text-muted">Meja {{ $order->table->table_number }} — {{ $order->customer_name ?: 'Walk-in' }}</small>
                </div>
            </div>

            @if(session('error'))
                <div class="alert alert-danger d-flex align-items-center mb-3">
                    <i class="bi bi-exclamation-triangle-fill me-2"></i>{{ session('error') }}
                </div>
            @endif

            {{-- Items --}}
            <div class="card border-0 shadow-sm mb-3" style="border-radius:12px">
                <div class="card-body">
                    <h6 class="fw-bold mb-3" style="color:var(--navy)"><i class="bi bi-list-check me-2"></i>Rincian Pesanan</h6>
                    <div class="table-responsive">
                        <table class="table align-middle mb-0" style="font-size:0.85rem">
                            <thead class="table-light">
                                <tr>
                                    <th>#</th>
                                    <th>Menu</th>
                                    <th class="text-center">Qty</th>
                                    <th class="text-end">Harga</th>
                                    <th class="text-end">Subtotal</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($order->items as $item)
                                    <tr>
                                        <td class="text-muted">{{ $loop->iteration }}</td>
                                        <td>
                                            <div class="fw-semibold">{{ $item->menu_name }}</div>
                                            @if($item->special_notes)
                                                <small class="text-muted fst-italic"><i class="bi bi-chat-left-text me-1"></i>{{ $item->special_notes }}</small>
                                            @endif
                                        </td>
                                        <td class="text-center"><span class="badge bg-dark rounded-pill">{{ $item->quantity }}x</span></td>
                                        <td class="text-end">Rp {{ number_format($item->price, 0, ',', '.') }}</td>
                                        <td class="text-end fw-semibold">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            {{-- Breakdown --}}
            <div class="card border-0 shadow-sm" style="border-radius:12px">
                <div class="card-body">
                    <div class="d-flex justify-content-between mb-2" style="font-size:0.9rem">
                        <span class="text-muted">Subtotal</span>
                        <span>Rp {{ number_format($subtotal, 0, ',', '.') }}</span>
                    </div>
                    <div class="d-flex justify-content-between mb-2" style="font-size:0.9rem">
                        <span class="text-muted">Pajak (10%)</span>
                        <span>Rp {{ number_format($tax, 0, ',', '.') }}</span>
                    </div>
                    <hr class="my-2">
                    <div class="d-flex justify-content-between">
                        <span class="fw-bold fs-5" style="color:var(--navy)">TOTAL BAYAR</span>
                        <span class="fw-bold fs-5" style="color:var(--green)">Rp {{ number_format($total, 0, ',', '.') }}</span>
                    </div>
                </div>
            </div>
        </div>

        {{-- RIGHT: Payment Form --}}
        <div class="col-lg-5">
            <div class="card border-0 shadow-sm" style="border-radius:12px;position:sticky;top:80px">
                <div class="card-body">
                    <h6 class="fw-bold mb-3" style="color:var(--navy)"><i class="bi bi-credit-card me-2"></i>Metode Pembayaran</h6>

                    <form method="POST" action="{{ route('kasir.process', $order) }}">
                        @csrf

                        {{-- Payment Method --}}
                        <div class="row g-2 mb-4">
                            <div class="col-4">
                                <input type="radio" name="payment_method" id="method_cash" value="cash"
                                       class="btn-check" checked @click="method = 'cash'">
                                <label class="btn btn-outline-success w-100 py-3 text-center" for="method_cash" style="border-radius:10px">
                                    <i class="bi bi-cash-coin d-block fs-4 mb-1"></i>
                                    <span style="font-size:0.75rem;font-weight:600">Tunai</span>
                                </label>
                            </div>
                            <div class="col-4">
                                <input type="radio" name="payment_method" id="method_transfer" value="transfer"
                                       class="btn-check" @click="method = 'transfer'">
                                <label class="btn btn-outline-primary w-100 py-3 text-center" for="method_transfer" style="border-radius:10px">
                                    <i class="bi bi-bank d-block fs-4 mb-1"></i>
                                    <span style="font-size:0.75rem;font-weight:600">Transfer</span>
                                </label>
                            </div>
                            <div class="col-4">
                                <input type="radio" name="payment_method" id="method_qris" value="qris"
                                       class="btn-check" @click="method = 'qris'">
                                <label class="btn btn-outline-dark w-100 py-3 text-center" for="method_qris" style="border-radius:10px">
                                    <i class="bi bi-qr-code d-block fs-4 mb-1"></i>
                                    <span style="font-size:0.75rem;font-weight:600">QRIS</span>
                                </label>
                            </div>
                        </div>

                        {{-- Paid Amount (cash only) --}}
                        <div x-show="method === 'cash'" x-transition>
                            <label class="form-label fw-semibold">Nominal Bayar <span class="text-danger">*</span></label>
                            <div class="input-group mb-2">
                                <span class="input-group-text fw-semibold" style="background:var(--navy);color:white;border-color:var(--navy)">Rp</span>
                                <input type="text" name="paid_amount" class="form-control fs-5 fw-bold"
                                       x-model="paidInput" @input="formatPaidInput()" inputmode="numeric"
                                       placeholder="0" autocomplete="off">
                            </div>

                            {{-- Quick amount buttons --}}
                            <div class="d-flex flex-wrap gap-1 mb-3">
                                @foreach([50000, 100000, 150000, 200000, 500000] as $amt)
                                    <button type="button" class="btn btn-sm btn-outline-secondary rounded-pill"
                                            @click="paidInput = '{{ $amt }}'; paidAmount = {{ $amt }}">
                                        {{ number_format($amt, 0, ',', '.') }}
                                    </button>
                                @endforeach
                                <button type="button" class="btn btn-sm btn-outline-success rounded-pill fw-semibold"
                                        @click="paidInput = String(totalAmount); paidAmount = totalAmount">
                                    Uang Pas
                                </button>
                            </div>

                            {{-- Change --}}
                            <div class="card mb-3" :class="changeAmount >= 0 ? 'border-success' : 'border-danger'" style="border-radius:10px">
                                <div class="card-body py-2 text-center">
                                    <small class="text-muted fw-semibold">KEMBALIAN</small>
                                    <div class="fw-bold fs-4" :class="changeAmount >= 0 ? 'text-success' : 'text-danger'"
                                         x-text="'Rp ' + formatRp(Math.max(0, changeAmount))">
                                    </div>
                                    <small x-show="changeAmount < 0" class="text-danger">
                                        <i class="bi bi-exclamation-circle me-1"></i>Nominal kurang Rp <span x-text="formatRp(Math.abs(changeAmount))"></span>
                                    </small>
                                </div>
                            </div>
                        </div>

                        {{-- Non-cash info --}}
                        <div x-show="method !== 'cash'" x-transition>
                            <input type="hidden" name="paid_amount" :value="totalAmount">
                            <div class="alert alert-info d-flex align-items-center py-2" style="font-size:0.85rem">
                                <i class="bi bi-info-circle me-2"></i>
                                Pembayaran <span x-text="method === 'transfer' ? 'Transfer Bank' : 'QRIS'" class="fw-semibold mx-1"></span>
                                — nominal otomatis sesuai total.
                            </div>
                        </div>

                        {{-- Submit --}}
                        <button type="submit" class="btn text-white fw-semibold w-100 py-2 mt-2"
                                style="background:var(--green);border-radius:10px;font-size:1rem"
                                :disabled="method === 'cash' && changeAmount < 0">
                            <i class="bi bi-check-circle me-2"></i>Proses Pembayaran
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
<script>
    function paymentApp(totalAmount) {
        return {
            method: 'cash',
            totalAmount: totalAmount,
            paidInput: '',
            paidAmount: 0,

            get changeAmount() {
                return this.paidAmount - this.totalAmount;
            },

            formatPaidInput() {
                const raw = this.paidInput.replace(/[^0-9]/g, '');
                this.paidAmount = parseInt(raw) || 0;
                this.paidInput = raw;
            },

            formatRp(num) {
                return new Intl.NumberFormat('id-ID').format(num);
            }
        };
    }
</script>
@endpush
