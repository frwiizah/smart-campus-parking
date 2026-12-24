
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">

    <title>Smart Campus Parking Report</title>

    <style>
        @page {
            size: A4 landscape;
            margin: 30px 32px 40px 32px;
        }

        body {
            font-family: DejaVu Sans, sans-serif;
            color: #334155;
            font-size: 9px;
        }

        .header {
            border-bottom: 3px solid #142B4A;
            padding-bottom: 12px;
            margin-bottom: 18px;
        }

        .header h1 {
            color: #142B4A;
            font-size: 19px;
            margin: 0 0 5px;
        }

        .header p {
            color: #64748b;
            margin: 0;
            font-size: 9px;
        }

        .report-meta {
            text-align: right;
            color: #64748b;
            font-size: 8px;
            line-height: 1.7;
        }

        .summary-table {
            width: 100%;
            margin-bottom: 20px;
            border-collapse: separate;
            border-spacing: 7px 0;
        }

        .summary-table td {
            width: 33.33%;
            padding: 12px;
            background: #f1f5f9;
            border: 1px solid #dbe3ec;
        }

        .summary-label {
            color: #64748b;
            font-size: 8px;
            margin-bottom: 5px;
        }

        .summary-value {
            color: #142B4A;
            font-size: 17px;
            font-weight: bold;
        }

        .summary-note {
            color: #64748b;
            font-size: 8px;
            margin-top: 5px;
        }

        .section-title {
            color: #142B4A;
            font-size: 12px;
            font-weight: bold;
            margin-top: 18px;
            margin-bottom: 8px;
        }

        table.records {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 12px;
        }

        table.records th {
            background: #142B4A;
            color: white;
            font-size: 8px;
            text-align: left;
            padding: 8px 6px;
        }

        table.records td {
            border-bottom: 1px solid #e2e8f0;
            padding: 7px 6px;
            font-size: 8px;
        }

        table.records tr:nth-child(even) td {
            background: #f8fafc;
        }

        .empty {
            text-align: center;
            color: #94a3b8;
            padding: 12px !important;
        }

        .status {
            font-weight: bold;
        }

        .footer {
            position: fixed;
            bottom: -22px;
            left: 0;
            right: 0;
            border-top: 1px solid #cbd5e1;
            padding-top: 6px;
            color: #64748b;
            font-size: 8px;
            text-align: center;
        }

        .muted {
            color: #64748b;
        }
    </style>
</head>

<body>

    {{-- REPORT HEADER --}}
    <div class="header">

        <table width="100%">
            <tr>
                <td>
                    <h1>Smart Campus Parking</h1>

                    <p>
                        Parking Activities, Payments and Compound Reports
                    </p>
                </td>

                <td class="report-meta">

                    <strong>REPORT GENERATED</strong><br>

                    {{ now()->format('d M Y, h:i A') }}

                    <br><br>

                    <strong>REPORTING PERIOD</strong><br>

                    @if($startDate || $endDate)

                        {{ $startDate
                            ? \Carbon\Carbon::parse($startDate)->format('d M Y')
                            : 'Beginning' }}

                        -

                        {{ $endDate
                            ? \Carbon\Carbon::parse($endDate)->format('d M Y')
                            : 'Present' }}

                    @else

                        All Available Records

                    @endif

                </td>
            </tr>
        </table>

    </div>


    {{-- SUMMARY CARDS --}}
    <table class="summary-table">

        <tr>

            <td>
                <div class="summary-label">
                    TOTAL PARKING SESSIONS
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
            </td>


            <td>
                <div class="summary-label">
                    SUCCESSFUL PAYMENT REVENUE
                </div>

                <div class="summary-value">
                    RM {{ number_format((float) $totalRevenue, 2) }}
                </div>

                <div class="summary-note">
                    {{ number_format($totalPayments) }}
                    successful payments
                </div>
            </td>


            <td>
                <div class="summary-label">
                    TOTAL COMPOUNDS ISSUED
                </div>

                <div class="summary-value">
                    {{ number_format($totalCompounds) }}
                </div>

                <div class="summary-note">
                    Total value:
                    RM {{ number_format((float) $totalCompoundAmount, 2) }}
                </div>
            </td>

        </tr>

    </table>


    {{-- PARKING SESSION REPORT --}}
    <div class="section-title">
        1. Parking Session Report
    </div>

    <table class="records">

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

                    <td class="status">
                        {{ $record->status ?? 'UNKNOWN' }}
                    </td>
                </tr>

            @empty

                <tr>
                    <td colspan="6" class="empty">
                        No parking session records found.
                    </td>
                </tr>

            @endforelse

        </tbody>

    </table>


    {{-- PAYMENT REPORT --}}
    <div class="section-title">
        2. Payment Report
    </div>

    <table class="records">

        <thead>
            <tr>
                <th>Payment ID</th>
                <th>User</th>
                <th>Transaction Reference</th>
                <th>Payment Method</th>
                <th>Amount</th>
                <th>Payment Date</th>
                <th>Status</th>
            </tr>
        </thead>

        <tbody>

            @forelse($paymentRecords as $record)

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

                    <td class="status">
                        {{ $record->status ?? 'UNKNOWN' }}
                    </td>
                </tr>

            @empty

                <tr>
                    <td colspan="7" class="empty">
                        No payment records found.
                    </td>
                </tr>

            @endforelse

        </tbody>

    </table>


    {{-- COMPOUND REPORT --}}
    <div class="section-title">
        3. Compound Report
    </div>

    <table class="records">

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

                    <td class="status">
                        {{ $record->status ?? 'UNKNOWN' }}
                    </td>
                </tr>

            @empty

                <tr>
                    <td colspan="6" class="empty">
                        No compound records found.
                    </td>
                </tr>

            @endforelse

        </tbody>

    </table>


    {{-- REPORT FOOTER --}}
    <div class="footer">
        Smart Campus Parking Management System
        |
        Confidential Administrative Report
    </div>

</body>
</html>
