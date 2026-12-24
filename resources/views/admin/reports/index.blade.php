
@extends('layouts.app')

@section('title', 'Reports | Smart Campus Parking')

@section('content')

<style>
    .reports-page {
        max-width: 1400px;
        margin: auto;
    }

    .reports-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 15px;
        margin-bottom: 25px;
    }

    .reports-header h2 {
        color: #142B4A;
        font-weight: 700;
        margin-bottom: 5px;
    }

    .reports-header p {
        color: #718096;
        margin: 0;
    }

    .report-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        background: #142B4A;
        color: white;
        border: none;
        padding: 10px 18px;
        border-radius: 8px;
        font-weight: 600;
        text-decoration: none;
        transition: .2s ease;
    }

    .report-btn:hover {
        background: #1e426b;
        color: white;
    }

    .filter-card,
    .report-card,
    .chart-card {
        background: white;
        border: 1px solid #e8edf3;
        border-radius: 13px;
        padding: 22px;
        margin-bottom: 22px;
        box-shadow: 0 3px 12px rgba(20,43,74,.04);
    }

    .filter-card h5,
    .report-card h5,
    .chart-card h5 {
        color: #142B4A;
        font-weight: 700;
        margin-bottom: 18px;
    }

    .filter-card label {
        color: #526477;
        font-size: 13px;
        font-weight: 600;
        margin-bottom: 7px;
    }

    .filter-card .form-control {
        border-radius: 8px;
        min-height: 42px;
    }

    .summary-card {
        background: white;
        border: 1px solid #e8edf3;
        border-radius: 13px;
        padding: 21px;
        height: 100%;
        box-shadow: 0 3px 12px rgba(20,43,74,.04);
    }

    .summary-icon {
        width: 44px;
        height: 44px;
        border-radius: 11px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 21px;
        margin-bottom: 15px;
    }

    .icon-blue {
        background: #eaf0f7;
        color: #1e426b;
    }

    .icon-green {
        background: #e4f7ec;
        color: #16834a;
    }

    .icon-orange {
        background: #fff1df;
        color: #c47b18;
    }

    .summary-label {
        color: #718096;
        font-size: 13px;
        margin-bottom: 7px;
    }

    .summary-value {
        color: #142B4A;
        font-size: 27px;
        font-weight: 750;
        margin-bottom: 5px;
    }

    .summary-note {
        color: #8795a5;
        font-size: 12px;
    }

    .chart-card {
        height: 100%;
    }

    .chart-description {
        color: #8795a5;
        font-size: 12px;
        margin-top: -10px;
        margin-bottom: 18px;
    }

    .chart-container {
        position: relative;
        width: 100%;
        height: 290px;
    }

    .chart-container.chart-doughnut {
        height: 270px;
        max-width: 360px;
        margin: auto;
    }

    .report-card .table {
        margin-bottom: 0;
        vertical-align: middle;
    }

    .report-card .table th {
        background: #f5f7fa;
        color: #526477;
        font-size: 12px;
        text-transform: uppercase;
        white-space: nowrap;
        padding: 13px;
    }

    .report-card .table td {
        color: #40536a;
        font-size: 13px;
        padding: 13px;
    }

    .report-badge {
        padding: 5px 10px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 700;
        display: inline-block;
    }

    .badge-active,
    .badge-paid {
        background: #e4f7ec;
        color: #16834a;
    }

    .badge-expired {
        background: #fff1df;
        color: #b7791f;
    }

    .badge-completed {
        background: #eaf0f7;
        color: #1e426b;
    }

    .badge-other {
        background: #f0f1f3;
        color: #626d78;
    }

    .empty-report {
        text-align: center;
        color: #8795a5;
        padding: 28px !important;
    }

    .report-section-title {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 10px;
        flex-wrap: wrap;
        margin-bottom: 18px;
    }

    .report-section-title h5 {
        margin-bottom: 0;
    }

    @media (max-width: 768px) {
        .reports-header {
            align-items: flex-start;
        }

        .reports-header-actions {
            width: 100%;
        }

        .reports-header-actions .report-btn {
            flex: 1;
        }

        .filter-card,
        .report-card,
        .chart-card {
            padding: 16px;
        }

        .summary-value {
            font-size: 23px;
        }

        .chart-container {
            height: 250px;
        }
    }

    @media print {
        .sidebar,
        .topbar,
        .reports-header-actions,
        .filter-card,
        .no-print {
            display: none !important;
        }

        .main-content,
        main {
            margin: 0 !important;
            padding: 0 !important;
            width: 100% !important;
        }

        body {
            background: white !important;
        }

        .summary-card,
        .report-card,
        .chart-card {
            box-shadow: none;
            break-inside: avoid;
        }

        .reports-page {
            max-width: 100%;
        }

        .chart-container {
            height: 230px;
        }
    }
</style>


<div class="reports-page">

    {{-- HEADER --}}
    <div class="reports-header">

        <div>
            <h2>Reports & Analytics</h2>

            <p>
                Monitor parking activities, payments and compound records.
            </p>
        </div>

        <div class="reports-header-actions d-flex gap-2 flex-wrap no-print">

            <a href="{{ route('admin.reports.export-pdf', request()->only('start_date', 'end_date')) }}"
               class="report-btn">

                <i class="bi bi-file-earmark-pdf me-2"></i>
                Export PDF

            </a>

            <button type="button"
                    class="report-btn"
                    onclick="window.print()">

                <i class="bi bi-printer me-2"></i>
                Print Report

            </button>

        </div>

    </div>


    {{-- DATE FILTER --}}
    <div class="filter-card no-print">

        <h5>
            <i class="bi bi-calendar-range me-2"></i>
            Filter Reports
        </h5>

        <form method="GET" action="{{ route('admin.reports.index') }}">

            <div class="row g-3 align-items-end">

                <div class="col-md-4">

                    <label for="start_date">Start Date</label>

                    <input type="date"
                           name="start_date"
                           id="start_date"
                           class="form-control"
                           value="{{ $startDate }}">

                </div>

                <div class="col-md-4">

                    <label for="end_date">End Date</label>

                    <input type="date"
                           name="end_date"
                           id="end_date"
                           class="form-control"
                           value="{{ $endDate }}">

                </div>

                <div class="col-md-4 d-flex gap-2">

                    <button type="submit"
                            class="report-btn flex-fill">

                        <i class="bi bi-funnel me-1"></i>
                        Apply Filter

                    </button>

                    <a href="{{ route('admin.reports.index') }}"
                       class="btn btn-outline-secondary">

                        Reset

                    </a>

                </div>

            </div>

            @if($errors->any())

                <div class="alert alert-danger mt-3 mb-0">
                    {{ $errors->first() }}
                </div>

            @endif

        </form>

    </div>


    {{-- SUMMARY CARDS --}}
    <div class="row g-3 mb-4">

        <div class="col-md-4">

            <div class="summary-card">

                <div class="summary-icon icon-blue">
                    <i class="bi bi-car-front-fill"></i>
                </div>

                <div class="summary-label">
                    Total Parking Sessions
                </div>

                <div class="summary-value">
                    {{ number_format($totalSessions) }}
                </div>

                <div class="summary-note">
                    Active: {{ $activeSessions }}
                    |
                    Completed: {{ $completedSessions }}
                    |
                    Expired: {{ $expiredSessions }}
                </div>

            </div>

        </div>

        <div class="col-md-4">

            <div class="summary-card">

                <div class="summary-icon icon-green">
                    <i class="bi bi-wallet2"></i>
                </div>

                <div class="summary-label">
                    Total Payment Revenue
                </div>

                <div class="summary-value">
                    RM {{ number_format((float) $totalRevenue, 2) }}
                </div>

                <div class="summary-note">
                    {{ $totalPayments }} successful payments
                </div>

            </div>

        </div>

        <div class="col-md-4">

            <div class="summary-card">

                <div class="summary-icon icon-orange">
                    <i class="bi bi-receipt"></i>
                </div>

                <div class="summary-label">
                    Total Compounds Issued
                </div>

                <div class="summary-value">
                    {{ number_format($totalCompounds) }}
                </div>

                <div class="summary-note">
                    Total compound value: RM
                    {{ number_format((float) $totalCompoundAmount, 2) }}
                </div>

            </div>

        </div>

    </div>


    {{-- DATA VISUALIZATION --}}
    <div class="mb-3">

        <h4 class="fw-bold mb-1" style="color:#142B4A;">
            <i class="bi bi-bar-chart-line me-2"></i>
            Data Visualization
        </h4>

        <p class="text-muted small">
            Visual overview of parking activities and financial performance.
        </p>

    </div>


    {{-- PARKING STATUS DOUGHNUT + REVENUE BAR CHART --}}
    <div class="row g-3 mb-3">

        <div class="col-lg-5">

            <div class="chart-card">

                <h5>
                    <i class="bi bi-pie-chart me-2"></i>
                    Parking Session Status
                </h5>

                <p class="chart-description">
                    Distribution of active, completed and expired sessions.
                </p>

                <div class="chart-container chart-doughnut">
                    <canvas id="sessionStatusChart"></canvas>
                </div>

            </div>

        </div>


        <div class="col-lg-7">

            <div class="chart-card">

                <h5>
                    <i class="bi bi-bar-chart me-2"></i>
                    Monthly Payment Revenue
                </h5>

                <p class="chart-description">
                    Successful payment revenue grouped by month.
                </p>

                <div class="chart-container">
                    <canvas id="revenueChart"></canvas>
                </div>

            </div>

        </div>

    </div>


    {{-- PARKING ACTIVITY LINE CHART --}}
    <div class="row mb-4">

        <div class="col-12">

            <div class="chart-card">

                <h5>
                    <i class="bi bi-graph-up me-2"></i>
                    Monthly Parking Activity Trend
                </h5>

                <p class="chart-description">
                    Number of parking sessions recorded each month.
                </p>

                <div class="chart-container">
                    <canvas id="activityChart"></canvas>
                </div>

            </div>

        </div>

    </div>


    {{-- PARKING SESSION REPORT --}}
    <div class="report-card">

        <div class="report-section-title">

            <h5>
                <i class="bi bi-car-front me-2"></i>
                Parking Session Report
            </h5>

            <span class="text-muted small">
                Latest 10 records
            </span>

        </div>

        <div class="table-responsive">

            <table class="table table-hover">

                <thead>
                    <tr>
                        <th>Session ID</th>
                        <th>User</th>
                        <th>Parking Lot</th>
                        <th>Check In</th>
                        <th>Check Out</th>
                        <th>Status</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($parkingRecords as $record)

                        @php
                            $sessionStatus = strtoupper($record->status ?? '');

                            $sessionBadge = match($sessionStatus) {
                                'ACTIVE' => 'badge-active',
                                'COMPLETED' => 'badge-completed',
                                'EXPIRED' => 'badge-expired',
                                default => 'badge-other',
                            };
                        @endphp

                        <tr>

                            <td>#{{ $record->id }}</td>

                            <td>
                                {{ $record->user_name ?? 'Guest' }}
                            </td>

                            <td>
                                {{ $record->lot_number ?? 'N/A' }}
                            </td>

                            <td>
                                {{ $record->check_in_at
                                    ? \Carbon\Carbon::parse($record->check_in_at)->format('d M Y, h:i A')
                                    : 'N/A' }}
                            </td>

                            <td>
                                {{ $record->check_out_at
                                    ? \Carbon\Carbon::parse($record->check_out_at)->format('d M Y, h:i A')
                                    : '-' }}
                            </td>

                            <td>
                                <span class="report-badge {{ $sessionBadge }}">
                                    {{ $sessionStatus ?: 'UNKNOWN' }}
                                </span>
                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="6" class="empty-report">
                                No parking session records found.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>


    {{-- PAYMENT REPORT --}}
    <div class="report-card">

        <div class="report-section-title">

            <h5>
                <i class="bi bi-wallet2 me-2"></i>
                Payment Report
            </h5>

            <span class="text-muted small">
                Latest 10 records
            </span>

        </div>

        <div class="table-responsive">

            <table class="table table-hover">

                <thead>
                    <tr>
                        <th>Payment ID</th>
                        <th>User</th>
                        <th>Transaction Reference</th>
                        <th>Method</th>
                        <th>Amount</th>
                        <th>Payment Date</th>
                        <th>Status</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($paymentRecords as $record)

                        @php
                            $paymentStatus = strtoupper($record->status ?? '');
                        @endphp

                        <tr>

                            <td>#{{ $record->id }}</td>

                            <td>
                                {{ $record->user_name ?? 'N/A' }}
                            </td>

                            <td>
                                {{ $record->transaction_reference ?? 'N/A' }}
                            </td>

                            <td>
                                {{ str_replace('_', ' ', $record->payment_method ?? 'N/A') }}
                            </td>

                            <td>
                                RM {{ number_format((float) $record->amount, 2) }}
                            </td>

                            <td>
                                {{ $record->paid_at
                                    ? \Carbon\Carbon::parse($record->paid_at)->format('d M Y, h:i A')
                                    : '-' }}
                            </td>

                            <td>
                                <span class="report-badge {{ $paymentStatus === 'SUCCESS' ? 'badge-paid' : 'badge-other' }}">
                                    {{ $paymentStatus ?: 'UNKNOWN' }}
                                </span>
                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="7" class="empty-report">
                                No payment records found.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>


    {{-- COMPOUND REPORT --}}
    <div class="report-card">

        <div class="report-section-title">

            <h5>
                <i class="bi bi-receipt me-2"></i>
                Compound Report
            </h5>

            <span class="text-muted small">
                Latest 10 records
            </span>

        </div>

        <div class="table-responsive">

            <table class="table table-hover">

                <thead>
                    <tr>
                        <th>Compound ID</th>
                        <th>User</th>
                        <th>Reason</th>
                        <th>Amount</th>
                        <th>Issued Date</th>
                        <th>Status</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($compoundRecords as $record)

                        @php
                            $compoundStatus = strtoupper($record->status ?? '');
                        @endphp

                        <tr>

                            <td>#{{ $record->id }}</td>

                            <td>
                                {{ $record->user_name ?? 'N/A' }}
                            </td>

                            <td>
                                {{ $record->reason ?? 'N/A' }}
                            </td>

                            <td>
                                RM {{ number_format((float) $record->total_amount, 2) }}
                            </td>

                            <td>
                                {{ $record->issued_at
                                    ? \Carbon\Carbon::parse($record->issued_at)->format('d M Y, h:i A')
                                    : '-' }}
                            </td>

                            <td>
                                <span class="report-badge {{ $compoundStatus === 'PAID' ? 'badge-paid' : 'badge-other' }}">
                                    {{ $compoundStatus ?: 'UNKNOWN' }}
                                </span>
                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="6" class="empty-report">
                                No compound records found.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>


    {{-- REPORT FOOTER --}}
    <div class="text-end text-muted small mb-3">
        Report generated on {{ now()->format('d M Y, h:i A') }}
    </div>

</div>


{{-- CHART.JS --}}
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
document.addEventListener('DOMContentLoaded', function () {

    const navy = '#142B4A';
    const blue = '#3B82F6';
    const green = '#22A06B';
    const orange = '#F59E0B';
    const gridColor = '#E8EDF3';

    const sessionLabels = @json($sessionChartLabels);
    const sessionData = @json($sessionChartData);

    const revenueLabels = @json($revenueChartLabels);
    const revenueData = @json($revenueChartData);

    const activityLabels = @json($activityChartLabels);
    const activityData = @json($activityChartData);


    // 1. PARKING SESSION STATUS - DOUGHNUT CHART

    const sessionCanvas = document.getElementById('sessionStatusChart');

    if (sessionCanvas) {
        new Chart(sessionCanvas, {
            type: 'doughnut',

            data: {
                labels: sessionLabels,

                datasets: [{
                    data: sessionData,
                    backgroundColor: [
                        green,
                        blue,
                        orange
                    ],
                    borderColor: '#FFFFFF',
                    borderWidth: 4,
                    hoverOffset: 8
                }]
            },

            options: {
                responsive: true,
                maintainAspectRatio: false,
                cutout: '68%',

                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: {
                            usePointStyle: true,
                            padding: 20,
                            font: {
                                size: 12
                            }
                        }
                    },

                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                return context.label + ': ' +
                                    context.parsed.toLocaleString();
                            }
                        }
                    }
                }
            }
        });
    }


    // 2. MONTHLY PAYMENT REVENUE - BAR CHART

    const revenueCanvas = document.getElementById('revenueChart');

    if (revenueCanvas) {
        new Chart(revenueCanvas, {
            type: 'bar',

            data: {
                labels: revenueLabels,

                datasets: [{
                    label: 'Revenue (RM)',
                    data: revenueData,
                    backgroundColor: blue,
                    borderRadius: 7,
                    maxBarThickness: 48
                }]
            },

            options: {
                responsive: true,
                maintainAspectRatio: false,

                plugins: {
                    legend: {
                        display: false
                    },

                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                return 'RM ' +
                                    Number(context.parsed.y).toLocaleString(
                                        'en-MY',
                                        {
                                            minimumFractionDigits: 2,
                                            maximumFractionDigits: 2
                                        }
                                    );
                            }
                        }
                    }
                },

                scales: {
                    x: {
                        grid: {
                            display: false
                        }
                    },

                    y: {
                        beginAtZero: true,

                        grid: {
                            color: gridColor
                        },

                        ticks: {
                            callback: function(value) {
                                return 'RM ' + value;
                            }
                        }
                    }
                }
            }
        });
    }


    // 3. MONTHLY PARKING ACTIVITY - LINE CHART

    const activityCanvas = document.getElementById('activityChart');

    if (activityCanvas) {
        new Chart(activityCanvas, {
            type: 'line',

            data: {
                labels: activityLabels,

                datasets: [{
                    label: 'Parking Sessions',
                    data: activityData,
                    borderColor: navy,
                    backgroundColor: 'rgba(30, 66, 107, 0.12)',
                    fill: true,
                    tension: 0.35,
                    borderWidth: 3,
                    pointRadius: 5,
                    pointHoverRadius: 7,
                    pointBackgroundColor: navy
                }]
            },

            options: {
                responsive: true,
                maintainAspectRatio: false,

                plugins: {
                    legend: {
                        display: true,
                        position: 'bottom'
                    }
                },

                scales: {
                    x: {
                        grid: {
                            display: false
                        }
                    },

                    y: {
                        beginAtZero: true,

                        ticks: {
                            precision: 0
                        },

                        grid: {
                            color: gridColor
                        }
                    }
                }
            }
        });
    }

});
</script>

@endsection
