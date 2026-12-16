
@extends('layouts.app')

@section('content')

<div class="container-fluid py-3">

    <div class="mb-4">
        <a href="{{ route('parking-lots.index') }}" class="text-decoration-none small">
            <i class="bi bi-arrow-left me-1"></i> Back to Parking Lots
        </a>

        <h3 class="fw-bold mt-3 mb-1">Edit Parking Lot</h3>
        <p class="text-muted mb-0">Update the details for {{ $lot->lot_number }}.</p>
    </div>

    @if($errors->any())
        <div class="alert alert-danger">
            <strong>Please correct the following:</strong>
            <ul class="mb-0 mt-2">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="card border-0 shadow-sm" style="max-width: 750px;">
        <div class="card-body p-4">

            <form action="{{ route('parking-lots.update', $lot->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label class="form-label fw-semibold">Parking Zone</label>
                    <select name="parking_zone_id" class="form-select" required>
                        @foreach($zones as $zone)
                            <option value="{{ $zone->id }}"
                                @selected(old('parking_zone_id', $lot->parking_zone_id) == $zone->id)>
                                {{ $zone->name }} ({{ $zone->code }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Lot Number</label>
                    <input
                        type="text"
                        name="lot_number"
                        class="form-control"
                        value="{{ old('lot_number', $lot->lot_number) }}"
                        maxlength="20"
                        required
                    >
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Parking Status</label>
                    <select name="status" class="form-select" required>
                        <option value="AVAILABLE" @selected(old('status', $lot->status) == 'AVAILABLE')>Available</option>
                        <option value="OCCUPIED" @selected(old('status', $lot->status) == 'OCCUPIED')>Occupied</option>
                        <option value="PENDING_CLEAR" @selected(old('status', $lot->status) == 'PENDING_CLEAR')>Pending Clearance</option>
                        <option value="OUT_OF_SERVICE" @selected(old('status', $lot->status) == 'OUT_OF_SERVICE')>Out of Service</option>
                    </select>
                </div>

                <div class="form-check form-switch mb-3">
                    <input
                        class="form-check-input"
                        type="checkbox"
                        name="is_reserved"
                        value="1"
                        id="editReserved"
                        @checked(old('is_reserved', $lot->is_reserved))
                    >
                    <label class="form-check-label fw-semibold" for="editReserved">
                        Reserve this parking lot
                    </label>
                </div>

                <div id="editReservedRole" class="mb-4">
                    <label class="form-label fw-semibold">Reserved For</label>
                    <select name="reserved_for_role" class="form-select">
                        <option value="">General reservation</option>
                        <option value="student" @selected(old('reserved_for_role', $lot->reserved_for_role) == 'student')>Students</option>
                        <option value="staff" @selected(old('reserved_for_role', $lot->reserved_for_role) == 'staff')>Staff</option>
                    </select>
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-check-lg me-1"></i> Save Changes
                    </button>

                    <a href="{{ route('parking-lots.index') }}" class="btn btn-light border">
                        Cancel
                    </a>
                </div>

            </form>

        </div>
    </div>

</div>

@endsection

@push('scripts')
<script>
    const editReserved = document.getElementById('editReserved');
    const editReservedRole = document.getElementById('editReservedRole');

    function toggleReservedRole() {
        editReservedRole.style.display = editReserved.checked ? 'block' : 'none';
    }

    if (editReserved && editReservedRole) {
        toggleReservedRole();
        editReserved.addEventListener('change', toggleReservedRole);
    }
</script>
@endpush
