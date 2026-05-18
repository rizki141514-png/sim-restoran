@extends('layouts.app')

@section('content')
{{-- Header --}}
<div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
    <div>
        <h4 class="fw-bold mb-0" style="color:var(--navy)">Kategori Menu</h4>
        <small class="text-muted">Kelola kategori makanan & minuman</small>
    </div>
    <a href="{{ route('admin.categories.create') }}" class="btn text-white fw-semibold" style="background:var(--green)">
        <i class="bi bi-plus-lg me-1"></i> Tambah Kategori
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

{{-- Table --}}
<div class="card border-0 shadow-sm" style="border-radius:12px">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr style="background:var(--navy)">
                        <th class="text-white ps-4" style="border:none;border-radius:12px 0 0 0">No</th>
                        <th class="text-white" style="border:none">Nama Kategori</th>
                        <th class="text-white text-center" style="border:none">Tipe</th>
                        <th class="text-white text-center" style="border:none">Jumlah Menu</th>
                        <th class="text-white text-center" style="border:none">Status</th>
                        <th class="text-white text-center pe-4" style="border:none;border-radius:0 12px 0 0">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($categories as $cat)
                        <tr>
                            <td class="ps-4 text-muted fw-semibold">
                                {{ $loop->iteration + ($categories->currentPage() - 1) * $categories->perPage() }}
                            </td>
                            <td>
                                <div class="fw-semibold">{{ $cat->name }}</div>
                                @if($cat->description)
                                    <small class="text-muted">{{ Str::limit($cat->description, 50) }}</small>
                                @endif
                            </td>
                            <td class="text-center">
                                @if($cat->type === 'food')
                                    <span class="badge bg-warning text-dark">
                                        <i class="bi bi-egg-fried me-1"></i>Makanan
                                    </span>
                                @else
                                    <span class="badge bg-info text-dark">
                                        <i class="bi bi-cup-hot me-1"></i>Minuman
                                    </span>
                                @endif
                            </td>
                            <td class="text-center">
                                <span class="badge rounded-pill {{ $cat->menus_count > 0 ? 'bg-dark' : 'bg-secondary' }}">
                                    {{ $cat->menus_count }} menu
                                </span>
                            </td>
                            <td class="text-center">
                                @if($cat->is_active)
                                    <span class="badge bg-success"><i class="bi bi-check-circle me-1"></i>Aktif</span>
                                @else
                                    <span class="badge bg-secondary"><i class="bi bi-x-circle me-1"></i>Nonaktif</span>
                                @endif
                            </td>
                            <td class="text-center pe-4">
                                <div class="d-flex justify-content-center gap-1">
                                    <a href="{{ route('admin.categories.edit', $cat) }}" class="btn btn-sm btn-outline-primary" title="Edit">
                                        <i class="bi bi-pencil-square"></i>
                                    </a>
                                    <button type="button" class="btn btn-sm btn-outline-danger btn-delete"
                                            data-id="{{ $cat->id }}" data-name="{{ $cat->name }}"
                                            data-count="{{ $cat->menus_count }}" title="Hapus">
                                        <i class="bi bi-trash3"></i>
                                    </button>
                                    <form id="delete-form-{{ $cat->id }}" action="{{ route('admin.categories.destroy', $cat) }}" method="POST" class="d-none">
                                        @csrf @method('DELETE')
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-5">
                                <i class="bi bi-tag text-muted" style="font-size:3rem;opacity:0.3"></i>
                                <p class="text-muted mt-2 mb-0">Belum ada data kategori.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

{{-- Pagination --}}
<div class="d-flex justify-content-center mt-4">
    {{ $categories->links('pagination::bootstrap-5') }}
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    document.querySelectorAll('.btn-delete').forEach(btn => {
        btn.addEventListener('click', function () {
            const id    = this.dataset.id;
            const name  = this.dataset.name;
            const count = parseInt(this.dataset.count);

            if (count > 0) {
                Swal.fire({
                    icon: 'error',
                    title: 'Tidak Bisa Dihapus!',
                    html: `Kategori <strong>${name}</strong> masih memiliki <strong>${count} menu</strong> terkait.<br>Hapus atau pindahkan menu terlebih dahulu.`,
                    confirmButtonColor: '#1B3A2D',
                });
                return;
            }

            Swal.fire({
                title: 'Hapus Kategori?',
                html: `Kategori <strong>${name}</strong> akan dihapus secara permanen.`,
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
