<?php

namespace App\Http\Controllers;

use App\Models\Compound;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Str;

class PaymentController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Administrator: View All Payments
    |--------------------------------------------------------------------------
    */

    public function adminIndex()
    {
        $payments = Payment::with([
            'compound.parkingSession.user',
            'compound.parkingSession.parkingLot.zone',
        ])
            ->latest()
            ->paginate(15);

        return view('admin.payments.index', compact('payments'));
    }


    /*
    |--------------------------------------------------------------------------
    | Student / Staff: View My Payments
    |--------------------------------------------------------------------------
    */

    public function userIndex()
    {
        $compounds = Compound::with([
            'parkingSession.parkingLot.zone',
            'payments' => function ($query) {
                $query->latest();
            },
        ])
            ->whereHas('parkingSession', function ($query) {
                $query->where('user_id', Auth::id());
            })
            ->whereNotIn('status', ['CANCELLED'])
            ->latest()
            ->paginate(10);

        return view('user.payments.index', compact('compounds'));
    }


    /*
    |--------------------------------------------------------------------------
    | Student / Staff: Make Payment
    |--------------------------------------------------------------------------
    */

    public function pay(Request $request, int $compoundId)
    {
        $validated = $request->validate([
            'payment_method' => [
                'required',
                'in:ONLINE_BANKING,E_WALLET',
            ],
        ]);

        DB::transaction(function () use (
            $compoundId,
            $validated
        ) {
            // Lock compound record during payment.
            $compound = Compound::whereKey($compoundId)
                ->lockForUpdate()
                ->firstOrFail();

            // Ensure the compound belongs to the logged-in user.
            $belongsToUser = $compound->parkingSession()
                ->where('user_id', Auth::id())
                ->exists();

            abort_unless($belongsToUser, 403);

            // Prevent payment for invalid compound statuses.
            if (
                !in_array(
                    $compound->status,
                    ['PENDING', 'ISSUED'],
                    true
                )
            ) {
                throw ValidationException::withMessages([
                    'payment_method' =>
                        'This compound is not available for payment.',
                ]);
            }

            // Prevent duplicate successful payments.
            $alreadyPaid = Payment::where('compound_id', $compound->id)
                ->where('status', 'SUCCESSFUL')
                ->exists();

            if ($alreadyPaid) {
                throw ValidationException::withMessages([
                    'payment_method' =>
                        'This compound has already been paid.',
                ]);
            }

            /*
             * DEMONSTRATION PAYMENT
             *
             * This simulates a successful payment.
             * It does not transfer real money.
             */

            Payment::create([
                'compound_id' => $compound->id,
                'amount' => $compound->total_amount,
                'payment_method' => $validated['payment_method'],
                'transaction_reference' =>
                    'SCP-' . now()->format('YmdHis') . '-'
                    . Str::upper(Str::random(6)),
                'status' => 'SUCCESSFUL',
                'paid_at' => now(),
            ]);

            // Update compound status.
            $compound->update([
                'status' => 'PAID',
            ]);
        });

        return redirect()
            ->route('user.payments.index')
            ->with(
                'success',
                'Payment successful! Your compound has been marked as PAID.'
            );
    }
}
