@extends('layouts.app')

@section('content')
{{-- Header --}}
<div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
    <div>
        <h4 class="fw-bold mb-0" style="color:var(--navy)">Denah Meja Restoran</h4>
        <small class="text-muted">Kelola & pantau status meja secara real-time</small>
    </div>
    <a href="{{ route('admin.tables.create') }}" class="btn text-white fw-semibold" style="background:var(--green)">
        <i class="bi bi-plus-lg me-1"></i> Tambah Meja
    </a>
</div>

{{-- Alerts --}}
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

{{-- Summary Cards --}}
<div class="row g-3 mb-4">
    <div class="col-6 col-lg-3">
        <div class="card border-0 shadow-sm text-center py-3" style="border-radius:12px">
            <div class="fw-bold fs-4" style="color:var(--navy)">{{ $summary['total'] }}</div>
            <small class="text-muted fw-semibold">Total Meja</small>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="card border-0 shadow-sm text-center py-3" style="border-radius:12px;border-left:4px solid #2E7D4F!important">
            <div class="fw-bold fs-4 text-success">{{ $summary['available'] }}</div>
            <small class="text-muted fw-semibold">Tersedia</small>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="card border-0 shadow-sm text-center py-3" style="border-radius:12px;border-left:4px solid #dc3545!important">
            <div class="fw-bold fs-4 text-danger">{{ $summary['occupied'] }}</div>
            <small class="text-muted fw-semibold">Terisi</small>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="card border-0 shadow-sm text-center py-3" style="border-radius:12px;border-left:4px solid #adb5bd!important">
            <div class="fw-bold fs-4 text-secondary">{{ $summary['reserved'] }}</div>
            <small class="text-muted fw-semibold">Reserved</small>
        </div>
    </div>
</div>

{{-- Table Grid --}}
<div class="row g-3">
    @forelse($tables as $table)
        <div class="col-6 col-md-4 col-lg-3" x-data="tableCard({{ $table->id }}, '{{ $table->status }}')" x-cloak>
            <div class="card border-0 shadow-sm h-100 overflow-hidden"
                 style="border-radius:14px;transition:transform .2s,box-shadow .2s;cursor:default"
                 :class="{
                    'border-start border-4 border-success': status === 'available',
                    'border-start border-4 border-danger':  status === 'occupied',
                    'border-start border-4 border-secondary': status === 'reserved',
                 }"
                 onmouseenter="this.style.transform='translateY(-3px)';this.style.boxShadow='0 8px 24px rgba(0,0,0,0.12)'"
                 onmouseleave="this.style.transform='';this.style.boxShadow=''">

                {{-- Header strip --}}
                <div class="py-2 px-3 text-white text-center"
                     :class="{
                        'bg-success': status === 'available',
                        'bg-danger':  status === 'occupied',
                        'bg-secondary': status === 'reserved',
                     }">
                    <i class="bi" :class="{
                        'bi-check-circle-fill': status === 'available',
                        'bi-people-fill':       status === 'occupied',
                        'bi-bookmark-fill':     status === 'reserved',
                    }"></i>
                    <span class="ms-1 fw-semibold text-uppercase" style="font-size:0.7rem"
                          x-text="status === 'available' ? 'Tersedia' : status === 'occupied' ? 'Terisi' : 'Reserved'">
                    </span>
                </div>

                <div class="card-body text-center py-3">
                    {{-- Table Number --}}
                    <div class="fw-bold fs-3 mb-1" style="color:var(--navy)">{{ $table->table_number }}</div>

                    {{-- Capacity --}}
                    <div class="text-muted mb-3" style="font-size:0.8rem">
                        <i class="bi bi-person-fill"></i> {{ $table->capacity }} kursi
                    </div>

                    {{-- Quick Status Buttons --}}
                    <div class="d-flex gap-1 justify-content-center mb-2">
                        <button class="btn btn-sm rounded-pill px-2"
                                :class="status === 'available' ? 'btn-success' : 'btn-outline-success'"
                                @click="changeStatus('available')" :disabled="loading"
                                title="Tersedia">
                            <i class="bi bi-check-lg"></i>
                        </button>
                        <button class="btn btn-sm rounded-pill px-2"
                                :class="status === 'occupied' ? 'btn-danger' : 'btn-outline-danger'"
                                @click="changeStatus('occupied')" :disabled="loading"
                                title="Terisi">
                            <i class="bi bi-people-fill"></i>
                        </button>
                        <button class="btn btn-sm rounded-pill px-2"
                                :class="status === 'reserved' ? 'btn-secondary' : 'btn-outline-secondary'"
                                @click="changeStatus('reserved')" :disabled="loading"
                                title="Reserved">
                            <i class="bi bi-bookmark-fill"></i>
                        </button>
                    </div>

                    {{-- Action links --}}
                    <div class="d-flex gap-1 justify-content-center" style="font-size:0.8rem">
                        <a href="{{ route('admin.tables.edit', $table) }}" class="text-primary text-decoration-none">
                            <i class="bi bi-pencil-square me-1"></i>Edit
                        </a>
                        <span class="text-muted">·</span>
                        <button type="button" class="btn btn-link text-danger text-decoration-none p-0 btn-delete"
                                style="font-size:0.8rem"
                                data-id="{{ $table->id }}" data-name="{{ $table->table_number }}">
                            <i class="bi bi-trash3 me-1"></i>Hapus
                        </button>
                        <form id="delete-form-{{ $table->id }}" action="{{ route('admin.tables.destroy', $table) }}" method="POST" class="d-none">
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
                    <i class="bi bi-grid-3x3 text-muted" style="font-size:4rem;opacity:0.3"></i>
                    <p class="text-muted mt-2 mb-0">Belum ada data meja. Klik <strong>Tambah Meja</strong> untuk memulai.</p>
                </div>
            </div>
        </div>
    @endforelse
</div>

{{-- Legend --}}
@if($tables->count() > 0)
<div class="d-flex justify-content-center gap-4 mt-4" style="font-size:0.8rem">
    <span><span class="d-inline-block rounded-circle me-1" style="width:12px;height:12px;background:#198754"></span> Tersedia</span>
    <span><span class="d-inline-block rounded-circle me-1" style="width:12px;height:12px;background:#dc3545"></span> Terisi</span>
    <span><span class="d-inline-block rounded-circle me-1" style="width:12px;height:12px;background:#adb5bd"></span> Reserved</span>
</div>
@endif
@endsection

@push('scripts')
{{-- Alpine.js --}}
<script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
{{-- SweetAlert2 --}}
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
    function tableCard(id, initialStatus) {
        return {
            status: initialStatus,
            loading: false,

            async changeStatus(newStatus) {
                if (this.status === newStatus) return;
                this.loading = true;

                try {
                    const res = await fetch(`/admin/tables/${id}/status`, {
                        method: 'PATCH',
                        headers: {
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                            'Accept': 'application/json',
                            'Content-Type': 'application/json',
                        },
                        body: JSON.stringify({ status: newStatus }),
                    });

                    const data = await res.json();

                    if (data.success) {
                        this.status = data.status;

                        // Toast notification
                        Swal.fire({
                            toast: true,
                            position: 'top-end',
                            icon: 'success',
                            title: data.message,
                            showConfirmButton: false,
                            timer: 2000,
                            timerProgressBar: true,
                        });
                    }
                } catch (err) {
                    Swal.fire('Error!', 'Gagal mengubah status meja.', 'error');
                } finally {
                    this.loading = false;
                }
            }
        };
    }

    // Delete confirmation
    document.querySelectorAll('.btn-delete').forEach(btn => {
        btn.addEventListener('click', function () {
            const id   = this.dataset.id;
            const name = this.dataset.name;

            Swal.fire({
                title: 'Hapus Meja?',
                html: `Meja <strong>${name}</strong> akan dihapus secara permanen.`,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#dc3545',
                cancelButtonColor: '#6c757d',
                confirmButtonText: '<i class="bi bi-trash3 me-1"></i> Ya, Hapus!',
                cancelButtonText: 'Batal',
                reverseButtons: true,
            }).then(result => {
                if (result.isConfirmed) {
                    document.getElementById(`delete-form-${id}`).submit();
                }
            });
        });
    });
</script>
@endpush
