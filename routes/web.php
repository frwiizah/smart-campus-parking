
<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ParkingLotController;
use App\Http\Controllers\ParkingSessionController;
use App\Http\Controllers\CompoundController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ReportsController;

/*
|--------------------------------------------------------------------------
| Public Routes
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return redirect()->route('login');
});


/*
|--------------------------------------------------------------------------
| Authentication Routes
|--------------------------------------------------------------------------
*/

Route::middleware('guest')->group(function () {

    Route::get('/login', [AuthController::class, 'showLogin'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login'])
        ->middleware('throttle:5,1')
        ->name('login.submit');

    Route::get('/admin/login', [AuthController::class, 'showAdminLogin'])
        ->name('admin.login');

    Route::post('/admin/login', [AuthController::class, 'adminLogin'])
        ->middleware('throttle:5,1')
        ->name('admin.login.submit');

    Route::get('/admin/register', [AuthController::class, 'showAdminRegister'])
        ->name('admin.register');

    Route::post('/admin/register', [AuthController::class, 'adminRegister'])
        ->middleware('throttle:5,1')
        ->name('admin.register.submit');

    Route::get('/register', [AuthController::class, 'showRegister'])
        ->name('register');

    Route::post('/register', [AuthController::class, 'register'])
        ->middleware('throttle:5,1')
        ->name('register.submit');
});


/*
|--------------------------------------------------------------------------
| Forgot Password Routes
|--------------------------------------------------------------------------
*/

Route::get('/forgot-password', [
    AuthController::class,
    'showForgotPassword'
])->name('password.request');

Route::post('/forgot-password', [
    AuthController::class,
    'verifyForgotPassword'
])->middleware('throttle:5,1')
  ->name('password.verify');

Route::post('/reset-password', [
    AuthController::class,
    'resetPassword'
])->middleware('throttle:5,1')
  ->name('password.update');


/*
|--------------------------------------------------------------------------
| Authenticated Routes
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function () {

    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');


    /*
    |--------------------------------------------------------------------------
    | Administrator Routes
    |--------------------------------------------------------------------------
    */

    Route::middleware('can:access-admin')->group(function () {

        // Admin Dashboard
        Route::get('/dashboard', function () {

            $totalLots = DB::table('parking_lots')->count();

            $availableLots = DB::table('parking_lots')
                ->where('status', 'AVAILABLE')
                ->count();

            $occupiedLots = DB::table('parking_lots')
                ->where('status', 'OCCUPIED')
                ->count();

            $pendingLots = DB::table('parking_lots')
                ->where('status', 'PENDING_CLEAR')
                ->count();

            $outOfServiceLots = DB::table('parking_lots')
                ->where('status', 'OUT_OF_SERVICE')
                ->count();

            $activeSessions = DB::table('parking_sessions')
                ->whereIn('status', ['ACTIVE', 'EXPIRED'])
                ->whereNull('check_out_at')
                ->count();

            $pendingExtensions = DB::table('parking_extensions')
                ->where('status', 'PENDING')
                ->count();

            $zones = DB::table('parking_zones as z')
                ->leftJoin(
                    'parking_lots as l',
                    'l.parking_zone_id',
                    '=',
                    'z.id'
                )
                ->where('z.is_active', true)
                ->select('z.id', 'z.name', 'z.code')
                ->selectRaw('COUNT(l.id) as total_lots')
                ->selectRaw("
                    SUM(
                        CASE WHEN l.status = 'AVAILABLE'
                        THEN 1 ELSE 0 END
                    ) as available_lots
                ")
                ->selectRaw("
                    SUM(
                        CASE WHEN l.status = 'OCCUPIED'
                        THEN 1 ELSE 0 END
                    ) as occupied_lots
                ")
                ->selectRaw("
                    SUM(
                        CASE WHEN l.status = 'PENDING_CLEAR'
                        THEN 1 ELSE 0 END
                    ) as pending_lots
                ")
                ->groupBy('z.id', 'z.name', 'z.code')
                ->orderBy('z.name')
                ->get();

            $recentSessions = DB::table('parking_sessions as ps')
                ->join(
                    'parking_lots as pl',
                    'ps.parking_lot_id',
                    '=',
                    'pl.id'
                )
                ->join(
                    'parking_zones as pz',
                    'pl.parking_zone_id',
                    '=',
                    'pz.id'
                )
                ->leftJoin('users as u', 'ps.user_id', '=', 'u.id')
                ->select(
                    'ps.id',
                    'ps.check_in_at',
                    'ps.expires_at',
                    'ps.check_out_at',
                    'ps.status',
                    'pl.lot_number',
                    'pz.name as zone_name',
                    DB::raw("COALESCE(u.name, 'Guest') as user_name")
                )
                ->orderByDesc('ps.check_in_at')
                ->limit(8)
                ->get();

            return view('dashboard', compact(
                'totalLots',
                'availableLots',
                'occupiedLots',
                'pendingLots',
                'outOfServiceLots',
                'activeSessions',
                'pendingExtensions',
                'zones',
                'recentSessions'
            ));

        })->name('dashboard');


        /*
        |--------------------------------------------------------------------------
        | CCTV Monitoring - Simulation
        |--------------------------------------------------------------------------
        */

        Route::get('/admin/cctv', function () {

            $cameras = [
                [
                    'id' => 'CAM-001',
                    'name' => 'Main Parking Area',
                    'zone' => 'Zone A',
                    'status' => 'ONLINE',
                ],
                [
                    'id' => 'CAM-002',
                    'name' => 'Covered Parking Area',
                    'zone' => 'Zone B',
                    'status' => 'ONLINE',
                ],
                [
                    'id' => 'CAM-003',
                    'name' => 'Parking Entrance',
                    'zone' => 'Zone C',
                    'status' => 'ONLINE',
                ],
                [
                    'id' => 'CAM-004',
                    'name' => 'Rear Parking Area',
                    'zone' => 'Zone C',
                    'status' => 'MAINTENANCE',
                ],
            ];

            return view('admin.cctv.index', compact('cameras'));

        })->name('admin.cctv.index');


        /*
        |--------------------------------------------------------------------------
        | Admin Profile
        |--------------------------------------------------------------------------
        */

        Route::get('/admin/profile', [
            ProfileController::class,
            'adminIndex'
        ])->name('admin.profile.index');

        Route::put('/admin/profile', [
            ProfileController::class,
            'update'
        ])->name('admin.profile.update');

        Route::put('/admin/profile/password', [
            ProfileController::class,
            'updatePassword'
        ])->name('admin.profile.password');


        /*
        |--------------------------------------------------------------------------
        | User Management
        |--------------------------------------------------------------------------
        */

        Route::get('/admin/users', [
            UserController::class,
            'index'
        ])->name('admin.users.index');

        Route::get('/admin/users/{user}', [
            UserController::class,
            'show'
        ])->name('admin.users.show');

        Route::patch('/admin/users/{user}/status', [
            UserController::class,
            'toggleStatus'
        ])->name('admin.users.toggle-status');


        /*
        |--------------------------------------------------------------------------
        | Reports
        |--------------------------------------------------------------------------
        */

        Route::get('/admin/reports', [
            ReportsController::class,
            'index'
        ])->name('admin.reports.index');

        Route::get('/admin/reports/export-pdf', [
            ReportsController::class,
            'exportPdf'
        ])->name('admin.reports.export-pdf');


        /*
        |--------------------------------------------------------------------------
        | Parking Lot Management
        |--------------------------------------------------------------------------
        */

        Route::get('/parking-lots', [ParkingLotController::class, 'index'])
            ->name('parking-lots.index');

        Route::post('/parking-lots', [ParkingLotController::class, 'store'])
            ->name('parking-lots.store');

        Route::get('/parking-lots/{id}/edit', [ParkingLotController::class, 'edit'])
            ->name('parking-lots.edit');

        Route::put('/parking-lots/{id}', [ParkingLotController::class, 'update'])
            ->name('parking-lots.update');

        Route::patch('/parking-lots/{id}/status', [
            ParkingLotController::class,
            'updateStatus'
        ])->name('parking-lots.status');

        Route::delete('/parking-lots/{id}', [
            ParkingLotController::class,
            'destroy'
        ])->name('parking-lots.destroy');


        // Monitor All Parking Sessions
        Route::get('/admin/parking-sessions', [
            ParkingSessionController::class,
            'adminSessions'
        ])->name('admin.parking-sessions.index');


        // Extension Requests
        Route::get('/admin/extensions', [
            ParkingSessionController::class,
            'adminExtensions'
        ])->name('admin.extensions.index');

        Route::post('/admin/extensions/{id}/review', [
            ParkingSessionController::class,
            'reviewExtension'
        ])->name('admin.extensions.review');


        /*
        |--------------------------------------------------------------------------
        | Compound Management
        |--------------------------------------------------------------------------
        */

        Route::get('/admin/compounds', [
            CompoundController::class,
            'index'
        ])->name('admin.compounds.index');

        Route::post('/admin/compounds/rates', [
            CompoundController::class,
            'storeRate'
        ])->name('admin.compounds.rates.store');

        Route::put('/admin/compounds/rates/{id}', [
            CompoundController::class,
            'updateRate'
        ])->name('admin.compounds.rates.update');

        Route::patch('/admin/compounds/rates/{id}/toggle', [
            CompoundController::class,
            'toggleRate'
        ])->name('admin.compounds.rates.toggle');

        Route::post('/admin/compounds', [
            CompoundController::class,
            'storeCompound'
        ])->name('admin.compounds.store');


        /*
        |--------------------------------------------------------------------------
        | Payment Management - Admin
        |--------------------------------------------------------------------------
        */

        Route::get('/admin/payments', [
            PaymentController::class,
            'adminIndex'
        ])->name('admin.payments.index');

    });


    /*
    |--------------------------------------------------------------------------
    | Student / Staff Routes
    |--------------------------------------------------------------------------
    */

    Route::middleware('can:access-user')->group(function () {

        Route::get('/user/dashboard', [
            ParkingSessionController::class,
            'userDashboard'
        ])->name('user.dashboard');


        /*
        |--------------------------------------------------------------------------
        | Student / Staff Profile
        |--------------------------------------------------------------------------
        */

        Route::get('/user/profile', [
            ProfileController::class,
            'userIndex'
        ])->name('user.profile.index');

        Route::put('/user/profile', [
            ProfileController::class,
            'update'
        ])->name('user.profile.update');

        Route::put('/user/profile/password', [
            ProfileController::class,
            'updatePassword'
        ])->name('user.profile.password');


        // Start Parking
        Route::post('/user/parking/start', [
            ParkingSessionController::class,
            'start'
        ])->name('user.parking.start');


        // Check Out
        Route::post('/user/parking/checkout', [
            ParkingSessionController::class,
            'checkout'
        ])->name('user.parking.checkout');


        // Request Extension
        Route::post('/user/parking/extension', [
            ParkingSessionController::class,
            'requestExtension'
        ])->name('user.parking.extension');


        /*
        |--------------------------------------------------------------------------
        | Payment Management - Student / Staff
        |--------------------------------------------------------------------------
        */

        Route::get('/user/payments', [
            PaymentController::class,
            'userIndex'
        ])->name('user.payments.index');

        Route::post('/user/payments/{compoundId}/pay', [
            PaymentController::class,
            'pay'
        ])->name('user.payments.pay');

    });

});


/*
|--------------------------------------------------------------------------
| Guest Access Routes
|--------------------------------------------------------------------------
*/

Route::get('/guest', function () {
    return view('auth.guest');
})->name('guest.access');


Route::post('/guest/access', [
    AuthController::class,
    'guestAccess'
])->middleware('throttle:5,1')
  ->name('guest.access.submit');


/*
|--------------------------------------------------------------------------
| Forgot Guest Reference Code
|--------------------------------------------------------------------------
*/

Route::get('/guest/forgot-reference', function () {
    return view('auth.guest-forgot-reference');
})->name('guest.reference.forgot');


Route::post('/guest/forgot-reference', [
    AuthController::class,
    'retrieveGuestReference'
])->middleware('throttle:5,1')
  ->name('guest.reference.retrieve');


/*
|--------------------------------------------------------------------------
| Protected Guest Parking Routes
|--------------------------------------------------------------------------
*/

Route::middleware('guest.access')->group(function () {

    Route::get('/guest/dashboard', [
        ParkingSessionController::class,
        'guestDashboard'
    ])->name('guest.dashboard');


    /*
    |--------------------------------------------------------------------------
    | Guest Profile
    |--------------------------------------------------------------------------
    */

    Route::get('/guest/profile', [
        ProfileController::class,
        'guestIndex'
    ])->name('guest.profile.index');


    Route::post('/guest/parking/start', [
        ParkingSessionController::class,
        'start'
    ])->name('guest.parking.start');


    Route::post('/guest/parking/checkout', [
        ParkingSessionController::class,
        'checkout'
    ])->name('guest.parking.checkout');


    Route::post('/guest/parking/extension', [
        ParkingSessionController::class,
        'requestExtension'
    ])->name('guest.parking.extension');


    Route::post('/guest/logout', [
        AuthController::class,
        'guestLogout'
    ])->name('guest.logout');

});
