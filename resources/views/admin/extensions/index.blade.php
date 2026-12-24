
@extends('layouts.app')

@section('content')

<div class="container-fluid py-3">

    <div class="mb-4">
        <h3 class="fw-bold mb-1">Extension Requests</h3>
        <p class="text-muted mb-0">
            Review and manage additional parking time requests.
        </p>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger">
            @foreach($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    <div class="card border-0 shadow-sm">
        <div class="card-body">

            <div class="table-responsive">
                <table class="table table-hover align-middle">

                    <thead>
                        <tr>
                            <th>Requester</th>
                            <th>Parking Lot</th>
                            <th>Requested</th>
                            <th>Requested At</th>
                            <th>Status</th>
                            <th>Review</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($extensions as $extension)

                            @php
                                $session = $extension->parkingSession;
                                $requester = $session->user?->name
                                    ?? $session->guest_name
                                    ?? 'Guest';
                                $requesterRole = $session->user?->role ?? 'Guest';
                            @endphp

                            <tr>
                                <td>
                                    <strong>{{ $requester }}</strong>
                                    <div class="small text-muted">
                                        {{ ucfirst($requesterRole) }}
                                    </div>
                                </td>

                                <td>
                                    <strong>{{ $session->parkingLot->lot_number }}</strong>
                                    <div class="small text-muted">
                                        {{ $session->parkingLot->zone->name }}
                                    </div>
                                </td>

                                <td>{{ $extension->requested_minutes }} minutes</td>

                                <td>
                                    {{ $extension->requested_at->format('d M Y, h:i A') }}
                                </td>

                                <td>
                                    @php
                                        $statusClass = match($extension->status) {
                                            'PENDING' => 'warning',
                                            'APPROVED' => 'success',
                                            'REJECTED' => 'danger',
                                            default => 'secondary',
                                        };
                                    @endphp

                                    <span class="badge bg-{{ $statusClass }}">
                                        {{ $extension->status }}
                                    </span>
                                </td>

                                <td style="min-width: 260px;">

                                    @if($extension->status === 'PENDING')

                                        <form method="POST"
                                              action="{{ route('admin.extensions.review', $extension->id) }}">
                                            @csrf

                                            <label class="form-label small">
                                                Approve duration
                                            </label>

                                            <select name="approved_minutes"
                                                    class="form-select form-select-sm mb-2"
                                                    required>
                                                @foreach([15, 30, 45, 60, 90, 120] as $minutes)
                                                    @if($minutes <= $extension->requested_minutes)
                                                        <option value="{{ $minutes }}"
                                                            @selected($minutes == $extension->requested_minutes)>
                                                            {{ $minutes }} minutes
                                                        </option>
                                                    @endif
                                                @endforeach
                                            </select>

                                            <input type="text"
                                                   name="remarks"
                                                   class="form-control form-control-sm mb-2"
                                                   placeholder="Admin remarks (optional)">

                                            <div class="d-flex gap-2">
                                                <button type="submit"
                                                        name="decision"
                                                        value="approve"
                                                        class="btn btn-success btn-sm"
                                                        onclick="return confirm('Approve this extension request?')">
                                                    Approve
                                                </button>

                                                <button type="submit"
                                                        name="decision"
                                                        value="reject"
                                                        class="btn btn-danger btn-sm"
                                                        onclick="return confirm('Reject this extension request?')">
                                                    Reject
                                                </button>
                                            </div>
                                        </form>

                                    @else

                                        <div class="small">
                                            <strong>Approved:</strong>
                                            {{ $extension->approved_minutes }} minutes
                                            <br>

                                            <strong>Reviewed by:</strong>
                                            {{ $extension->reviewer?->name ?? '-' }}
                                            <br>

                                            <strong>Remarks:</strong>
                                            {{ $extension->remarks ?? '-' }}
                                        </div>

                                    @endif

                                </td>
                            </tr>

                        @empty
                            <tr>
                                <td colspan="6" class="text-center text-muted py-4">
                                    No extension requests found.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>

                </table>
            </div>

            {{ $extensions->links() }}

        </div>
    </div>

</div>

@endsection
