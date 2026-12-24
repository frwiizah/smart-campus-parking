
@extends('layouts.app')

@section('title', 'User Management | Smart Campus Parking')

@section('content')

@php
    $totalUsers = $users->total();
    $activeUsers = \App\Models\User::whereIn('role', ['student', 'staff'])
        ->where('is_active', true)
        ->count();
    $inactiveUsers = \App\Models\User::whereIn('role', ['student', 'staff'])
        ->where('is_active', false)
        ->count();
@endphp

<style>
    .users-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 15px;
        margin-bottom: 25px;
        flex-wrap: wrap;
    }

    .users-header h4 {
        color: #142B4A;
        font-weight: 700;
        margin-bottom: 5px;
    }

    .users-header p {
        color: #8290A2;
        font-size: 13px;
        margin: 0;
    }

    .user-stat-card {
        background: #fff;
        border: 1px solid #E8ECF2;
        border-radius: 12px;
        padding: 20px;
        height: 100%;
        display: flex;
        align-items: center;
        gap: 15px;
    }

    .user-stat-icon {
        width: 48px;
        height: 48px;
        border-radius: 11px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 21px;
    }

    .user-stat-card small {
        color: #8793A3;
        font-size: 11px;
    }

    .user-stat-card h4 {
        color: #142B4A;
        font-weight: 700;
        margin: 3px 0 0;
    }

    .users-panel {
        background: #fff;
        border: 1px solid #E8ECF2;
        border-radius: 12px;
        padding: 22px;
        margin-top: 25px;
    }

    .users-panel-title {
        color: #142B4A;
        font-weight: 700;
        font-size: 16px;
    }

    .filter-label {
        font-size: 11px;
        font-weight: 600;
        color: #64748B;
        margin-bottom: 7px;
    }

    .filter-control {
        border: 1px solid #DCE3EC;
        border-radius: 8px;
        padding: 10px 12px;
        font-size: 12px;
        width: 100%;
    }

    .filter-control:focus {
        border-color: #294F78;
        box-shadow: 0 0 0 3px rgba(41,79,120,.1);
        outline: none;
    }

    .btn-navy {
        background: #142B4A;
        color: #fff;
        border: none;
        border-radius: 8px;
        padding: 10px 17px;
        font-size: 12px;
        font-weight: 600;
    }

    .btn-navy:hover {
        background: #294F78;
        color: #fff;
    }

    .btn-reset {
        background: #EEF2F7;
        color: #526174;
        border-radius: 8px;
        padding: 10px 15px;
        font-size: 12px;
        text-decoration: none;
        display: inline-block;
    }

    .users-table {
        min-width: 850px;
        margin-top: 15px;
    }

    .users-table thead th {
        background: #F5F7FA;
        color: #68788C;
        font-size: 10px;
        text-transform: uppercase;
        letter-spacing: .5px;
        padding: 14px 12px;
        border-bottom: 1px solid #E8ECF2;
        white-space: nowrap;
    }

    .users-table tbody td {
        padding: 15px 12px;
        font-size: 12px;
        color: #455468;
        vertical-align: middle;
        border-bottom: 1px solid #EEF1F5;
    }

    .user-name {
        color: #142B4A;
        font-weight: 600;
    }

    .user-avatar-small {
        width: 35px;
        height: 35px;
        background: #E5EDF7;
        color: #244B76;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 700;
        font-size: 13px;
        flex-shrink: 0;
    }

    .status-badge {
        display: inline-block;
        padding: 5px 10px;
        border-radius: 20px;
        font-size: 10px;
        font-weight: 600;
    }

    .status-active {
        background: #E7F6ED;
        color: #21834B;
    }

    .status-inactive {
        background: #FCEBEC;
        color: #C33C45;
    }

    .role-badge {
        background: #EAF0F8;
        color: #294F78;
        padding: 5px 9px;
        border-radius: 6px;
        font-size: 10px;
        font-weight: 600;
        text-transform: capitalize;
    }

    .action-btn {
        width: 32px;
        height: 32px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border-radius: 7px;
        border: 1px solid #E1E7EF;
        background: #fff;
        color: #294F78;
        text-decoration: none;
        font-size: 14px;
    }

    .action-btn:hover {
        background: #EEF3F9;
        color: #142B4A;
    }

    .pagination {
        margin-bottom: 0;
    }

    @media(max-width: 768px) {
        .users-panel {
            padding: 15px;
        }
    }
</style>


{{-- PAGE HEADER --}}
<div class="users-header">
    <div>
        <h4>User Management</h4>
        <p>Manage registered student and staff accounts.</p>
    </div>

    <div>
        <span class="badge text-bg-light border p-2">
            <i class="bi bi-people me-1"></i>
            User Administration
        </span>
    </div>
</div>


{{-- SUMMARY CARDS --}}
<div class="row g-3">

    <div class="col-md-4">
        <div class="user-stat-card">
            <div class="user-stat-icon"
                 style="background:#EAF0F8;color:#294F78;">
                <i class="bi bi-people-fill"></i>
            </div>

            <div>
                <small>Total Users</small>
                <h4>{{ $totalUsers }}</h4>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="user-stat-card">
            <div class="user-stat-icon"
                 style="background:#E7F6ED;color:#21834B;">
                <i class="bi bi-person-check-fill"></i>
            </div>

            <div>
                <small>Active Accounts</small>
                <h4>{{ $activeUsers }}</h4>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="user-stat-card">
            <div class="user-stat-icon"
                 style="background:#FCEBEC;color:#C33C45;">
                <i class="bi bi-person-x-fill"></i>
            </div>

            <div>
                <small>Inactive Accounts</small>
                <h4>{{ $inactiveUsers }}</h4>
            </div>
        </div>
    </div>

</div>


{{-- USER MANAGEMENT TABLE --}}
<div class="users-panel">

    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4">

        <div>
            <h5 class="users-panel-title mb-1">Registered Users</h5>
            <small class="text-muted" style="font-size:11px;">
                View and manage student and staff accounts.
            </small>
        </div>

        <span class="text-muted" style="font-size:11px;">
            {{ $users->total() }} records found
        </span>

    </div>


    {{-- SEARCH AND FILTER --}}
    <form action="{{ route('admin.users.index') }}"
          method="GET"
          class="row g-3 align-items-end mb-4">

        <div class="col-lg-5 col-md-12">
            <label class="filter-label">Search User</label>

            <input type="text"
                   name="search"
                   class="filter-control"
                   placeholder="Search name or email..."
                   value="{{ request('search') }}">
        </div>

        <div class="col-lg-2 col-md-4">
            <label class="filter-label">User Role</label>

            <select name="role" class="filter-control">
                <option value="">All Roles</option>

                <option value="student"
                    {{ request('role') === 'student' ? 'selected' : '' }}>
                    Student
                </option>

                <option value="staff"
                    {{ request('role') === 'staff' ? 'selected' : '' }}>
                    Staff
                </option>
            </select>
        </div>

        <div class="col-lg-2 col-md-4">
            <label class="filter-label">Account Status</label>

            <select name="status" class="filter-control">
                <option value="">All Status</option>

                <option value="active"
                    {{ request('status') === 'active' ? 'selected' : '' }}>
                    Active
                </option>

                <option value="inactive"
                    {{ request('status') === 'inactive' ? 'selected' : '' }}>
                    Inactive
                </option>
            </select>
        </div>

        <div class="col-lg-3 col-md-4 d-flex gap-2">
            <button type="submit" class="btn-navy flex-grow-1">
                <i class="bi bi-search me-1"></i>
                Search
            </button>

            <a href="{{ route('admin.users.index') }}"
               class="btn-reset">
                Reset
            </a>
        </div>

    </form>


    {{-- USERS TABLE --}}
    <div class="table-responsive">

        <table class="table users-table align-middle">

            <thead>
                <tr>
                    <th>User</th>
                    <th>Email</th>
                    <th>Role</th>
                    <th>Status</th>
                    <th>Registered</th>
                    <th class="text-center">Actions</th>
                </tr>
            </thead>

            <tbody>

                @forelse($users as $user)

                    <tr>

                        {{-- USER INFORMATION --}}
                        <td>
                            <div class="d-flex align-items-center gap-2">

                                <div class="user-avatar-small">
                                    {{ strtoupper(substr($user->name, 0, 1)) }}
                                </div>

                                <div>
                                    <div class="user-name">
                                        {{ $user->name }}
                                    </div>

                                    <small class="text-muted">
                                        ID: {{ $user->id }}
                                    </small>
                                </div>

                            </div>
                        </td>


                        {{-- EMAIL --}}
                        <td>
                            {{ $user->email }}
                        </td>


                        {{-- ROLE --}}
                        <td>
                            <span class="role-badge">
                                {{ $user->role }}
                            </span>
                        </td>


                        {{-- STATUS --}}
                        <td>
                            @if($user->is_active)
                                <span class="status-badge status-active">
                                    <i class="bi bi-check-circle-fill me-1"></i>
                                    Active
                                </span>
                            @else
                                <span class="status-badge status-inactive">
                                    <i class="bi bi-x-circle-fill me-1"></i>
                                    Inactive
                                </span>
                            @endif
                        </td>


                        {{-- REGISTRATION DATE --}}
                        <td>
                            {{ $user->created_at
                                ? $user->created_at->format('d M Y')
                                : '-' }}
                        </td>


                        {{-- ACTIONS --}}
                        <td>
                            <div class="d-flex justify-content-center gap-2">

                                {{-- View User --}}
                                <a href="{{ route('admin.users.show', $user->id) }}"
                                   class="action-btn"
                                   title="View User">
                                    <i class="bi bi-eye"></i>
                                </a>

                                {{-- Activate / Deactivate --}}
                                <form action="{{ route('admin.users.toggle-status', $user->id) }}"
                                      method="POST"
                                      onsubmit="return confirm('Are you sure you want to {{ $user->is_active ? 'deactivate' : 'activate' }} this account?');">

                                    @csrf
                                    @method('PATCH')

                                    <button type="submit"
                                            class="action-btn"
                                            title="{{ $user->is_active ? 'Deactivate Account' : 'Activate Account' }}">

                                        <i class="bi {{ $user->is_active ? 'bi-person-x' : 'bi-person-check' }}"></i>

                                    </button>

                                </form>

                            </div>
                        </td>

                    </tr>

                @empty

                    <tr>
                        <td colspan="6" class="text-center py-5">

                            <i class="bi bi-people"
                               style="font-size:35px;color:#AAB5C3;"></i>

                            <h6 class="mt-3 mb-1"
                                style="color:#526174;">
                                No Users Found
                            </h6>

                            <p class="text-muted mb-0"
                               style="font-size:12px;">
                                No student or staff accounts match your search.
                            </p>

                        </td>
                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>


    {{-- PAGINATION --}}
    @if($users->hasPages())
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mt-4">

            <small class="text-muted" style="font-size:11px;">
                Showing {{ $users->firstItem() }} to
                {{ $users->lastItem() }} of
                {{ $users->total() }} users
            </small>

            {{ $users->links() }}

        </div>
    @endif

</div>

@endsection
