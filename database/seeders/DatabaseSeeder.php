<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\ParkingZone;
use App\Models\ZoneRule;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        DB::transaction(function () {

            /*
            |--------------------------------------------------------------------------
            | Admin Account
            |--------------------------------------------------------------------------
            */

            $adminEmail = env('ADMIN_EMAIL');
            $adminPassword = env('ADMIN_PASSWORD');

            if (!$adminEmail || !$adminPassword) {
                throw new \RuntimeException(
                    'ADMIN_EMAIL and ADMIN_PASSWORD must be configured in .env'
                );
            }

            User::firstOrCreate(
                ['email' => $adminEmail],
                [
                    'name' => 'System Administrator',
                    'password' => Hash::make($adminPassword),
                    'role' => 'admin',
                    'is_active' => true,
                    'email_verified_at' => now(),
                ]
            );

            /*
            |--------------------------------------------------------------------------
            | Parking Duration Rules
            |--------------------------------------------------------------------------
            */

            $rules = [
                'student' => 360,
                'staff' => 480,
                'guest' => 360,
            ];

            $zones = ParkingZone::where('is_active', true)->get();

            foreach ($zones as $zone) {

                foreach ($rules as $role => $duration) {

                    ZoneRule::updateOrCreate(
                        [
                            'parking_zone_id' => $zone->id,
                            'allowed_role' => $role,
                        ],
                        [
                            'max_duration_minutes' => $duration,
                            'grace_period_minutes' => 10,
                            'max_extension_minutes' => 120,
                            'is_active' => true,
                        ]
                    );
                }
            }
        });
    }
}
