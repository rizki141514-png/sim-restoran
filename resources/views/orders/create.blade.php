@extends('layouts.app')

@section('content')
<div x-data="orderApp()" x-cloak>

    {{-- Header --}}
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-2">
        <div>
            <h4 class="fw-bold mb-0" style="color:var(--navy)"><i class="bi bi-receipt me-2"></i>Buat Pesanan Baru</h4>
            <small class="text-muted">Pilih menu di kiri, atur pesanan di kanan</small>
        </div>
        <a href="{{ route('orders.index') }}" class="btn btn-outline-secondary btn-sm">
            <i class="bi bi-arrow-left me-1"></i> Kembali
        </a>
    </div>

    @if(session('error'))
        <div class="alert alert-danger d-flex align-items-center mb-3">
            <i class="bi bi-exclamation-triangle-fill me-2"></i>{{ session('error') }}
        </div>
    @endif

    <div class="row g-3">
        {{-- ===== PANEL KIRI: Daftar Menu ===== --}}
        <div class="col-lg-7">
            <div class="card border-0 shadow-sm" style="border-radius:12px">
                <div class="card-body">
                    {{-- Search --}}
                    <div class="input-group mb-3">
                        <span class="input-group-text bg-white border-end-0"><i class="bi bi-search text-muted"></i></span>
                        <input type="text" class="form-control border-start-0" placeholder="Cari menu..."
                               x-model="searchMenu" style="box-shadow:none">
                    </div>

                    {{-- Category Tabs --}}
                    <ul class="nav nav-pills nav-fill gap-1 mb-3" style="font-size:0.8rem">
                        <li class="nav-item">
                            <button class="nav-link rounded-pill px-3 py-1"
                                    :class="activeCategory === 'all' ? 'active' : ''"
                                    @click="activeCategory = 'all'"
                                    :style="activeCategory === 'all' ? 'background:var(--navy)' : 'color:var(--navy)'">
                                Semua
                            </button>
                        </li>
                        @foreach($categories as $cat)
                        <li class="nav-item">
                            <button class="nav-link rounded-pill px-3 py-1"
                                    :class="activeCategory === '{{ $cat->id }}' ? 'active' : ''"
                                    @click="activeCategory = '{{ $cat->id }}'"
                                    :style="activeCategory === '{{ $cat->id }}' ? 'background:var(--navy)' : 'color:var(--navy)'">
                                {{ $cat->type === 'food' ? '🍽️' : '🥤' }} {{ $cat->name }}
                            </button>
                        </li>
                        @endforeach
                    </ul>

                    {{-- Menu Grid --}}
                    <div class="row g-2" style="max-height:60vh;overflow-y:auto;padding-right:4px">
                        @foreach($menus as $menu)
                        <div class="col-6 col-md-4"
                             x-show="(activeCategory === 'all' || activeCategory === '{{ $menu->category_id }}') &&
                                     ('{{ strtolower($menu->name) }}').includes(searchMenu.toLowerCase())"
                             x-transition>
                            <div class="card border h-100 menu-card"
                                 @click="addItem({{ $menu->id }}, '{{ addslashes($menu->name) }}', {{ $menu->price }})"
                                 style="border-radius:10px;cursor:pointer;transition:all .15s"
                                 onmouseenter="this.style.borderColor='var(--green)';this.style.transform='translateY(-2px)'"
                                 onmouseleave="this.style.borderColor='#dee2e6';this.style.transform=''">

                                {{-- Image --}}
                                <div style="height:90px;overflow:hidden;background:#f8f9fa;border-radius:10px 10px 0 0">
                                    @if($menu->image)
                                        <img src="{{ asset('storage/' . $menu->image) }}" class="w-100 h-100" style="object-fit:cover">
                                    @else
                                        <div class="d-flex align-items-center justify-content-center h-100">
                                            <i class="bi bi-{{ $menu->category->type === 'food' ? 'egg-fried' : 'cup-hot' }}"
                                               style="font-size:1.8rem;opacity:0.2"></i>
                                        </div>
                                    @endif
                                </div>

                                <div class="card-body p-2">
                                    <div class="fw-semibold" style="font-size:0.78rem;line-height:1.2">{{ $menu->name }}</div>
                                    <div class="fw-bold mt-1" style="color:var(--green);font-size:0.8rem">
                                        Rp {{ number_format($menu->price, 0, ',', '.') }}
                                    </div>
                                </div>

                                {{-- Add button overlay --}}
                                <div class="position-absolute" style="top:4px;right:4px">
                                    <span class="badge rounded-circle bg-success"
                                          style="width:24px;height:24px;display:flex;align-items:center;justify-content:center;font-size:0.8rem">
                                        <i class="bi bi-plus"></i>
                                    </span>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>

        {{-- ===== PANEL KANAN: Detail Pesanan ===== --}}
        <div class="col-lg-5">
            <div class="card border-0 shadow-sm" style="border-radius:12px;position:sticky;top:80px">
                <div class="card-body">
                    <h6 class="fw-bold mb-3" style="color:var(--navy)">
                        <i class="bi bi-cart3 me-2"></i>Detail Pesanan
                        <span class="badge bg-dark rounded-pill ms-1" x-text="cartItems.length" x-show="cartItems.length > 0"></span>
                    </h6>

                    <form method="POST" action="{{ route('orders.store') }}" id="orderForm">
                        @csrf

                        {{-- Meja --}}
                        <div class="mb-3">
                            <label class="form-label fw-semibold" style="font-size:0.85rem">
                                <i class="bi bi-grid-3x3 me-1"></i>Nomor Meja <span class="text-danger">*</span>
                            </label>
                            <select name="table_id" class="form-select form-select-sm" required>
                                <option value="">— Pilih Meja —</option>
                                @foreach($tables as $table)
                                    <option value="{{ $table->id }}">
                                        {{ $table->table_number }} ({{ $table->capacity }} kursi)
                                    </option>
                                @endforeach
                            </select>
                            @if($tables->isEmpty())
                                <small class="text-danger"><i class="bi bi-exclamation-circle me-1"></i>Tidak ada meja tersedia.</small>
                            @endif
                        </div>

                        {{-- Nama Pelanggan --}}
                        <div class="mb-3">
                            <label class="form-label fw-semibold" style="font-size:0.85rem">
                                <i class="bi bi-person me-1"></i>Nama Pelanggan
                            </label>
                            <input type="text" name="customer_name" class="form-control form-control-sm"
                                   placeholder="Opsional">
                        </div>

                        <hr class="my-2">

                        {{-- Items List --}}
                        <div style="max-height:40vh;overflow-y:auto;padding-right:4px">
                            <template x-if="cartItems.length === 0">
                                <div class="text-center py-4">
                                    <i class="bi bi-cart-x text-muted" style="font-size:2.5rem;opacity:0.3"></i>
                                    <p class="text-muted mt-2 mb-0" style="font-size:0.85rem">Belum ada item. Klik menu di kiri untuk menambahkan.</p>
                                </div>
                            </template>

                            <template x-for="(item, index) in cartItems" :key="item.menu_id">
                                <div class="border rounded-3 p-2 mb-2" style="font-size:0.82rem;background:#fafbfc">
                                    <input type="hidden" :name="`items[${index}][menu_id]`" :value="item.menu_id">
                                    <input type="hidden" :name="`items[${index}][quantity]`" :value="item.quantity">

                                    <div class="d-flex justify-content-between align-items-start">
                                        <div class="flex-grow-1">
                                            <div class="fw-semibold" x-text="item.name"></div>
                                            <div class="text-muted" style="font-size:0.75rem">
                                                Rp <span x-text="formatRp(item.price)"></span> × <span x-text="item.quantity"></span>
                                            </div>
                                        </div>
                                        <div class="fw-bold" style="color:var(--green);white-space:nowrap">
                                            Rp <span x-text="formatRp(item.price * item.quantity)"></span>
                                        </div>
                                    </div>

                                    {{-- Qty Controls --}}
                                    <div class="d-flex align-items-center gap-2 mt-2">
                                        <div class="btn-group btn-group-sm">
                                            <button type="button" class="btn btn-outline-secondary" @click="decreaseQty(index)"
                                                    style="width:28px;height:28px;padding:0">
                                                <i class="bi bi-dash"></i>
                                            </button>
                                            <span class="btn btn-outline-secondary disabled"
                                                  style="width:34px;height:28px;padding:0;display:flex;align-items:center;justify-content:center;font-weight:600"
                                                  x-text="item.quantity"></span>
                                            <button type="button" class="btn btn-outline-secondary" @click="increaseQty(index)"
                                                    style="width:28px;height:28px;padding:0">
                                                <i class="bi bi-plus"></i>
                                            </button>
                                        </div>

                                        {{-- Special Notes --}}
                                        <input type="text" :name="`items[${index}][special_notes]`"
                                               class="form-control form-control-sm flex-grow-1"
                                               placeholder="Catatan (pedas, tanpa bawang...)"
                                               x-model="item.special_notes"
                                               style="font-size:0.75rem">

                                        <button type="button" class="btn btn-sm btn-outline-danger"
                                                @click="removeItem(index)" style="width:28px;height:28px;padding:0" title="Hapus">
                                            <i class="bi bi-trash3" style="font-size:0.7rem"></i>
                                        </button>
                                    </div>
                                </div>
                            </template>
                        </div>

                        <hr class="my-2">

                        {{-- Total --}}
                        <div class="d-flex justify-content-between align-items-center py-2">
                            <span class="fw-bold" style="color:var(--navy)">TOTAL</span>
                            <span class="fw-bold fs-5" style="color:var(--green)">
                                Rp <span x-text="formatRp(cartTotal)"></span>
                            </span>
                        </div>

                        {{-- Buttons --}}
                        <div class="d-flex gap-2 mt-3">
                            <button type="button" class="btn btn-outline-secondary flex-fill" @click="resetCart()">
                                <i class="bi bi-arrow-counterclockwise me-1"></i> Reset
                            </button>
                            <button type="submit" class="btn text-white fw-semibold flex-fill"
                                    style="background:var(--green)" :disabled="cartItems.length === 0">
                                <i class="bi bi-check-lg me-1"></i> Buat Pesanan
                            </button>
                        </div>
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
    function orderApp() {
        return {
            searchMenu: '',
            activeCategory: 'all',
            cartItems: [],

            addItem(menuId, name, price) {
                const existing = this.cartItems.find(i => i.menu_id === menuId);
                if (existing) {
                    existing.quantity++;
                    this.pulseAnimation(menuId);
                } else {
                    this.cartItems.push({
                        menu_id: menuId,
                        name: name,
                        price: price,
                        quantity: 1,
                        special_notes: '',
                    });
                }
            },

            increaseQty(index) {
                this.cartItems[index].quantity++;
            },

            decreaseQty(index) {
                if (this.cartItems[index].quantity > 1) {
                    this.cartItems[index].quantity--;
                } else {
                    this.removeItem(index);
                }
            },

            removeItem(index) {
                this.cartItems.splice(index, 1);
            },

            resetCart() {
                this.cartItems = [];
            },

            get cartTotal() {
                return this.cartItems.reduce((sum, item) => sum + (item.price * item.quantity), 0);
            },

            formatRp(num) {
                return new Intl.NumberFormat('id-ID').format(num);
            },

            pulseAnimation(menuId) {
                // Quick visual feedback
                const badge = document.querySelector(`.cart-badge-${menuId}`);
                if (badge) {
                    badge.classList.add('animate__animated', 'animate__pulse');
                    setTimeout(() => badge.classList.remove('animate__animated', 'animate__pulse'), 500);
                }
            }
        };
    }
</script>
@endpush
