
@extends('layouts.app')

@section('content')

<div class="container-fluid py-3">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold mb-1">Parking Sessions</h3>
            <p class="text-muted mb-0">Monitor all campus parking activities.</p>
        </div>

        <a href="{{ route('admin.extensions.index') }}"
           class="btn btn-primary">
            <i class="bi bi-clock-history me-1"></i>
            Extension Requests
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="card border-0 shadow-sm">
        <div class="card-body">

            <div class="table-responsive">
                <table class="table table-hover align-middle">

                    <thead>
                        <tr>
                            <th>Session ID</th>
                            <th>User / Guest</th>
                            <th>Contact</th>
                            <th>Parking Lot</th>
                            <th>Check-in</th>
                            <th>Expires</th>
                            <th>Check-out</th>
                            <th>Status</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($sessions as $session)

                            <tr>
                                <td>
                                    #{{ $session->id }}
                                </td>

                                <td>
                                    <strong>
                                        {{ $session->user?->name ?? $session->guest_name ?? 'Unknown' }}
                                    </strong>

                                    <div class="small text-muted">
                                        {{ $session->user?->role ?? 'Guest' }}
                                    </div>
                                </td>

                                <td>
                                    @if($session->user)
                                        {{ $session->user->phone ?? '-' }}
                                    @else
                                        {{ $session->guest_phone ?? '-' }}
                                    @endif
                                </td>

                                <td>
                                    <strong>
                                        {{ $session->parkingLot?->lot_number ?? 'Unknown' }}
                                    </strong>

                                    <div class="small text-muted">
                                        {{ $session->parkingLot?->zone?->name ?? '-' }}
                                    </div>
                                </td>

                                <td>
                                    {{ $session->check_in_at?->format('d M Y, h:i A') ?? '-' }}
                                </td>

                                <td>
                                    {{ $session->expires_at?->format('d M Y, h:i A') ?? '-' }}
                                </td>

                                <td>
                                    {{ $session->check_out_at?->format('d M Y, h:i A') ?? '-' }}
                                </td>

                                <td>
                                    @php
                                        $statusClass = match($session->status) {
                                            'ACTIVE' => 'success',
                                            'EXPIRED' => 'danger',
                                            'COMPLETED' => 'primary',
                                            'CANCELLED' => 'secondary',
                                            default => 'secondary',
                                        };
                                    @endphp

                                    <span class="badge bg-{{ $statusClass }}">
                                        {{ $session->status }}
                                    </span>
                                </td>
                            </tr>

                        @empty

                            <tr>
                                <td colspan="8" class="text-center text-muted py-4">
                                    No parking sessions found.
                                </td>
                            </tr>

                        @endforelse
                    </tbody>

                </table>
            </div>

            {{ $sessions->links() }}

        </div>
    </div>

</div>

@endsection
