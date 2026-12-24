<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;

class ReportsController extends Controller
{
    /**
     * Display Reports and Analytics page.
     */
    public function index(Request $request)
    {
        $validated = $request->validate([
            'start_date' => ['nullable', 'date'],
            'end_date' => ['nullable', 'date', 'after_or_equal:start_date'],
        ]);

        $startDate = $validated['start_date'] ?? null;
        $endDate = $validated['end_date'] ?? null;

        /*
        |--------------------------------------------------------------------------
        | Parking Session Reports
        |--------------------------------------------------------------------------
        */

        $sessionsQuery = DB::table('parking_sessions');

        if ($startDate) {
            $sessionsQuery->whereDate('check_in_at', '>=', $startDate);
        }

        if ($endDate) {
            $sessionsQuery->whereDate('check_in_at', '<=', $endDate);
        }

        $totalSessions = (clone $sessionsQuery)->count();

        $activeSessions = (clone $sessionsQuery)
            ->where('status', 'ACTIVE')
            ->count();

        $completedSessions = (clone $sessionsQuery)
            ->where('status', 'COMPLETED')
            ->count();

        $expiredSessions = (clone $sessionsQuery)
            ->where('status', 'EXPIRED')
            ->count();

        $parkingRecords = (clone $sessionsQuery)
            ->leftJoin(
                'users',
                'parking_sessions.user_id',
                '=',
                'users.id'
            )
            ->leftJoin(
                'parking_lots',
                'parking_sessions.parking_lot_id',
                '=',
                'parking_lots.id'
            )
            ->select(
                'parking_sessions.id',
                'parking_sessions.check_in_at',
                'parking_sessions.expires_at',
                'parking_sessions.check_out_at',
                'parking_sessions.status',
                'users.name as user_name',
                'parking_lots.lot_number'
            )
            ->latest('parking_sessions.check_in_at')
            ->limit(10)
            ->get();


        /*
        |--------------------------------------------------------------------------
        | Payment Reports
        |--------------------------------------------------------------------------
        */

        $paymentsQuery = DB::table('payments');

        if ($startDate) {
            $paymentsQuery->whereDate('paid_at', '>=', $startDate);
        }

        if ($endDate) {
            $paymentsQuery->whereDate('paid_at', '<=', $endDate);
        }

        $totalPayments = (clone $paymentsQuery)
            ->where('status', 'SUCCESS')
            ->count();

        $totalRevenue = (clone $paymentsQuery)
            ->where('status', 'SUCCESS')
            ->sum('amount');

        $paymentRecords = (clone $paymentsQuery)
            ->leftJoin(
                'compounds',
                'payments.compound_id',
                '=',
                'compounds.id'
            )
            ->leftJoin(
                'parking_sessions',
                'compounds.parking_session_id',
                '=',
                'parking_sessions.id'
            )
            ->leftJoin(
                'users',
                'parking_sessions.user_id',
                '=',
                'users.id'
            )
            ->select(
                'payments.id',
                'payments.amount',
                'payments.payment_method',
                'payments.status',
                'payments.paid_at',
                'payments.transaction_reference',
                'users.name as user_name'
            )
            ->latest('payments.created_at')
            ->limit(10)
            ->get();


        /*
        |--------------------------------------------------------------------------
        | Compound Reports
        |--------------------------------------------------------------------------
        */

        $compoundsQuery = DB::table('compounds');

        if ($startDate) {
            $compoundsQuery->whereDate('issued_at', '>=', $startDate);
        }

        if ($endDate) {
            $compoundsQuery->whereDate('issued_at', '<=', $endDate);
        }

        $totalCompounds = (clone $compoundsQuery)->count();

        $totalCompoundAmount = (clone $compoundsQuery)
            ->sum('total_amount');

        $compoundRecords = (clone $compoundsQuery)
            ->leftJoin(
                'parking_sessions',
                'compounds.parking_session_id',
                '=',
                'parking_sessions.id'
            )
            ->leftJoin(
                'users',
                'parking_sessions.user_id',
                '=',
                'users.id'
            )
            ->select(
                'compounds.id',
                'compounds.reason',
                'compounds.total_amount',
                'compounds.status',
                'compounds.issued_at',
                'users.name as user_name'
            )
            ->latest('compounds.issued_at')
            ->limit(10)
            ->get();


        /*
        |--------------------------------------------------------------------------
        | DATA VISUALIZATION 1: PARKING SESSION STATUS
        |--------------------------------------------------------------------------
        */

        $sessionChartLabels = [
            'Active',
            'Completed',
            'Expired',
        ];

        $sessionChartData = [
            $activeSessions,
            $completedSessions,
            $expiredSessions,
        ];


        /*
        |--------------------------------------------------------------------------
        | DATA VISUALIZATION 2: MONTHLY PAYMENT REVENUE
        |--------------------------------------------------------------------------
        */

        $revenueChartQuery = DB::table('payments')
            ->where('status', 'SUCCESS')
            ->whereNotNull('paid_at');

        if ($startDate) {
            $revenueChartQuery->whereDate('paid_at', '>=', $startDate);
        }

        if ($endDate) {
            $revenueChartQuery->whereDate('paid_at', '<=', $endDate);
        }

        $monthlyRevenue = $revenueChartQuery
            ->selectRaw("
                DATE_FORMAT(paid_at, '%Y-%m') as month_key,
                SUM(amount) as total_revenue
            ")
            ->groupByRaw("DATE_FORMAT(paid_at, '%Y-%m')")
            ->orderBy('month_key')
            ->get();

        $revenueChartLabels = $monthlyRevenue
            ->map(function ($record) {
                return Carbon::createFromFormat(
                    'Y-m',
                    $record->month_key
                )->format('M Y');
            })
            ->values();

        $revenueChartData = $monthlyRevenue
            ->pluck('total_revenue')
            ->map(fn ($amount) => (float) $amount)
            ->values();


        /*
        |--------------------------------------------------------------------------
        | DATA VISUALIZATION 3: MONTHLY PARKING ACTIVITY
        |--------------------------------------------------------------------------
        */

        $activityChartQuery = DB::table('parking_sessions')
            ->whereNotNull('check_in_at');

        if ($startDate) {
            $activityChartQuery->whereDate(
                'check_in_at',
                '>=',
                $startDate
            );
        }

        if ($endDate) {
            $activityChartQuery->whereDate(
                'check_in_at',
                '<=',
                $endDate
            );
        }

        $monthlyActivity = $activityChartQuery
            ->selectRaw("
                DATE_FORMAT(check_in_at, '%Y-%m') as month_key,
                COUNT(*) as total_sessions
            ")
            ->groupByRaw("DATE_FORMAT(check_in_at, '%Y-%m')")
            ->orderBy('month_key')
            ->get();

        $activityChartLabels = $monthlyActivity
            ->map(function ($record) {
                return Carbon::createFromFormat(
                    'Y-m',
                    $record->month_key
                )->format('M Y');
            })
            ->values();

        $activityChartData = $monthlyActivity
            ->pluck('total_sessions')
            ->map(fn ($count) => (int) $count)
            ->values();


        /*
        |--------------------------------------------------------------------------
        | RETURN REPORTS DASHBOARD
        |--------------------------------------------------------------------------
        */

        return view('admin.reports.index', compact(
            'startDate',
            'endDate',
            'totalSessions',
            'activeSessions',
            'completedSessions',
            'expiredSessions',
            'parkingRecords',
            'totalPayments',
            'totalRevenue',
            'paymentRecords',
            'totalCompounds',
            'totalCompoundAmount',
            'compoundRecords',
            'sessionChartLabels',
            'sessionChartData',
            'revenueChartLabels',
            'revenueChartData',
            'activityChartLabels',
            'activityChartData'
        ));
    }


    /**
     * Export filtered reports as PDF.
     * Includes all matching records, not only the latest 10.
     */
    public function exportPdf(Request $request)
    {
        $validated = $request->validate([
            'start_date' => ['nullable', 'date'],
            'end_date' => ['nullable', 'date', 'after_or_equal:start_date'],
        ]);

        $startDate = $validated['start_date'] ?? null;
        $endDate = $validated['end_date'] ?? null;


        /*
        |--------------------------------------------------------------------------
        | ALL PARKING SESSION RECORDS
        |--------------------------------------------------------------------------
        */

        $sessionsQuery = DB::table('parking_sessions')
            ->leftJoin(
                'users',
                'parking_sessions.user_id',
                '=',
                'users.id'
            )
            ->leftJoin(
                'parking_lots',
                'parking_sessions.parking_lot_id',
                '=',
                'parking_lots.id'
            )
            ->select(
                'parking_sessions.id',
                'parking_sessions.check_in_at',
                'parking_sessions.check_out_at',
                'parking_sessions.status',
                'users.name as user_name',
                'parking_lots.lot_number'
            );

        if ($startDate) {
            $sessionsQuery->whereDate(
                'parking_sessions.check_in_at',
                '>=',
                $startDate
            );
        }

        if ($endDate) {
            $sessionsQuery->whereDate(
                'parking_sessions.check_in_at',
                '<=',
                $endDate
            );
        }

        $parkingRecords = $sessionsQuery
            ->orderByDesc('parking_sessions.check_in_at')
            ->get();


        /*
        |--------------------------------------------------------------------------
        | ALL PAYMENT RECORDS
        |--------------------------------------------------------------------------
        */

        $paymentsQuery = DB::table('payments')
            ->leftJoin(
                'compounds',
                'payments.compound_id',
                '=',
                'compounds.id'
            )
            ->leftJoin(
                'parking_sessions',
                'compounds.parking_session_id',
                '=',
                'parking_sessions.id'
            )
            ->leftJoin(
                'users',
                'parking_sessions.user_id',
                '=',
                'users.id'
            )
            ->select(
                'payments.id',
                'payments.amount',
                'payments.payment_method',
                'payments.status',
                'payments.paid_at',
                'payments.transaction_reference',
                'users.name as user_name'
            );

        if ($startDate) {
            $paymentsQuery->whereDate(
                'payments.paid_at',
                '>=',
                $startDate
            );
        }

        if ($endDate) {
            $paymentsQuery->whereDate(
                'payments.paid_at',
                '<=',
                $endDate
            );
        }

        $paymentRecords = $paymentsQuery
            ->orderByDesc('payments.created_at')
            ->get();


        /*
        |--------------------------------------------------------------------------
        | ALL COMPOUND RECORDS
        |--------------------------------------------------------------------------
        */

        $compoundsQuery = DB::table('compounds')
            ->leftJoin(
                'parking_sessions',
                'compounds.parking_session_id',
                '=',
                'parking_sessions.id'
            )
            ->leftJoin(
                'users',
                'parking_sessions.user_id',
                '=',
                'users.id'
            )
            ->select(
                'compounds.id',
                'compounds.reason',
                'compounds.total_amount',
                'compounds.status',
                'compounds.issued_at',
                'users.name as user_name'
            );

        if ($startDate) {
            $compoundsQuery->whereDate(
                'compounds.issued_at',
                '>=',
                $startDate
            );
        }

        if ($endDate) {
            $compoundsQuery->whereDate(
                'compounds.issued_at',
                '<=',
                $endDate
            );
        }

        $compoundRecords = $compoundsQuery
            ->orderByDesc('compounds.issued_at')
            ->get();


        /*
        |--------------------------------------------------------------------------
        | CALCULATE PDF SUMMARY
        |--------------------------------------------------------------------------
        */

        $totalSessions = $parkingRecords->count();

        $activeSessions = $parkingRecords
            ->where('status', 'ACTIVE')
            ->count();

        $completedSessions = $parkingRecords
            ->where('status', 'COMPLETED')
            ->count();

        $expiredSessions = $parkingRecords
            ->where('status', 'EXPIRED')
            ->count();

        $successfulPayments = $paymentRecords
            ->where('status', 'SUCCESS');

        $totalPayments = $successfulPayments->count();

        $totalRevenue = $successfulPayments->sum('amount');

        $totalCompounds = $compoundRecords->count();

        $totalCompoundAmount = $compoundRecords->sum('total_amount');


        /*
        |--------------------------------------------------------------------------
        | GENERATE PDF
        |--------------------------------------------------------------------------
        */

        $pdf = Pdf::loadView('admin.reports.pdf', compact(
            'startDate',
            'endDate',
            'parkingRecords',
            'paymentRecords',
            'compoundRecords',
            'totalSessions',
            'activeSessions',
            'completedSessions',
            'expiredSessions',
            'totalPayments',
            'totalRevenue',
            'totalCompounds',
            'totalCompoundAmount'
        ));

        $pdf->setPaper('a4', 'landscape');

        $fileName = 'smart-campus-parking-report-' .
            now()->format('Ymd-His') .
            '.pdf';

        return $pdf->download($fileName);
    }
}
