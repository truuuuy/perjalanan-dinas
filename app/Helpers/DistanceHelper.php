<?php

namespace App\Helpers;

class DistanceHelper
{
    public static function haversine($lat1, $lon1, $lat2, $lon2): float
    {
        $earthRadius = 6371;
        $latDelta = deg2rad($lat2 - $lat1);
        $lonDelta = deg2rad($lon2 - $lon1);
        $a = sin($latDelta / 2) * sin($latDelta / 2) +
             cos(deg2rad($lat1)) * cos(deg2rad($lat2)) *
             sin($lonDelta / 2) * sin($lonDelta / 2);
        $c = 2 * atan2(sqrt($a), sqrt(1 - $a));
        return round($earthRadius * $c, 2);
    }

    public static function calculateAllowance($origin, $destination, $duration): array
    {
        if ($destination->is_foreign) {
            $daily = 50 * config('app.usd_rate', 15000);
            return [
                'distance' => null,
                'daily'    => $daily,
                'total'    => $daily * $duration,
            ];
        }

        $distance = self::haversine(
            $origin->latitude, $origin->longitude,
            $destination->latitude, $destination->longitude
        );

        if ($distance <= 60) {
            return ['distance' => $distance, 'daily' => 0, 'total' => 0];
        }

        $daily = match (true) {
            $origin->province === $destination->province => 200000,
            $origin->island === $destination->island       => 250000,
            default                                         => 300000,
        };

        return [
            'distance' => $distance,
            'daily'    => $daily,
            'total'    => $daily * $duration,
        ];
    }
}