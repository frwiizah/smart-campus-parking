<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class ParkingDemoSeeder extends Seeder
{
    public function run(): void
    {
        DB::transaction(function () {

            $zones = [
                [
                    'name' => 'Block A Parking',
                    'code' => 'ZONE-A',
                    'description' => 'Main academic and administration parking area.',
                ],
                [
                    'name' => 'Block B Parking',
                    'code' => 'ZONE-B',
                    'description' => 'Student and faculty parking area.',
                ],
                [
                    'name' => 'Block C Parking',
                    'code' => 'ZONE-C',
                    'description' => 'Additional campus parking area.',
                ],
            ];

            $statuses = [
                'AVAILABLE',
                'AVAILABLE',
                'AVAILABLE',
                'OCCUPIED',
                'PENDING_CLEAR',
                'OUT_OF_SERVICE',
            ];

            foreach ($zones as $zoneData) {

                $zone = DB::table('parking_zones')
                    ->where('code', $zoneData['code'])
                    ->first();

                if (!$zone) {
                    $zoneId = DB::table('parking_zones')->insertGetId([
                        'name' => $zoneData['name'],
                        'code' => $zoneData['code'],
                        'description' => $zoneData['description'],
                        'is_active' => true,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                } else {
                    $zoneId = $zone->id;
                }

                foreach ($statuses as $index => $status) {

                    $lotNumber = substr($zoneData['code'], -1)
                        . '-'
                        . str_pad($index + 1, 3, '0', STR_PAD_LEFT);

                    $lot = DB::table('parking_lots')
                        ->where('parking_zone_id', $zoneId)
                        ->where('lot_number', $lotNumber)
                        ->first();

                    if (!$lot) {
                        $lotId = DB::table('parking_lots')->insertGetId([
                            'parking_zone_id' => $zoneId,
                            'lot_number' => $lotNumber,
                            'status' => $status,
                            'is_reserved' => false,
                            'reserved_for_role' => null,
                            'created_at' => now(),
                            'updated_at' => now(),
                        ]);
                    } else {
                        $lotId = $lot->id;
                    }

                    if (in_array($status, ['OCCUPIED', 'PENDING_CLEAR'])) {

                        $sessionStatus = $status === 'OCCUPIED'
                            ? 'ACTIVE'
                            : 'EXPIRED';

                        $existingSession = DB::table('parking_sessions')
                            ->where('parking_lot_id', $lotId)
                            ->where('status', $sessionStatus)
                            ->exists();

                        if (!$existingSession) {

                            $checkIn = $status === 'OCCUPIED'
                                ? Carbon::now()->subHours(2)
                                : Carbon::now()->subHours(9);

                            $expiresAt = $checkIn->copy()->addHours(8);

                            DB::table('parking_sessions')->insert([
                                'user_id' => null,
                                'parking_lot_id' => $lotId,
                                'check_in_at' => $checkIn,
                                'expires_at' => $expiresAt,
                                'check_out_at' => null,
                                'status' => $sessionStatus,
                                'total_extension_minutes' => 0,
                                'created_at' => now(),
                                'updated_at' => now(),
                            ]);
                        }
                    }
                }
            }
        });
    }
}
