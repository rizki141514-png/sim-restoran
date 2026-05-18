@extends('layouts.app')

@section('content')
{{-- Header --}}
<div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
    <div>
        <h4 class="fw-bold mb-0" style="color:var(--navy)">Daftar Menu</h4>
        <small class="text-muted">Kelola semua menu makanan & minuman</small>
    </div>
    <a href="{{ route('admin.menus.create') }}" class="btn text-white fw-semibold" style="background:var(--green)">
        <i class="bi bi-plus-lg me-1"></i> Tambah Menu
    </a>
</div>

{{-- Alerts --}}
@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show d-flex align-items-center" role="alert">
        <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

{{-- Filter Bar --}}
<div class="card border-0 shadow-sm mb-4" style="border-radius:12px">
    <div class="card-body py-3">
        <form method="GET" action="{{ route('admin.menus.index') }}" class="row g-2 align-items-end">
            <div class="col-md-4">
                <label class="form-label fw-semibold" style="font-size:0.8rem">
                    <i class="bi bi-search me-1"></i>Cari Menu
                </label>
                <input type="text" name="search" class="form-control" placeholder="Ketik nama menu..."
                       value="{{ request('search') }}" id="searchInput">
            </div>
            <div class="col-md-3">
                <label class="form-label fw-semibold" style="font-size:0.8rem">
                    <i class="bi bi-tag me-1"></i>Kategori
                </label>
                <select name="category" class="form-select">
                    <option value="">Semua Kategori</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}" {{ request('category') == $cat->id ? 'selected' : '' }}>
                            {{ $cat->name }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label fw-semibold" style="font-size:0.8rem">
                    <i class="bi bi-funnel me-1"></i>Status
                </label>
                <select name="status" class="form-select">
                    <option value="">Semua Status</option>
                    <option value="available" {{ request('status') === 'available' ? 'selected' : '' }}>Tersedia</option>
                    <option value="unavailable" {{ request('status') === 'unavailable' ? 'selected' : '' }}>Tidak Tersedia</option>
                </select>
            </div>
            <div class="col-md-2 d-flex gap-2">
                <button type="submit" class="btn btn-dark flex-fill"><i class="bi bi-filter"></i> Filter</button>
                <a href="{{ route('admin.menus.index') }}" class="btn btn-outline-secondary" title="Reset">
                    <i class="bi bi-arrow-counterclockwise"></i>
                </a>
            </div>
        </form>
    </div>
</div>

{{-- Menu Grid --}}
<div class="row g-3">
    @forelse($menus as $menu)
        <div class="col-sm-6 col-lg-4">
            <div class="card border-0 shadow-sm h-100 overflow-hidden" style="border-radius:12px;transition:transform .2s,box-shadow .2s">
                {{-- Image --}}
                <div style="height:180px;overflow:hidden;background:#f0f2f5;position:relative">
                    @if($menu->image)
                        <img src="{{ asset('storage/' . $menu->image) }}" alt="{{ $menu->name }}"
                             class="w-100 h-100" style="object-fit:cover">
                    @else
                        <div class="d-flex align-items-center justify-content-center h-100 text-muted">
                            <i class="bi bi-image" style="font-size:3rem;opacity:0.3"></i>
                        </div>
                    @endif

                    {{-- Availability Badge --}}
                    <div style="position:absolute;top:10px;right:10px">
                        @if($menu->is_available)
                            <span class="badge bg-success"><i class="bi bi-check-circle me-1"></i>Tersedia</span>
                        @else
                            <span class="badge bg-danger"><i class="bi bi-x-circle me-1"></i>Habis</span>
                        @endif
                    </div>

                    {{-- Category Badge --}}
                    <div style="position:absolute;top:10px;left:10px">
                        <span class="badge" style="background:var(--navy)">
                            <i class="bi bi-{{ $menu->category->type === 'food' ? 'egg-fried' : 'cup-hot' }} me-1"></i>
                            {{ $menu->category->name ?? '-' }}
                        </span>
                    </div>
                </div>

                {{-- Body --}}
                <div class="card-body d-flex flex-column">
                    <h6 class="fw-bold mb-1">{{ $menu->name }}</h6>
                    <p class="text-muted mb-2" style="font-size:0.8rem;min-height:32px">
                        {{ Str::limit($menu->description, 60) ?: 'Tidak ada deskripsi' }}
                    </p>
                    <div class="fw-bold fs-5 mb-3" style="color:var(--green)">
                        Rp {{ number_format($menu->price, 0, ',', '.') }}
                    </div>

                    {{-- Actions --}}
                    <div class="mt-auto d-flex align-items-center gap-2">
                        {{-- Toggle Availability --}}
                        <div class="form-check form-switch me-auto">
                            <input class="form-check-input toggle-availability" type="checkbox"
                                   data-id="{{ $menu->id }}" {{ $menu->is_available ? 'checked' : '' }}
                                   style="cursor:pointer;width:2.5em;height:1.25em">
                        </div>
                        <a href="{{ route('admin.menus.edit', $menu) }}" class="btn btn-sm btn-outline-primary" title="Edit">
                            <i class="bi bi-pencil-square"></i>
                        </a>
                        <button type="button" class="btn btn-sm btn-outline-danger btn-delete"
                                data-id="{{ $menu->id }}" data-name="{{ $menu->name }}" title="Hapus">
                            <i class="bi bi-trash3"></i>
                        </button>
                        <form id="delete-form-{{ $menu->id }}" action="{{ route('admin.menus.destroy', $menu) }}" method="POST" class="d-none">
                            @csrf @method('DELETE')
                        </form>
                    </div>
                </div>
            </div>
        </div>
    @empty
        <div class="col-12">
            <div class="card border-0 shadow-sm" style="border-radius:12px">
                <div class="card-body text-center py-5">
                    <i class="bi bi-book text-muted" style="font-size:4rem;opacity:0.3"></i>
                    <p class="text-muted mt-2 mb-0">Belum ada data menu. Klik <strong>Tambah Menu</strong> untuk memulai.</p>
                </div>
            </div>
        </div>
    @endforelse
</div>

{{-- Pagination --}}
<div class="d-flex justify-content-center mt-4">
    {{ $menus->links('pagination::bootstrap-5') }}
</div>
@endsection

@push('scripts')
{{-- SweetAlert2 --}}
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    // Toggle availability via AJAX
    document.querySelectorAll('.toggle-availability').forEach(toggle => {
        toggle.addEventListener('change', function () {
            const menuId = this.dataset.id;
            const checkbox = this;

            fetch(`/admin/menus/${menuId}/toggle`, {
                method: 'PATCH',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    'Accept': 'application/json',
                    'Content-Type': 'application/json',
                },
            })
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    // Update badge
                    const card = checkbox.closest('.card');
                    const badge = card.querySelector('.badge.bg-success, .badge.bg-danger');
                    if (data.is_available) {
                        badge.className = 'badge bg-success';
                        badge.innerHTML = '<i class="bi bi-check-circle me-1"></i>Tersedia';
                    } else {
                        badge.className = 'badge bg-danger';
                        badge.innerHTML = '<i class="bi bi-x-circle me-1"></i>Habis';
                    }
                }
            })
            .catch(() => {
                checkbox.checked = !checkbox.checked;
                Swal.fire('Error!', 'Gagal mengubah status.', 'error');
            });
        });
    });

    // SweetAlert2 Delete Confirmation
    document.querySelectorAll('.btn-delete').forEach(btn => {
        btn.addEventListener('click', function () {
            const menuId   = this.dataset.id;
            const menuName = this.dataset.name;

            Swal.fire({
                title: 'Hapus Menu?',
                html: `Menu <strong>${menuName}</strong> akan dihapus secara permanen.`,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#dc3545',
                cancelButtonColor: '#6c757d',
                confirmButtonText: '<i class="bi bi-trash3 me-1"></i> Ya, Hapus!',
                cancelButtonText: 'Batal',
                reverseButtons: true,
            }).then((result) => {
                if (result.isConfirmed) {
                    document.getElementById(`delete-form-${menuId}`).submit();
                }
            });
        });
    });
</script>
@endpush
