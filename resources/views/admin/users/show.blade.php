@extends('layouts.app')

@section('title', 'User Details | Smart Campus Parking')

@section('content')

@php
    $isActive = (bool) $user->is_active;
    $roleLabel = ucfirst($user->role);
@endphp

<style>
    .user-details-page {
        max-width: 1100px;
        margin: 0 auto;
    }

    .page-heading {
        margin-bottom: 25px;
    }

    .page-heading h2 {
        color: #142B4A;
        font-weight: 700;
        margin-bottom: 6px;
    }

    .page-heading p {
        color: #718096;
        margin: 0;
    }

    .details-card {
        background: #fff;
        border-radius: 15px;
        padding: 28px;
        border: 1px solid #e8edf3;
        box-shadow: 0 4px 15px rgba(20, 43, 74, 0.05);
        margin-bottom: 22px;
    }

    .user-heading {
        display: flex;
        align-items: center;
        gap: 18px;
        padding-bottom: 24px;
        border-bottom: 1px solid #edf0f4;
        margin-bottom: 25px;
    }

    .user-avatar {
        width: 65px;
        height: 65px;
        border-radius: 50%;
        background: #eaf0f7;
        color: #1e426b;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 27px;
    }

    .user-heading h4 {
        color: #142B4A;
        font-weight: 700;
        margin-bottom: 5px;
    }

    .user-heading p {
        color: #718096;
        margin: 0;
    }

    .section-title {
        color: #142B4A;
        font-size: 17px;
        font-weight: 700;
        margin-bottom: 20px;
    }

    .detail-item {
        padding: 14px 0;
        border-bottom: 1px solid #f0f2f5;
    }

    .detail-item:last-child {
        border-bottom: none;
    }

    .detail-label {
        display: block;
        color: #718096;
        font-size: 13px;
        margin-bottom: 6px;
    }

    .detail-value {
        color: #243b53;
        font-size: 15px;
        font-weight: 600;
        overflow-wrap: anywhere;
    }

    .status-badge {
        display: inline-block;
        padding: 6px 13px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 700;
    }

    .status-active {
        background: #e4f7ec;
        color: #16834a;
    }

    .status-inactive {
        background: #fdeaea;
        color: #c0392b;
    }

    .role-badge {
        display: inline-block;
        padding: 6px 13px;
        border-radius: 20px;
        background: #eaf0f7;
        color: #1e426b;
        font-size: 12px;
        font-weight: 700;
    }

    .btn-back {
        background: #142B4A;
        color: #fff;
        border: none;
        padding: 10px 18px;
        border-radius: 8px;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        font-weight: 600;
    }

    .btn-back:hover {
        background: #1e426b;
        color: #fff;
    }

    @media (max-width: 576px) {
        .details-card {
            padding: 20px;
        }

        .user-heading {
            align-items: flex-start;
        }
    }
</style>

<div class="user-details-page">

    {{-- PAGE HEADING --}}
    <div class="page-heading">
        <h2>User Details</h2>
        <p>View student or staff account information.</p>
    </div>

    {{-- USER PROFILE HEADER --}}
    <div class="details-card">

        <div class="user-heading">
            <div class="user-avatar">
                <i class="bi bi-person-fill"></i>
            </div>

            <div>
                <h4>{{ $user->name }}</h4>
                <p>{{ $user->email }}</p>
            </div>
        </div>

        {{-- PERSONAL INFORMATION --}}
        <h5 class="section-title">
            <i class="bi bi-person-lines-fill me-2"></i>
            Personal Information
        </h5>

        <div class="row">

            <div class="col-md-6">
                <div class="detail-item">
                    <span class="detail-label">User ID</span>
                    <div class="detail-value">#{{ $user->id }}</div>
                </div>
            </div>

            <div class="col-md-6">
                <div class="detail-item">
                    <span class="detail-label">Full Name</span>
                    <div class="detail-value">{{ $user->name }}</div>
                </div>
            </div>

            <div class="col-md-6">
                <div class="detail-item">
                    <span class="detail-label">Email Address</span>
                    <div class="detail-value">{{ $user->email }}</div>
                </div>
            </div>

            <div class="col-md-6">
                <div class="detail-item">
                    <span class="detail-label">Phone Number</span>
                    <div class="detail-value">
                        {{ $user->phone ?: 'Not provided' }}
                    </div>
                </div>
            </div>

            <div class="col-md-6">
                <div class="detail-item">
                    <span class="detail-label">IC Last 4 Digits</span>
                    <div class="detail-value">
                        {{ $user->ic_last4 ? 'XXXXXX-XX-' . $user->ic_last4 : 'Not provided' }}
                    </div>
                </div>
            </div>

        </div>

        {{-- ACCOUNT INFORMATION --}}
        <h5 class="section-title mt-4">
            <i class="bi bi-shield-check me-2"></i>
            Account Information
        </h5>

        <div class="row">

            <div class="col-md-6">
                <div class="detail-item">
                    <span class="detail-label">Account Role</span>
                    <div class="detail-value">
                        <span class="role-badge">
                            {{ $roleLabel }}
                        </span>
                    </div>
                </div>
            </div>

            <div class="col-md-6">
                <div class="detail-item">
                    <span class="detail-label">Account Status</span>
                    <div class="detail-value">
                        <span class="status-badge {{ $isActive ? 'status-active' : 'status-inactive' }}">
                            {{ $isActive ? 'Active' : 'Inactive' }}
                        </span>
                    </div>
                </div>
            </div>

            <div class="col-md-6">
                <div class="detail-item">
                    <span class="detail-label">Email Verification</span>
                    <div class="detail-value">
                        {{ $user->email_verified_at ? 'Verified' : 'Not Verified' }}
                    </div>
                </div>
            </div>

            <div class="col-md-6">
                <div class="detail-item">
                    <span class="detail-label">Registration Date</span>
                    <div class="detail-value">
                        {{ $user->created_at ? $user->created_at->format('d M Y, h:i A') : 'Not available' }}
                    </div>
                </div>
            </div>

        </div>

    </div>

    {{-- BACK BUTTON --}}
    <a href="{{ route('admin.users.index') }}" class="btn-back">
        <i class="bi bi-arrow-left"></i>
        Back to User Management
    </a>

</div>

@endsection