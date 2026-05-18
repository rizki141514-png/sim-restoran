@extends('layouts.app')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-6">
        <div class="d-flex align-items-center mb-4">
            <a href="{{ route('admin.tables.index') }}" class="btn btn-outline-secondary me-3">
                <i class="bi bi-arrow-left"></i>
            </a>
            <div>
                <h4 class="fw-bold mb-0" style="color:var(--navy)">Edit Meja</h4>
                <small class="text-muted">Perbarui data meja <strong>{{ $table->table_number }}</strong></small>
            </div>
        </div>

        <div class="card border-0 shadow-sm" style="border-radius:12px">
            <div class="card-body p-4">
                <form action="{{ route('admin.tables.update', $table) }}" method="POST">
                    @csrf
                    @method('PUT')

                    {{-- Nomor Meja --}}
                    <div class="mb-3">
                        <label for="table_number" class="form-label fw-semibold">Nomor Meja <span class="text-danger">*</span></label>
                        <input type="text" name="table_number" id="table_number"
                               class="form-control @error('table_number') is-invalid @enderror"
                               value="{{ old('table_number', $table->table_number) }}" required>
                        @error('table_number')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Kapasitas --}}
                    <div class="mb-3">
                        <label for="capacity" class="form-label fw-semibold">Kapasitas Kursi <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <input type="number" name="capacity" id="capacity"
                                   class="form-control @error('capacity') is-invalid @enderror"
                                   value="{{ old('capacity', $table->capacity) }}" min="1" max="50" required>
                            <span class="input-group-text"><i class="bi bi-person-fill"></i> orang</span>
                            @error('capacity')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    {{-- Status --}}
                    <div class="mb-4">
                        <label class="form-label fw-semibold">Status <span class="text-danger">*</span></label>
                        <div class="d-flex gap-2 flex-wrap">
                            @php $currentStatus = old('status', $table->status); @endphp

                            <input type="radio" name="status" id="status_available" value="available"
                                   class="btn-check" {{ $currentStatus === 'available' ? 'checked' : '' }}>
                            <label class="btn btn-outline-success rounded-pill" for="status_available">
                                <i class="bi bi-check-circle me-1"></i> Tersedia
                            </label>

                            <input type="radio" name="status" id="status_occupied" value="occupied"
                                   class="btn-check" {{ $currentStatus === 'occupied' ? 'checked' : '' }}>
                            <label class="btn btn-outline-danger rounded-pill" for="status_occupied">
                                <i class="bi bi-people-fill me-1"></i> Terisi
                            </label>

                            <input type="radio" name="status" id="status_reserved" value="reserved"
                                   class="btn-check" {{ $currentStatus === 'reserved' ? 'checked' : '' }}>
                            <label class="btn btn-outline-secondary rounded-pill" for="status_reserved">
                                <i class="bi bi-bookmark-fill me-1"></i> Reserved
                            </label>
                        </div>
                        @error('status')
                            <div class="text-danger" style="font-size:0.8rem">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Buttons --}}
                    <div class="d-flex justify-content-end gap-2 pt-3 border-top">
                        <a href="{{ route('admin.tables.index') }}" class="btn btn-outline-secondary">Batal</a>
                        <button type="submit" class="btn text-white fw-semibold" style="background:var(--green)">
                            <i class="bi bi-check-lg me-1"></i> Perbarui
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
