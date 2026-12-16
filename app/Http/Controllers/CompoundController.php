<?php

namespace App\Http\Controllers;

use App\Models\Compound;
use App\Models\CompoundRate;
use App\Models\ParkingSession;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class CompoundController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Display Compounds and Compound Rates
    |--------------------------------------------------------------------------
    */

    public function index()
    {
        $rates = CompoundRate::latest()->get();

        $compounds = Compound::with([
            'parkingSession.user',
            'parkingSession.parkingLot.zone',
            'compoundRate',
        ])
            ->latest()
            ->paginate(10);

        $sessions = ParkingSession::with([
            'user',
            'parkingLot.zone',
        ])
            ->latest('check_in_at')
            ->get();

        return view('admin.compounds.index', compact(
            'rates',
            'compounds',
            'sessions'
        ));
    }


    /*
    |--------------------------------------------------------------------------
    | Create Compound Rate
    |--------------------------------------------------------------------------
    */

    public function storeRate(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'initial_fee' => ['required', 'numeric', 'min:0'],
            'additional_hourly_fee' => ['required', 'numeric', 'min:0'],
            'grace_period_minutes' => ['required', 'integer', 'min:0'],
        ]);

        CompoundRate::create([
            'name' => $validated['name'],
            'initial_fee' => $validated['initial_fee'],
            'additional_hourly_fee' => $validated['additional_hourly_fee'],
            'grace_period_minutes' => $validated['grace_period_minutes'],
            'is_active' => true,
        ]);

        return redirect()
            ->route('admin.compounds.index')
            ->with('success', 'Compound rate has been added successfully.');
    }


    /*
    |--------------------------------------------------------------------------
    | Update Compound Rate
    |--------------------------------------------------------------------------
    */

    public function updateRate(Request $request, $id)
    {
        $rate = CompoundRate::findOrFail($id);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'initial_fee' => ['required', 'numeric', 'min:0'],
            'additional_hourly_fee' => ['required', 'numeric', 'min:0'],
            'grace_period_minutes' => ['required', 'integer', 'min:0'],
        ]);

        $rate->update($validated);

        return redirect()
            ->route('admin.compounds.index')
            ->with('success', 'Compound rate has been updated successfully.');
    }


    /*
    |--------------------------------------------------------------------------
    | Activate / Deactivate Compound Rate
    |--------------------------------------------------------------------------
    */

    public function toggleRate($id)
    {
        $rate = CompoundRate::findOrFail($id);

        $rate->update([
            'is_active' => !$rate->is_active,
        ]);

        return redirect()
            ->route('admin.compounds.index')
            ->with('success', 'Compound rate status has been updated.');
    }


    /*
    |--------------------------------------------------------------------------
    | Issue Compound
    |--------------------------------------------------------------------------
    */

    public function storeCompound(Request $request)
    {
        $validated = $request->validate([
            'parking_session_id' => [
                'required',
                'integer',
                'exists:parking_sessions,id',
            ],
            'compound_rate_id' => [
                'required',
                'integer',
                'exists:compound_rates,id',
            ],
            'reason' => ['required', 'string', 'max:1000'],
        ]);

        $session = ParkingSession::with([
            'parkingLot.zone',
        ])->findOrFail($validated['parking_session_id']);

        $rate = CompoundRate::where('id', $validated['compound_rate_id'])
            ->where('is_active', true)
            ->firstOrFail();

        // Determine the actual parking end time.
        $endTime = $session->check_out_at ?? now();

        // Calculate the end of the permitted grace period.
        $graceEndsAt = $session->expires_at->copy()
            ->addMinutes($rate->grace_period_minutes);

        // Check whether the parking session exceeded its allowed time.
        if (!$endTime->greaterThan($graceEndsAt)) {
            throw ValidationException::withMessages([
                'parking_session_id' =>
                    'This parking session has not exceeded the grace period. A compound cannot be issued.',
            ]);
        }

        // Calculate additional hours after the grace period.
        $overstayMinutes = (int) $graceEndsAt->diffInMinutes($endTime);

        $additionalHours = (int) ceil($overstayMinutes / 60);

        // Calculate compound amount.
        $initialFee = (float) $rate->initial_fee;

        $additionalFee = $additionalHours
            * (float) $rate->additional_hourly_fee;

        $totalAmount = $initialFee + $additionalFee;

        DB::transaction(function () use (
            $session,
            $rate,
            $validated,
            $initialFee,
            $additionalFee,
            $totalAmount
        ) {
            Compound::create([
                'parking_session_id' => $session->id,
                'compound_rate_id' => $rate->id,
                'initial_fee' => $initialFee,
                'additional_fee' => $additionalFee,
                'total_amount' => $totalAmount,
                'reason' => $validated['reason'],
                'status' => 'ISSUED',
                'issued_at' => now(),
            ]);
        });

        return redirect()
            ->route('admin.compounds.index')
            ->with('success', 'Compound has been issued successfully.');
    }
}
