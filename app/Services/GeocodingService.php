<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

class GeocodingService
{
    /**
     * Geocode an address using OpenStreetMap Nominatim.
     * Returns ['lat' => float, 'lng' => float] or null if not found / request fails.
     */
    public function geocode(?string $address): ?array
    {
        $address = trim((string) $address);
        if ($address === '') {
            return null;
        }

        try {
            $resp = Http::timeout(8)
                ->withHeaders([
                    // Nominatim usage policy requires a valid User-Agent.
                    'User-Agent' => 'CarPR/1.0 (local dev)',
                ])
                ->get('https://nominatim.openstreetmap.org/search', [
                    'q' => $address,
                    'format' => 'json',
                    'limit' => 1,
                ]);

            if (!$resp->ok()) {
                return null;
            }

            $data = $resp->json();
            if (!is_array($data) || count($data) === 0) {
                return null;
            }

            $first = $data[0] ?? null;
            if (!is_array($first) || !isset($first['lat'], $first['lon'])) {
                return null;
            }

            return [
                'lat' => (float) $first['lat'],
                'lng' => (float) $first['lon'],
            ];
        } catch (\Throwable) {
            return null;
        }
    }

    /**
     * Haversine distance (km) between two coordinates.
     */
    public function distanceKm(float $lat1, float $lng1, float $lat2, float $lng2): float
    {
        $earthRadiusKm = 6371.0;

        $dLat = deg2rad($lat2 - $lat1);
        $dLng = deg2rad($lng2 - $lng1);

        $a = sin($dLat / 2) * sin($dLat / 2)
            + cos(deg2rad($lat1)) * cos(deg2rad($lat2))
            * sin($dLng / 2) * sin($dLng / 2);

        $c = 2 * atan2(sqrt($a), sqrt(1 - $a));

        return $earthRadiusKm * $c;
    }
}



