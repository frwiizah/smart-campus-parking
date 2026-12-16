
@extends('layouts.app')

@section('title', 'Compound Management')

@section('content')

<div class="container-fluid py-3">

    {{-- PAGE HEADER --}}
    <div class="mb-4">
        <h3 class="fw-bold mb-1">Compound Management</h3>
        <p class="text-muted mb-0">
            Manage compound rates and issue parking compounds.
        </p>
    </div>


    {{-- ========================================================= --}}
    {{-- SECTION 1: ADD COMPOUND RATE --}}
    {{-- ========================================================= --}}

    <div class="card border-0 shadow-sm mb-4">

        <div class="card-header bg-white py-3">
            <h5 class="fw-bold mb-0">
                <i class="bi bi-plus-circle me-2 text-primary"></i>
                Add Compound Rate
            </h5>
        </div>

        <div class="card-body">

            <form action="{{ route('admin.compounds.rates.store') }}"
                  method="POST">

                @csrf

                <div class="row g-3">

                    <div class="col-md-4">
                        <label class="form-label fw-semibold">
                            Compound Name
                        </label>

                        <input type="text"
                               name="name"
                               class="form-control"
                               placeholder="e.g. Parking Overstay"
                               value="{{ old('name') }}"
                               maxlength="100"
                               required>
                    </div>

                    <div class="col-md-2">
                        <label class="form-label fw-semibold">
                            Initial Fee (RM)
                        </label>

                        <input type="number"
                               name="initial_fee"
                               class="form-control"
                               min="0"
                               step="0.01"
                               placeholder="0.00"
                               value="{{ old('initial_fee') }}"
                               required>
                    </div>

                    <div class="col-md-3">
                        <label class="form-label fw-semibold">
                            Additional Hourly Fee (RM)
                        </label>

                        <input type="number"
                               name="additional_hourly_fee"
                               class="form-control"
                               min="0"
                               step="0.01"
                               placeholder="0.00"
                               value="{{ old('additional_hourly_fee') }}"
                               required>
                    </div>

                    <div class="col-md-3">
                        <label class="form-label fw-semibold">
                            Grace Period (Minutes)
                        </label>

                        <input type="number"
                               name="grace_period_minutes"
                               class="form-control"
                               min="0"
                               placeholder="10"
                               value="{{ old('grace_period_minutes', 10) }}"
                               required>
                    </div>

                </div>

                <div class="mt-3">
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-plus-lg me-1"></i>
                        Add Rate
                    </button>
                </div>

            </form>

        </div>
    </div>


    {{-- ========================================================= --}}
    {{-- SECTION 2: COMPOUND RATE LIST --}}
    {{-- ========================================================= --}}

    <div class="card border-0 shadow-sm mb-4">

        <div class="card-header bg-white py-3">
            <h5 class="fw-bold mb-0">
                <i class="bi bi-tags me-2 text-primary"></i>
                Compound Rates
            </h5>
        </div>

        <div class="card-body">

            <div class="table-responsive">

                <table class="table table-hover align-middle">

                    <thead>
                        <tr>
                            <th>Compound Name</th>
                            <th>Initial Fee</th>
                            <th>Additional / Hour</th>
                            <th>Grace Period</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($rates as $rate)

                            <tr>

                                <td style="min-width: 180px;">
                                    <strong>{{ $rate->name }}</strong>
                                </td>

                                <td>
                                    RM {{ number_format((float) $rate->initial_fee, 2) }}
                                </td>

                                <td>
                                    RM {{ number_format((float) $rate->additional_hourly_fee, 2) }}
                                </td>

                                <td>
                                    {{ $rate->grace_period_minutes }} minutes
                                </td>

                                <td>
                                    @if($rate->is_active)
                                        <span class="badge bg-success">
                                            Active
                                        </span>
                                    @else
                                        <span class="badge bg-secondary">
                                            Inactive
                                        </span>
                                    @endif
                                </td>

                                <td style="min-width: 280px;">

                                    <div class="d-flex flex-wrap gap-2">

                                        {{-- Edit Rate --}}
                                        <button type="button"
                                                class="btn btn-sm btn-outline-primary"
                                                data-bs-toggle="collapse"
                                                data-bs-target="#editRate{{ $rate->id }}">
                                            <i class="bi bi-pencil me-1"></i>
                                            Edit
                                        </button>

                                        {{-- Toggle Rate --}}
                                        <form method="POST"
                                              action="{{ route('admin.compounds.rates.toggle', $rate->id) }}">

                                            @csrf
                                            @method('PATCH')

                                            <button type="submit"
                                                    class="btn btn-sm {{ $rate->is_active ? 'btn-outline-danger' : 'btn-outline-success' }}"
                                                    onclick="return confirm('Change this compound rate status?')">

                                                {{ $rate->is_active ? 'Deactivate' : 'Activate' }}

                                            </button>

                                        </form>

                                    </div>

                                </td>

                            </tr>

                            {{-- Edit Rate Form --}}
                            <tr class="collapse" id="editRate{{ $rate->id }}">

                                <td colspan="6">

                                    <div class="bg-light rounded p-3">

                                        <h6 class="fw-bold mb-3">
                                            Edit: {{ $rate->name }}
                                        </h6>

                                        <form method="POST"
                                              action="{{ route('admin.compounds.rates.update', $rate->id) }}">

                                            @csrf
                                            @method('PUT')

                                            <div class="row g-2">

                                                <div class="col-md-4">
                                                    <label class="form-label small">
                                                        Compound Name
                                                    </label>

                                                    <input type="text"
                                                           name="name"
                                                           class="form-control form-control-sm"
                                                           value="{{ $rate->name }}"
                                                           maxlength="100"
                                                           required>
                                                </div>

                                                <div class="col-md-2">
                                                    <label class="form-label small">
                                                        Initial Fee (RM)
                                                    </label>

                                                    <input type="number"
                                                           name="initial_fee"
                                                           class="form-control form-control-sm"
                                                           value="{{ $rate->initial_fee }}"
                                                           min="0"
                                                           step="0.01"
                                                           required>
                                                </div>

                                                <div class="col-md-3">
                                                    <label class="form-label small">
                                                        Additional Hourly Fee (RM)
                                                    </label>

                                                    <input type="number"
                                                           name="additional_hourly_fee"
                                                           class="form-control form-control-sm"
                                                           value="{{ $rate->additional_hourly_fee }}"
                                                           min="0"
                                                           step="0.01"
                                                           required>
                                                </div>

                                                <div class="col-md-3">
                                                    <label class="form-label small">
                                                        Grace Period (Minutes)
                                                    </label>

                                                    <input type="number"
                                                           name="grace_period_minutes"
                                                           class="form-control form-control-sm"
                                                           value="{{ $rate->grace_period_minutes }}"
                                                           min="0"
                                                           required>
                                                </div>

                                            </div>

                                            <button type="submit"
                                                    class="btn btn-primary btn-sm mt-3">
                                                Save Changes
                                            </button>

                                        </form>

                                    </div>

                                </td>

                            </tr>

                        @empty

                            <tr>
                                <td colspan="6"
                                    class="text-center text-muted py-4">

                                    <i class="bi bi-tags fs-3 d-block mb-2"></i>

                                    No compound rates have been created yet.

                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

        </div>
    </div>


    {{-- ========================================================= --}}
    {{-- SECTION 3: ISSUE NEW COMPOUND --}}
    {{-- ========================================================= --}}

    <div class="card border-0 shadow-sm mb-4">

        <div class="card-header bg-white py-3">
            <h5 class="fw-bold mb-0">
                <i class="bi bi-file-earmark-plus me-2 text-primary"></i>
                Issue New Compound
            </h5>
        </div>

        <div class="card-body">

            @if($rates->where('is_active', true)->isEmpty())

                <div class="alert alert-warning mb-0">
                    Please create and activate at least one compound rate
                    before issuing a compound.
                </div>

            @elseif($sessions->isEmpty())

                <div class="alert alert-info mb-0">
                    No parking sessions are available.
                </div>

            @else

                <form method="POST"
                      action="{{ route('admin.compounds.store') }}">

                    @csrf

                    <div class="row g-3">

                        <div class="col-md-5">

                            <label class="form-label fw-semibold">
                                Parking Session
                            </label>

                            <select name="parking_session_id"
                                    class="form-select"
                                    required>

                                <option value="">
                                    Select Parking Session
                                </option>

                                @foreach($sessions as $session)

                                    <option value="{{ $session->id }}"
                                        @selected(old('parking_session_id') == $session->id)>

                                        Session #{{ $session->id }}
                                        —
                                        {{ $session->parkingLot?->lot_number ?? 'Unknown Lot' }}
                                        —
                                        {{ $session->user?->name ?? 'Guest' }}
                                        ({{ $session->status }})

                                    </option>

                                @endforeach

                            </select>

                            <small class="text-muted">
                                Only sessions exceeding their grace period
                                can receive a compound.
                            </small>

                        </div>


                        <div class="col-md-4">

                            <label class="form-label fw-semibold">
                                Compound Rate
                            </label>

                            <select name="compound_rate_id"
                                    class="form-select"
                                    required>

                                <option value="">
                                    Select Compound Rate
                                </option>

                                @foreach($rates->where('is_active', true) as $rate)

                                    <option value="{{ $rate->id }}"
                                        @selected(old('compound_rate_id') == $rate->id)>

                                        {{ $rate->name }}
                                        — RM {{ number_format((float) $rate->initial_fee, 2) }}

                                    </option>

                                @endforeach

                            </select>

                        </div>


                        <div class="col-md-3">

                            <label class="form-label fw-semibold">
                                Reason
                            </label>

                            <input type="text"
                                   name="reason"
                                   class="form-control"
                                   placeholder="Parking time exceeded"
                                   value="{{ old('reason') }}"
                                   maxlength="1000"
                                   required>

                        </div>

                    </div>

                    <div class="mt-3">

                        <button type="submit"
                                class="btn btn-primary"
                                onclick="return confirm('Issue this parking compound?')">

                            <i class="bi bi-send me-1"></i>
                            Issue Compound

                        </button>

                    </div>

                </form>

            @endif

        </div>
    </div>


    {{-- ========================================================= --}}
    {{-- SECTION 4: ISSUED COMPOUNDS --}}
    {{-- ========================================================= --}}

    <div class="card border-0 shadow-sm">

        <div class="card-header bg-white py-3">

            <h5 class="fw-bold mb-0">
                <i class="bi bi-receipt me-2 text-primary"></i>
                Issued Compounds
            </h5>

        </div>

        <div class="card-body">

            <div class="table-responsive">

                <table class="table table-hover align-middle">

                    <thead>
                        <tr>
                            <th>Compound ID</th>
                            <th>Vehicle / Lot</th>
                            <th>Owner</th>
                            <th>Compound Type</th>
                            <th>Total Amount</th>
                            <th>Issued At</th>
                            <th>Status</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($compounds as $compound)

                            @php
                                $session = $compound->parkingSession;

                                $statusClass = match($compound->status) {
                                    'PENDING' => 'warning',
                                    'ISSUED' => 'primary',
                                    'PAID' => 'success',
                                    'DISPUTED' => 'danger',
                                    'CANCELLED' => 'secondary',
                                    default => 'secondary',
                                };
                            @endphp

                            <tr>

                                <td>
                                    <strong>
                                        #{{ $compound->id }}
                                    </strong>
                                </td>

                                <td>
                                    <strong>
                                        {{ $session?->parkingLot?->lot_number ?? '-' }}
                                    </strong>

                                    <div class="small text-muted">
                                        {{ $session?->parkingLot?->zone?->name ?? '-' }}
                                    </div>
                                </td>

                                <td>
                                    {{ $session?->user?->name ?? 'Guest' }}
                                </td>

                                <td>
                                    {{ $compound->compoundRate?->name ?? 'Custom Compound' }}

                                    <div class="small text-muted">
                                        {{ $compound->reason }}
                                    </div>
                                </td>

                                <td>
                                    <strong>
                                        RM {{ number_format((float) $compound->total_amount, 2) }}
                                    </strong>
                                </td>

                                <td>
                                    {{ $compound->issued_at?->format('d M Y, h:i A') ?? '-' }}
                                </td>

                                <td>
                                    <span class="badge bg-{{ $statusClass }}">
                                        {{ $compound->status }}
                                    </span>
                                </td>

                            </tr>

                        @empty

                            <tr>
                                <td colspan="7"
                                    class="text-center text-muted py-4">

                                    <i class="bi bi-receipt fs-3 d-block mb-2"></i>

                                    No compounds have been issued yet.

                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

            <div class="mt-3">
                {{ $compounds->links() }}
            </div>

        </div>
    </div>

</div>

@endsection
