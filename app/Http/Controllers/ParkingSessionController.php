<?php

namespace App\Http\Controllers;

use App\Models\ParkingLot;
use App\Models\ParkingSession;
use App\Models\ParkingExtension;
use App\Models\ZoneRule;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class ParkingSessionController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Current user role
    |--------------------------------------------------------------------------
    */

    private function currentRole(): string
    {
        if (Auth::check()) {
            return Auth::user()->role;
        }

        return 'guest';
    }

    /*
    |--------------------------------------------------------------------------
    | Current parking session
    |--------------------------------------------------------------------------
    */

    private function currentSessionQuery()
    {
        if (Auth::check()) {
            return ParkingSession::where('user_id', Auth::id())
                ->whereNull('check_out_at')
                ->whereIn('status', ['ACTIVE', 'EXPIRED']);
        }

        $guestToken = session('guest_user.token');

        if (!$guestToken) {
            return ParkingSession::whereRaw('1 = 0');
        }

        return ParkingSession::where('guest_token', $guestToken)
            ->whereNull('check_out_at')
            ->whereIn('status', ['ACTIVE', 'EXPIRED']);
    }

    /*
    |--------------------------------------------------------------------------
    | Expiry processing
    |--------------------------------------------------------------------------
    */

    private function processExpiredSessions(): void
    {
        $sessions = ParkingSession::with('parkingLot.zone')
            ->where('status', 'ACTIVE')
            ->whereNull('check_out_at')
            ->get();

        foreach ($sessions as $session) {
            if (!$session->parkingLot) {
                continue;
            }

            $role = $session->user?->role ?? 'guest';

            $rule = ZoneRule::where(
                'parking_zone_id',
                $session->parkingLot->parking_zone_id
            )
                ->where('allowed_role', $role)
                ->where('is_active', true)
                ->first();

            $graceMinutes = $rule?->grace_period_minutes ?? 10;

            $expiryWithGrace = $session->expires_at->copy()
                ->addMinutes($graceMinutes);

            if (now()->greaterThanOrEqualTo($expiryWithGrace)) {
                DB::transaction(function () use ($session) {
                    $lockedSession = ParkingSession::whereKey($session->id)
                        ->lockForUpdate()
                        ->first();

                    if (
                        !$lockedSession ||
                        $lockedSession->status !== 'ACTIVE' ||
                        $lockedSession->check_out_at !== null
                    ) {
                        return;
                    }

                    $lockedSession->update([
                        'status' => 'EXPIRED',
                    ]);

                    $lot = ParkingLot::whereKey(
                        $lockedSession->parking_lot_id
                    )
                        ->lockForUpdate()
                        ->first();

                    if ($lot && $lot->status === 'OCCUPIED') {
                        $lot->update([
                            'status' => 'PENDING_CLEAR',
                        ]);
                    }
                });
            }
        }
    }

    /*
    |--------------------------------------------------------------------------
    | Dashboard data
    |--------------------------------------------------------------------------
    */

    private function dashboardData(string $role): array
    {
        $this->processExpiredSessions();

        $lots = ParkingLot::with('zone')
            ->whereHas('zone', function ($query) {
                $query->where('is_active', true);
            })
            ->orderBy('parking_zone_id')
            ->orderBy('lot_number')
            ->get();

        $availableLots = $lots->filter(function ($lot) use ($role) {
            if ($lot->status !== 'AVAILABLE') {
                return false;
            }

            if (
                $lot->is_reserved &&
                $lot->reserved_for_role !== $role
            ) {
                return false;
            }

            if (
                $lot->reserved_for_role &&
                $lot->reserved_for_role !== $role
            ) {
                return false;
            }

            return true;
        });

        $activeSession = $this->currentSessionQuery()
            ->with(['parkingLot.zone', 'extensions'])
            ->latest('check_in_at')
            ->first();

        $historyQuery = ParkingSession::with('parkingLot.zone')
            ->whereNotNull('check_out_at');

        if (Auth::check()) {
            $historyQuery->where('user_id', Auth::id());
        } else {
            $guestToken = session('guest_user.token');

            if ($guestToken) {
                $historyQuery->where('guest_token', $guestToken);
            } else {
                $historyQuery->whereRaw('1 = 0');
            }
        }

        $history = $historyQuery
            ->latest('check_in_at')
            ->limit(10)
            ->get();

        $rules = ZoneRule::where('allowed_role', $role)
            ->where('is_active', true)
            ->get()
            ->keyBy('parking_zone_id');

        return [
            'lots' => $lots,
            'availableLots' => $availableLots,
            'activeSession' => $activeSession,
            'history' => $history,
            'rules' => $rules,
            'role' => $role,
        ];
    }

    /*
    |--------------------------------------------------------------------------
    | Student / Staff dashboard
    |--------------------------------------------------------------------------
    */

    public function userDashboard()
    {
        abort_unless(Auth::check(), 403);

        $data = $this->dashboardData(Auth::user()->role);

        return view('user.dashboard', $data);
    }

    /*
    |--------------------------------------------------------------------------
    | Guest dashboard
    |--------------------------------------------------------------------------
    */

    public function guestDashboard()
    {
        if (!session()->has('guest_user.token')) {
            return redirect()->route('guest.access');
        }

        $data = $this->dashboardData('guest');

        return view('guest.dashboard', $data);
    }

    /*
    |--------------------------------------------------------------------------
    | Start parking session
    |--------------------------------------------------------------------------
    */

    public function start(Request $request)
    {
        $request->validate([
            'parking_lot_id' => [
                'required',
                'integer',
                'exists:parking_lots,id',
            ],
        ]);

        $role = $this->currentRole();

        if (!in_array($role, ['student', 'staff', 'guest'], true)) {
            abort(403);
        }

        // Retrieve Guest identity from the Laravel session.
        $guestUser = null;

        if ($role === 'guest') {
            $guestUser = session('guest_user');

            if (
                !$guestUser ||
                empty($guestUser['token']) ||
                empty($guestUser['name']) ||
                empty($guestUser['phone'])
            ) {
                return redirect()
                    ->route('guest.access')
                    ->with('error', 'Please complete Guest Access first.');
            }
        }

        $session = DB::transaction(function () use (
            $request,
            $role,
            $guestUser
        ) {
            $existing = $this->currentSessionQuery()
                ->lockForUpdate()
                ->first();

            if ($existing) {
                throw ValidationException::withMessages([
                    'parking_lot_id' => 'You already have an active parking session. Please check out first.',
                ]);
            }

            $lot = ParkingLot::with('zone')
                ->whereKey($request->parking_lot_id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($lot->status !== 'AVAILABLE') {
                throw ValidationException::withMessages([
                    'parking_lot_id' => 'This parking lot is no longer available.',
                ]);
            }

            if (!$lot->zone || !$lot->zone->is_active) {
                throw ValidationException::withMessages([
                    'parking_lot_id' => 'This parking zone is currently unavailable.',
                ]);
            }

            if (
                $lot->is_reserved &&
                $lot->reserved_for_role !== $role
            ) {
                throw ValidationException::withMessages([
                    'parking_lot_id' => 'This parking lot is reserved for another user category.',
                ]);
            }

            if (
                $lot->reserved_for_role &&
                $lot->reserved_for_role !== $role
            ) {
                throw ValidationException::withMessages([
                    'parking_lot_id' => 'You are not eligible to use this reserved parking lot.',
                ]);
            }

            $rule = ZoneRule::where(
                'parking_zone_id',
                $lot->parking_zone_id
            )
                ->where('allowed_role', $role)
                ->where('is_active', true)
                ->first();

            if (!$rule) {
                throw ValidationException::withMessages([
                    'parking_lot_id' => 'Parking rules have not been configured for this category.',
                ]);
            }

            $now = now();

            $sessionData = [
                'user_id' => Auth::id(),
                'parking_lot_id' => $lot->id,
                'check_in_at' => $now,
                'expires_at' => $now->copy()->addMinutes(
                    $rule->max_duration_minutes
                ),
                'status' => 'ACTIVE',
                'total_extension_minutes' => 0,
            ];

            // Save Guest information when the parking session belongs to a Guest.
            if ($role === 'guest') {
                $sessionData = array_merge($sessionData, [
                    'guest_name' => $guestUser['name'],
                    'guest_phone' => $guestUser['phone'],
                    'guest_ic_last4' => $guestUser['ic_last4'] ?? null,
                    'guest_token' => $guestUser['token'],
                ]);
            }

            $newSession = ParkingSession::create($sessionData);

            $lot->update([
                'status' => 'OCCUPIED',
            ]);

            return $newSession;
        });

        return redirect()
            ->back()
            ->with(
                'success',
                'Parking session started successfully. Your parking timer is now active.'
            );
    }

    /*
    |--------------------------------------------------------------------------
    | Checkout
    |--------------------------------------------------------------------------
    */

    public function checkout()
    {
        $session = $this->currentSessionQuery()
            ->with('parkingLot')
            ->first();

        if (!$session) {
            return back()->with(
                'error',
                'No active parking session was found.'
            );
        }

        DB::transaction(function () use ($session) {
            $lockedSession = ParkingSession::whereKey($session->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($lockedSession->check_out_at !== null) {
                return;
            }

            $lockedSession->update([
                'check_out_at' => now(),
                'status' => 'COMPLETED',
            ]);

            $lot = ParkingLot::whereKey(
                $lockedSession->parking_lot_id
            )
                ->lockForUpdate()
                ->first();

            if (
                $lot &&
                in_array(
                    $lot->status,
                    ['OCCUPIED', 'PENDING_CLEAR'],
                    true
                )
            ) {
                $lot->update([
                    'status' => 'AVAILABLE',
                ]);
            }
        });

        return back()->with(
            'success',
            'You have successfully checked out.'
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Request extension
    |--------------------------------------------------------------------------
    */

    public function requestExtension(Request $request)
    {
        $request->validate([
            'requested_minutes' => [
                'required',
                'integer',
                'min:15',
                'max:120',
            ],
            'remarks' => [
                'nullable',
                'string',
                'max:500',
            ],
        ]);

        $session = $this->currentSessionQuery()
            ->with('parkingLot')
            ->first();

        if (!$session || $session->status !== 'ACTIVE') {
            return back()->with(
                'error',
                'An extension can only be requested for an active parking session.'
            );
        }

        $role = $this->currentRole();

        $rule = ZoneRule::where(
            'parking_zone_id',
            $session->parkingLot->parking_zone_id
        )
            ->where('allowed_role', $role)
            ->where('is_active', true)
            ->first();

        if (!$rule) {
            return back()->with(
                'error',
                'Parking rules could not be found.'
            );
        }

        $pending = ParkingExtension::where(
            'parking_session_id',
            $session->id
        )
            ->where('status', 'PENDING')
            ->exists();

        if ($pending) {
            return back()->with(
                'error',
                'You already have a pending extension request.'
            );
        }

        $remaining = $rule->max_extension_minutes
            - $session->total_extension_minutes;

        if (
            $remaining <= 0 ||
            $request->requested_minutes > $remaining
        ) {
            return back()->with(
                'error',
                'You have reached the maximum extension allowance.'
            );
        }

        ParkingExtension::create([
            'parking_session_id' => $session->id,
            'requested_minutes' => $request->requested_minutes,
            'approved_minutes' => 0,
            'status' => 'PENDING',
            'requested_at' => now(),
            'remarks' => $request->remarks,
        ]);

        return back()->with(
            'success',
            'Your extension request has been submitted for Admin approval.'
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Administrator: parking sessions
    |--------------------------------------------------------------------------
    */

    public function adminSessions()
    {
        $this->processExpiredSessions();

        $sessions = ParkingSession::with([
            'user',
            'guestProfile',
            'parkingLot.zone',
            'extensions',
        ])
            ->latest('check_in_at')
            ->paginate(15);

        return view(
            'admin.parking-sessions.index',
            compact('sessions')
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Administrator: extension requests
    |--------------------------------------------------------------------------
    */

    public function adminExtensions()
    {
        $extensions = ParkingExtension::with([
            'parkingSession.user',
            'parkingSession.guestProfile',
            'parkingSession.parkingLot.zone',
            'reviewer',
        ])
            ->latest('requested_at')
            ->paginate(15);

        return view(
            'admin.extensions.index',
            compact('extensions')
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Administrator: review extension
    |--------------------------------------------------------------------------
    */

    public function reviewExtension(Request $request, int $id)
    {
        $request->validate([
            'decision' => [
                'required',
                'in:approve,reject',
            ],
            'approved_minutes' => [
                'nullable',
                'integer',
                'min:15',
                'max:120',
            ],
            'remarks' => [
                'nullable',
                'string',
                'max:500',
            ],
        ]);

        DB::transaction(function () use ($request, $id) {
            $extension = ParkingExtension::whereKey($id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($extension->status !== 'PENDING') {
                throw ValidationException::withMessages([
                    'decision' => 'This extension request has already been reviewed.',
                ]);
            }

            $session = ParkingSession::whereKey(
                $extension->parking_session_id
            )
                ->with('parkingLot')
                ->lockForUpdate()
                ->firstOrFail();

            if ($request->decision === 'reject') {
                $extension->update([
                    'status' => 'REJECTED',
                    'approved_minutes' => 0,
                    'reviewed_at' => now(),
                    'reviewed_by' => Auth::id(),
                    'remarks' => $request->remarks,
                ]);

                return;
            }

            $approved = (int) (
                $request->approved_minutes
                ?: $extension->requested_minutes
            );

            if ($approved > $extension->requested_minutes) {
                throw ValidationException::withMessages([
                    'approved_minutes' => 'Approved minutes cannot exceed the requested duration.',
                ]);
            }

            $role = $session->user?->role ?? 'guest';

            $rule = ZoneRule::where(
                'parking_zone_id',
                $session->parkingLot->parking_zone_id
            )
                ->where('allowed_role', $role)
                ->where('is_active', true)
                ->first();

            if (
                !$rule ||
                (
                    $session->total_extension_minutes + $approved
                ) > $rule->max_extension_minutes
            ) {
                throw ValidationException::withMessages([
                    'approved_minutes' => 'The approved duration exceeds the maximum extension allowance.',
                ]);
            }

            if (
                $session->check_out_at !== null ||
                !in_array(
                    $session->status,
                    ['ACTIVE', 'EXPIRED'],
                    true
                )
            ) {
                throw ValidationException::withMessages([
                    'decision' => 'This parking session is no longer eligible for extension.',
                ]);
            }

            $extension->update([
                'status' => 'APPROVED',
                'approved_minutes' => $approved,
                'reviewed_at' => now(),
                'reviewed_by' => Auth::id(),
                'remarks' => $request->remarks,
            ]);

            $session->update([
                'expires_at' => $session->expires_at->copy()
                    ->addMinutes($approved),
                'total_extension_minutes' =>
                    $session->total_extension_minutes + $approved,
                'status' => 'ACTIVE',
            ]);

            $lot = ParkingLot::whereKey(
                $session->parking_lot_id
            )
                ->lockForUpdate()
                ->first();

            if ($lot && $lot->status === 'PENDING_CLEAR') {
                $lot->update([
                    'status' => 'OCCUPIED',
                ]);
            }
        });

        return redirect()
            ->route('admin.extensions.index')
            ->with(
                'success',
                'The extension request has been reviewed.'
            );
    }
}
