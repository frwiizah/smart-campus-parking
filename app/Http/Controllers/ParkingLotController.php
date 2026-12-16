<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class ParkingLotController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Check whether a lot has an active parking session
    |--------------------------------------------------------------------------
    */

    private function hasActiveSession($lotId): bool
    {
        return DB::table('parking_sessions')
            ->where('parking_lot_id', $lotId)
            ->where('status', 'ACTIVE')
            ->whereNull('check_out_at')
            ->exists();
    }

    /*
    |--------------------------------------------------------------------------
    | Display, search and filter parking lots
    |--------------------------------------------------------------------------
    */

    public function index(Request $request)
    {
        $query = DB::table('parking_lots')
            ->join(
                'parking_zones',
                'parking_lots.parking_zone_id',
                '=',
                'parking_zones.id'
            )
            ->select(
                'parking_lots.*',
                'parking_zones.name as zone_name',
                'parking_zones.code as zone_code'
            );

        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(
                'parking_lots.lot_number',
                'like',
                "%{$search}%"
            );
        }

        if ($request->filled('zone')) {
            $query->where(
                'parking_lots.parking_zone_id',
                $request->zone
            );
        }

        if ($request->filled('status')) {
            $query->where(
                'parking_lots.status',
                $request->status
            );
        }

        $lots = $query
            ->orderBy('parking_zones.code')
            ->orderBy('parking_lots.lot_number')
            ->paginate(10)
            ->withQueryString();

        $zones = DB::table('parking_zones')
            ->where('is_active', true)
            ->orderBy('name')
            ->get();

        $stats = [
            'total' => DB::table('parking_lots')->count(),
            'available' => DB::table('parking_lots')
                ->where('status', 'AVAILABLE')->count(),
            'occupied' => DB::table('parking_lots')
                ->where('status', 'OCCUPIED')->count(),
            'pending' => DB::table('parking_lots')
                ->where('status', 'PENDING_CLEAR')->count(),
            'out_of_service' => DB::table('parking_lots')
                ->where('status', 'OUT_OF_SERVICE')->count(),
        ];

        return view(
            'parking-lots.index',
            compact('lots', 'zones', 'stats')
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Save a new parking lot
    |--------------------------------------------------------------------------
    */

    public function store(Request $request)
    {
        $validated = $request->validate([
            'parking_zone_id' => [
                'required',
                'exists:parking_zones,id',
            ],

            'lot_number' => [
                'required',
                'string',
                'max:20',
                Rule::unique('parking_lots', 'lot_number')
                    ->where(fn ($query) => $query->where(
                        'parking_zone_id',
                        $request->parking_zone_id
                    )),
            ],

            'status' => [
                'required',
                Rule::in([
                    'AVAILABLE',
                    'OCCUPIED',
                    'PENDING_CLEAR',
                    'OUT_OF_SERVICE',
                ]),
            ],

            'reserved_for_role' => [
                'nullable',
                Rule::in(['student', 'staff']),
            ],
        ]);

        DB::table('parking_lots')->insert([
            'parking_zone_id' => $validated['parking_zone_id'],
            'lot_number' => strtoupper(trim($validated['lot_number'])),
            'status' => $validated['status'],
            'is_reserved' => $request->boolean('is_reserved'),

            'reserved_for_role' => $request->boolean('is_reserved')
                ? ($validated['reserved_for_role'] ?? null)
                : null,

            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return redirect()
            ->route('parking-lots.index')
            ->with('success', 'Parking lot created successfully.');
    }

    /*
    |--------------------------------------------------------------------------
    | Show edit form
    |--------------------------------------------------------------------------
    */

    public function edit($id)
    {
        $lot = DB::table('parking_lots')
            ->where('id', $id)
            ->first();

        abort_if(!$lot, 404);

        $zones = DB::table('parking_zones')
            ->where('is_active', true)
            ->orderBy('name')
            ->get();

        return view(
            'parking-lots.form',
            compact('lot', 'zones')
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Update an existing parking lot
    |--------------------------------------------------------------------------
    */

    public function update(Request $request, $id)
    {
        $lot = DB::table('parking_lots')
            ->where('id', $id)
            ->first();

        abort_if(!$lot, 404);

        $validated = $request->validate([
            'parking_zone_id' => [
                'required',
                'exists:parking_zones,id',
            ],

            'lot_number' => [
                'required',
                'string',
                'max:20',
                Rule::unique('parking_lots', 'lot_number')
                    ->where(fn ($query) => $query->where(
                        'parking_zone_id',
                        $request->parking_zone_id
                    ))
                    ->ignore($id),
            ],

            'status' => [
                'required',
                Rule::in([
                    'AVAILABLE',
                    'OCCUPIED',
                    'PENDING_CLEAR',
                    'OUT_OF_SERVICE',
                ]),
            ],

            'reserved_for_role' => [
                'nullable',
                Rule::in(['student', 'staff']),
            ],
        ]);

        // Prevent an occupied lot from being marked as available.
        if (
            $validated['status'] === 'AVAILABLE' &&
            $this->hasActiveSession($id)
        ) {
            return back()
                ->withInput()
                ->with(
                    'error',
                    'This parking lot cannot be marked as AVAILABLE because an active parking session still exists.'
                );
        }

        DB::table('parking_lots')
            ->where('id', $id)
            ->update([
                'parking_zone_id' => $validated['parking_zone_id'],

                'lot_number' => strtoupper(
                    trim($validated['lot_number'])
                ),

                'status' => $validated['status'],

                'is_reserved' => $request->boolean('is_reserved'),

                'reserved_for_role' => $request->boolean('is_reserved')
                    ? ($validated['reserved_for_role'] ?? null)
                    : null,

                'updated_at' => now(),
            ]);

        return redirect()
            ->route('parking-lots.index')
            ->with('success', 'Parking lot updated successfully.');
    }

    /*
    |--------------------------------------------------------------------------
    | Quickly change parking lot status
    |--------------------------------------------------------------------------
    */

    public function updateStatus(Request $request, $id)
    {
        $validated = $request->validate([
            'status' => [
                'required',
                Rule::in([
                    'AVAILABLE',
                    'OCCUPIED',
                    'PENDING_CLEAR',
                    'OUT_OF_SERVICE',
                ]),
            ],
        ]);

        $lot = DB::table('parking_lots')
            ->where('id', $id)
            ->first();

        abort_if(!$lot, 404);

        // Prevent an active session from being marked as available.
        if (
            $validated['status'] === 'AVAILABLE' &&
            $this->hasActiveSession($id)
        ) {
            return back()->with(
                'error',
                'This parking lot cannot be marked as AVAILABLE because an active parking session still exists.'
            );
        }

        DB::table('parking_lots')
            ->where('id', $id)
            ->update([
                'status' => $validated['status'],
                'updated_at' => now(),
            ]);

        return redirect()
            ->route('parking-lots.index')
            ->with(
                'success',
                'Parking lot status updated successfully.'
            );
    }

    /*
    |--------------------------------------------------------------------------
    | Delete parking lot only if no session history exists
    |--------------------------------------------------------------------------
    */

    public function destroy($id)
    {
        $lot = DB::table('parking_lots')
            ->where('id', $id)
            ->first();

        abort_if(!$lot, 404);

        $hasSessions = DB::table('parking_sessions')
            ->where('parking_lot_id', $id)
            ->exists();

        if ($hasSessions) {
            return redirect()
                ->route('parking-lots.index')
                ->with(
                    'error',
                    'This parking lot cannot be deleted because it has parking-session records.'
                );
        }

        DB::table('parking_lots')
            ->where('id', $id)
            ->delete();

        return redirect()
            ->route('parking-lots.index')
            ->with('success', 'Parking lot deleted successfully.');
    }
}
