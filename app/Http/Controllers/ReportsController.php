<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReportsController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Display Reports Dashboard
    |--------------------------------------------------------------------------
    */

    public function index(Request $request)
    {
        $validated = $request->validate([
            'start_date' => ['nullable', 'date'],
            'end_date' => [
                'nullable',
                'date',
                'after_or_equal:start_date',
            ],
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
            ->leftJoin('users', 'parking_sessions.user_id', '=', 'users.id')
            ->leftJoin('parking_lots', 'parking_sessions.parking_lot_id', '=', 'parking_lots.id')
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
            ->leftJoin('compounds', 'payments.compound_id', '=', 'compounds.id')
            ->leftJoin('parking_sessions', 'compounds.parking_session_id', '=', 'parking_sessions.id')
            ->leftJoin('users', 'parking_sessions.user_id', '=', 'users.id')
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
            ->leftJoin('parking_sessions', 'compounds.parking_session_id', '=', 'parking_sessions.id')
            ->leftJoin('users', 'parking_sessions.user_id', '=', 'users.id')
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
            'compoundRecords'
        ));
    }
}
